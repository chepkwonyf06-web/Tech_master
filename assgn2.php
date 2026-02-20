<!DOCTYPE html>
<html>
<head>
    <title>Student Result Processing System</title>
</head>
<body>

<h2>Student Result Processing System</h2>

<form method="POST" action="">
    <label>Student Name:</label><br>
    <input type="text" name="name" autocomplete="off"><br><br>

    <label>Subject 1 Marks:</label><br>
    <input type="text" name="sub1"><br><br>

    <label>Subject 2 Marks:</label><br>
    <input type="text" name="sub2"><br><br>

    <label>Subject 3 Marks:</label><br>
    <input type="text" name="sub3"><br><br>

    <input type="submit" name="submit" value="Submit">
</form>

<hr>

<?php
if (isset($_POST['submit'])) {

    $name = $_POST['name'];
    $s1 = $_POST['sub1'];
    $s2 = $_POST['sub2'];
    $s3 = $_POST['sub3'];

    /* ---------- VALIDATION ---------- */
    if ($name == "" || $s1 == "" || $s2 == "" || $s3 == "") {
        echo "❌ Error: All fields are required.";

    } elseif (!is_numeric($s1) || !is_numeric($s2) || !is_numeric($s3)) {
        echo "❌ Error: Marks must be numeric.";

    } elseif (
        $s1 < 0 || $s1 > 100 ||
        $s2 < 0 || $s2 > 100 ||
        $s3 < 0 || $s3 > 100
    ) {
        echo "❌ Error: Marks must be between 0 and 100.";

    } else {

        /* ---------- CALCULATIONS ---------- */
        $total = $s1 + $s2 + $s3;
        $average = $total / 3;

        /* ---------- GRADE ---------- */
        if ($average >= 70) {
            $grade = "A";
        } elseif ($average >= 60) {
            $grade = "B";
        } elseif ($average >= 50) {
            $grade = "C";
        } elseif ($average >= 40) {
            $grade = "D";
        } else {
            $grade = "F";
        }

        /* ---------- PASS / FAIL ---------- */
        if ($average >= 40) {
            $status = "PASS";
        } else {
            $status = "FAIL";
        }

        /* ---------- PROMOTION ---------- */
        if ($average >= 50 && $s1 >= 40 && $s2 >= 40 && $s3 >= 40) {
            $promotion = "PROMOTED";
        } else {
            $promotion = "NOT PROMOTED";
        }

        /* ---------- OUTPUT ---------- */
        echo "<h3>Result</h3>";
        echo "Student Name: $name <br>";
        echo "Total Marks: $total <br>";
        echo "Average Marks: " . number_format($average, 2) . "<br>";
        echo "Grade: $grade <br>";
        echo "Status: $status <br>";
        echo "Promotion Status: $promotion <br>";
    }
}
?>

</body>
</html>