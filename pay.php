
<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  die("Invalid access");
}

$secretKey = "g6cgwwfo-uxlt-svm9-9gau-7oj6oq1i6ah7";
$categoryCode = "muwy8bzy";

$data = [
  'userSecretKey' => $secretKey,
  'categoryCode' => $categoryCode,
  'billName' => $_POST['name'],
  'billDescription' => 'FPX Payment',
  'billPriceSetting' => 1,
  'billPayorInfo' => 1,
  'billAmount' => $_POST['amount'] * 100,
  'billReturnUrl' => 'http://localhost/payment/success.php',
  'billCallbackUrl' => 'http://localhost/payment/callback.php',
  'billExternalReferenceNo' => uniqid(),
  'billTo' => $_POST['name'],
  'billEmail' => $_POST['email'],
  'billPhone' => '0123456789',
  'billSplitPayment' => 0,
  'billPaymentChannel' => '0'
];

$curl = curl_init();
curl_setopt($curl, CURLOPT_URL, 'https://toyyibpay.com/index.php/api/createBill');
curl_setopt($curl, CURLOPT_POST, true);
curl_setopt($curl, CURLOPT_POSTFIELDS, http_build_query($data));
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

$response = curl_exec($curl);
curl_close($curl);

$result = json_decode($response, true);

if (!isset($result[0]['BillCode'])) {
  echo "Payment error. Please try again.";
  exit;
}

header("Location: https://toyyibpay.com/" . $result[0]['BillCode']);
exit;