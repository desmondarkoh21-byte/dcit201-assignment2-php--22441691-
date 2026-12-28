<?php
require_once "ReportExporter.php";

$rows = [

    [
        "Student ID" => "12345678",
        "Name" => "Desmond",
        "DCIT 201" => 85,
        "DCIT 203" => 76
    ],

    [
        "Student ID" => "23456789",
        "Name" => "Michael",
        "DCIT 201" => 72,
        "DCIT 203" => 80
    ],

    [
        "Student ID" => "34567890",
        "Name" => "Daniel",
        "DCIT 201" => 65,
        "DCIT 203" => 90
    ]

];

$csv = new CsvExporter(
    "Student Lab Scores",
    date("Y-m-d")
);

$markdown = new MarkdownExporter(
    "Student Lab Scores",
    date("Y-m-d")
);

echo "<h2>CSV REPORT</h2>";

echo "<pre>";

echo $csv->export($rows);

echo "</pre>";

echo "<h2>MARKDOWN REPORT</h2>";

echo "<pre>";

echo $markdown->export($rows);

echo "</pre>";

echo "<h2>SAVING REPORTS</h2>";

try {

    $csvFile = saveReport(
        $csv,
        $rows,
        "student_scores"
    );

    echo "CSV File Saved: " . $csvFile . "<br>";

    $markdownFile = saveReport(
        $markdown,
        $rows,
        "student_scores"
    );

    echo "Markdown File Saved: " . $markdownFile . "<br>";

} catch (RuntimeException $e) {

    echo "Error: " . $e->getMessage();

}

echo "<h2>TESTING ABSTRACT CLASS</h2>";

try {

    $report = new ReportExporter(
        "Student Report",
        date("Y-m-d")
    );

} catch (Error $e) {

    echo "ReportExporter cannot be instantiated because it is an abstract class.";

}