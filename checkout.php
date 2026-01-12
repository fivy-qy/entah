<?php
session_start();

if (!isset($_POST['amount'])) {
    die("Amount not set. Please go back.");
}

$amount = $_POST['amount'];
?>

<!DOCTYPE html>
<html>
<head>
  <title>Checkout</title>
</head>
<body>

<h2>Checkout</h2>

<form action="pay.php" method="POST">
  <label>Name</label><br>
  <input type="text" name="name" required><br><br>

  <label>Email</label><br>
  <input type="email" name="email" required><br><br>

  <input type="hidden" name="amount" value="<?= $amount; ?>">

  <button type="submit">Pay with FPX / eWallet</button>
</form>

</body>
</html>