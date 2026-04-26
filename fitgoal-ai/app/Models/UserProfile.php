<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class UserProfile extends Model
{
    protected $fillable = [
        'user_id',
        'date_of_birth',
        'gender',
        'weight_kg',
        'height_cm',
        'target_weight_kg',
        'target_duration_days',
        'activity_level',
        'daily_calorie_target',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getBmiAttribute(): float
    {
        $heightM = $this->height_cm / 100;
        return round($this->weight_kg / ($heightM * $heightM), 1);
    }

    public function getBmiCategoryAttribute(): string
    {
        $bmi = $this->bmi;
        if ($bmi < 18.5) return 'Underweight';
        if ($bmi < 25.0) return 'Normal weight';
        if ($bmi < 30.0) return 'Overweight';
        return 'Obese';
    }

    public function getAgeAttribute(): int
    {
        return Carbon::parse($this->date_of_birth)->age;
    }
}
