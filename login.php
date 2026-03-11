<?php
include 'database.php';
session_start();
if(isset($_POST['login'])){
    $email=$_POST['email'];
    $password=$_POST['password'];
    $res=$conn->query("SELECT * FROM members WHERE email='$email'");
    if($res->num_rows==1){
        $row=$res->fetch_assoc();
        if(password_verify($password,$row['password'])){
            $_SESSION['member_id']=$row['id'];
            header('Location: member_dashboard.php');
        } else { echo "Invalid password"; }
    } else { echo "Email not found"; }
}
?>
<h2>Member Login</h2>
<form method="post">
Email:<br><input type="email" name="email"><br>
Password:<br><input type="password" name="password"><br>
<button name="login">Login</button>
</form>
