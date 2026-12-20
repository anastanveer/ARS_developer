<?php
namespace App\Support;
final class PortfolioThumbnails
{
    public static function forImage(?string $path, array $roots = []): ?array
    {
        if (!$path) return null;
        $path=ltrim($path,'/');
        foreach (array_unique($roots ?: [$_SERVER['DOCUMENT_ROOT'] ?? '',public_path()]) as $root) {
            if (!$root) continue;
            $manifestPath=$root.'/assets/images/portfolio-thumbs/manifest.json';
            if (!is_file($manifestPath)) continue;
            $entries=json_decode((string)file_get_contents($manifestPath),true);$entry=$entries[$path] ?? null;
            if (!$entry || !is_file($root.'/'.$path) || hash_file('sha256',$root.'/'.$path)!==$entry['source_sha256']) continue;
            foreach ($entry['variants'] as $variant) {
                if (!is_file($root.'/'.$variant['path']) || hash_file('sha256',$root.'/'.$variant['path'])!==$variant['sha256']) continue 2;
            }
            return $entry['variants'];
        }
        return null;
    }
}
