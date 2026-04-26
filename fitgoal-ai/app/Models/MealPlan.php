<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MealPlan extends Model
{
    protected $fillable = [
        'user_id',
        'locale',
        'plan_data',
    ];

    protected $casts = [
        'plan_data' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
