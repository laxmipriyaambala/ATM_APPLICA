<?php
session_start();
include("db.php");

if(!isset($_SESSION['account'])){
    header("Location: index.php");
}

$acc = $_SESSION['account'];

$result = $conn->query("SELECT * FROM transactions WHERE account_number='$acc' ORDER BY created_at DESC LIMIT 5");
?>

<link rel="stylesheet" href="style.css">

<div class="atm-box">
    <h2>Mini Statement</h2>

    <?php
    while($row = $result->fetch_assoc()){
        echo "<p>".$row['type']." - ₹".$row['amount']."<br>".$row['created_at']."</p><hr>";
    }
    ?>

    <button onclick="location.href='dashboard.php'">Back</button>
</div>