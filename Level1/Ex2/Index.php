<?php
declare(strict_types=1);

require_once 'PaymentGatewayInterface.php';
require_once 'PaymentProcessor.php';
require_once 'BankTransfer.php';
require_once 'PaypalPaymentGateway.php';
require_once 'StripePaymentGateway.php';

$bankTransfer = new BankTransfer();
$processorWithBankTransfer = new PaymentProcessor($bankTransfer);
echo $processorWithBankTransfer->processPayment(300.00) . PHP_EOL;


$paypal = new PayPalPaymentGateway();
$processorWithPaypal = new PaymentProcessor($paypal);
echo $processorWithPaypal->processPayment(102.10) . PHP_EOL;


$stripe = new StripePaymentGateway();
$processorWithStripe = new PaymentProcessor($stripe);
echo $processorWithStripe->processPayment(50.00) . PHP_EOL;



?>