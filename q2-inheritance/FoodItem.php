<?php
declare(strict_types=1);

/*
 * Name: Michelle Dzidzor Borlor-Boatrie
 * Student ID: 22494970
 * Question: Question 2 - Inheritance (FoodItem Subclass)
 */

require_once 'Product.php';

class FoodItem extends Product {
    public function __construct(
        string $name,
        float $price,
        string $sku,
        private string $expiresAt
    ) {
        parent::__construct($name, $price, $sku);
    }

    public function getExpiresAt(): string {
        return $this->expiresAt;
    }

    public function getSummary(): string {
        return parent::getSummary() . " (Expires: " . $this->expiresAt . ")";
    }
}