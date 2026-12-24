<?php
declare(strict_types=1);
// Kofi Acheampong | 22475964 | Question 3

require_once __DIR__ . '/PaymentMethod.php';

// The amount is checked here, once, instead of inside every payment class.
function assertValidAmount(float $amount): void
{
    if (!is_finite($amount) || $amount < 0) {
        throw new InvalidArgumentException('Amount must be a finite, non-negative number.');
    }
}

// No if, switch or instanceof on the payment type: each object supplies
// its own name and fee, and checkout() just asks for them.
function checkout(PaymentMethod $method, float $amount): string
{
    assertValidAmount($amount);
    $fee = $method->getFee($amount);

    return sprintf(
        'Amount: GHS %.2f | Method: %s | Fee: GHS %.2f | Total: GHS %.2f',
        $amount,
        $method->getName(),
        $fee,
        $amount + $fee
    );
}
