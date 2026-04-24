<?php
session_start();
if(!isset($_SESSION['account'])){
    header("Location: index.php");
}
?>

<link rel="stylesheet" href="style.css">

<div class="atm-box">
    <h2>Welcome</h2>
    <button onclick="location.href='withdraw.php'">Withdraw</button>
    <button onclick="location.href='deposit.php'">Deposit</button>
    <button onclick="location.href='transfer.php'">Transfer</button>
    <button onclick="location.href='balance.php'">Balance</button>
    <button onclick="location.href='statement.php'">Mini Statement</button>
    <button onclick="location.href='logout.php'">Exit</button>
</div>