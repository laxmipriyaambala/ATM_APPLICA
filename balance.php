<?php
session_start();
include("db.php");

if(!isset($_SESSION['account'])){
    header("Location: index.php");
}

$acc = $_SESSION['account'];

$result = $conn->query("SELECT balance FROM users WHERE account_number='$acc'");
$row = $result->fetch_assoc();
?>

<link rel="stylesheet" href="style.css">

<div class="atm-box">
    <h2>Balance Inquiry</h2>
    <h3>Your Balance: ₹ <?php echo $row['balance']; ?></h3>
    <button onclick="location.href='dashboard.php'">Back</button>
</div>