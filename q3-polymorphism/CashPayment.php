<?php
declare(strict_types=1);

/*
 * Name: Michelle Dzidzor Borlor-Boatrie
 * Student ID: 22494970
 * Question: Question 3 - Polymorphism (CashPayment Subclass)
 */

require_once 'PaymentMethod.php';

class CashPayment extends PaymentMethod {
    public function calculateFee(float $amount): float {
        return 0.0;
    }

    public function processPayment(float $amount): string {
        return sprintf("[Cash] Processed GHS %.2f (Fee: GHS 0.00, Total: GHS %.2f) for %s",
                $amount, $amount, $this->accountName);
    }
}