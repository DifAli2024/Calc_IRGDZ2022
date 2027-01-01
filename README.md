# Calc_IRGDZ2022

An independent PHP package for calculating Algerian Income Tax (IRG).

## Features

- Calculate IRG from a numeric salary.
- Calculate IRG from a text input.
- Format calculation results to two decimal places.
- Independent of Laravel.
- Composer package with PSR-4 autoloading.

## Installation

This package is currently hosted in a private GitHub repository and is not published on Packagist.

It can be integrated into PHP projects through Composer.

## Usage

Import the calculator:

```php
use Calcirg\CalcIrgdz2022\IrgCalculator;
```

### 1. Calculate IRG

```php
$result = IrgCalculator::calculate(50000);

echo $result;
```

### 2. Calculate IRG from text

```php
$result = IrgCalculator::calculateFromText('50000');

echo $result;
```

### 3. Format the result

```php
$result = IrgCalculator::format2(5800);

echo $result; // 5800.00
```

## Testing

This package uses PHPUnit.

Run the tests with:

```bash
vendor/bin/phpunit
```

## Project Structure

```text
Calc_IRGDZ2022/
├── src/
│   └── IrgCalculator.php
├── tests/
│   └── IrgCalculatorTest.php
├── composer.json
├── composer.lock
├── phpunit.xml
└── README.md
```

## License

MIT