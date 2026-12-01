# Student Grade Calculator

A simple beginner-friendly web application built with **PHP**, **HTML**,
and a basic HTML form. This exercise demonstrates how to collect user
input, perform a calculation, and display a result using PHP.

## Project Objective

The purpose of this exercise is to calculate a student's average grade
from three subject grades and determine whether the student has passed
or failed.

## Features

-   Enter the student's name.
-   Enter grades for three subjects.
-   Calculate the average grade.
-   Display the student's name and average.
-   Display **PASSED** when the average is 75 or higher.
-   Display **FAILED** when the average is below 75.
-   Validate that the name is not empty and that each grade is a number
    between 0 and 100.

## Requirements

-   PHP 7.4 or newer
-   A local PHP development environment, such as XAMPP
-   A web browser

## Installation and Setup

1.  Create a project folder named `grade_calculator` in your local web
    server's document root.

2.  Create an `index.php` file inside the folder.

3.  Copy the PHP Grade Calculator source code into `index.php`.

4.  Start Apache from the XAMPP Control Panel.

5.  Open the application in your browser:

    ``` text
    http://localhost/grade_calculator/
    ```

    If you have configured a local virtual host, open your configured
    local domain instead (for example,
    `http://student-grade-calculator.test`).

## How to Use

1.  Enter the student's name.
2.  Enter a grade for Subject 1.
3.  Enter a grade for Subject 2.
4.  Enter a grade for Subject 3.
5.  Click **Calculate Grade**.
6.  The application displays the student's name, average grade, and
    result.

## Calculation and Grading Rule

The application calculates the average using:

``` text
Average = (Subject 1 + Subject 2 + Subject 3) / 3
```

The result is determined using this rule:

  Average Grade   Result
  --------------- --------
  75 or higher    PASSED
  Below 75        FAILED

Each subject grade must be between 0 and 100.

## Algorithm

1.  Start the program.
2.  Ask the user to enter the student's name.
3.  Ask the user to enter three subject grades.
4.  Validate the entered information.
5.  If the information is invalid, display an error message.
6.  Otherwise, calculate the average of the three grades.
7.  Check whether the average is greater than or equal to 75.
8.  If yes, display **PASSED**.
9.  Otherwise, display **FAILED**.
10. Display the student's name and average grade.
11. End the program.

## Pseudocode

``` text
START

INPUT student_name
INPUT grade1
INPUT grade2
INPUT grade3

IF information is invalid THEN
    DISPLAY "Invalid information"
ELSE
    average = (grade1 + grade2 + grade3) / 3

    IF average >= 75 THEN
        result = "PASSED"
    ELSE
        result = "FAILED"
    END IF

    DISPLAY student_name
    DISPLAY average
    DISPLAY result
END IF

END
```

## Flowchart

``` mermaid
flowchart TD
    A([START]) --> B[/Enter Student Name/]
    B --> C[/Enter Three Subject Grades/]
    C --> D{Valid Information?}

    D -->|No| E[Display Error Message]
    E --> Z([END])

    D -->|Yes| F[Calculate Average]
    F --> G{Average >= 75?}

    G -->|Yes| H[Display PASSED]
    G -->|No| I[Display FAILED]

    H --> J[Display Student Name and Average]
    I --> J
    J --> Z
```

## Sample Test Cases

  ------------------------------------------------------------------------
  Student      Subject 1    Subject 2    Subject 3      Average Expected
                                                                Result
  --------- ------------ ------------ ------------ ------------ ----------
  Juan                85           90           80        85.00 PASSED

  Maria               70           75           80        75.00 PASSED

  Pedro               60           65           70        65.00 FAILED

  Ana                 95           92           98        95.00 PASSED
  ------------------------------------------------------------------------

## PHP Concepts Practiced

-   **Variables** -- store the student's name, grades, and average.
-   **POST form submission** -- receive values entered in the HTML form
    using `$_POST`.
-   **Conditional statements** -- use `if`, `elseif`, and `else` to
    validate information and determine the result.
-   **Arithmetic operators** -- calculate the average.
-   **Input validation** -- use `trim()` and `is_numeric()` and check
    the allowed grade range.
-   **Output** -- use `echo` to display information.
-   **Number formatting** -- use `number_format()` to display the
    average to two decimal places.
-   **Output escaping** -- use `htmlspecialchars()` when displaying the
    student's name.

## Notes

This is a basic learning exercise. It does not use a database or save
student records. The calculation is performed when the form is
submitted.

## License

This project is intended for educational and practice purposes.

## Author
Jireh Dinero
