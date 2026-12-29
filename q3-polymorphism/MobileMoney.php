<?php
declare(strict_types=1);

/*
 * Name: Michelle Dzidzor Borlor-Boatrie
 * Student ID: 22494970
 * Question: Question 3 - Polymorphism (MobileMoney Subclass)
 */

require_once 'PaymentMethod.php';

class MobileMoney extends PaymentMethod {
    public function __construct(
        string $accountName,
        private string $phoneNumber,
        private string $network
    ) {
        parent::__construct($accountName);
    }

    public function calculateFee(float $amount): float {
        return $amount * 0.01;
    }

    public function processPayment(float $amount): string {
        $fee = $this->calculateFee($amount);
        $total = $amount + $fee;
        return sprintf("[MoMo - %s] Processed GHS %.2f (Fee: GHS %.2f, Total: GHS %.2f) for %s (%s)",
                $this->network, $amount, $fee, $total, $this->accountName, $this->phoneNumber);
    }
}