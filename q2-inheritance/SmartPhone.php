<?php
declare(strict_types=1);

/*
 * Name: Michelle Dzidzor Borlor-Boatrie
 * Student ID: 22494970
 * Question: Question 2 - Inheritance (SmartPhone Subclass)
 */

require_once 'ElectronicItem.php';

class SmartPhone extends ElectronicItem {
    public function __construct(
        string $name,
        float $price,
        string $sku,
        int $warrantyMonths,
        private int $storageGb
    ) {
        parent::__construct($name, $price, $sku, $warrantyMonths);
    }

    public function getStorageGb(): int {
        return $this->storageGb;
    }

    public function getFormattedName(): string {
        return strtoupper($this->name) . " (" . $this->storageGb . "GB)";
    }

    public function getSummary(): string {
        return parent::getSummary() . " {" . $this->storageGb . "GB Storage}";
    }
}
