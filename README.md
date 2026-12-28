# dcit201-assignment2-php--22441691-
 dcit201 PHP assignment 
 # DCIT 201 Assignment 2 - PHP

## Student Information
Name: DESMONDARKOH
Student ID: 22441691

## GitHub Repository
Repository Link: desmondarkoh21-byte/dcit201-assignment2-php--22441691-

## Question 1: Encapsulation

### How to Run
cd q1_encapsulation
php index.php

### Program Output
STUDENT ACADEMIC RECORD

Student ID: 12345678
Student Name: Desmond Ofori

Adding Course Scores

DCIT 201: bool(true)
DCIT 203: bool(true)
MATH 223: bool(true)

Testing Invalid Scores

Score above 100: bool(false)
Duplicate course: bool(false)
Bad course code: bool(false)

Academic Summary

Total Courses: 3
Average Score: 76.33

Course Grades

DCIT 201 Grade: A
DCIT 203 Grade: B+
MATH 223 Grade: C+
DCIT 205 Grade: N/A

Testing Encapsulation

Empty name rejected: Name cannot be empty.
Private scores cannot be accessed outside the class.
Student ID cannot be changed because it is readonly.

### Explanation
Private and readonly are used to protect properties in a PHP class, but they work differently. Private means a property can only be accessed or modified within the class where it is declared. Readonly means a property can be assigned a value once and cannot be changed again after initialization.
The $studentId is declared as public readonly because it needs to be accessible from outside the class, but its value must not change after the student record has been created. On the other hand, $scores is declared as private because the scores should not be accessed or modified directly from outside the class. Instead, they can only be added or retrieved through methods such as addScore() and getScore().
In conclusion, private controls access to a property, while readonly prevents a property from being changed after initialization. Both help protect student information and support encapsulation

## Question 2: Inheritance

### How to Run
cd q2-inheritance
php index.php

### Program Output
FOOD ITEMS

Jasmine Rice 5kg (FD-001) - GHS 120.00
| Expiry Date: 2025-10-15

Milk 1L (FD-002) - GHS 25.00
| Expiry Date: 2027-08-20


EXPIRY CHECK

Jasmine Rice expired: bool(true)

Milk expired: bool(false)


ELECTRONIC ITEM

HP Laptop (EL-001) - GHS 4500.00
| Warranty: 24 months


SMARTPHONE

Before Discount:

Samsung Galaxy S25 (SP-001) - GHS 8000.00
| Warranty: 12 months
| Storage: 256GB


After 10% Discount:

Samsung Galaxy S25 (SP-001) - GHS 7200.00
| Warranty: 12 months
| Storage: 256GB


INHERITANCE TEST

SmartPhone is an instance of Product.

Direct Parent Class: ElectronicItem

### Explanation
The SmartPhone class can access $this->name because the
name property is declared as protected in the Product class.
Protected properties can be accessed by the parent class
and its child classes.However, SmartPhone cannot access $this->sku directly
because the SKU property is declared as private in the
Product class. Private properties can only be accessed
within the class where they are declared.
Therefore, SmartPhone can access the name directly,
but it must use the public getSku() method to retrieve
the SKU.

## Question 3: Polymorphism

### How to Run
cd q3-polymorphism
php index.php

### Program Output
CHECKOUT PAYMENT DETAILS

Payment Method: MTN Mobile Money (0241234567)
Amount: GHS 200.00
Fee: GHS 2.00
Total: GHS 202.00

Payment Method: Card ending in 3456
Amount: GHS 200.00
Fee: GHS 5.00
Total: GHS 205.00
Payment Method: Cash Payment
Amount: GHS 200.00
Fee: GHS 0.00
Total: GHS 200.00
Payment Method: Bank Transfer (GCB Bank)
Amount: GHS 200.00
Fee: GHS 3.50
Total: GHS 203.50
TOTAL PAYMENT FEES
Total Fees: GHS 10.50
TESTING INVALID MOBILE MONEY NUMBER
Invalid phone number rejected:
Phone number must contain 10 digits and start with 0.

### Explanation
The checkout() function gives different results for each payment object because of polymorphism. All the payment classes implement the same PaymentMethod interface, which requires them to have getName() and getFee() methods. Although the checkout() function uses the same code for every payment method, PHP automatically calls the correct implementation of getName() and getFee() depending on the object passed to it. For example, Mobile Money charges 1%, Card Payment charges 2.5%, Cash Payment has no fee, and Bank Transfer charges a fixed GHS 3.50.
Therefore, the checkout() function does not need to check the type of payment object because each object knows how to calculate its own fee and provide its own name.
## Question 4: Abstraction

### How to Run
cd q4-abstraction
php index.php

### Program Output
Student Lab Scores

Student ID,Name,DCIT 201,DCIT 203
"12345678","Desmond","85","76"
"23456789","Michael","72","80"
"34567890","Daniel","65","90"

Number of records: 3
Generated on 2026-12-28

marked Report
Student Lab Scores

| Student ID | Name | DCIT 201 | DCIT 203 |
| --- | --- | --- | --- |
| 12345678 | Desmond | 85 | 76 |
| 23456789 | Michael | 72 | 80 |
| 34567890 | Daniel | 65 | 90 |

Number of records: 3
Generated on 2026-12-28

### Explanation
The export() method is declared final because the main exporting process should remain the same for all report formats. It handles the steps of getting the column names, formatting the header, processing each row and adding the footer. Declaring it final prevents child classes from overriding or changing this process.On the other hand, formatHeader() and formatRow() are declared abstract because different exporters need different ways of formatting their headers and rows. For example, CsvExporter separates values with commas, while MarkdownExporter uses Markdown table formatting. Therefore, each child class must provide its own implementation of these methods.The interface, abstract class and trait have different roles in the solution.
The Exportable interface defines the methods that every exporter must implement, which are export() and getFileExtension(). It ensures that all exporter classes follow the same structure.The ReportExporter abstract class provides the common properties and methods shared by the different exporters. It contains the title, date, export process and footer formatting. It also declares abstract methods that the child classes must implement.The Timestampable trait provides reusable timestamp functionality through the stamp() method. It allows the ReportExporter class to include the date and time information without having to write the same code repeatedly.

## AI Assistance Declaration

I used ChatGPT to explain PHP concepts and help me understand
error messages.I wrote and tested my own code.
