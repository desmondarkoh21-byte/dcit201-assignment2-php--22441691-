<?php
interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}


trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on " . $date;
    }
}

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    protected string $title;
    protected string $date;

    public function __construct(string $title, string $date)
    {
        $this->title = $title;
        $this->date = $date;
    }

    // Abstract methods
    abstract protected function formatHeader(array $columns): string;

    abstract protected function formatRow(array $row): string;


    // Final export method
    final public function export(array $rows): string
    {
        $output = $this->title . "\n";

        // Get column names from the first row
        if (empty($rows)) {
            return $output . $this->formatFooter(0);
        }

        $columns = array_keys($rows[0]);

        $output .= $this->formatHeader($columns) . "\n";

        foreach ($rows as $row) {
            $output .= $this->formatRow($row) . "\n";
        }

        $output .= $this->formatFooter(count($rows));

        return $output;
    }


    protected function formatFooter(int $count): string
    {
        return "Number of records: " . $count . "\n" .
            $this->stamp($this->date);
    }
}


class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return implode(",", $columns);
    }

    protected function formatRow(array $row): string
    {
        $values = array_map(function ($value) {
            return '"' . str_replace('"', '""', (string) $value) . '"';
        }, array_values($row));

        return implode(",", $values);
    }

    public function getFileExtension(): string
    {
        return "csv";
    }
}

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $header = "| " . implode(" | ", $columns) . " |";

        $separator = "| " .
            implode(" | ", array_fill(0, count($columns), "---")) .
            " |";

        return $header . "\n" . $separator;
    }

    protected function formatRow(array $row): string
    {
        return "| " . implode(" | ", array_values($row)) . " |";
    }

    public function getFileExtension(): string
    {
        return "md";
    }
}

function saveReport(
    Exportable $e,
    array $rows,
    string $basename
): string {

    $folder = __DIR__ . "/output";

    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }

    $filename = basename($basename) . "." . $e->getFileExtension();

    $filepath = $folder . "/" . $filename;


    $result = file_put_contents($filepath, $e->export($rows));

    if ($result === false) {
        throw new RuntimeException("Unable to save report.");
    }

    return "output/" . $filename;
}