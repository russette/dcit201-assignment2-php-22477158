<?php
declare(strict_types=1);
// Name: Patrick Kwakye | Student ID: 22477158 | Question 2: Inheritance

class Product
{
    public function __construct(
        protected string $name,
        protected float $price,
        private string $sku
    ) {
        if (trim($name) === '' || $price < 0 || trim($sku) === '') {
            throw new InvalidArgumentException('Product name and SKU are required; price cannot be negative.');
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
        return sprintf('%s (%s) - GHS %.2f', $this->name, $this->sku, $this->price);
    }

    public function applyDiscount(float $percent): void
    {
        if ($percent < 0 || $percent > 100) {
            throw new InvalidArgumentException('Discount must be between 0 and 100 percent.');
        }
        $this->price = round($this->price * (1 - $percent / 100), 2);
    }
}
