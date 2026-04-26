<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DailyFoodLog extends Model
{
    protected $fillable = [
        'user_id',
        'log_date',
        'raw_input',
        'input_type',
        'image_path',
        'gemini_response',
        'total_calories',
    ];

    protected $casts = [
        'gemini_response' => 'array',
        'log_date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getGeminiItemsAttribute(): array
    {
        return $this->gemini_response['items'] ?? [];
    }
}
