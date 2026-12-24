<?php
declare(strict_types=1);
// Kofi Acheampong | 22475964 | Question 3

require_once __DIR__ . '/PaymentMethod.php';

class CardPayment implements PaymentMethod
{
    private const FEE_RATE = 0.025; // 2.5%

    public function __construct(private string $cardNumber)
    {
        if (!preg_match('/^[0-9]{4,19}$/D', $cardNumber)) {
            throw new InvalidArgumentException('Card number must contain 4 to 19 digits.');
        }
    }

    // Only the last 4 digits are ever shown.
    public function getName(): string
    {
        return 'Card ending ' . substr($this->cardNumber, -4);
    }

    public function getFee(float $amount): float
    {
        return $amount * self::FEE_RATE;
    }
}
