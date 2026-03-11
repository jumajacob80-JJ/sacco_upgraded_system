<?php
include 'database.php';
$total_loans=$conn->query("SELECT SUM(total) as total FROM loans")->fetch_assoc()['total'];
$defaulters=$conn->query("SELECT COUNT(*) as defaulter_count FROM loans WHERE status='defaulted'")->fetch_assoc()['defaulter_count'];
?>
<h2>Admin Dashboard</h2>
Total Loans: <?php echo $total_loans; ?><br>
Defaulters: <?php echo $defaulters; ?><br>
<a href="manage_members.php">Manage Members</a> | <a href="manage_loans.php">Manage Loans</a>
