<?php
declare(strict_types=1);
// Kofi Acheampong | 22475964 | Question 4

require_once __DIR__ . '/Exportable.php';

function saveReport(Exportable $e, array $rows, string $basename): string
{
    if (!preg_match('/^[A-Za-z0-9_-]+$/D', $basename)) {
        throw new InvalidArgumentException('Basename must contain only letters, numbers, underscores or hyphens.');
    }

    $extension = $e->getFileExtension();
    if (!preg_match('/^[a-z0-9]+$/D', $extension)) {
        throw new InvalidArgumentException('Exporter returned an invalid file extension.');
    }

    $directory = __DIR__ . '/output';
    if (!is_dir($directory) && !mkdir($directory, 0775, true) && !is_dir($directory)) {
        throw new RuntimeException('Could not create output directory.');
    }

    $path = $directory . '/' . $basename . '.' . $extension;
    $bytesWritten = file_put_contents($path, $e->export($rows), LOCK_EX);
    if ($bytesWritten === false) {
        throw new RuntimeException('Could not save report.');
    }

    return 'output/' . basename($path);
}
