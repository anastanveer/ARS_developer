<?php

namespace App\Support;

final class CriticalStylesheet
{
    /** Use a generated first-paint sheet only while both files match its source manifest. */
    public static function asset(string $source, string $critical, array $roots = []): ?string
    {
        $roots = $roots ?: [public_path(), $_SERVER['DOCUMENT_ROOT'] ?? ''];
        foreach (array_unique($roots) as $root) {
            if (!is_string($root) || $root === '') continue;
            $manifestPath = rtrim($root, '/').'/'.preg_replace('/\.css$/', '.manifest.json', $critical);
            if (!is_file($manifestPath)) continue;
            $manifest = json_decode((string) file_get_contents($manifestPath), true);
            if (!is_array($manifest) || ($manifest['source'] ?? '') !== $source || ($manifest['critical'] ?? '') !== $critical) continue;
            $sourcePath = rtrim($root, '/').'/'.$source;
            $criticalPath = rtrim($root, '/').'/'.$critical;
            if (!is_file($sourcePath) || !is_file($criticalPath)) continue;
            if (hash_file('sha256', $sourcePath) !== ($manifest['source_sha256'] ?? '') || hash_file('sha256', $criticalPath) !== ($manifest['critical_sha256'] ?? '')) continue;
            return $critical.'?v='.substr($manifest['critical_sha256'], 0, 12);
        }
        return null;
    }
}
