<?php
declare(strict_types=1);
// Kofi Acheampong | 22475964 | Question 3

require_once __DIR__ . '/MobileMoney.php';
require_once __DIR__ . '/CardPayment.php';
require_once __DIR__ . '/CashPayment.php';
require_once __DIR__ . '/BankTransfer.php';
require_once __DIR__ . '/checkout.php';

$methods = [
    new MobileMoney(Network::MTN, '0241234567'),
    new CardPayment('1234567812345678'),
    new CashPayment(),
    new BankTransfer('GCB Bank'),
];
$totalFees = 0.0;
foreach ($methods as $method) {
    echo checkout($method, 200.0) . "\n";
    $totalFees += $method->getFee(200.0);
}
echo sprintf("Total fees: GHS %.2f\n", $totalFees);

try {
    new MobileMoney(Network::Telecel, '123');
} catch (InvalidArgumentException $e) {
    echo 'Invalid phone rejected: ' . $e->getMessage() . "\n";
}

if (abs($totalFees - 10.50) > 0.001) {
    throw new RuntimeException('Incorrect total fees.');
}
foreach ([2.0, 5.0, 0.0, 3.5] as $index => $expected) {
    if (abs($methods[$index]->getFee(200.0) - $expected) > 0.001) {
        throw new RuntimeException('Payment fee failed at index ' . $index);
    }
}
echo "PASS: all payment fee calculations\n";

if (abs($methods[0]->getFee(100.0) - 1.0) > 0.001
    || abs($methods[1]->getFee(100.0) - 2.5) > 0.001
    || abs($methods[3]->getFee(100.0) - 3.5) > 0.001) {
    throw new RuntimeException('Percentage or flat fee calculation failed.');
}
foreach ([-1.0, INF, NAN] as $invalidAmount) {
    try {
        checkout($methods[0], $invalidAmount);
        throw new RuntimeException('Invalid checkout amount was accepted.');
    } catch (InvalidArgumentException) {
        // Expected validation failure.
    }
}
try {
    new BankTransfer('   ');
    throw new RuntimeException('An empty bank name was accepted.');
} catch (InvalidArgumentException) {
    // Expected validation failure.
}
try {
    new CardPayment('12AB');
    throw new RuntimeException('An invalid card number was accepted.');
} catch (InvalidArgumentException) {
    // Expected validation failure.
}
echo "PASS: invalid amounts and payment details rejected\n";

// A new payment type only needs a new class that implements PaymentMethod.
// checkout() is used exactly as it is.
$voucher = new class implements PaymentMethod {
    public function getName(): string
    {
        return 'Gift Voucher';
    }

    public function getFee(float $amount): float
    {
        return 0.0;
    }
};
echo checkout($voucher, 200.0) . "\n";
if (!str_contains(checkout($voucher, 200.0), 'Total: GHS 200.00')) {
    throw new RuntimeException('Gift voucher total is incorrect.');
}
echo "PASS: a new payment type works without changing checkout()\n";
