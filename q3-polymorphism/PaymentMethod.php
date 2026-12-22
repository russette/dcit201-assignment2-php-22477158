<?php
declare(strict_types=1);
// Name: Patrick Kwakye | Student ID: 22477158 | Question 3: Polymorphism
interface PaymentMethod
{
    public function getName(): string;
    public function getFee(float $amount): float;
}
