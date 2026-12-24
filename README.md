# DCIT 201 Assignment 2: Object-Oriented Programming in PHP

**Name:** Kofi Acheampong
**Student ID:** 22475964
**Repository:** https://github.com/c4rtafx/dcit201-assignment2-php-22475964

This assignment has four programs, one for each principle of object-oriented programming: encapsulation (a student record), inheritance (campus shop products), polymorphism (checkout payment methods) and abstraction (report exporters). Each question has its own folder with its own `index.php` test program.

## How to run

You need PHP 8.2 or newer, because the code uses enums, `readonly` properties and constructor property promotion. No Composer packages are needed. Every PHP file starts with `declare(strict_types=1);`.

```sh
cd q1-encapsulation && php index.php
cd ../q2-inheritance && php index.php
cd ../q3-polymorphism && php index.php
cd ../q4-abstraction && php index.php
```

---

## Question 1: Encapsulation (Student Academic Record)

`StudentRecord` keeps the scores in a private array. The only way to add a score is `addScore()`, which returns `false` if the course code is not in the form `DCIT 201`, if the score is outside 0 to 100, or if the course was already added. `getGrade()` uses a `match` expression and returns `N/A` for a course that has not been added. The average is rounded to 2 decimal places, and it is `0` when there are no scores.

### Private and readonly

`private` and `readonly` solve two different problems.

- `private` is about **who can see or touch** a property. Code outside the class cannot read it or write to it at all, so the only way in is through the class's own methods.
- `readonly` is about **changing it after it is set**. A readonly property can be given a value once, when the object is created, and after that nobody can change it, not even other methods inside the same class. Anyone is still allowed to read it, as long as it is public.

`$studentId` is `public readonly` because it is safe to show: reading the ID cannot damage anything, so there is no need for a getter. What must not happen is changing it, because the ID identifies the student, and the record would stop belonging to the right person. `readonly` gives that protection in one word.

`$scores` is `private` because it is the opposite case. If code outside the class could touch the array, it could add a score of 250, replace a score that was already recorded, or add a badly written course code. The rules in `addScore()` would mean nothing. Keeping it private forces every change through the method that checks it. Making it `readonly` would not help, because the class itself needs to add to the array after the object has been created.

### Output of `php index.php`

```text
Student: Kofi Acheampong (22475964)
Added DCIT 201: yes
Added MATH 121: yes
Added STAT 111: yes
Above 100 rejected: yes
Duplicate rejected: yes
Bad code rejected: yes
Course count: 3
Average: 72.67
DCIT 201 grade: A
MATH 121 grade: B+
STAT 111 grade: D
DCIT 999 grade: N/A
Empty name rejected: Name cannot be empty.
Empty constructor name rejected: Name cannot be empty.
Private scores blocked: Cannot access private property StudentRecord::$scores
Readonly ID blocked: Cannot modify readonly property StudentRecord::$studentId
Invalid ID rejected: Student ID must be exactly eight digits.
PASS: score range and all grade boundaries
PASS: empty record, retrieval and average recalculation
```

---

## Question 2: Inheritance (Campus Shop Products)

### Class hierarchy

```text
Product
 |-- FoodItem
 `-- ElectronicItem
      `-- SmartPhone
```

`Product` holds what every item has: the name, price and SKU, plus `getSummary()` and `applyDiscount()`. `applyDiscount()` is written only in `Product`, and `FoodItem`, `ElectronicItem` and `SmartPhone` all inherit it. Each subclass constructor calls `parent::__construct()`, and each `getSummary()` builds on the parent's summary with `parent::getSummary()`, so `SmartPhone` ends up with the name, SKU, price, warranty and storage.

### Why `SmartPhone` can use `$this->name` but not `$this->sku`

`$name` is `protected`, which means the class and its subclasses can use it, so `SmartPhone` can read `$this->name` directly. `$sku` is `private`, which means only code written inside `Product` itself can use it. `SmartPhone` inherits the object, but not the right to touch that property. If `SmartPhone` tries, PHP does not find a `$sku` that belongs to `SmartPhone`, so it treats it as an undefined property. I tried it by temporarily adding a method with `echo $this->sku;` to `SmartPhone`:

```text
Warning: Undefined property: SmartPhone::$sku in .../q2-inheritance/SmartPhone.php on line 19
```

A subclass that needs the SKU calls the public `getSku()` method instead, which is how `getSummary()` gets it.

### Trying to override `getSku()` in `FoodItem`

I temporarily added this method to `FoodItem.php`:

```php
public function getSku(): string
{
    return 'OVERRIDE';
}
```

PHP stopped when it loaded the class:

```text
Fatal error: Cannot override final method Product::getSku() in .../q2-inheritance/FoodItem.php on line 26
```

`getSku()` is declared `final` in `Product`. A `final` method cannot be replaced by a subclass, and PHP checks this when the class is loaded, so the program does not even start. This is useful for the SKU, because it is the stock code that identifies the product, and no subclass should be able to make `getSku()` return something different. I removed the method afterwards, so the submitted `FoodItem.php` is valid.

### Output of `php index.php`

```text
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2027-03-01
Fresh Milk (FD-002) - GHS 25.00 | Expires: 2026-12-01
Headphones (EL-001) - GHS 180.00 | Warranty: 12 months
Smartphone (PH-001) - GHS 2500.00 | Warranty: 24 months | Storage: 128 GB
Rice expired? no
Milk expired? yes
Phone after 10% discount: Smartphone (PH-001) - GHS 2250.00 | Warranty: 24 months | Storage: 128 GB
Phone instanceof Product: yes
Parent chain of SmartPhone: ElectronicItem -> Product
Product is in the chain: yes
PASS: invalid discount rejected
PASS: product, warranty, storage and date validation
PASS: expiry boundary dates
```

`get_parent_class()` only returns the direct parent, which for `SmartPhone` is `ElectronicItem`. That is why the test walks up the chain, and `Product` shows up at the end.

---

## Question 3: Polymorphism (Checkout Payment Methods)

`PaymentMethod` is an interface with `getName()` and `getFee()`. `MobileMoney` (1%), `CardPayment` (2.5%, name shows only the last 4 digits), `CashPayment` (no fee) and `BankTransfer` (flat GHS 3.50) all implement it. `checkout()` has no `if`, `switch` or `instanceof` that looks at the payment type. It checks that the amount is valid, in a separate helper, and then it calls `getFee()` and `getName()`.

### How `checkout()` gives a different result for each object

The parameter is typed as `PaymentMethod`, so `checkout()` does not know or care which class it received. When it calls `$method->getFee($amount)`, PHP looks at the real object at that moment and runs that class's own version of the method. A `MobileMoney` object takes 1%, a `CardPayment` object takes 2.5%, `CashPayment` returns 0 and `BankTransfer` returns 3.50. The code of `checkout()` never changes. Only the object passed in changes, so the result changes. This is run-time polymorphism.

### Adding a gift voucher

To support a gift voucher I would only need to **add one new class** that implements `PaymentMethod`, with its own `getName()` and `getFee()`. I would **not need to change** `checkout()`, the interface, or any of the four existing classes. The end of `index.php` shows this with a small gift voucher class, and `checkout()` handles it without any change.

### Output of `php index.php`

```text
Amount: GHS 200.00 | Method: Mobile Money (MTN) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 5678 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50
Invalid phone rejected: Mobile money number must be 10 digits starting with 0.
PASS: all payment fee calculations
PASS: invalid amounts and payment details rejected
Amount: GHS 200.00 | Method: Gift Voucher | Fee: GHS 0.00 | Total: GHS 200.00
PASS: a new payment type works without changing checkout()
```

---

## Question 4: Abstraction (Report Exporters)

### Why `export()` is final but `formatHeader()` and `formatRow()` are abstract

Every export follows the same steps: work out the columns from the first row, write the header, write one line for each row, then write the footer. That order is the same for CSV and Markdown, so I wrote it once in `ReportExporter::export()` and made it `final`. A subclass cannot change it, so no exporter can forget the footer or print the rows before the header.

What really differs between formats is how each piece looks: a CSV header is a comma-separated line, and a Markdown header is a heading plus a table row with `---` under it. The base class cannot know that, so `formatHeader()` and `formatRow()` are `abstract`. Every subclass is forced to supply them, and `export()` calls them without knowing which format it is producing. `formatFooter()` is a normal method because the text is shared, and the subclasses only add to it.

### Interface, abstract class and trait

- **`Exportable` (interface):** a promise about what an exporter can do: `export()` and `getFileExtension()`. It has no code. `saveReport()` asks only for an `Exportable`, so it works with any class that keeps the promise, even one that does not extend `ReportExporter`.
- **`ReportExporter` (abstract class):** the shared skeleton. It stores the title and date, and holds the fixed `export()` steps and the footer. It cannot be created on its own, because it has abstract methods with no body.
- **`Timestampable` (trait):** a small piece of reusable code, `stamp()`. A trait lets a class borrow code without inheriting from another class, and PHP only allows one parent class. Any class that needs a timestamp can use it, whatever its parent is.

In short: the interface says what an exporter can do, the abstract class says how the exporting process runs, and the trait supplies a helper that can be used in any class.

### Trying to create `ReportExporter`

`index.php` runs `new ReportExporter('Test', '2026-12-20')` inside `try/catch`. PHP throws an `Error`, and the program prints its message (see the output below). The class is abstract and has methods with no body, so PHP does not allow an object of it to be created.

### Saved files

`saveReport()` creates the `output` folder if it is missing and saves the export as `output/<basename>.<extension>`. The two files it produced, `output/lab_scores.csv` and `output/lab_scores.md`, are committed in the repository.

### Output of `php index.php`

```text
CSV EXPORT:
"Student ID",Course,Score
22475964,"DCIT 201",88
22475965,"DCIT 201",76
22475966,"DCIT 201",64
"Records: 3 | Generated on 2026-12-20",,
Saved: output/lab_scores.csv

MD EXPORT:
# DCIT 201 Lab Scores

| Student ID | Course | Score |
| --- | --- | --- |
| 22475964 | DCIT 201 | 88 |
| 22475965 | DCIT 201 | 76 |
| 22475966 | DCIT 201 | 64 |

Records: 3 | Generated on 2026-12-20
Saved: output/lab_scores.md

Abstract class rejected: Cannot instantiate abstract class ReportExporter
PASS: report files saved and Markdown rows verified
PASS: CSV quoting, inconsistent rows, Markdown escaping and empty export
PASS: unsafe report filename rejected
PASS: row that is not an array rejected
```
## AI use statement
I used AI tools to understand concepts, evaluate the strength of my answers to improve them further, and also to help me correct my errors.

