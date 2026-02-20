<!DOCTYPE html>
<html>
<head>
    <title>Student Fees and Marks</title>
</head>
<body>

<h2>Student Details</h2>

<form method="POST" action="">
    Student Name:<br>
    <input type="text" name="name" required><br><br>

    CAT 1 Marks (out of 30):<br>
    <input type="number" name="cat" max="20" required><br><br>

    Exam Marks (out of 70):<br>
    <input type="number" name="exam" max="70" required><br><br>

    Fees Paid (KSh):<br>
    <input type="number" name="paid" required><br><br>

    Total Fees Required (KSh):<br>
    <input type="number" name="total" required><br><br>

    <input type="submit" name="submit" value="Submit">
</form>

<?php
if (isset($_POST['submit'])) {

    $name = $_POST['name'];
    $cat = $_POST['cat'];
    $exam = $_POST['exam'];
    $feesPaid = $_POST['paid'];
    $totalFees = $_POST['total'];

    // Calculate total marks
    $totalMarks = $cat + $exam;

    // Calculate fee balance
    $feeBalance = $totalFees - $feesPaid;

    // Determine fee status
    if ($feesPaid == 0) {
        $feeStatus = "Not paid";
    } elseif ($feesPaid < $totalFees) {
        $feeStatus = "Partially paid";
    } else {
        $feeStatus = "Fee fully paid";
    }

    // Check exam eligibility (40% rule)
    if ($feesPaid >= 0.4 * $totalFees) {
        $eligibility = "Eligible for exam";
    } else {
        $eligibility = "Not eligible for exam";
    }

    // Output results
    echo "<h2>Results</h2>";
    echo "Student Name: $name <br>";
    echo "Total Marks: $totalMarks <br>";
    echo "Fees Paid: KSh $feesPaid <br>";
    echo "Fee Balance: KSh $feeBalance <br>";
    echo "Fee Status: $feeStatus <br>";
    echo "Exam Eligibility: $eligibility <br>";
}
?>

</body>
</html>