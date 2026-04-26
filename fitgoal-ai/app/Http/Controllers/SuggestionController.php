<?php

namespace App\Http\Controllers;

use App\Exceptions\GeminiException;
use App\Services\CalorieCalculator;
use App\Services\GeminiService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SuggestionController extends Controller
{
    public function __construct(
        private GeminiService $gemini,
        private CalorieCalculator $calculator,
    ) {}

    public function generate(Request $request): JsonResponse
    {
        $user = $request->user();
        $profile = $user->profile;

        if (!$profile) {
            return response()->json(['error' => 'Profile not set up.'], 422);
        }

        // Average 14-day calories
        $avg14day = $user->foodLogs()
            ->where('log_date', '>=', now()->subDays(14)->toDateString())
            ->avg('total_calories') ?? 0;

        // Weight trend
        $firstHistory = $user->profileHistory()->orderBy('recorded_at')->first();
        $startingWeight = $firstHistory?->weight_kg ?? $profile->weight_kg;
        $weightChange = round($profile->weight_kg - $startingWeight, 2);

        // Days remaining
        $daysRemaining = max(0, $profile->target_duration_days);

        $context = [
            'age'                  => $profile->age,
            'gender'               => $profile->gender,
            'weight_kg'            => $profile->weight_kg,
            'target_weight_kg'     => $profile->target_weight_kg,
            'height_cm'            => $profile->height_cm,
            'bmi'                  => $profile->bmi,
            'bmi_category'         => $profile->bmi_category,
            'activity_level'       => $profile->activity_level ?? 'sedentary',
            'days_remaining'       => $daysRemaining,
            'daily_calorie_target' => $profile->daily_calorie_target,
            'tdee'                 => $this->calculator->calculateTdee($profile),
            'avg_14day_calories'   => round($avg14day, 0),
            'starting_weight'      => $startingWeight,
            'weight_change'        => $weightChange,
        ];

        try {
            $suggestion = $this->gemini->generateSuggestions($user, $context);
            return response()->json(['suggestion' => $suggestion]);
        } catch (GeminiException $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
