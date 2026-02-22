<!DOCTYPE html>
<html>
<head>
    <title>Student Marks Analyzer</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
        }
        input {
            margin: 5px 0;
        }
        h2 {
            margin-top: 20px;
        }
    </style>
</head>
<body>

<h1>Student Marks Analyzer Using PHP Loops</h1>

<?php
/* =========================
   STEP 1: FIRST FORM
   ========================= */
if (!isset($_POST['num_students']) && !isset($_POST['marks'])) {
?>
    <form method="post">
        <label>Enter Number of Students:</label><br>
        <input type="number" name="num_students" required min="1">
        <br><br>
        <input type="submit" value="Generate Marks Form">
    </form>

<?php
}

/* =========================
   STEP 2: MARKS ENTRY FORM
   (Uses FOR loop)
   ========================= */
if (isset($_POST['num_students'])) {
    $num = $_POST['num_students'];
?>
    <h2>Enter Student Marks</h2>
    <form method="post">
        <?php
        for ($i = 1; $i <= $num; $i++) {
            echo "Student $i Marks: <br>";
            echo "<input type='number' name='marks[]' required min='0' max='100'><br>";
        }
        ?>
        <input type="hidden" name="num_students" value="<?php echo $num; ?>">
        <br>
        <input type="submit" value="Analyze Marks">
    </form>

<?php
}

/* =========================
   STEP 3: PROCESSING LOGIC
   ========================= */
if (isset($_POST['marks'])) {

    $marks = $_POST['marks'];
    $numStudents = count($marks);

    $total = 0;
    $highest = $marks[0];
    $lowest = $marks[0];

    $above50 = 0;
    $below40 = 0;

    echo "<h2>Student Marks</h2>";

    /* FOREACH loop: processing marks */
    foreach ($marks as $index => $mark) {
        echo "Student " . ($index + 1) . ": $mark<br>";

        $total += $mark;

        if ($mark > $highest) {
            $highest = $mark;
        }

        if ($mark < $lowest) {
            $lowest = $mark;
        }

        if ($mark > 50) {
            $above50++;
        }

        if ($mark < 40) {
            $below40++;
        }
    }

    $average = $total / $numStudents;

    echo "<h2>Results Summary</h2>";

    /* WHILE loop: displaying summary */
    $count = 1;
    while ($count <= 1) {
        echo "Total Marks: $total<br>";
        echo "Class Average: " . round($average, 1) . "<br>";
        echo "Highest Mark: $highest<br>";
        echo "Lowest Mark: $lowest<br>";
        $count++;
    }

    echo "<h2>Additional Analysis</h2>";
    echo "Students scoring above 50: $above50<br>";
    echo "Students scoring below 40: $below40<br>";

    if ($average >= 75) {
        echo "<strong>Class Performance: Excellent Class</strong>";
    } elseif ($average < 50) {
        echo "<strong>Class Performance: Needs Improvement</strong>";
    } else {
        echo "<strong>Class Performance: Average Performance</strong>";
    }
}
?>

</body>
</html>