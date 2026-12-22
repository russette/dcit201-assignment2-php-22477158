<?php
declare(strict_types=1);
// Name: Patrick Kwakye | Student ID: 22477158 | Question 2: Inheritance
require_once __DIR__ . '/Product.php';

class ElectronicItem extends Product
{
    public function __construct(string $name, float $price, string $sku, protected int $warrantyMonths)
    {
        if ($warrantyMonths < 0) {
            throw new InvalidArgumentException('Warranty months cannot be negative.');
        }
        parent::__construct($name, $price, $sku);
    }

    public function getSummary(): string
    {
        return parent::getSummary() . ' | Warranty: ' . $this->warrantyMonths . ' months';
    }
}
