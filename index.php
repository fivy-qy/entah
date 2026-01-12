<!DOCTYPE html>
<html>
<head>
<title>FPX Payment</title>
</head>
<body>

<h2>FPX / eWallet Payment</h2>

<form action="pay.php" method="POST">
  <label>Name</label>
  <br>
  <input type="text" name="name" required>
  <br><br>

  <label>Email</label>
  <br>
  <input type="email" name="email" required>
  <br><br>

  <label>Amount (RM)</label>
  <br>
  <input type="number" name="amount" required>
  <br><br>

  <button type="submit">Pay with FPX / eWallet</button>
</form>

</body>
</html>