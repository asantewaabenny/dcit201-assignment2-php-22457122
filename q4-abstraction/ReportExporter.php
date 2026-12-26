<?php
// Name: Asantewaa Benedicta Addae | Student ID: 22457122 | Question 4
declare(strict_types=1);

require_once __DIR__ . '/Exportable.php';
require_once __DIR__ . '/Timestampable.php';

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(protected string $title, protected string $date)
    {
    }

    abstract protected function formatHeader(array $columns): string;

    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return "$count records. " . $this->stamp($this->date) . "\n";
    }

    final public function export(array $rows): string
    {
        $columns = array_keys($rows[0] ?? []);
        $output = $this->formatHeader($columns);
        foreach ($rows as $row) {
            $output .= $this->formatRow($row);
        }
        return $output . $this->formatFooter(count($rows));
    }
}
