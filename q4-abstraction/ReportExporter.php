<?php
declare(strict_types=1);
// Kofi Acheampong | 22475964 | Question 4

require_once __DIR__ . '/Exportable.php';
require_once __DIR__ . '/Timestampable.php';

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(protected string $title, protected string $date)
    {
        if (trim($title) === '') {
            throw new InvalidArgumentException('Report title cannot be empty.');
        }
        $parsedDate = DateTimeImmutable::createFromFormat('!Y-m-d', $date);
        if ($parsedDate === false || $parsedDate->format('Y-m-d') !== $date) {
            throw new InvalidArgumentException('Report date must be a valid Y-m-d date.');
        }
    }

    abstract protected function formatHeader(array $columns): string;
    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return "Records: $count | " . $this->stamp($this->date);
    }

    // final: the steps (header, rows, footer) are the same for every format,
    // so subclasses may only change how each part looks, not the order.
    final public function export(array $rows): string
    {
        foreach ($rows as $row) {
            if (!is_array($row)) {
                throw new InvalidArgumentException('Every report row must be an array.');
            }
        }

        // The first row decides the columns; later rows are lined up to them.
        $columns = $rows === [] ? [] : array_keys($rows[array_key_first($rows)]);
        $lines = [$this->formatHeader($columns)];

        foreach ($rows as $row) {
            $alignedRow = [];
            foreach ($columns as $column) {
                $alignedRow[$column] = $row[$column] ?? '';
            }
            $lines[] = $this->formatRow($alignedRow);
        }

        $lines[] = $this->formatFooter(count($rows));
        return implode("\n", $lines) . "\n";
    }
}
