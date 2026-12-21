<?php

namespace App\Support;

class BlogEvidenceReview
{
    /** Exact reviewed paragraphs only; never rewrite links, code or owner edits. */
    public static function revise(string $slug, string $html): string
    {
        $entries = array_values(array_filter(require database_path('content/blog-evidence-review.php'), static fn ($entry) => $entry['slug'] === $slug));
        if (!$entries) {
            return $html;
        }
        return preg_replace_callback('/<p\b[^>]*>.*?<\/p>/is', static function ($match) use ($entries) {
            $text = trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags($match[0]), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
            foreach ($entries as $entry) {
                if (hash_equals($entry['sha256'], hash('sha256', $text))) {
                    return '<p>' . e($entry['replacement']) . '</p>';
                }
            }
            return $match[0];
        }, $html);
    }
}
