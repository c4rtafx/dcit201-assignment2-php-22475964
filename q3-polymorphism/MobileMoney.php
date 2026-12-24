<?php
declare(strict_types=1);
// Kofi Acheampong | 22475964 | Question 3

require_once __DIR__ . '/PaymentMethod.php';
require_once __DIR__ . '/Network.php';

class MobileMoney implements PaymentMethod
{
    private const FEE_RATE = 0.01; // 1%

    public function __construct(private Network $network, private string $phone)
    {
        if (!preg_match('/^0[0-9]{9}$/D', $phone)) {
            throw new InvalidArgumentException('Mobile money number must be 10 digits starting with 0.');
        }
    }

    public function getName(): string
    {
        return 'Mobile Money (' . $this->network->value . ')';
    }

    public function getFee(float $amount): float
    {
        return $amount * self::FEE_RATE;
    }
}
