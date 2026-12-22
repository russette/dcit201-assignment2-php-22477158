# DCIT 201 Programming I – Assignment 2 (PHP)

**University of Ghana – Department of Computer Science**  
**Student:** Patrick Kwakye  
**Student ID:** 22477158  
**Course:** DCIT 201: Programming I  
**Assignment:** Object-Oriented Programming Principles in PHP  
**GitHub repository:** https://github.com/russette/dcit201-assignment2-php-22477158

## Requirements

- PHP 8.1 or later (uses enums, readonly properties, constructor property promotion and match expressions).
- Run commands from the relevant question folder using `php index.php`.
- Every PHP source file starts with `declare(strict_types=1);` and includes the student name, ID and question number.

## Project Structure

- `README.md`
- `.gitignore`
- `q1-encapsulation/`
  - `StudentRecord.php`
  - `index.php`
- `q2-inheritance/`
  - `Product.php`
  - `FoodItem.php`
  - `ElectronicItem.php`
  - `SmartPhone.php`
  - `index.php`
- `q3-polymorphism/`
  - `Network.php`
  - `PaymentMethod.php`
  - `MobileMoney.php`
  - `CardPayment.php`
  - `CashPayment.php`
  - `BankTransfer.php`
  - `Checkout.php`
  - `index.php`
- `q4-abstraction/`
  - `Exportable.php`
  - `Timestampable.php`
  - `ReportExporter.php`
  - `CsvExporter.php`
  - `MarkdownExporter.php`
  - `saveReport.php`
  - `index.php`
  - `output/`
    - `lab-scores.csv`
    - `lab-scores.md`

## Question 1 – Encapsulation: Student Academic Record

### How to Run

Navigate to the `q1-encapsulation` folder and run:

`php index.php`

### Program Output

    STUDENT ACADEMIC RECORD
    ========================
    Student: Patrick Kwakye
    Valid DCIT 201 score: accepted
    Valid MATH 123 score: accepted
    Score above 100: rejected
    Duplicate DCIT 201: rejected
    Bad course code: rejected
    Average: 79.75
    DCIT 201 grade: A
    MATH 123 grade: B
    Missing course grade: N/A
    Course count: 2
    Empty name rejected: Name cannot be empty.
    Private scores access rejected: Cannot access private property StudentRecord::$scores
    Readonly student ID change rejected: Cannot modify readonly property StudentRecord::$studentId

### Explanation

A `private` property can only be accessed from inside the class that declares it and its permitted internal scope. A `readonly` property can be read publicly, but after it is initialized it cannot be reassigned.

The student ID is public and readonly because other parts of the application need to identify the student, but the ID must never change after record creation.

The scores array is private because every score must pass the validation in `addScore()`. Direct outside changes could bypass course-code, score-range and duplicate checks.

The name is private and changed through `setName()` so trimming and empty-name validation are always applied.

## Question 2 – Inheritance: Campus Shop Products

### How to Run

Navigate to the `q2-inheritance` folder and run:

`php index.php`

### Program Output

    CAMPUS SHOP PRODUCTS
    ====================
    Yoghurt 500ml (FD-001) - GHS 18.50 | Expires: 2025-11-30
    Jasmine Rice 5kg (FD-002) - GHS 120.00 | Expires: 2027-06-30
    Wireless Headphones (EL-001) - GHS 350.00 | Warranty: 12 months
    Android Smartphone (PH-001) - GHS 2400.00 | Warranty: 24 months | Storage: 256 GB
    Yoghurt expired on 2026-12-21: Yes
    Rice expired on 2026-12-21: No
    Smartphone after 10% discount: Android Smartphone (PH-001) - GHS 2160.00 | Warranty: 24 months | Storage: 256 GB
    SmartPhone is a Product: Yes
    SmartPhone direct parent: ElectronicItem

### Explanation

`SmartPhone` can access `$this->name` because `name` is `protected` in `Product`; protected members are available inside the class and its subclasses.

It cannot access `$this->sku` because `sku` is `private` in `Product`, so only `Product` itself can access it. A subclass can still obtain the SKU through the public `getSku()` method.

`getSku()` is declared `final`, so PHP rejects an attempt by `FoodItem` to override it. The expected error is:

    Fatal error: Cannot override final method Product::getSku()

To demonstrate, temporarily add this method inside `FoodItem` and run `php -l FoodItem.php`, then remove it:

    public function getSku(): string
    {
        return 'CHANGED';
    }

**Specification clarification:** The question describes `getSummary()` as final in `Product`, but also explicitly requires `FoodItem`, `ElectronicItem` and `SmartPhone` to extend or override `getSummary()`. Those two requirements conflict in PHP.

This implementation keeps `getSku()` and `getPrice()` final, while allowing `getSummary()` to be overridden so each subclass can add its required details.

## Question 3 – Polymorphism: Checkout Payment Methods

### How to Run

Navigate to the `q3-polymorphism` folder and run:

`php index.php`

### Program Output

    CHECKOUT PAYMENT METHODS
    ========================
    Amount: GHS 200.00 | Method: Mobile Money (MTN, 0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
    Amount: GHS 200.00 | Method: Card ending 1234 | Fee: GHS 5.00 | Total: GHS 205.00
    Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
    Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50
    Total fees: GHS 10.50
    Invalid mobile money rejected: Mobile money phone must be 10 digits and start with 0.

### Explanation

`checkout()` accepts the `PaymentMethod` interface, so it calls `getName()` and `getFee()` without needing to know the concrete class.

Each object supplies its own implementation: mobile money calculates 1%, card calculates 2.5%, cash returns zero, and bank transfer returns GHS 3.50.

This is runtime polymorphism: the same unchanged function produces different results based on the object passed to it.

To add a gift voucher, I would create a `GiftVoucher` class that implements `PaymentMethod` and defines `getName()` and `getFee()`, then add an instance to the payment-method array. I would not need to change the `checkout()` function because it already works with the interface.

## Question 4 – Abstraction: Report Exporters

### How to Run

Navigate to the `q4-abstraction` folder and run:

`php index.php`

The command prints both exports and creates `output/lab-scores.csv` and `output/lab-scores.md`. These generated files are included in this repository.

### Program Output

The generated date depends on the computer's current date. The following is the output from the test run on 2026-12-22:

**CSV Export**

    REPORT EXPORTERS
    ========================
    CSV EXPORT
    "Student ID","Name","Score"
    "22477158","Patrick Kwakye","86.5"
    "22477159","Ama Mensah","78"
    "22477160","Kwame Boateng","69.5"
    Records: 3
    Generated on 2026-12-22

**Markdown Export**

    MARKDOWN EXPORT
    # DCIT 201 Lab Scores

    | Student ID | Name | Score |
    | --- | --- | --- |
    | 22477158 | Patrick Kwakye | 86.5 |
    | 22477159 | Ama Mensah | 78 |
    | 22477160 | Kwame Boateng | 69.5 |

    Records: 3
    Generated on 2026-12-22

**Saved Files and Validation**

    Saved CSV: output/lab-scores.csv
    Saved Markdown: output/lab-scores.md
    Abstract class instantiation rejected: Cannot instantiate abstract class ReportExporter

### Explanation

`export()` is final because the overall algorithm must always follow the same sequence: determine the columns, format the header, format every row, and append the footer.

The subclasses should customize only the formatting details, not replace that process. `formatHeader()` and `formatRow()` are abstract because CSV and Markdown represent headers and rows differently, so each concrete exporter must provide those details.

The `Exportable` interface defines the public contract that any exporter must provide (`export()` and `getFileExtension()`).

The abstract `ReportExporter` provides shared state and the common export algorithm while leaving formatting methods for subclasses. The `Timestampable` trait provides reusable timestamp functionality that can be composed into a class without creating another inheritance relationship.

The test attempts to instantiate `ReportExporter` directly and catches PHP's error:

    Cannot instantiate abstract class ReportExporter

## AI-Use Statement

I used ChatGPT as an AI support tool to help interpret the assignment requirements and explain PHP object-oriented programming concepts. However, I wrote the code myself after receiving further explanations and conducting additional research.
