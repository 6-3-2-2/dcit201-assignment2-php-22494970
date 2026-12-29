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

*To be added upon completing Question 4.*

---

## 5. Theoretical Questions

### Question 1: Encapsulation

**1. Explain the difference between `private` and `readonly`, and why `$studentId` is `public readonly` while `$scores` is `private`.**

- **`private` (Access Control):** Controls where a property can be accessed. A private property can only be accessed directly from within the class in which it is declared. This prevents external code from accessing or modifying the property directly.

- **`readonly` (Immutability Control):** Controls when a property can be modified. A readonly property can be initialized once and cannot be reassigned afterward.

- **Why `$studentId` is `public readonly`:** The student ID needs to be accessible outside the class for identification purposes. Declaring it as `public` allows other parts of the program to read it directly using `$student->studentId`. The `readonly` modifier prevents it from being changed after initialization, protecting the student's identity.

- **Why `$scores` is `private`:** The scores array contains academic records that must be protected from unauthorized direct modification. Keeping it private ensures that scores can only be added through the `addScore()` method, which validates course codes, checks that scores are between 0 and 100, and prevents duplicate course entries. This maintains data integrity and demonstrates encapsulation.

---

### Question 2: Inheritance

**1. Explain why `SmartPhone` can use `$this->name` but not `$this->sku`.**

- **`protected $name`:** Declaring `$name` as `protected` in `Product` makes it directly accessible to all child classes down the inheritance chain (`ElectronicItem` and `SmartPhone`).

- **`private $sku`:** Declaring `$sku` as `private` restricts its direct visibility strictly to the base `Product` class. Subclasses like `SmartPhone` cannot access `$this->sku` directly and must call the public getter `$this->getSku()`.

**2. Demonstrate an attempt to override `getSku()` and explain the resulting error.**

- Attempting to override `getSku()` in `SmartPhone.php` results in the following PHP Fatal Error:

  `Fatal error: Cannot override final method Product::getSku()`

- **Explanation:** The `final` keyword prevents child classes from overriding a method. In e-commerce systems, SKUs serve as unique identifiers; restricting overriding ensures no subclass can alter how product SKUs are retrieved.

---

### Question 3: Polymorphism

**1. How does iterating over payment methods produce distinct behaviour without conditional checks (`if`/`switch`/`instanceof`)?**

- **Dynamic Method Dispatch:** Polymorphism allows child classes to override `calculateFee()` and `processPayment()`. When looping through an array of `PaymentMethod` references, the PHP runtime automatically invokes the specific implementation belonging to the underlying concrete object (e.g., `MobileMoney` or `CardPayment`). This eliminates the need for manual type checks (`if`/`switch`/`instanceof`).

**2. How can the system be extended to support new payment types (e.g., Gift Voucher)?**

- **Open/Closed Principle:** To add a new payment method (like `GiftVoucherPayment`), you simply create a new class that extends `PaymentMethod` and implements its own `calculateFee()` and `processPayment()` methods. Existing checkout logic remains untouched and does not need to be modified.

---

### Question 4: Abstraction

**1. Explain why `export()` is declared as `final`, while `formatHeader()` and `formatRow()` are declared as `abstract`.**

*To be added upon completing Question 4.*

**2. Compare the roles of an Interface, Abstract Class, and Trait in PHP.**

*To be added upon completing Question 4.*

---

## 6. AI Tool Usage Declaration

I used AI tools (ChatGPT and Gemini) to assist with understanding Object-Oriented Programming concepts, debugging, and reviewing my implementation. The code was tested and reviewed to ensure that it meets the assignment requirements.