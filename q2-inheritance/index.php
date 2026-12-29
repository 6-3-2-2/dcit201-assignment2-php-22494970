<?php
declare(strict_types=1);

/*
 * Name: Michelle Dzidzor Borlor-Boatrie
 * Student ID: 22494970
 * Question: Question 2 - Inheritance (Test Suite)
 */

require_once 'Product.php';
require_once 'FoodItem.php';
require_once 'ElectronicItem.php';
require_once 'SmartPhone.php';

echo "=== QUESTION 2: CAMPUS SHOP PRODUCTS INHERITANCE TEST ===\n\n";

$apple = new FoodItem("Fresh Apple", 5.00, "FOOD-001", "2027-01-15");
$laptop = new ElectronicItem("Dell Laptop", 4500.00, "ELEC-101", 24);
$phone = new SmartPhone("iPhone 15", 8000.00, "PHON-505", 12, 256);

echo "1. Initial Product Summaries:\n";
echo "   " . $apple->getSummary() . "\n";
echo "   " . $laptop->getSummary() . "\n";
echo "   " . $phone->getSummary() . "\n\n";

echo "2. Applying Discounts:\n";
$apple->applyDiscount(10); // 10% off GHS 5.00 -> GHS 4.50
echo "   Apple after 10% discount: GHS " . number_format($apple->getPrice(), 2) . "\n";

$phone->applyDiscount(15); // 15% off GHS 8000.00 -> GHS 6800.00
echo "   SmartPhone after 15% discount: GHS " . number_format($phone->getPrice(), 2) . "\n\n";

echo "3. SmartPhone Specific Methods:\n";
echo "   Formatted Name: " . $phone->getFormattedName() . "\n";
echo "   Storage: " . $phone->getStorageGb() . " GB\n\n";

echo "=== END OF QUESTION 2 TEST ===\n";