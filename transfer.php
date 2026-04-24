<?php
session_start();
include("db.php");

if(!isset($_SESSION['account'])){
    header("Location: index.php");
}

$acc = $_SESSION['account'];

if(isset($_POST['transfer'])){
    $to = $_POST['to_account'];
    $amount = $_POST['amount'];

    $checkBalance = $conn->query("SELECT balance FROM users WHERE account_number='$acc'");
    $row = $checkBalance->fetch_assoc();

    $checkReceiver = $conn->query("SELECT * FROM users WHERE account_number='$to'");

    if($checkReceiver->num_rows == 0){
        $msg = "Receiver Account Not Found!";
    }
    elseif($row['balance'] < $amount){
        $msg = "Insufficient Balance!";
    }
    else{
        $conn->query("UPDATE users SET balance = balance - $amount WHERE account_number='$acc'");
        $conn->query("UPDATE users SET balance = balance + $amount WHERE account_number='$to'");

        $conn->query("INSERT INTO transactions(account_number,type,amount) VALUES('$acc','Transfer Out',$amount)");
        $conn->query("INSERT INTO transactions(account_number,type,amount) VALUES('$to','Transfer In',$amount)");

        $msg = "Transfer Successful!";
    }
}
?>

<link rel="stylesheet" href="style.css">

<div class="atm-box">
    <h2>Transfer Money</h2>
    <form method="POST">
        <input type="text" name="to_account" placeholder="Receiver Account Number" required>
        <input type="number" name="amount" placeholder="Enter Amount" required>
        <button name="transfer">Transfer</button>
    </form>
    <?php if(isset($msg)) echo "<p>$msg</p>"; ?>
    <button onclick="location.href='dashboard.php'">Back</button>
</div>