<?php
declare(strict_types=1);

/*
 * Name: Michelle Dzidzor Borlor-Boatrie
 * Student ID: 22494970
 * Question: Question 3 - Polymorphism (BankTransfer Subclass)
 */

require_once 'PaymentMethod.php';

class BankTransfer extends PaymentMethod {
    public function __construct(
        string $accountName,
        private string $bankName,
        private string $accountNumber
    ) {
        parent::__construct($accountName);
    }

    public function calculateFee(float $amount): float {
        return 5.00;
    }

    public function processPayment(float $amount): string {
        $fee = $this->calculateFee($amount);
        $total = $amount + $fee;
        return sprintf("[Bank Transfer - %s] Processed GHS %.2f (Fee: GHS %.2f, Total: GHS %.2f) for %s (%s)",
                $this->bankName, $amount, $fee, $total, $this->accountName, $this->accountNumber);
    }
}
