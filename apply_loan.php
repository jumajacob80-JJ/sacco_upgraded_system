<?php
include 'database.php'; session_start();
$member_id=$_SESSION['member_id'];
if(isset($_POST['apply'])){
    $amount=$_POST['amount'];
    $guarantor=$_POST['guarantor'];
    $shares=$conn->query("SELECT shares FROM members WHERE id=$member_id")->fetch_assoc()['shares'];
    $max=$shares*0.8;
    if($amount>$max){ echo "Loan exceeds 80% of shares"; }
    elseif($guarantor==$member_id){ echo "Guarantor cannot be self"; }
    else{
        $interest=$amount*0.10*3;
        $total=$amount+$interest;
        $conn->query("INSERT INTO loans(member_id,guarantor_id,loan_amount,interest,total,loan_date,due_date,status)
        VALUES($member_id,$guarantor,$amount,$interest,$total,CURDATE(),DATE_ADD(CURDATE(),INTERVAL 3 MONTH),'active')");
        echo "Loan approved";
    }
}
?>
<h2>Apply Loan</h2>
<form method="post">
Loan Amount:<br><input type="number" name="amount"><br>
Guarantor Member ID:<br><input type="number" name="guarantor"><br>
<button name="apply">Apply</button>
</form>
