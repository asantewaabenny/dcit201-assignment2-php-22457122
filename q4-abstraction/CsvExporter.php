<?php
// Name: Asantewaa Benedicta Addae | Student ID: 22457122 | Question 4
declare(strict_types=1);

require_once __DIR__ . '/ReportExporter.php';

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return $this->formatRow($columns);
    }

    protected function formatRow(array $row): string
    {
        $values = [];
        foreach ($row as $value) {
            $value = (string) $value;
            // Quote values that would otherwise break the CSV layout
            if (strpbrk($value, ",\"\r\n") !== false) {
                $value = '"' . str_replace('"', '""', $value) . '"';
            }
            $values[] = $value;
        }
        return implode(',', $values) . "\n";
    }

    public function getFileExtension(): string
    {
        return 'csv';
    }
}
