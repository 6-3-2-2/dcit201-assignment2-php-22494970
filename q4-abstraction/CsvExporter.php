<?php
declare(strict_types=1);

/*
 * Name: Michelle Dzidzor Borlor-Boatrie
 * Student ID: 22494970
 * Question: Question 4 - Abstraction (CsvExporter Subclass)
 */

require_once 'ReportExporter.php';
require_once 'Timestampable.php';

class CsvExporter extends ReportExporter {
    use Timestampable;

    protected function formatHeader(): string {
        $out = "# Report: " . $this->title . " (Generated: " . $this->getFormattedTimestamp() . ")\n";
        $out .= implode(",", $this->headers) . "\n";
        return $out;
    }

    protected function formatRow(array $row): string {
        return implode(",", $row) . "\n";
    }
}