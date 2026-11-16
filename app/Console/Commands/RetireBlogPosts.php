<?php

namespace App\Console\Commands;

use App\Models\BlogPost;
use Illuminate\Console\Command;

/**
 * Unpublishes the posts listed in database/content/blog-retired.php.
 *
 * The file explains why each one went. This command only clears is_published, so
 * the post, its comments and its history stay in the database and it can be
 * republished from the admin. BlogPageController::show() reads the same file to
 * redirect the retired URL permanently to the post that replaces it.
 *
 * A post whose replacement is not live is left alone: retiring it would turn a
 * thin page into a broken redirect. Already-unpublished posts are skipped, so this
 * is safe on every deploy.
 */
class RetireBlogPosts extends Command
{
    protected $signature = 'blog:retire {--dry-run : Report what would change without saving}';

    protected $description = 'Unpublish thin posts that a longer post already covers';

    public function handle(): int
    {
        $map = require database_path('content/blog-retired.php');
        $dryRun = (bool) $this->option('dry-run');
        $retired = 0;

        foreach ($map as $slug => $targetSlug) {
            $post = BlogPost::query()->where('slug', $slug)->where('is_published', true)->first();

            if (!$post) {
                continue;
            }

            if (!BlogPost::query()->live()->where('slug', $targetSlug)->exists()) {
                $this->warn(sprintf('  %s: replacement %s is not live, leaving it published', $slug, $targetSlug));
                continue;
            }

            $this->line(sprintf('  %-60s -> %s', substr($slug, 0, 60), $targetSlug));
            $retired++;

            if (!$dryRun) {
                // saveQuietly + no timestamp bump: nothing about the post changed
                // except that it is no longer shown.
                $post->timestamps = false;
                $post->is_published = false;
                $post->saveQuietly();
            }
        }

        $this->info(sprintf('%s %d post(s).', $dryRun ? 'Would retire' : 'Retired', $retired));

        return self::SUCCESS;
    }
}
