<?php
declare(strict_types=1);

/*
 * Name: Michelle Dzidzor Borlor-Boatrie
 * Student ID: 22494970
 * Question: Question 4 - Abstraction (ReportExporter Abstract Class)
 */

require_once 'Exportable.php';

abstract class ReportExporter implements Exportable {
    public function __construct(
        protected string $title,
        protected array $headers,
        protected array $rows
    ) {}

    abstract protected function formatHeader(): string;
    abstract protected function formatRow(array $row): string;

    final public function export(string $filename): bool {
        $content = $this->formatHeader();

        foreach ($this->rows as $row) {
            $content .= $this->formatRow($row);
        }

        return file_put_contents($filename, $content) !== false;
    }
}