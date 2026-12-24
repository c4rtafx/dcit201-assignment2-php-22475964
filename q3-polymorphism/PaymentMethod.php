<?php
declare(strict_types=1);
// Kofi Acheampong | 22475964 | Question 3

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}
