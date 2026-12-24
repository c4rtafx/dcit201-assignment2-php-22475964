<?php
declare(strict_types=1);
// Kofi Acheampong | 22475964 | Question 2

class Product
{
    public function __construct(
        protected string $name,
        protected float $price,
        private string $sku
    ) {
        if (trim($name) === '') {
            throw new InvalidArgumentException('Product name cannot be empty.');
        }
        if (!is_finite($price) || $price < 0) {
            throw new InvalidArgumentException('Product price must be a finite, non-negative amount.');
        }
        if (trim($sku) === '') {
            throw new InvalidArgumentException('SKU cannot be empty.');
        }
    }

    final public function getSku(): string
    {
        return $this->sku;
    }

    final public function getPrice(): float
    {
        return $this->price;
    }

    public function getSummary(): string
    {
        return sprintf('%s (%s) - GHS %.2f', $this->name, $this->getSku(), $this->price);
    }

    public function applyDiscount(float $percent): void
    {
        if (!is_finite($percent) || $percent < 0 || $percent > 100) {
            throw new InvalidArgumentException('Discount must be between 0 and 100.');
        }
        $this->price *= 1 - $percent / 100;
    }
}
