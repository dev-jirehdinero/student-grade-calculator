
<!DOCTYPE html>
<html>
<head>
    <title>Student Grade Calculator</title>
</head>
<body>

    <h2>Student Grade Calculator</h2>

    <form method="POST" novalidate>

        Student Name:
        <input type="text" name="student_name" required>
        <br><br>

        Subject 1:
        <input type="number" name="grade1" min="0" max="100" step="any" required>
        <br><br>

        Subject 2:
        <input type="number" name="grade2" min="0" max="100" step="any" required>
        <br><br>

        Subject 3:
        <input type="number" name="grade3" min="0" max="100" step="any" required>
        <br><br>

        <button type="submit" name="calculate">
            Calculate Grade
        </button>

    </form>

    <?php

    if (isset($_POST['calculate'])) {

        $name = trim($_POST['student_name']);

        $grade1 = $_POST['grade1'];
        $grade2 = $_POST['grade2'];
        $grade3 = $_POST['grade3'];

        if (
            $name === '' ||
            !is_numeric($grade1) ||
            !is_numeric($grade2) ||
            !is_numeric($grade3) ||
            $grade1 < 0 || $grade1 > 100 ||
            $grade2 < 0 || $grade2 > 100 ||
            $grade3 < 0 || $grade3 > 100
        ) {

            echo "<h3>Please enter valid information and grades between 0 and 100.</h3>";

        } else {

            $average = ($grade1 + $grade2 + $grade3) / 3;

            echo "<h3>Student Name: " .
                htmlspecialchars($name) . "</h3>";

            echo "<h3>Average Grade: " .
                number_format($average, 2) . "</h3>";

            if ($average >= 75) {
                echo "<h3>Result: PASSED</h3>";
            } else {
                echo "<h3>Result: FAILED</h3>";
            }

        }
    }

    ?>

</body>
</html>
