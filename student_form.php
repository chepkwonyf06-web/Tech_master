<?php
    if(isset($_POST['submitbtn'])){
    $student_name = $_POST['student_name'];
    $cat = $_POST['cat'];
    $exam = $_POST['exam'];
    $paid = $_POST['fee_paid'];
    $required_fee = $_POST['required_fee'];

    $total_mark = $cat + $exam;
    $fee_balance = $required_fee - $paid;
   

    if($total_mark < 40){
       $result_status = "FAIL"; 
    }else{
       $result_status = "PASS"; 
    }

    if($fee_balance<=0){
        $fee_status = "Fully Paid";
    }
    elseif($fee_balance>0 && $fee_balance<$required_fee){
        $fee_status = "Partially Paid";
    }else{
        $fee_status = "Not Paid";
    }

    if($total_mark>=40 && $fee_balance<=0){
        $eligibility = "ELIGIBLE FOR EXAM";
    }else{
        $eligibility = "NOT ELIGIBLE FOR EXAM";
    }

}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Fee & Results Analyzer</title>
</head>
<body>
    <h2>Student Fee & Results Analyzer</h2>
    <form action="" method="post">
        <label for="student_name">Student Name</label>
        <input type="text" name="student_name"><br><br>

        <label for="cat">Cat Marks</label>
        <input type="number" name="cat"><br><br>

        <label for="exam">Exam Marks</label>
        <input type="number" name="exam"><br><br>

        <label for="fee_paid">Fees Paid (KES)</label>
        <input type="number" name="fee_paid"><br><br>

        <label for="required_fee">Total Required Fees (KES)</label>
        <input type="number" name="required_fee"><br><br>

        <input type="submit" name="submitbtn" value="Post"><br>

    </form>
    <hr>
    <h2>Analysis Results</h2>

    <table border="1">
        <tr>
            <th>ITEM</th>
            <th>VALUE</th>
        </tr>
        <tr>
            <td>Student Name</td>
            <td><?php echo "$student_name";?></td>
        </tr>
        <tr>
            <td>Total Marks</td>
            <td><?php echo "$total_mark";?></td>
        </tr>
        <tr>
            <td>Pass/Fail Status</td>
            <td><?php echo "$result_status";?></td>
        </tr>
        <tr>
            <td>Fee Balance</td>
            <td><?php echo "$fee_balance";?></td>
        </tr>
        <tr>
            <td>Fee Status</td>
            <td><?php echo "$fee_status";?></td>
        </tr>
        <tr>
            <td>Exam Eligibility</td>
            <td><?php echo "$eligibility";?></td>
        </tr>
    </table>

</body>
</html>