# DCIT 201: Programming I - Assignment 2

**Name:** Asantewaa Benedicta Addae  
**Student ID:** 22457122  
**Repository:** https://github.com/asantewaabenny/dcit201-assignment2-php-22457122.git

PHP 8.1 or newer is needed.

## Question 1: Encapsulation

### How to run
```
cd q1-encapsulation
php index.php
```

### Output
```
Record: 22457122 Ama Mensah
Add DCIT 201 = 82: true
Add DCIT 203 = 76.5: true
Add MATH 223 = 64: true
Add DCIT 205 = 105: false
Add DCIT 201 again: false
Add dcit201 (bad format): false
Courses: 3
DCIT 201 score: 82
Average: 74.17
Grade for DCIT 201: A
Grade for DCIT 203: B+
Grade for MATH 223: C
Grade for STAT 111: N/A
Caught: Name cannot be empty
Caught: Cannot access private property StudentRecord::$scores
Caught: Cannot modify readonly property StudentRecord::$studentId
Caught: Student ID must be exactly 8 digits
```

### Answers
`private` controls **who** can access a property: only code inside the class. `readonly` controls **how often** it can be written: once, after which it can be read but never changed.

`$studentId` is `public readonly` because other code may safely read it, and it must never change after the record is created. `$scores` is `private` because it must change over time, but only through `addScore()`, which checks the course code, the score range and duplicates.

## Question 2: Inheritance

### How to run
```
cd q2-inheritance
php index.php
```

### Output
```
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2027-06-30
Fresh Milk 1L (FD-002) - GHS 25.00 | Expires: 2026-11-15
Electric Kettle (EL-001) - GHS 180.00 | Warranty: 12 months
Galaxy A15 (PH-001) - GHS 2000.00 | Warranty: 24 months | Storage: 128 GB
FD-001 expired on 2026-12-26? No
FD-002 expired on 2026-12-26? Yes
After 10% discount: Galaxy A15 (PH-001) - GHS 1800.00 | Warranty: 24 months | Storage: 128 GB
SmartPhone instanceof Product? Yes
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product
```

### Answers
`SmartPhone` can use `$this->name` because it is `protected`, so subclasses can access it. `$sku` is `private` to `Product`, so only code written in `Product` can access it. A subclass reads it through `getSku()`.

Error after trying to override `getSku()` in `FoodItem`:
```
Fatal error: Cannot override final method Product::getSku() in FoodItem.php on line 25
```
`getSku()` is declared `final` in `Product`, so no subclass may override it.

## Question 3: Polymorphism

### How to run
```
cd q3-polymorphism
php index.php
```

### Output
```
Amount: GHS 200.00 | Method: Mobile Money (MTN) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 1234 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50
Caught: Phone number must be 10 digits starting with 0
```

### Answers
`checkout()` only knows that it receives a `PaymentMethod`. When it calls `getName()` and `getFee()`, PHP runs the version belonging to the actual object's class at run time.

To support a gift voucher, add a class such as `GiftVoucher implements PaymentMethod` with its own `getName()` and `getFee()`, then create an object of it where it is needed. `checkout()`, the interface and the existing payment classes do not change.

## Question 4: Abstraction

### How to run
```
cd q4-abstraction
php index.php
```

### Output
```
Student ID,Name,Score
10000001,Ama Mensah,82
10000002,Kofi Boateng,74
10000003,Efua Ansah,68
3 records. Generated on 2026-12-26

Saved: output/lab-scores.csv

# DCIT 201 Lab Scores

| Student ID | Name | Score |
| --- | --- | --- |
| 10000001 | Ama Mensah | 82 |
| 10000002 | Kofi Boateng | 74 |
| 10000003 | Efua Ansah | 68 |

3 records. Generated on 2026-12-26

Saved: output/lab-scores.md

Caught: Cannot instantiate abstract class ReportExporter
```

### Answers
`export()` is `final` because every report must follow the same steps: header, rows, footer. Subclasses cannot change that order. `formatHeader()` and `formatRow()` are `abstract` because each format writes them differently, so each subclass must provide them.

- The **interface** `Exportable` states what an exporter can do. `saveReport()` depends only on it.
- The **abstract class** `ReportExporter` holds the shared data and steps, and leaves the formatting to subclasses. It cannot be instantiated.
- The **trait** `Timestampable` is reusable code that can be added to any class without inheritance.

## AI use statement

I used an AI tool (Claude, by Anthropic).It helped me to understand the assignment and gave me a step by step guidance on hoe to complete and submit it. It also helped me correct errors and problems in my code.