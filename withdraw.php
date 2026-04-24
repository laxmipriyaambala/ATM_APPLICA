<?php
session_start();
include("db.php");
$acc = $_SESSION['account'];

if(isset($_POST['withdraw'])){
    $amount = $_POST['amount'];
    
    $check = $conn->query("SELECT balance FROM users WHERE account_number='$acc'");
    $row = $check->fetch_assoc();
    
    if($row['balance'] >= $amount){
        $conn->query("UPDATE users SET balance=balance-$amount WHERE account_number='$acc'");
        $conn->query("INSERT INTO transactions(account_number,type,amount) VALUES('$acc','Withdraw',$amount)");
        $msg = "Please Collect Cash!";
    } else {
        $msg = "Insufficient Balance!";
    }
}
?>

<link rel="stylesheet" href="style.css">
<div class="atm-box">
<h2>Withdraw</h2>
<form method="POST">
<input type="number" name="amount" required>
<button name="withdraw">Confirm</button>
</form>
<?php if(isset($msg)) echo "<p>$msg</p>"; ?>
<button onclick="location.href='dashboard.php'">Back</button>
</div>