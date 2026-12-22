<?php
declare(strict_types=1);
// Name: Patrick Kwakye | Student ID: 22477158 | Question 3: Polymorphism test
require_once __DIR__ . '/Network.php';
require_once __DIR__ . '/MobileMoney.php';
require_once __DIR__ . '/CardPayment.php';
require_once __DIR__ . '/CashPayment.php';
require_once __DIR__ . '/BankTransfer.php';
require_once __DIR__ . '/Checkout.php';

$payments = [
    new MobileMoney(Network::MTN, '0241234567'),
    new CardPayment('4111111111111234'),
    new CashPayment(),
    new BankTransfer('GCB Bank'),
];

echo "CHECKOUT PAYMENT METHODS\n========================\n";
$totalFees = 0.0;
foreach ($payments as $payment) {
    echo checkout($payment, 200.00) . "\n";
    $totalFees += $payment->getFee(200.00);
}
echo 'Total fees: GHS ' . number_format($totalFees, 2) . "\n";
try {
    new MobileMoney(Network::Telecel, '12345');
} catch (InvalidArgumentException $e) {
    echo 'Invalid mobile money rejected: ' . $e->getMessage() . "\n";
}
