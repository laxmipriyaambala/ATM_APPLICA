<?php
session_start();
include("db.php");

if(isset($_POST['login'])){
    $acc = $_POST['account'];
    $pin = $_POST['pin'];

    $sql = $conn->query("SELECT * FROM users WHERE account_number='$acc' AND pin='$pin'");
    
    if($sql->num_rows == 1){
        $_SESSION['account'] = $acc;
        header("Location: dashboard.php");
    } else {
        $error = "Invalid Card or PIN!";
    }
}
?>

<link rel="stylesheet" href="style.css">

<div class="atm-box">
    <h2>ATM MACHINE</h2>
    <form method="POST">
        <input type="text" name="account" placeholder="Card Number" required>
        <input type="password" name="pin" placeholder="Enter PIN" required>
        <button type="submit" name="login">ENTER</button>
    </form>
    <?php if(isset($error)) echo "<p style='color:red'>$error</p>"; ?>
</div>