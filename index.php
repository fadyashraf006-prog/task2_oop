<?php
require('./Payment.php');
require('./PaymentGateway.php');
require('./Logger.php');
require('./CreditCardPayment.php');
require('./PayPalPayment.php');




$CredidCard = new CreditCardPayment(1000,"1234567890123456","Fady Ashraf",555);
echo "<h3>Credit Card Payment:</h3>";
$CredidCard->processPayment(300);
echo $CredidCard->paymentDetails();

echo "<br><br>";
$paypal = new PayPalPayment(750,"1234567890123456","fady@Gmail.com");
echo "<h3>PayPal Payment:</h3>";
$paypal->processPayment(500);
echo $paypal->paymentDetails();

echo "<br><br>";
echo "total payment :".Payment::getPaymentCount();
