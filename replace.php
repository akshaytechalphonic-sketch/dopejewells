<?php
$dir = __DIR__ . '/resources/views';
$iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir));
foreach ($iterator as $file) {
    if ($file->isFile() && $file->getExtension() === 'php') {
        $content = file_get_contents($file->getPathname());
        if (strpos($content, '₹') !== false) {
            $content = str_replace('₹', '$', $content);
            file_put_contents($file->getPathname(), $content);
        }
    }
}
echo "Replaced rupees with dollars.\n";
