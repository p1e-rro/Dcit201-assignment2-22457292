<?php

declare(strict_types=1);

// Ekuban Pierro Kakra, 22457292, Question 2

class Product
{
    public function __construct(
        protected string $name,
        protected float $price,
        private string $sku
    ) {
    }

    final public function getSku(): string
    {
        return $this->sku;
    }

    final public function getPrice(): float
    {
        return $this->price;
    }

    public function applyDiscount(float $percent): void
    {
        if ($percent < 0 || $percent > 100) {
            throw new InvalidArgumentException('Discount must be between 0 and 100.');
        }
        $this->price *= 1 - ($percent / 100);
    }

    public function getSummary(): string
    {
        return $this->name . ' (' . $this->sku . ') - GHS ' . number_format($this->price, 2);
    }
}

class FoodItem extends Product
{
    public function __construct(string $name, float $price, string $sku, private string $expiryDate)
    {
        parent::__construct($name, $price, $sku);
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $expiryDate)) {
            throw new InvalidArgumentException('Expiry date must use Y-m-d format.');
        }
    }

    public function isExpired(string $today): bool
    {
        return $this->expiryDate < $today;
    }

    public function getSummary(): string
    {
        return parent::getSummary() . ' - Expires: ' . $this->expiryDate;
    }
}

class ElectronicItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        protected int $warrantyMonths
    ) {
        parent::__construct($name, $price, $sku);
    }

    public function getSummary(): string
    {
        return parent::getSummary() . ' - Warranty: ' . $this->warrantyMonths . ' months';
    }
}

class SmartPhone extends ElectronicItem
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        int $warrantyMonths,
        private int $storageGb
    ) {
        parent::__construct($name, $price, $sku, $warrantyMonths);
    }

    public function getSummary(): string
    {
        return parent::getSummary() . ' - Storage: ' . $this->storageGb . 'GB';
    }
}

$expiredFood = new FoodItem('Jasmine Rice 5kg', 120.00, 'FD-001', '2025-12-31');
$freshFood = new FoodItem('Tinned Milk', 18.50, 'FD-002', '2027-08-30');
$laptop = new ElectronicItem('Campus Laptop', 4500.00, 'EL-001', 24);
$phone = new SmartPhone('Nova Phone', 2800.00, 'SP-001', 12, 128);

echo $expiredFood->getSummary() . PHP_EOL;
echo $freshFood->getSummary() . PHP_EOL;
echo $laptop->getSummary() . PHP_EOL;
echo $phone->getSummary() . PHP_EOL;

$today = '2026-12-28';
echo 'Jasmine Rice expired: ' . ($expiredFood->isExpired($today) ? 'yes' : 'no') . PHP_EOL;
echo 'Tinned Milk expired: ' . ($freshFood->isExpired($today) ? 'yes' : 'no') . PHP_EOL;

$phone->applyDiscount(10);
echo 'Phone after 10% discount: ' . $phone->getSummary() . PHP_EOL;
echo 'Phone is a SmartPhone: ' . ($phone instanceof SmartPhone ? 'yes' : 'no') . PHP_EOL;
echo 'Phone is a Product: ' . ($phone instanceof Product ? 'yes' : 'no') . PHP_EOL;
echo 'Immediate parent: ' . get_parent_class($phone) . PHP_EOL;
echo 'Grandparent: ' . get_parent_class(get_parent_class($phone)) . PHP_EOL;
