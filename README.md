# DCIT 201 Assignment 2 – Object-Oriented Programming Principles in PHP

## 1. Student Details

- **Full Name:** Michelle Dzidzor Borlor-Boatrie
- **Student ID:** 22494970

## 2. Repository Information

- **GitHub Repository:** https://github.com/6-3-2-2/dcit201-assignment2-php-22494970

## 3. Execution Instructions

Each question is located in its own directory and can be executed independently using the PHP CLI (Command Line Interface).

### Question 1: Encapsulation

```bash
cd q1-encapsulation
php index.php
```

### Question 2: Inheritance

```bash
cd q2-inheritance
php index.php
```

### Question 3: Polymorphism

```bash
cd q3-polymorphism
php index.php
```

### Question 4: Abstraction

```bash
cd q4-abstraction
php index.php
```

---

## 4. Terminal Output Logs

### Question 1: Student Academic Record – Encapsulation

```text
=== QUESTION 1: STUDENT RECORD ENCAPSULATION TEST ===

1. Student Record Initialized:
   ID: 22494970
   Name: Michelle Dzidzor Borlor-Boatrie

2. Adding Valid Scores:
   Add DCIT 201 (85.5): true
   Add DCIT 203 (76): true
   Add DCIT 205 (64): true
   Add MATH 223 (91): true

3. Testing Rejection Rules:
   Add score > 100 (DCIT 207, 105.0): false (Expected: false)
   Add negative score (DCIT 207, -10.0): false (Expected: false)
   Add duplicate course (DCIT 201): false (Expected: false)
   Add bad code format ('dcit201'): false (Expected: false)

4. Record Summary & Grades:
   Total Courses Added: 4
   Average Score: 79.13
   Grade for DCIT 201: A
   Grade for DCIT 203: B+
   Grade for DCIT 205: C
   Grade for Unadded Course (DCIT 209): N/A

   Testing Valid Name Update:
   Updated Name: Michelle Dzidzor

5. Testing Exception & Error Boundary Violations:
   Caught expected exception (Empty Name): Student name cannot be empty.
   Caught expected exception (Invalid ID): Student ID must be exactly 8 digits.
   Caught expected error (Private $scores access): Cannot access private property StudentRecord::$scores
   Caught expected error (Readonly $studentId modification): Cannot modify readonly property StudentRecord::$studentId

=== END OF QUESTION 1 TEST ===
```

### Question 2: Campus Shop Products – Inheritance

```text
=== QUESTION 2: CAMPUS SHOP PRODUCTS INHERITANCE TEST ===

1. Initial Product Summaries:
   Fresh Apple (FOOD-001) - GHS 5.00 (Expires: 2027-01-15)
   Dell Laptop (ELEC-101) - GHS 4500.00 [Warranty: 24 months]
   iPhone 15 (PHON-505) - GHS 8000.00 [Warranty: 12 months] {256GB Storage}

2. Applying Discounts:
   Apple after 10% discount: GHS 4.50
   SmartPhone after 15% discount: GHS 6,800.00

3. SmartPhone Specific Methods:
   Formatted Name: IPHONE 15 (256GB)
   Storage: 256 GB

=== END OF QUESTION 2 TEST ===
```

### Question 3: Checkout Payment Methods – Polymorphism

```text
=== QUESTION 3: CHECKOUT PAYMENT METHODS POLYMORPHISM TEST ===

Processing checkout for amount: GHS 200.00

[MoMo - MTN MoMo] Processed GHS 200.00 (Fee: GHS 2.00, Total: GHS 202.00) for Michelle Borlor (0241234567)
[Card] Processed GHS 200.00 (Fee: GHS 5.00, Total: GHS 205.00) for Kofi Mensah (**** **** **** 4444)
[Cash] Processed GHS 200.00 (Fee: GHS 0.00, Total: GHS 200.00) for Ama Osei
[Bank Transfer - GCB Bank] Processed GHS 200.00 (Fee: GHS 5.00, Total: GHS 205.00) for Kwame Appiah (10111222333)

=== END OF QUESTION 3 TEST ===
```

### Question 4: Report Exporters – Abstraction

```text
=== QUESTION 4: REPORT EXPORTERS ABSTRACTION TEST ===

Exporting to report.csv: SUCCESS
Exporting to report.md: SUCCESS

--- Generated File Contents ---

=== report.csv ===
# Report: DCIT 201 Student Performance Summary (Generated: 2026-12-29 00:47:33)
Student ID,Name,Course,Score,Grade
22494970,Michelle Borlor,DCIT 201,85.5,A
22494971,Kofi Mensah,DCIT 201,76.0,B+
22494972,Ama Osei,DCIT 201,91.0,A

=== report.md ===
# DCIT 201 Student Performance Summary
_Generated on: 2026-12-29 00:47:33_

| Student ID | Name | Course | Score | Grade |
| --- | --- | --- | --- | --- |
| 22494970 | Michelle Borlor | DCIT 201 | 85.5 | A |
| 22494971 | Kofi Mensah | DCIT 201 | 76.0 | B+ |
| 22494972 | Ama Osei | DCIT 201 | 91.0 | A |

=== END OF QUESTION 4 TEST ===
```

---

## 5. Theoretical Questions

### Question 1: Encapsulation

**1. Explain the difference between `private` and `readonly`, and why `$studentId` is `public readonly` while `$scores` is `private`.**

- **`private`:** A private property can only be accessed directly within the class where it is declared. This prevents other parts of the program from changing it directly.
- **`readonly`:** A readonly property can only be assigned a value once. After it has been initialized, its value cannot be changed.
- **Why `$studentId` is `public readonly`:** The student ID needs to be accessible outside the class, so it is public. However, it should not be changed after it has been assigned, so it is also readonly.
- **Why `$scores` is `private`:** The scores should not be changed directly from outside the class. Making the property private ensures that scores are added through the `addScore()` method, which checks that the scores are valid and that courses are not entered twice.

---

### Question 2: Inheritance

**1. Explain why `SmartPhone` can use `$this->name` but not `$this->sku`.**

- **`protected $name`:** The `$name` property is protected in the `Product` class. This means that it can be accessed by the class itself and its child classes, including `ElectronicItem` and `SmartPhone`.
- **`private $sku`:** The `$sku` property is private, so it can only be accessed directly within the `Product` class. The `SmartPhone` class cannot access it directly but can use the public `getSku()` method to retrieve its value.

**2. Demonstrate an attempt to override `getSku()` and explain the resulting error.**

Attempting to override `getSku()` in `SmartPhone.php` produces the following PHP Fatal Error:

```text
Fatal error: Cannot override final method Product::getSku()
```

**Explanation:** The `final` keyword prevents a method from being overridden by child classes. Since the SKU is used to identify a product, making `getSku()` final ensures that child classes cannot change how the SKU is retrieved.

---

### Question 3: Polymorphism

**1. How does iterating over payment methods produce different behaviours without using conditional statements such as `if`, `switch`, or `instanceof`?**

- **Dynamic Method Dispatch:** Each payment class has its own implementation of methods such as `calculateFee()` and `processPayment()`. When the program loops through the payment methods, PHP automatically calls the correct methods for each object. This allows each payment method to behave differently without using `if`, `switch`, or `instanceof` to check its type.

**2. How can the system be extended to support new payment types, such as Gift Voucher?**

To add a new payment method, such as `GiftVoucherPayment`, I can create a new class that extends the `PaymentMethod` class. The new class will implement its own `calculateFee()` and `processPayment()` methods. The existing checkout code does not need to be changed because it can already work with different payment methods through polymorphism.

---

### Question 4: Abstraction

**1. Why is `export()` declared as `final`, while `formatHeader()` and `formatRow()` are declared as `abstract`?**

- **`final export()`:** The `export()` method contains the main steps for exporting a report. Making it final prevents child classes from changing these steps.
- **`abstract formatHeader()` and `formatRow()`:** These methods are declared abstract because different file formats need different ways of displaying headers and rows. Each child class, such as `CsvExporter` and `MarkdownExporter`, must provide its own implementation.

**2. Compare the roles of an Interface, Abstract Class, and Trait in PHP.**

- **Interface (`Exportable`):** An interface defines methods that a class must implement. In this case, it ensures that different report exporters have an `export()` method.
- **Abstract Class (`ReportExporter`):** An abstract class provides shared properties and methods for its child classes. It also contains methods that child classes must implement.
- **Trait (`Timestampable`):** A trait allows methods to be reused in different classes without having to write the same code again. In this assignment, it provides the `getFormattedTimestamp()` method.

---

## 6. AI Tool Usage Declaration

I used AI tools (ChatGPT and Gemini) to assist with understanding Object-Oriented Programming concepts, debugging, and reviewing my implementation. The code was tested and reviewed to ensure that it meets the assignment requirements.