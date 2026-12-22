<?php
declare(strict_types=1);
// Name: Patrick Kwakye | Student ID: 22477158 | Question 2: Inheritance
require_once __DIR__ . '/Product.php';

class FoodItem extends Product
{
    public function __construct(string $name, float $price, string $sku, private string $expiryDate)
    {
        $date = DateTime::createFromFormat('!Y-m-d', $expiryDate);
        if (!$date || $date->format('Y-m-d') !== $expiryDate) {
            throw new InvalidArgumentException('Expiry date must use Y-m-d format.');
        }
        parent::__construct($name, $price, $sku);
    }

    public function isExpired(string $today): bool
    {
        return $this->expiryDate < $today;
    }

    public function getSummary(): string
    {
        return parent::getSummary() . ' | Expires: ' . $this->expiryDate;
    }
}
