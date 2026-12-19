<?php

declare(strict_types=1);

$root = dirname(__DIR__);
$iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS));
$files = [];

foreach ($iterator as $file) {
    $path = $file->getPathname();
    if (str_ends_with($path, '.php') && !str_contains($path, DIRECTORY_SEPARATOR . 'vendor' . DIRECTORY_SEPARATOR)) {
        $files[] = $path;
    }
}

sort($files);
$failures = 0;

foreach ($files as $file) {
    $command = sprintf('%s -l %s 2>&1', escapeshellarg(PHP_BINARY), escapeshellarg($file));
    exec($command, $output, $exitCode);
    $line = end($output);
    echo $line . PHP_EOL;

    if ($exitCode !== 0) {
        $failures++;
    }

    $output = [];
}

if ($failures > 0) {
    fwrite(STDERR, $failures . ' fichier(s) PHP en erreur.' . PHP_EOL);
    exit(1);
}

echo count($files) . ' fichiers PHP valides.' . PHP_EOL;
