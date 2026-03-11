<?php
include 'database.php'; session_start();
$member_id=$_SESSION['member_id'];
if(isset($_POST['pay'])){
    $loan_id=$_POST['loan_id'];
    $type=$_POST['payment_type'];
    $loan=$conn->query("SELECT loan_amount FROM loans WHERE loan_id=$loan_id")->fetch_assoc();
    $amount=($type=='interest_only')?$loan['loan_amount']*0.10:$loan['loan_amount']*1.3;
    $conn->query("INSERT INTO payments(loan_id,amount,payment_type,payment_date) VALUES($loan_id,$amount,'$type',CURDATE())");
    echo "Payment recorded";
}
?>
<h2>Pay Loan</h2>
<form method="post">
Loan ID:<br><input type="number" name="loan_id"><br>
Payment Type:<br>
<select name="payment_type"><option value="interest_only">Interest Only</option><option value="full_payment">Full Payment</option></select><br>
<button name="pay">Pay</button>
</form>
