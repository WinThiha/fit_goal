<?php

namespace App\Http\Controllers;

use App\Exceptions\GeminiException;
use App\Models\MealPlan;
use App\Services\GeminiService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MealPlanController extends Controller
{
    public function __construct(private GeminiService $gemini) {}

    public function index(Request $request): View
    {
        $mealPlan = $request->user()->latestMealPlan;
        return view('meal-plan.index', compact('mealPlan'));
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();

        try {
            $planData = $this->gemini->generateMealPlan($user);
        } catch (GeminiException $e) {
            return back()->with('meal_plan_error', __('meal_plan.errors.generation_failed'));
        }

        MealPlan::create([
            'user_id'   => $user->id,
            'locale'    => app()->getLocale(),
            'plan_data' => $planData,
        ]);

        return back()->with('meal_plan_status', 'meal_plan_generated');
    }
}
