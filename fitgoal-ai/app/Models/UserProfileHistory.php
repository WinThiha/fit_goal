<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserProfileHistory extends Model
{
    protected $table = 'user_profile_history';

    public $timestamps = false;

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
        'recorded_at',
    ];

    protected $casts = [
        'recorded_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
