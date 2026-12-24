<?php
declare(strict_types=1);
// Kofi Acheampong | 22475964 | Question 4

trait Timestampable
{
    public function stamp(string $date): string
    {
        return 'Generated on ' . $date;
    }
}
