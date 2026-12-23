<?php

declare(strict_types=1);

namespace App\Utils;

use Brick\Math\BigDecimal;
use Brick\Math\BigNumber;
use Brick\Math\RoundingMode;

final class Money
{
    private const int SCALE_PRINT = 2;
    private const int SCALE_DIV = 8;
    private const RoundingMode ROUNDING = RoundingMode::HalfUp;

    private BigDecimal $value;

    public function __construct(self|BigNumber|int|float|string $value = '0')
    {
        $this->value = BigDecimal::of(self::normalize($value));
    }

    private static function normalize(self|BigNumber|int|float|string $value): BigNumber|int|string
    {
        if ($value instanceof self) {
            return $value->value;
        }

        return is_float($value) ? (string) $value : $value;
    }

    public function plus(self|BigNumber|int|float|string $that): self
    {
        return new self($this->value->plus(self::normalize($that)));
    }

    public function minus(self|BigNumber|int|float|string $that): self
    {
        return new self($this->value->minus(self::normalize($that)));
    }

    public function div(self|BigNumber|int|float|string $that): self
    {
        return new self($this->value->dividedBy(self::normalize($that), self::SCALE_DIV, self::ROUNDING));
    }

    public function mul(self|BigNumber|int|float|string $that): self
    {
        return new self($this->value->multipliedBy(self::normalize($that)));
    }

    public function isPositive(): bool
    {
        return $this->value->isPositive();
    }

    public function isZero(): bool
    {
        return $this->value->isZero();
    }

    public function isLessThan(self|BigNumber|int|float|string $that): bool
    {
        return $this->value->isLessThan(self::normalize($that));
    }

    public function isGreaterThan(self|BigNumber|int|float|string $that): bool
    {
        return $this->value->isGreaterThan(self::normalize($that));
    }

    public function int(): int
    {
        return $this->value
            ->toScale(0, self::ROUNDING)
            ->toInt();
    }

    public function str(): string
    {
        return $this->value
            ->toScale(self::SCALE_PRINT, self::ROUNDING)
            ->toString();
    }

    public function __toString(): string
    {
        return $this->str();
    }
}
