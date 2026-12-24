<?php
declare(strict_types=1);
// Kofi Acheampong | 22475964 | Question 4

require_once __DIR__ . '/ReportExporter.php';

class CsvExporter extends ReportExporter
{
    private int $columnCount = 0;

    private function csvLine(array $values): string
    {
        $stream = fopen('php://temp', 'r+');
        if ($stream === false) {
            throw new RuntimeException('Could not create temporary CSV stream.');
        }
        fputcsv($stream, $values, ',', '"', '\\');
        rewind($stream);
        $line = stream_get_contents($stream);
        fclose($stream);
        if ($line === false) {
            throw new RuntimeException('Could not read formatted CSV row.');
        }
        return rtrim($line, "\r\n");
    }

    protected function formatHeader(array $columns): string
    {
        $this->columnCount = count($columns);
        return $this->csvLine($columns);
    }

    protected function formatRow(array $row): string
    {
        return $this->csvLine(array_values($row));
    }

    protected function formatFooter(int $count): string
    {
        return $this->csvLine(array_pad([parent::formatFooter($count)], max(1, $this->columnCount), ''));
    }

    public function getFileExtension(): string
    {
        return 'csv';
    }
}
