<?php

namespace App\Services;

use App\Models\UserProfile;
use Carbon\Carbon;

class CalorieCalculator
{
    /**
     * Calculate BMI.
     */
    public function calculateBmi(float $weightKg, float $heightCm): float
    {
        $heightM = $heightCm / 100;
        return round($weightKg / ($heightM * $heightM), 1);
    }

    /**
     * Calculate Total Daily Energy Expenditure (TDEE) using Harris-Benedict formula.
     */
    public function calculateTdee(UserProfile $profile): float
    {
        $age = Carbon::parse($profile->date_of_birth)->age;
        $weight = (float) $profile->weight_kg;
        $height = (float) $profile->height_cm;

        if ($profile->gender === 'male') {
            $bmr = 66.5 + (13.75 * $weight) + (5.003 * $height) - (6.75 * $age);
        } else {
            $bmr = 655.1 + (9.563 * $weight) + (1.850 * $height) - (4.676 * $age);
        }

        $activityMultipliers = [
            'sedentary'          => 1.2,
            'lightly_active'     => 1.375,
            'moderately_active'  => 1.55,
            'very_active'        => 1.725,
            'extra_active'       => 1.9,
        ];

        $multiplier = $activityMultipliers[$profile->activity_level ?? 'sedentary'] ?? 1.2;

        return round($bmr * $multiplier, 2);
    }

    /**
     * Calculate the required daily calorie deficit to meet the weight goal.
     * Returns the recommended daily calorie intake (TDEE minus deficit).
     */
    public function calculateRequiredDailyDeficit(UserProfile $profile): float
    {
        $tdee = $this->calculateTdee($profile);
        $weightDiffKg = (float) $profile->weight_kg - (float) $profile->target_weight_kg;
        $days = max(1, (int) $profile->target_duration_days);

        // 7700 kcal ≈ 1 kg of body fat
        $totalDeficit = $weightDiffKg * 7700;
        $dailyDeficit = $totalDeficit / $days;

        // Cap deficit at 1000 kcal/day for safety; minimum intake 1200 kcal
        $dailyDeficit = min($dailyDeficit, 1000);
        $recommended = max(1200, $tdee - $dailyDeficit);

        return round($recommended, 2);
    }
}
