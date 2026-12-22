<?php
declare(strict_types=1);
// Name: Patrick Kwakye | Student ID: 22477158 | Question 4: Abstraction
require_once __DIR__ . '/ReportExporter.php';

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return implode(',', array_map($this->escapeCsv(...), $columns));
    }

    protected function formatRow(array $row): string
    {
        return implode(',', array_map($this->escapeCsv(...), array_values($row)));
    }

    private function escapeCsv(mixed $value): string
    {
        $text = (string) $value;
        return '"' . str_replace('"', '""', $text) . '"';
    }

    public function getFileExtension(): string
    {
        return 'csv';
    }
}
