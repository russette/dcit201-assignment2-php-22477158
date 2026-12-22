<?php
declare(strict_types=1);
// Name: Patrick Kwakye | Student ID: 22477158 | Question 4: Abstraction
trait Timestampable
{
    public function stamp(string $date): string
    {
        return 'Generated on ' . $date;
    }
}
