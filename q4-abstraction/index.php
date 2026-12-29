<?php
declare(strict_types=1);

/*
 * Name: Michelle Dzidzor Borlor-Boatrie
 * Student ID: 22494970
 * Question: Question 4 - Abstraction (Test Suite)
 */

require_once 'Exportable.php';
require_once 'Timestampable.php';
require_once 'ReportExporter.php';
require_once 'CsvExporter.php';
require_once 'MarkdownExporter.php';

echo "=== QUESTION 4: REPORT EXPORTERS ABSTRACTION TEST ===\n\n";

$title = "DCIT 201 Student Performance Summary";
$headers = ["Student ID", "Name", "Course", "Score", "Grade"];
$rows = [
    ["22494970", "Michelle Borlor", "DCIT 201", "85.5", "A"],
    ["22494971", "Kofi Mensah", "DCIT 201", "76.0", "B+"],
    ["22494972", "Ama Osei", "DCIT 201", "91.0", "A"]
];

$csvExporter = new CsvExporter($title, $headers, $rows);
$mdExporter = new MarkdownExporter($title, $headers, $rows);

/** @var Exportable[] $exporters */
$exporters = [
    "report.csv" => $csvExporter,
    "report.md" => $mdExporter
];

foreach ($exporters as $filename => $exporter) {
    $success = $exporter->export($filename) ? "SUCCESS" : "FAILED";
    echo "Exporting to {$filename}: {$success}\n";
}

echo "\n--- Generated File Contents ---\n\n";

echo "=== report.csv ===\n";
echo file_get_contents("report.csv") . "\n";

echo "=== report.md ===\n";
echo file_get_contents("report.md") . "\n";

echo "=== END OF QUESTION 4 TEST ===\n";