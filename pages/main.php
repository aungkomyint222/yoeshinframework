<?php

$cacheFile = __DIR__ . '/pages.cache';
$cacheTime = 3600; // 1 hour

// Use cache if valid
if (file_exists($cacheFile) && time() - filemtime($cacheFile) < $cacheTime) {
    $pages = unserialize(file_get_contents($cacheFile));
} else {
    // Rebuild pages array
    $pages = [];
    $sheetsDir = __DIR__ . '/sheets/';
    if (is_dir($sheetsDir)) {
        foreach (scandir($sheetsDir) as $file) {
            if ($file !== '.' && $file !== '..' && pathinfo($file, PATHINFO_EXTENSION) === 'php') {
                $pageName = pathinfo($file, PATHINFO_FILENAME);
                $content = file_get_contents($sheetsDir . $file);
                $pages[$pageName] = $content;
            }
        }
        // Save to cache
        file_put_contents($cacheFile, serialize($pages));
    }
}



// Main page content
?>
