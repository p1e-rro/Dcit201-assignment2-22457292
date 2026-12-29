<?php

declare(strict_types=1);

// Ekuban Pierro Kakra, 22457292, Question 1

final class StudentRecord
{
    private array $scores = [];
    private string $name = '';

    public function __construct(
        public readonly string $studentId,
        string $name
    ) {
        if (!preg_match('/^\d{8}$/', $studentId)) {
            throw new InvalidArgumentException('Student ID must be exactly 8 digits.');
        }
        $this->setName($name);
    }

    public function setName(string $name): void
    {
        $name = trim($name);
        if ($name === '') {
            throw new InvalidArgumentException('Name cannot be empty.');
        }
        $this->name = $name;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function addScore(string $courseCode, float $score): bool
    {
        if (!preg_match('/^[A-Z]{4} \d{3}$/', $courseCode)
            || $score < 0 || $score > 100
            || isset($this->scores[$courseCode])) {
            return false;
        }
        $this->scores[$courseCode] = $score;
        return true;
    }

    public function getScore(string $courseCode): ?float
    {
        return $this->scores[$courseCode] ?? null;
    }

    public function getCourseCount(): int
    {
        return count($this->scores);
    }

    public function getAverage(): float
    {
        if ($this->scores === []) {
            return 0.0;
        }
        return round(array_sum($this->scores) / count($this->scores), 2);
    }

    public function getGrade(string $courseCode): string
    {
        $score = $this->getScore($courseCode);
        if ($score === null) {
            return 'N/A';
        }
        return match (true) {
            $score >= 80 => 'A',
            $score >= 75 => 'B+',
            $score >= 70 => 'B',
            $score >= 65 => 'C+',
            $score >= 60 => 'C',
            $score >= 55 => 'D+',
            $score >= 50 => 'D',
            $score >= 45 => 'E',
            default => 'F',
        };
    }
}

$record = new StudentRecord('22457292', 'Ekuban Pierro Kakra');
echo "Valid score DCIT 201: " . ($record->addScore('DCIT 201', 82.5) ? 'added' : 'rejected') . PHP_EOL;
echo "Valid score DCIT 203: " . ($record->addScore('DCIT 203', 76.0) ? 'added' : 'rejected') . PHP_EOL;
echo "Above 100: " . ($record->addScore('DCIT 205', 101.0) ? 'added' : 'rejected') . PHP_EOL;
echo "Duplicate: " . ($record->addScore('DCIT 201', 90.0) ? 'added' : 'rejected') . PHP_EOL;
echo "Bad course code: " . ($record->addScore('dcit 201', 88.0) ? 'added' : 'rejected') . PHP_EOL;
echo "Course count: " . $record->getCourseCount() . PHP_EOL;
echo "Average: " . number_format($record->getAverage(), 2) . PHP_EOL;
echo "DCIT 201 grade: " . $record->getGrade('DCIT 201') . PHP_EOL;
echo "DCIT 203 grade: " . $record->getGrade('DCIT 203') . PHP_EOL;
echo "Unknown grade: " . $record->getGrade('DCIT 999') . PHP_EOL;

try {
    $record->setName('   ');
} catch (InvalidArgumentException $error) {
    echo 'Empty name rejected: ' . $error->getMessage() . PHP_EOL;
}

try {
    echo $record->scores;
} catch (Error $error) {
    echo '$scores access rejected: ' . $error->getMessage() . PHP_EOL;
}

try {
    $record->studentId = '99999999';
} catch (Error $error) {
    echo '$studentId change rejected: ' . $error->getMessage() . PHP_EOL;
}
