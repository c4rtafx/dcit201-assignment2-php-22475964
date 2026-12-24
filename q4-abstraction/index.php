<?php
declare(strict_types=1);
// Kofi Acheampong | 22475964 | Question 4

require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';
require_once __DIR__ . '/saveReport.php';

$rows = [
    ['Student ID' => '22475964', 'Course' => 'DCIT 201', 'Score' => 88],
    ['Student ID' => '22475965', 'Course' => 'DCIT 201', 'Score' => 76],
    ['Student ID' => '22475966', 'Course' => 'DCIT 201', 'Score' => 64],
];
$csv = new CsvExporter('DCIT 201 Lab Scores', '2026-12-20');
$markdown = new MarkdownExporter('DCIT 201 Lab Scores', '2026-12-20');

foreach ([$csv, $markdown] as $exporter) {
    echo strtoupper($exporter->getFileExtension()) . " EXPORT:\n";
    echo $exporter->export($rows);
    echo 'Saved: ' . saveReport($exporter, $rows, 'lab_scores') . "\n\n";
}

try {
    new ReportExporter('Test', '2026-12-20');
} catch (Error $e) {
    echo 'Abstract class rejected: ' . $e->getMessage() . "\n";
}

$csvPath = __DIR__ . '/output/lab_scores.csv';
$markdownPath = __DIR__ . '/output/lab_scores.md';
if (!is_file($csvPath) || !is_file($markdownPath)) {
    throw new RuntimeException('Report files were not saved.');
}
if (substr_count((string) file_get_contents($markdownPath), '| 224759') !== 3) {
    throw new RuntimeException('Markdown row count is incorrect.');
}
echo "PASS: report files saved and Markdown rows verified\n";

$csvRows = array_map(
    fn(string $line): array => str_getcsv($line, ',', '"', '\\'),
    file($csvPath, FILE_IGNORE_NEW_LINES)
);
foreach ($csvRows as $row) {
    if (count($row) !== 3) {
        throw new RuntimeException('CSV column count is inconsistent.');
    }
}
if (count($csvRows) !== 5) {
    throw new RuntimeException('CSV should contain a header, three data rows and a footer.');
}

$specialRows = [
    ['Name' => 'Kofi, "K"', 'Score' => 88],
    ['Name' => "Ama | Mensah\nFaculty", 'Score' => 91, 'Extra' => 'ignored'],
    ['Name' => 'Yaw'], // Missing Score is rendered as an empty cell.
];
$escapedCsv = $csv->export($specialRows);
if (!str_contains($escapedCsv, '"Kofi, ""K"""')) {
    throw new RuntimeException('CSV quote escaping failed.');
}
$csvStream = fopen('php://temp', 'r+');
fwrite($csvStream, $escapedCsv);
rewind($csvStream);
$parsedSpecialRows = [];
while (($parsedRow = fgetcsv($csvStream, null, ',', '"', '\\')) !== false) {
    $parsedSpecialRows[] = $parsedRow;
}
fclose($csvStream);
if (count($parsedSpecialRows) !== 5 || count($parsedSpecialRows[2]) !== 2
    || $parsedSpecialRows[2][0] !== "Ama | Mensah\nFaculty" || $parsedSpecialRows[3][1] !== '') {
    throw new RuntimeException('CSV row alignment or multiline field handling failed.');
}
$escapedMarkdown = $markdown->export($specialRows);
if (!str_contains($escapedMarkdown, 'Ama \\| Mensah') || !str_contains($escapedMarkdown, '| Yaw |  |')) {
    throw new RuntimeException('Markdown escaping or row alignment failed.');
}
if (!str_contains($markdown->export([]), '(No records)')) {
    throw new RuntimeException('Empty report handling failed.');
}
echo "PASS: CSV quoting, inconsistent rows, Markdown escaping and empty export\n";

try {
    saveReport($csv, $rows, '../unsafe');
    throw new RuntimeException('Unsafe output basename was accepted.');
} catch (InvalidArgumentException) {
    // Expected: output paths cannot escape the output directory.
}
echo "PASS: unsafe report filename rejected\n";

try {
    $csv->export(['not a row']);
    throw new RuntimeException('A row that is not an array was accepted.');
} catch (InvalidArgumentException) {
    // Expected: every row must be an array.
}
echo "PASS: row that is not an array rejected\n";
