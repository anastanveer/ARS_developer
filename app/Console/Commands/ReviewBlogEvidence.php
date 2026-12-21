<?php

namespace App\Console\Commands;

use App\Models\BlogPost;
use App\Support\BlogEvidenceReview;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ReviewBlogEvidence extends Command
{
    protected $signature = 'blog:review-evidence {--dry-run : Report the exact matching public articles without saving}';
    protected $description = 'Replace reviewed unsupported blog assertions with practical advice, retaining a private rollback snapshot';

    public function handle(): int
    {
        $updates = [];
        foreach (BlogPost::query()->live()->get() as $post) {
            $content = BlogEvidenceReview::revise($post->slug, (string) $post->content);
            if ($content !== $post->content) {
                $updates[$post->id] = ['slug' => $post->slug, 'before' => $post->content, 'updated_at' => $post->getRawOriginal('updated_at'), 'after' => $content];
            }
        }
        if ($this->option('dry-run') || !$updates) {
            $this->info('Matching articles: ' . count($updates));
            foreach ($updates as $item) $this->line($item['slug']);
            return self::SUCCESS;
        }
        $backup = 'seo-editorial-review/' . now()->format('Ymd-His-u') . '.json';
        if (!Storage::disk('local')->put($backup, json_encode($updates, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE))) {
            $this->error('Private backup failed; no articles changed.');
            return self::FAILURE;
        }
        DB::transaction(function () use ($updates) {
            foreach ($updates as $id => $item) {
                $post = BlogPost::query()->lockForUpdate()->findOrFail($id);
                if ($post->content !== $item['before'] || $post->getRawOriginal('updated_at') !== $item['updated_at']) {
                    throw new \RuntimeException('Article changed after review; transaction cancelled.');
                }
                $post->content = $item['after'];
                $post->save();
            }
        });
        $this->info('Reviewed articles: ' . count($updates) . '. Private backup: ' . $backup);
        return self::SUCCESS;
    }
}
