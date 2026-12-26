<?php
// Name: Asantewaa Benedicta Addae | Student ID: 22457122 | Question 4
declare(strict_types=1);

require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';

function saveReport(Exportable $e, array $rows, string $basename): string
{
    if (!is_dir('output')) {
        mkdir('output');
    }
    $path = "output/$basename." . $e->getFileExtension();
    file_put_contents($path, $e->export($rows));
    return $path;
}

$rows = [
    ['Student ID' => '10000001', 'Name' => 'Ama Mensah', 'Score' => 82],
    ['Student ID' => '10000002', 'Name' => 'Kofi Boateng', 'Score' => 74],
    ['Student ID' => '10000003', 'Name' => 'Efua Ansah', 'Score' => 68],
];

$exporters = [
    new CsvExporter('DCIT 201 Lab Scores', '2026-12-26'),
    new MarkdownExporter('DCIT 201 Lab Scores', '2026-12-26'),
];

foreach ($exporters as $exporter) {
    echo $exporter->export($rows) . PHP_EOL;
    echo 'Saved: ' . saveReport($exporter, $rows, 'lab-scores') . PHP_EOL . PHP_EOL;
}

try {
    new ReportExporter('Test', '2026-12-26');
} catch (Error $e) {
    echo 'Caught: ' . $e->getMessage() . PHP_EOL;
}
