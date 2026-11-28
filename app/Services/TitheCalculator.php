<?php

namespace App\Services;

use App\Models\PlatformSetting;

class TitheCalculator
{
    public function rate(): float
    {
        $value = PlatformSetting::where('setting_key', 'tithe.rate')->value('setting_value');

        return $value === null ? 10.0 : (float) $value;
    }

    public function setRate(float $rate): void
    {
        PlatformSetting::updateOrCreate(
            ['setting_key' => 'tithe.rate'],
            ['setting_value' => (string) min(100, max(0, $rate))]
        );
    }

    public function calculate(float $amount, string $frequency = 'monthly', ?float $rate = null): array
    {
        $monthlyIncome = $this->monthlyIncome($amount, $frequency);
        $effectiveRate = $rate ?? $this->rate();
        $tithe = round($monthlyIncome * ($effectiveRate / 100), 2);

        return [
            'declared_amount' => round($amount, 2),
            'frequency' => $frequency,
            'monthly_income' => round($monthlyIncome, 2),
            'rate' => $effectiveRate,
            'expected_tithe' => $tithe,
            'remaining_income' => round($monthlyIncome - $tithe, 2),
            'note' => 'This is a voluntary estimate. No employer deduction is made without a separate authorized payroll integration.',
        ];
    }

    protected function monthlyIncome(float $amount, string $frequency): float
    {
        return match ($frequency) {
            'weekly' => $amount * 52 / 12,
            'biweekly' => $amount * 26 / 12,
            'quarterly' => $amount / 3,
            'annual' => $amount / 12,
            default => $amount,
        };
    }
}
