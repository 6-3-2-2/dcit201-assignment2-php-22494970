<?php
declare(strict_types=1);

/*
 * Name: Michelle Dzidzor Borlor-Boatrie
 * Student ID: 22494970
 * Question: Question 4 - Abstraction (MarkdownExporter Subclass)
 */

require_once 'ReportExporter.php';
require_once 'Timestampable.php';

class MarkdownExporter extends ReportExporter {
    use Timestampable;

    protected function formatHeader(): string {
        $out = "# " . $this->title . "\n";
        $out .= "_Generated on: " . $this->getFormattedTimestamp() . "_\n\n";
        $out .= "| " . implode(" | ", $this->headers) . " |\n";
        
        $separators = array_fill(0, count($this->headers), "---");
        $out .= "| " . implode(" | ", $separators) . " |\n";
        return $out;
    }

    protected function formatRow(array $row): string {
        return "| " . implode(" | ", $row) . " |\n";
    }
}