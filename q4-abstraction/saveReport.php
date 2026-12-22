<?php
declare(strict_types=1);
// Name: Patrick Kwakye | Student ID: 22477158 | Question 4: Abstraction
require_once __DIR__ . '/Exportable.php';

function saveReport(Exportable $e, array $rows, string $basename): string
{
    if (!preg_match('/^[A-Za-z0-9_-]+$/', $basename)) {
        throw new InvalidArgumentException('Basename may contain only letters, numbers, underscores and hyphens.');
    }
    $outputDirectory = __DIR__ . '/output';
    if (!is_dir($outputDirectory) && !mkdir($outputDirectory, 0777, true) && !is_dir($outputDirectory)) {
        throw new RuntimeException('Could not create output directory.');
    }
    $path = $outputDirectory . '/' . $basename . '.' . $e->getFileExtension();
    if (file_put_contents($path, $e->export($rows)) === false) {
        throw new RuntimeException('Could not save report.');
    }
    return 'output/' . $basename . '.' . $e->getFileExtension();
}
