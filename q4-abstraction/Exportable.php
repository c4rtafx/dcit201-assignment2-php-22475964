<?php
declare(strict_types=1);
// Kofi Acheampong | 22475964 | Question 4

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}
