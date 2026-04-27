<?php

namespace App\Http\Controllers;

use App\Services\CalorieCalculator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserProfileController extends Controller
{
    public function __construct(private CalorieCalculator $calculator) {}

    /**
     * Show profile setup form for new users.
     */
    public function create(): View
    {
        return view('profile.create');
    }

    /**
     * Store a new profile.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'date_of_birth'        => ['required', 'date', 'before:today'],
            'gender'               => ['required', 'in:male,female'],
            'weight_kg'            => ['required', 'numeric', 'min:20', 'max:300'],
            'height_cm'            => ['required', 'numeric', 'min:50', 'max:250'],
            'target_weight_kg'     => ['required', 'numeric', 'min:20', 'max:300'],
            'target_duration_days' => ['required', 'integer', 'min:7', 'max:730'],
            'activity_level'       => ['nullable', 'in:sedentary,lightly_active,moderately_active,very_active,extra_active'],
        ]);

        // Calculate daily calorie target before inserting so the column is populated on creation
        $tempProfile = new \App\Models\UserProfile($data);
        $data['daily_calorie_target'] = $this->calculator->calculateRequiredDailyDeficit($tempProfile);

        $profile = $request->user()->profile()->create($data);

        return redirect()->route('dashboard')->with('success', __('profile.profile_updated'));
    }

    /**
     * Show profile edit form.
     */
    public function edit(Request $request): View
    {
        $profile = $request->user()->profile ?? new \App\Models\UserProfile();
        $history = $profile->exists
            ? $request->user()->profileHistory()->orderBy('recorded_at', 'desc')->get()
            : collect();

        return view('profile.health-edit', compact('profile', 'history'));
    }

    /**
     * Update the profile.
     */
    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'date_of_birth'        => ['required', 'date', 'before:today'],
            'gender'               => ['required', 'in:male,female'],
            'weight_kg'            => ['required', 'numeric', 'min:20', 'max:300'],
            'height_cm'            => ['required', 'numeric', 'min:50', 'max:250'],
            'target_weight_kg'     => ['required', 'numeric', 'min:20', 'max:300'],
            'target_duration_days' => ['required', 'integer', 'min:7', 'max:730'],
            'activity_level'       => ['nullable', 'in:sedentary,lightly_active,moderately_active,very_active,extra_active'],
        ]);

        $profile = $request->user()->profile;
        $profile->fill($data);

        // Recompute daily calorie target
        $profile->daily_calorie_target = $this->calculator->calculateRequiredDailyDeficit($profile);
        $profile->save();

        return redirect()->route('profile.health.edit')->with('success', __('profile.profile_updated'));
    }
}
