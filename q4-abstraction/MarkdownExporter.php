<?php
declare(strict_types=1);
// Name: Patrick Kwakye | Student ID: 22477158 | Question 4: Abstraction
require_once __DIR__ . '/ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $heading = '# ' . $this->title;
        if ($columns === []) {
            return $heading;
        }
        $labels = array_map($this->escapeMarkdown(...), $columns);
        return $heading . "\n\n| " . implode(' | ', $labels) . " |\n| " . implode(' | ', array_fill(0, count($labels), '---')) . ' |';
    }

    protected function formatRow(array $row): string
    {
        $values = array_map($this->escapeMarkdown(...), array_values($row));
        return '| ' . implode(' | ', $values) . ' |';
    }

    private function escapeMarkdown(mixed $value): string
    {
        return str_replace('|', '\\|', (string) $value);
    }

    protected function formatFooter(int $count): string
    {
        return "\n" . parent::formatFooter($count);
    }

    public function getFileExtension(): string
    {
        return 'md';
    }
}
