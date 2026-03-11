<?php
include 'database.php';
session_start();
if(!isset($_SESSION['member_id'])){ header('Location: login.php'); exit; }
$member_id=$_SESSION['member_id'];
$result=$conn->query("SELECT * FROM loans WHERE member_id=$member_id");
?>
<h2>Member Dashboard</h2>
<a href="apply_loan.php">Apply Loan</a> | <a href="pay_loan.php">Pay Loan</a> | <a href="logout.php">Logout</a>
<h3>Your Loans</h3>
<table border="1">
<tr><th>Loan Amount</th><th>Interest</th><th>Total</th><th>Due</th><th>Status</th></tr>
<?php while($row=$result->fetch_assoc()){
echo "<tr><td>".$row['loan_amount']."</td><td>".$row['interest']."</td><td>".$row['total']."</td><td>".$row['due_date']."</td><td>".$row['status']."</td></tr>"; } ?>
</table>
