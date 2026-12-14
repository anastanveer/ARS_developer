<?php

namespace App\Console\Commands;

use App\Models\BlogPost;
use App\Models\Portfolio;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PublishFreightMarginShowcase extends Command
{
    protected $signature = 'content:publish-freightmargin {--dry-run : Inspect matching content without writing}';

    protected $description = 'Publish only the backed-up, duplicate-checked FreightMargin article and internal prototype case';

    public function handle(): int
    {
        $content = require database_path('content/freightmargin-showcase.php');
        $marker = 'content-releases/' . $content['version'] . '.json';
        if (Storage::disk('local')->exists($marker)) {
            $this->info('FreightMargin showcase already applied; later admin edits are preserved.');
            return self::SUCCESS;
        }

        $matches = [
            'blog' => BlogPost::query()->where(function ($query) use ($content) {
                $query->where('slug', $content['blog']['slug'])
                    ->orWhere('title', 'like', '%FreightMargin%')
                    ->orWhere('content', 'like', '%freightmargin.arsdeveloper.com%');
            })->get(),
            'portfolio' => Portfolio::query()->where(function ($query) use ($content) {
                $query->where('slug', $content['portfolio']['slug'])
                    ->orWhere('title', 'like', '%FreightMargin%')
                    ->orWhere('project_url', 'like', '%freightmargin.arsdeveloper.com%');
            })->get(),
        ];
        foreach ($matches as $kind => $items) {
            if ($items->count() > 1 || ($items->isNotEmpty() && $items->first()->slug !== $content[$kind]['slug'])) {
                $this->error('Existing FreightMargin ' . $kind . ' needs review; no records changed. Slugs: ' . $items->pluck('slug')->implode(', '));
                return self::FAILURE;
            }
            $this->line($kind . ': ' . ($items->isEmpty() ? 'create ' : 'improve existing ') . $content[$kind]['slug']);
        }
        if ($this->option('dry-run')) {
            $this->info('Dry run complete; no records, backups or release marker written.');
            return self::SUCCESS;
        }

        $backup = [
            'version' => $content['version'],
            'created_at' => now()->toIso8601String(),
            'blog' => $matches['blog']->first()?->getAttributes(),
            'portfolio' => $matches['portfolio']->first()?->getAttributes(),
        ];
        $backupPath = 'content-backups/' . $content['version'] . '-' . now()->format('Ymd-His-u') . '.json';
        if (!Storage::disk('local')->put($backupPath, json_encode($backup, JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT))) {
            $this->error('Could not save original content; no records changed.');
            return self::FAILURE;
        }

        DB::transaction(function () use ($content, $matches, $backupPath, $marker) {
            $post = $matches['blog']->first() ?: new BlogPost();
            $post->fill($content['blog']);
            $post->is_published = true;
            $post->published_at = !$post->published_at || $post->published_at->isFuture() ? now() : $post->published_at;
            $post->save();
            $case = $matches['portfolio']->first() ?: new Portfolio();
            $case->fill($content['portfolio']);
            $case->is_published = true;
            $case->save();
            $receipt = ['version' => $content['version'], 'blog_id' => $post->id, 'portfolio_id' => $case->id, 'backup' => $backupPath];
            if (!Storage::disk('local')->put($marker, json_encode($receipt, JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT))) {
                throw new \RuntimeException('Release receipt could not be saved; content transaction rolled back.');
            }
        });
        $this->info('FreightMargin showcase published. Private backup: ' . $backupPath);
        return self::SUCCESS;
    }
}
