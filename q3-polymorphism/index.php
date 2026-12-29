<?php
declare(strict_types=1);

/*
 * Name: Michelle Dzidzor Borlor-Boatrie
 * Student ID: 22494970
 * Question: Question 3 - Polymorphism (Test Suite)
 */

require_once 'PaymentMethod.php';
require_once 'MobileMoney.php';
require_once 'CardPayment.php';
require_once 'CashPayment.php';
require_once 'BankTransfer.php';

echo "=== QUESTION 3: CHECKOUT PAYMENT METHODS POLYMORPHISM TEST ===\n\n";

$payments = [
    new MobileMoney("Michelle Borlor", "0241234567", "MTN MoMo"),
    new CardPayment("Kofi Mensah", "4111222233334444", "12/28"),
    new CashPayment("Ama Osei"),
    new BankTransfer("Kwame Appiah", "GCB Bank", "10111222333")
];

$checkoutAmount = 200.00;

echo "Processing checkout for amount: GHS " . number_format($checkoutAmount, 2) . "\n\n";

foreach ($payments as $payment) {
    echo $payment->processPayment($checkoutAmount) . "\n";
}

echo "\n=== END OF QUESTION 3 TEST ===\n";
