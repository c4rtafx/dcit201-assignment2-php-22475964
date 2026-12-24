<?php
declare(strict_types=1);
// Kofi Acheampong | 22475964 | Question 2

require_once __DIR__ . '/Product.php';

class FoodItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        private string $expiryDate
    ) {
        parent::__construct($name, $price, $sku);
        self::assertValidDate($expiryDate, 'Expiry date');
    }

    public function isExpired(string $today): bool
    {
        self::assertValidDate($today, 'Today');
        // Y-m-d dates sort in calendar order, so a plain comparison is enough.
        return $this->expiryDate < $today;
    }

    public function getSummary(): string
    {
        return parent::getSummary() . " | Expires: {$this->expiryDate}";
    }

    private static function assertValidDate(string $value, string $label): void
    {
        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);
        if ($date === false || $date->format('Y-m-d') !== $value) {
            throw new InvalidArgumentException("$label must be a valid Y-m-d date.");
        }
    }
}
