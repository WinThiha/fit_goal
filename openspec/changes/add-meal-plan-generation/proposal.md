## Why

The app already tracks calories, weight goals, and activity level, but stops short of telling users what to actually eat. An AI-generated, locale-aware 7-day meal plan turns the existing profile data into concrete, daily guidance — closing the gap between "your target is 1800 kcal" and "here's what to eat on Monday."

## What Changes

- Add a persisted `meal_plans` table that stores one row per generated plan (per user, per locale, with full plan JSON).
- Add `MealPlanController` with a single `store` action that generates and saves a new plan.
- Extend `GeminiService` with a public `generateMealPlan(User $user): array` method.
- Add a private `callGeminiJson(string $prompt): array` helper inside `GeminiService` that wraps the existing markdown-stripping + JSON validation logic; refactor food parsing to use it.
- Add a "Meal Plan" partial to the profile edit page showing the latest plan and a Generate / Regenerate button.
- Add `meal_plan` translation files for `en`, `my`, `ja`.
- Generated plans are locale-aware (Myanmar / Japanese / generic cuisine) and respect the user's `daily_calorie_target`, weight direction, activity level, age, and gender.

## Capabilities

### New Capabilities
- `meal-plan`: AI-generated 7-day (Mon–Sun) meal plans with per-meal calorie targets, persisted per user, regenerable on demand, and tailored to user profile + locale.

### Modified Capabilities
<!-- None — no existing spec requirements are changing. The Gemini refactor (callGeminiJson) is an internal implementation detail, not a spec-level behaviour change. -->

## Impact

- **New code**: `database/migrations/..._create_meal_plans_table.php`, `app/Models/MealPlan.php`, `app/Http/Controllers/MealPlanController.php`, `resources/views/profile/partials/meal-plan.blade.php`, `resources/lang/{en,my,ja}/meal_plan.php`.
- **Modified code**: `app/Services/GeminiService.php` (new method + private helper, refactor existing `parseTextFood` / `parseImageFood` to share helper), `app/Models/User.php` (add `mealPlans` relation), `routes/web.php` (POST `/profile/meal-plan`), `resources/views/profile/edit.blade.php` (include partial).
- **External dependencies**: Continues to rely on the existing Gemini API integration — no new packages.
- **Data**: Plans accumulate over time (one row per regeneration). No retention policy in this change.
