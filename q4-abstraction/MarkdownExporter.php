<?php
declare(strict_types=1);
// Kofi Acheampong | 22475964 | Question 4

require_once __DIR__ . '/ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    private function cell(mixed $value): string
    {
        // Escape Markdown table separators and preserve literal backslashes.
        $text = str_replace('\\', '\\\\', (string) $value);
        return str_replace(["|", "\r", "\n"], ['\\|', ' ', ' '], $text);
    }

    protected function formatHeader(array $columns): string
    {
        $header = '# ' . $this->cell($this->title) . "\n\n";
        if ($columns === []) {
            return $header . '(No records)';
        }

        return $header
            . '| ' . implode(' | ', array_map($this->cell(...), $columns)) . " |\n"
            . '| ' . implode(' | ', array_fill(0, count($columns), '---')) . ' |';
    }

    protected function formatRow(array $row): string
    {
        return '| ' . implode(' | ', array_map($this->cell(...), array_values($row))) . ' |';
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
