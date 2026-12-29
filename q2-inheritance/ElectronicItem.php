<?php
declare(strict_types=1);

/*
 * Name: Michelle Dzidzor Borlor-Boatrie
 * Student ID: 22494970
 * Question: Question 2 - Inheritance (ElectronicItem Subclass)
 */

require_once 'Product.php';

class ElectronicItem extends Product {
    public function __construct(
        string $name,
        float $price,
        string $sku,
        private int $warrantyMonths
    ) {
        parent::__construct($name, $price, $sku);
    }

    public function getWarrantyMonths(): int {
        return $this->warrantyMonths;
    }

    public function getSummary(): string {
        return parent::getSummary() . " [Warranty: " . $this->warrantyMonths . " months]";
    }
}