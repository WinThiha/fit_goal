<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $profile = $user->profile;

        $today = now()->toDateString();
        $todayLogs = $user->foodLogs()->whereDate('log_date', $today)->get();
        $todayCalories = $todayLogs->sum('total_calories');

        return view('dashboard', [
            'profile'             => $profile,
            'today_calories'      => $todayCalories,
            'daily_calorie_target'=> $profile?->daily_calorie_target ?? 2000,
            'bmi'                 => $profile?->bmi,
            'bmi_category'        => $profile?->bmi_category,
        ]);
    }
}
