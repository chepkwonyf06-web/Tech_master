<!DOCTYPE html>
<html>
<head>
    <title>Basic Calculator</title>
 <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
        }

        input {
            width: 200px;
            padding: 5px;
            margin-bottom: 10px;
        }

        button {
            padding: 6px 15px;
            font-weight: bold;
        }

        table {
            margin-top: 20px;
            border-collapse: collapse;
            width: 300px;
        }

        th, td {
            border: 1px solid black;
            padding: 8px;
            text-align: center;
        }
    </style>
   
</head>
<body>

<h2>Simple Calculator</h2>

<!-- Input form -->
<form method="post">
    <label>Enter value for X:</label><br>
    <input type="number" name="x" required><br>

    <label>Enter value for Y:</label><br>
    <input type="number" name="y" required><br>

    <button type="submit" name="calculate">CALCULATE</button>
</form>

<?php
// Check if the calculate button was clicked
if (isset($_POST['calculate'])) {

    // Get values from the form
    $x = $_POST['x'];
    $y = $_POST['y'];

    // Perform calculations
    $sum  = $x + $y;
    $diff = $x - $y;
    $prod = $x * $y;

    // Avoid division by zero
    if ($y != 0) {
        $div = $x / $y;
        $mod = $x % $y;
    } else {
        $div = "Not allowed";
        $mod = "Not allowed";
    }
?>

<!-- Display results in a table -->
<table>
    <tr>
        <th>Operation</th>
        <th>Result</th>
    </tr>
    <tr>
        <td>SUM</td>
        <td><?php echo $sum; ?></td>
    </tr>
    <tr>
        <td>DIFFERENCE</td>
        <td><?php echo $diff; ?></td>
    </tr>
    <tr>
        <td>PRODUCT</td>
        <td><?php echo $prod; ?></td>
    </tr>
    <tr>
        <td>DIVISION</td>
        <td><?php echo $div; ?></td>
    </tr>
    <tr>
        <td>MODULUS</td>
        <td><?php echo $mod; ?></td>
    </tr>
</table>

<?php
}
?>

</body>
</html>
    