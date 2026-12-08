<?php

namespace App\Console\Commands;

use App\Models\BlogPost;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class NormaliseUkBlogCopy extends Command
{
    protected $signature = 'blog:normalise-uk-copy {--dry-run : Report changes without saving}';

    protected $description = 'Use British spelling in public blog copy while preserving URLs, attributes and code';

    private const SPELLINGS = [
        'optimization' => 'optimisation', 'optimized' => 'optimised', 'optimize' => 'optimise',
        'customization' => 'customisation', 'customized' => 'customised', 'customize' => 'customise',
        'fulfillment' => 'fulfilment', 'fulfill' => 'fulfil',
    ];

    public function handle(): int
    {
        $updates = [];
        $backup = [];
        foreach (BlogPost::query()->live()->get() as $post) {
            foreach (['title', 'excerpt', 'content', 'meta_title', 'meta_description', 'og_title', 'og_description', 'twitter_title', 'twitter_description'] as $field) {
                $original = $post->getAttribute($field);
                if (!is_string($original) || $original === '') {
                    continue;
                }
                $revised = $this->normaliseText($original);
                if ($revised !== $original) {
                    $updates[$post->id][$field] = $revised;
                    $backup[$post->id][$field] = $original;
                }
            }
        }

        if (!$updates) {
            $this->info('UK blog copy already consistent.');
            return self::SUCCESS;
        }
        if ($this->option('dry-run')) {
            $this->info('Would update British spelling in ' . count($updates) . ' posts.');
            return self::SUCCESS;
        }

        // Keep the original fields before the first write; never change a slug.
        $path = 'blog-uk-copy-backup-' . now()->format('Y-m-d-His-u') . '.json';
        if (!Storage::disk('local')->put($path, json_encode($backup, JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE))) {
            $this->error('Could not save original copy; no posts changed.');
            return self::FAILURE;
        }
        foreach ($updates as $id => $fields) {
            BlogPost::query()->findOrFail($id)->fill($fields)->save();
        }
        $this->info('Updated British spelling in ' . count($updates) . ' posts. Backup: ' . $path);
        return self::SUCCESS;
    }

    private function normaliseText(string $html): string
    {
        // Preserve tags/attributes and code examples, including API field names.
        $parts = preg_split('/(<[^>]*>)/s', $html, -1, PREG_SPLIT_DELIM_CAPTURE);
        $codeDepth = 0;
        foreach ($parts as $index => $part) {
            if ($index % 2 === 1) {
                if (preg_match('/^<(?:pre|code|script|style)\b/i', $part)) {
                    $codeDepth++;
                } elseif (preg_match('/^<\/(?:pre|code|script|style)\s*>/i', $part)) {
                    $codeDepth = max(0, $codeDepth - 1);
                }
                continue;
            }
            if ($codeDepth) {
                continue;
            }
            $parts[$index] = preg_replace_callback('/https?:\/\/[^\s<>]+|\b(?:' . implode('|', array_keys(self::SPELLINGS)) . ')\b/i', static function ($match) {
                if (preg_match('/^https?:\/\//i', $match[0])) {
                    return $match[0];
                }
                $word = self::SPELLINGS[strtolower($match[0])];
                if (strtoupper($match[0]) === $match[0]) {
                    return strtoupper($word);
                }
                return ctype_upper($match[0][0]) ? ucfirst($word) : $word;
            }, $part);
        }
        return implode('', $parts);
    }
}
