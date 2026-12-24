<?php
declare(strict_types=1);
// Kofi Acheampong | 22475964 | Question 2

require_once __DIR__ . '/ElectronicItem.php';

class SmartPhone extends ElectronicItem
{
    public function __construct(string $name, float $price, string $sku, int $warrantyMonths, private int $storageGb)
    {
        parent::__construct($name, $price, $sku, $warrantyMonths);
        if ($storageGb <= 0) {
            throw new InvalidArgumentException('Smartphone storage must be greater than zero GB.');
        }
    }

    public function getSummary(): string
    {
        return parent::getSummary() . " | Storage: {$this->storageGb} GB";
    }
}
