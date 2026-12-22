<?php
declare(strict_types=1);
// Name: Patrick Kwakye | Student ID: 22477158 | Question 4: Abstraction test
require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';
require_once __DIR__ . '/saveReport.php';

$rows = [
    ['Student ID' => '22477158', 'Name' => 'Patrick Kwakye', 'Score' => 86.5],
    ['Student ID' => '22477159', 'Name' => 'Ama Mensah', 'Score' => 78.0],
    ['Student ID' => '22477160', 'Name' => 'Kwame Boateng', 'Score' => 69.5],
];
$date = date('Y-m-d');
$csv = new CsvExporter('DCIT 201 Lab Scores', $date);
$markdown = new MarkdownExporter('DCIT 201 Lab Scores', $date);

echo "REPORT EXPORTERS\n================\n";
echo "CSV EXPORT\n" . $csv->export($rows) . "\n\n";
echo "MARKDOWN EXPORT\n" . $markdown->export($rows) . "\n\n";
echo 'Saved CSV: ' . saveReport($csv, $rows, 'lab-scores') . "\n";
echo 'Saved Markdown: ' . saveReport($markdown, $rows, 'lab-scores') . "\n";

try {
    new ReportExporter('Invalid', $date);
} catch (Error $e) {
    echo 'Abstract class instantiation rejected: ' . $e->getMessage() . "\n";
}
