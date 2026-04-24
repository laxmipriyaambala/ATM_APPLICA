<?php
session_start();
include("db.php");

if(!isset($_SESSION['account'])){
    header("Location: index.php");
}

$acc = $_SESSION['account'];

if(isset($_POST['deposit'])){
    $amount = $_POST['amount'];

    if($amount > 0){
        $conn->query("UPDATE users SET balance = balance + $amount WHERE account_number='$acc'");
        $conn->query("INSERT INTO transactions(account_number,type,amount) VALUES('$acc','Deposit',$amount)");
        $msg = "Amount Deposited Successfully!";
    } else {
        $msg = "Enter Valid Amount!";
    }
}
?>

<link rel="stylesheet" href="style.css">

<div class="atm-box">
    <h2>Deposit</h2>
    <form method="POST">
        <input type="number" name="amount" placeholder="Enter Amount" required>
        <button name="deposit">Confirm</button>
    </form>
    <?php if(isset($msg)) echo "<p>$msg</p>"; ?>
    <button onclick="location.href='dashboard.php'">Back</button>
</div>