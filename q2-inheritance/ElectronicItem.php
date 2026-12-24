<?php
declare(strict_types=1);
// Kofi Acheampong | 22475964 | Question 2

require_once __DIR__ . '/Product.php';

class ElectronicItem extends Product
{
    public function __construct(string $name, float $price, string $sku, protected int $warrantyMonths)
    {
        parent::__construct($name, $price, $sku);
        if ($warrantyMonths < 0) {
            throw new InvalidArgumentException('Warranty months cannot be negative.');
        }
    }

    public function getSummary(): string
    {
        return parent::getSummary() . " | Warranty: {$this->warrantyMonths} months";
    }
}
