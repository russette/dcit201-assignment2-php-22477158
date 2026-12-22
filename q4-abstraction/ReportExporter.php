<?php
declare(strict_types=1);
// Name: Patrick Kwakye | Student ID: 22477158 | Question 4: Abstraction
require_once __DIR__ . '/Exportable.php';
require_once __DIR__ . '/Timestampable.php';

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(protected string $title, protected string $date) {}

    abstract protected function formatHeader(array $columns): string;
    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return 'Records: ' . $count . "\n" . $this->stamp($this->date);
    }

    final public function export(array $rows): string
    {
        if ($rows === []) {
            return $this->formatHeader([]) . "\n" . $this->formatFooter(0);
        }
        $columns = array_keys($rows[0]);
        $lines = [$this->formatHeader($columns)];
        foreach ($rows as $row) {
            $lines[] = $this->formatRow($row);
        }
        $lines[] = $this->formatFooter(count($rows));
        return implode("\n", $lines);
    }
}
