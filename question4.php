<?php

declare(strict_types=1);

// Ekuban Pierro Kakra, 22457292, Question 4

interface Exportable
{
    public function export(array $rows): string;
    public function getFileExtension(): string;
}

trait Timestampable
{
    public function stamp(string $date): string
    {
        return 'Generated on ' . $date;
    }
}

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(
        protected string $title,
        protected string $date
    ) {
    }

    abstract public function formatHeader(array $columns): string;
    abstract public function formatRow(array $row): string;

    public function formatFooter(int $count): string
    {
        return $count . ' records | ' . $this->stamp($this->date);
    }

    final public function export(array $rows): string
    {
        if ($rows === []) {
            return $this->formatHeader([]) . PHP_EOL . $this->formatFooter(0);
        }
        $columns = array_keys($rows[0]);
        $output = $this->formatHeader($columns) . PHP_EOL;
        foreach ($rows as $row) {
            $output .= $this->formatRow($row) . PHP_EOL;
        }
        $output .= $this->formatFooter(count($rows));
        return $output;
    }
}

final class CsvExporter extends ReportExporter
{
    public function formatHeader(array $columns): string
    {
        return implode(',', array_map(
            fn (mixed $value): string => '"' . str_replace('"', '""', (string) $value) . '"',
            $columns
        ));
    }

    public function formatRow(array $row): string
    {
        return implode(',', array_map(
            fn (mixed $value): string => '"' . str_replace('"', '""', (string) $value) . '"',
            array_values($row)
        ));
    }

    public function getFileExtension(): string
    {
        return 'csv';
    }
}

final class MarkdownExporter extends ReportExporter
{
    public function formatHeader(array $columns): string
    {
        $header = '| ' . implode(' | ', $columns) . ' |' . PHP_EOL;
        $separator = '| ' . implode(' | ', array_fill(0, count($columns), '---')) . ' |';
        return '# ' . $this->title . PHP_EOL . $header . $separator;
    }

    public function formatRow(array $row): string
    {
        return '| ' . implode(' | ', array_map(
            fn (mixed $value): string => str_replace('|', '\\|', (string) $value),
            array_values($row)
        )) . ' |';
    }

    public function getFileExtension(): string
    {
        return 'md';
    }

    public function formatFooter(int $count): string
    {
        return PHP_EOL . '**' . parent::formatFooter($count) . '**';
    }
}

function saveReport(Exportable $e, array $rows, string $basename): string
{
    $outputDirectory = __DIR__ . DIRECTORY_SEPARATOR . 'output';
    if (!is_dir($outputDirectory)) {
        mkdir($outputDirectory, 0777, true);
    }
    $path = $outputDirectory . DIRECTORY_SEPARATOR
        . $basename . '.' . $e->getFileExtension();
    file_put_contents($path, $e->export($rows));
    return $path;
}

$rows = [
    ['Student' => 'Ama Mensah', 'DCIT 201' => 82, 'DCIT 203' => 76],
    ['Student' => 'Kwame Owusu', 'DCIT 201' => 67, 'DCIT 203' => 71],
    ['Student' => 'Naa Lartey', 'DCIT 201' => 91, 'DCIT 203' => 88],
];

$csv = new CsvExporter('Student Lab Scores', '2026-12-28');
$markdown = new MarkdownExporter('Student Lab Scores', '2026-12-28');

echo "--- CSV ---" . PHP_EOL . $csv->export($rows) . PHP_EOL;
echo "--- Markdown ---" . PHP_EOL . $markdown->export($rows) . PHP_EOL;
echo 'CSV saved: ' . saveReport($csv, $rows, 'student-scores') . PHP_EOL;
echo 'Markdown saved: ' . saveReport($markdown, $rows, 'student-scores') . PHP_EOL;

try {
    new ReportExporter('Test', '2026-12-28');
} catch (Error $error) {
    echo 'ReportExporter instantiation rejected: ' . $error->getMessage() . PHP_EOL;
}
