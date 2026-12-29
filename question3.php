<?php

declare(strict_types=1);

// Ekuban Pierro Kakra, 22457292, Question 3

enum Network: string
{
    case MTN = 'MTN';
    case Telecel = 'Telecel';
    case AirtelTigo = 'AirtelTigo';
}

interface PaymentMethod
{
    public function getName(): string;
    public function getFee(float $amount): float;
}

final class MobileMoney implements PaymentMethod
{
    public function __construct(private Network $network, private string $phone)
    {
        if (!preg_match('/^0\d{9}$/', $phone)) {
            throw new InvalidArgumentException('Mobile money phone must be 10 digits starting with 0.');
        }
    }

    public function getName(): string
    {
        return $this->network->value . ' Mobile Money (' . substr($this->phone, -4) . ')';
    }

    public function getFee(float $amount): float
    {
        return round($amount * 0.01, 2);
    }
}

final class CardPayment implements PaymentMethod
{
    public function __construct(private string $cardNumber)
    {
    }

    public function getName(): string
    {
        return 'Card ending ' . substr($this->cardNumber, -4);
    }

    public function getFee(float $amount): float
    {
        return round($amount * 0.025, 2);
    }
}

final class CashPayment implements PaymentMethod
{
    public function getName(): string
    {
        return 'Cash';
    }

    public function getFee(float $amount): float
    {
        return 0.0;
    }
}

final class BankTransfer implements PaymentMethod
{
    public function __construct(private string $bankName)
    {
    }

    public function getName(): string
    {
        return $this->bankName . ' Bank Transfer';
    }

    public function getFee(float $amount): float
    {
        return 3.50;
    }
}

function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);
    $total = $amount + $fee;
    return 'Amount: GHS ' . number_format($amount, 2)
        . ' | Method: ' . $method->getName()
        . ' | Fee: GHS ' . number_format($fee, 2)
        . ' | Total: GHS ' . number_format($total, 2);
}

$methods = [
    new MobileMoney(Network::MTN, '0241234567'),
    new CardPayment('4123456789019876'),
    new CashPayment(),
    new BankTransfer('GCB'),
];

$totalFees = 0.0;
foreach ($methods as $method) {
    echo checkout($method, 200.00) . PHP_EOL;
    $totalFees += $method->getFee(200.00);
}
echo 'Total fees: GHS ' . number_format($totalFees, 2) . PHP_EOL;

try {
    new MobileMoney(Network::Telecel, '12345');
} catch (InvalidArgumentException $error) {
    echo 'Invalid phone rejected: ' . $error->getMessage() . PHP_EOL;
}
