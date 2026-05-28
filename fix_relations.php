<?php
$dir = __DIR__ . '/app/Models';
$files = glob($dir . '/*.php');
foreach ($files as $file) {
    $content = file_get_contents($file);
    $pattern = '/(belongsTo\(\s*(Mitra|Tim|Kegiatan)::class\b[^)]*\))(?!\s*->\s*withTrashed\(\))/';
    $newContent = preg_replace($pattern, '$1->withTrashed()', $content);
    if ($content !== $newContent) {
        file_put_contents($file, $newContent);
        echo "Updated " . basename($file) . "\n";
    }
}
