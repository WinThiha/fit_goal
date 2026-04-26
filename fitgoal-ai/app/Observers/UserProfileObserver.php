<?php

namespace App\Observers;

use App\Models\UserProfile;
use App\Models\UserProfileHistory;
use Carbon\Carbon;

class UserProfileObserver
{
    /**
     * Handle the UserProfile "saving" event.
     * Write snapshot to user_profile_history when weight_kg or target_weight_kg changes.
     */
    public function saving(UserProfile $userProfile): void
    {
        if ($userProfile->exists && ($userProfile->isDirty('weight_kg') || $userProfile->isDirty('target_weight_kg'))) {
            UserProfileHistory::create([
                'user_id'              => $userProfile->user_id,
                'date_of_birth'        => $userProfile->date_of_birth,
                'gender'               => $userProfile->gender,
                'weight_kg'            => $userProfile->getOriginal('weight_kg'),
                'height_cm'            => $userProfile->height_cm,
                'target_weight_kg'     => $userProfile->getOriginal('target_weight_kg'),
                'target_duration_days' => $userProfile->target_duration_days,
                'activity_level'       => $userProfile->activity_level,
                'daily_calorie_target' => $userProfile->daily_calorie_target,
                'recorded_at'          => Carbon::now(),
            ]);
        }
    }

    public function created(UserProfile $userProfile): void {}
    public function updated(UserProfile $userProfile): void {}
    public function deleted(UserProfile $userProfile): void {}
    public function restored(UserProfile $userProfile): void {}
    public function forceDeleted(UserProfile $userProfile): void {}
}
