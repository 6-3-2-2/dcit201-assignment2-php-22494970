<?php
declare(strict_types=1);

/*
 * Name: Michelle Dzidzor Borlor-Boatrie
 * Student ID: 22494970
 * Question: Question 3 - Polymorphism (PaymentMethod Base Class)
 */

class PaymentMethod {
    public function __construct(
        protected string $accountName
    ) {}

    public function calculateFee(float $amount): float {
        return 0.0;
    }

    public function processPayment(float $amount): string {
        $fee = $this->calculateFee($amount);
        $total = $amount + $fee;
        return sprintf("Processed GHS %.2f (Fee: GHS %.2f, Total: GHS %.2f) for %s", 
                $amount, $fee, $total, $this->accountName);
    }
}