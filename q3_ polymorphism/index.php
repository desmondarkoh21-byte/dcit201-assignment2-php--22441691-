<?php
require_once "Payment.php";


$payments = [

    new MobileMoney(Network::MTN, "0241234567"),

    new CardPayment("1234567890123456"),

    new CashPayment(),

    new BankTransfer("GCB Bank")

];

$amount = 200.00;

echo "<h2>CHECKOUT PAYMENT DETAILS</h2>";

$totalFees = 0;

foreach ($payments as $payment) {

    echo "<pre>";

    echo checkout($payment, $amount);

    echo "</pre>";
    $totalFees += $payment->getFee($amount);

}
echo "<h2>TOTAL PAYMENT FEES</h2>";

echo "Total Fees: GHS " . number_format($totalFees, 2);

echo "<h2>TESTING INVALID MOBILE MONEY NUMBER</h2>";

try {

    $invalidPayment = new MobileMoney(
        Network::MTN,
        "241234567"
    );

    echo "Mobile money number accepted.";

} catch (InvalidArgumentException $e) {

    echo "Invalid phone number rejected: " . $e->getMessage();

}