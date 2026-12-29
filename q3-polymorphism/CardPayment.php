<?php
declare(strict_types=1);

/*
 * Name: Michelle Dzidzor Borlor-Boatrie
 * Student ID: 22494970
 * Question: Question 3 - Polymorphism (CardPayment Subclass)
 */

require_once 'PaymentMethod.php';

class CardPayment extends PaymentMethod {
    public function __construct(
        string $accountName,
        private string $cardNumber,
        private string $expiryDate
    ) {
        parent::__construct($accountName);
    }

    public function calculateFee(float $amount): float {
        return $amount * 0.025;
    }

    public function processPayment(float $amount): string {
        $fee = $this->calculateFee($amount);
        $total = $amount + $fee;
        $maskedCard = "**** **** **** " . substr($this->cardNumber, -4);
        return sprintf("[Card] Processed GHS %.2f (Fee: GHS %.2f, Total: GHS %.2f) for %s (%s)",
                $amount, $fee, $total, $this->accountName, $maskedCard);
    }
}