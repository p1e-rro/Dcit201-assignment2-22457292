# DCIT 201 Assignment 2 - PHP

**Name:** Ekuban Pierro Kakra\
**Student ID:** 22457292

**GitHub Repository:**
https://github.com/p1e-rro/Dcit201-assignment2-22457292

## Running the Programs

To run the programs, open a terminal in the main assignment folder. Then
enter the command for the question you want to run.

``` bash
php q1-encapsulation/index.php
php q2-inheritance/index.php
php q3-polymorphism/index.php
php q4-abstraction/index.php
```

Each question is in its own folder.

## Question 1 - Encapsulation

For this question, I created a `StudentRecord` class to keep student
details and course scores. I used private and readonly properties to
control how the information can be accessed.

The program checks the scores and course codes before adding them. It
also prevents a course from being added more than once. After adding the
scores, it calculates the average and gives each course a grade.

### Output

``` text
Valid score DCIT 201: added
Valid score DCIT 203: added
Above 100: rejected
Duplicate: rejected
Bad course code: rejected
Course count: 2
Average: 79.25
DCIT 201 grade: A
DCIT 203 grade: B+
Unknown grade: N/A
Empty name rejected: Name cannot be empty.
$scores access rejected: Cannot access private property StudentRecord::$scores
$studentId change rejected: Cannot modify readonly property StudentRecord::$studentId
```

### Private and readonly properties

A private property can only be accessed from inside the class where it
was declared. A readonly property can be read, but it cannot be changed
after it has been given a value.

I made `$scores` private so that it cannot be changed directly from
outside the class. Instead, the `addScore()` method is used to add
scores. The `$studentId` property is readonly because the student ID
should stay the same after it has been set.

## Question 2 - Inheritance

In this question, I used inheritance to create different types of
products. The `Product` class contains information that is common to the
products, such as the name, SKU and price.

The `FoodItem`, `ElectronicItem` and `SmartPhone` classes inherit from
the product class. This helps avoid writing the same code again in every
class.

### Output

``` text
Jasmine Rice 5kg (FD-001) - GHS 120.00 - Expires: 2025-12-31
Tinned Milk (FD-002) - GHS 18.50 - Expires: 2027-08-30
Campus Laptop (EL-001) - GHS 4,500.00 - Warranty: 24 months
Nova Phone (SP-001) - GHS 2,800.00 - Warranty: 12 months - Storage: 128GB
Jasmine Rice expired: yes
Tinned Milk expired: no
Phone after 10% discount: Nova Phone (SP-001) - GHS 2,520.00 - Warranty: 12 months - Storage: 128GB
Phone is a SmartPhone: yes
Phone is a Product: yes
Immediate parent: ElectronicItem
Grandparent: Product
```

### Accessing inherited properties

The `SmartPhone` class can access `$this->name` because the property is
protected in the `Product` class. Protected properties can be used in
the parent class and its child classes.

However, `$this->sku` cannot be accessed directly in `SmartPhone`
because it is private. Private properties can only be accessed inside
the class where they were first declared.

### Trying to override a final method

I also looked at what happens when a subclass tries to override the
`getSku()` method.

``` php
public function getSku(): string
{
    return 'FOOD-' . parent::getSku();
}
```

This gives an error because `getSku()` was declared as `final` in the
`Product` class. A final method cannot be overridden by a child class.

## Question 3 - Polymorphism

For this question, I created a `PaymentMethod` interface and used it for
different ways of making payments. The payment methods in the program
are Mobile Money, Card Payment, Cash and Bank Transfer.

They all use the same interface, but each one has its own name and way
of calculating the fee.

### Output

``` text
Amount: GHS 200.00 | Method: MTN Mobile Money (4567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 9876 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: GCB Bank Transfer | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50
Invalid phone rejected: Mobile money phone must be 10 digits starting with 0.
```

### How polymorphism is used

Polymorphism means that different classes can use the same method names
but provide different results.

In this program, the `checkout()` function calls `getName()` and
`getFee()` through the `PaymentMethod` interface. The result depends on
the payment object being used. This means I do not need to write
separate checkout functions for every payment type.

If I wanted to add a gift voucher, I could create a `GiftVoucher` class
that implements the same interface. I would then add it to the payment
array without changing the `checkout()` function.

## Question 4 - Abstraction

In the last question, I created a program that exports student scores
into CSV and Markdown files.

I used an abstract class called `ReportExporter` for the main exporting
process. The CSV and Markdown exporter classes provide their own
formatting for the reports.

### Output

``` text
--- CSV ---
"Student","DCIT 201","DCIT 203"
"Ama Mensah","82","76"
"Kwame Owusu","67","71"
"Naa Lartey","91","88"
3 records | Generated on 2026-12-28
--- Markdown ---
# Student Lab Scores
| Student | DCIT 201 | DCIT 203 |
| --- | --- | --- |
| Ama Mensah | 82 | 76 |
| Kwame Owusu | 67 | 71 |
| Naa Lartey | 91 | 88 |

**3 records | Generated on 2026-12-28**
CSV saved: C:\Users\hp\Downloads\dcit201-assignment2-php-22457292\q4-abstraction\output\student-scores.csv
Markdown saved: C:\Users\hp\Downloads\dcit201-assignment2-php-22457292\q4-abstraction\output\student-scores.md
ReportExporter instantiation rejected: Cannot instantiate abstract class ReportExporter
```

### Final and abstract methods

The `export()` method is final, so child classes cannot change the main
steps used to export a report.

The `formatHeader()` and `formatRow()` methods are abstract. This means
that the child classes have to write their own versions of these
methods. For example, the CSV exporter formats the information
differently from the Markdown exporter.

### Interface, abstract class and trait

The `Exportable` interface sets out the methods that an exporter should
have.

The `ReportExporter` abstract class provides the common exporting
process. It cannot be used to create an object directly, but other
classes can extend it.

The `Timestampable` trait contains reusable code for handling
timestamps. A trait makes it possible to reuse a piece of code in a
class without having to inherit from another class just to get that
behaviour.

## Conclusion

This assignment gave me the chance to practise the main concepts of
object-oriented programming in PHP. I used classes and objects to work
with student records, products, payment methods and report exporting.

I also got to understand better how encapsulation, inheritance,
polymorphism and abstraction are used in programs. The examples helped
me see how these concepts can make code easier to organise and reuse.
