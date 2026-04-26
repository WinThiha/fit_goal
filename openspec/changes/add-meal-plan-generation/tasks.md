## 1. Database & Model

- [x] 1.1 Create migration `create_meal_plans_table` with columns: `id`, `user_id` (FK → users, cascade delete), `locale` (string, e.g. en/my/ja), `plan_data` (json), `timestamps`
- [ ] 1.2 Run migration locally and verify schema
- [x] 1.3 Create `app/Models/MealPlan.php` with `$fillable = ['user_id', 'locale', 'plan_data']` and `$casts = ['plan_data' => 'array']`
- [x] 1.4 Add `mealPlans()` `hasMany` relation to `app/Models/User.php`
- [x] 1.5 Add a convenience accessor or scope on `User` (or query inline) to fetch the latest plan ordered by `created_at desc`

## 2. GeminiService Refactor & New Method

- [x] 2.1 Extract a private `callGeminiJson(string $prompt): array` helper in `app/Services/GeminiService.php` that wraps the existing call + markdown-fence stripping + `json_decode` validation
- [x] 2.2 Refactor `parseTextFood()` to use `callGeminiJson()` (behaviour byte-for-byte identical)
- [x] 2.3 Refactor `parseImageFood()` to use `callGeminiJson()` (behaviour byte-for-byte identical)
- [ ] 2.4 Manually verify existing food parsing (text + image) still works after refactor
- [x] 2.5 Add public `generateMealPlan(User $user): array` that builds a prompt from the user's profile (calorie target, weight direction, activity level, age, gender), injects locale instruction via existing `getLocaleInstruction()`, and calls `callGeminiJson()`
- [x] 2.6 Specify in the prompt: 7 days Mon–Sun, breakfast/lunch/dinner each with `name` + `calories`, daily `total`, daily total within ~10% of `daily_calorie_target`, locale-appropriate cuisine, JSON-only response with the exact key shape from design.md

## 3. Controller & Route

- [x] 3.1 Create `app/Http/Controllers/MealPlanController.php` with a `store(Request $request)` action
- [x] 3.2 In `store()`: resolve auth user, call `GeminiService::generateMealPlan()`, persist a new `MealPlan` row with `user_id`, current `app()->getLocale()`, and the returned array
- [x] 3.3 Wrap the Gemini call in try/catch; on failure flash a localized `meal_plan.errors.generation_failed` message and redirect back without inserting
- [x] 3.4 Add `POST /profile/meal-plan` route in `routes/web.php` named `profile.meal-plan.store`, behind `auth` middleware, pointing to `MealPlanController@store`

## 4. UI

- [x] 4.1 Create `resources/views/profile/partials/meal-plan.blade.php` that takes the latest `MealPlan` (nullable)
- [x] 4.2 Render empty state when no plan: heading + "Generate Meal Plan" button POSTing to `profile.meal-plan.store`
- [x] 4.3 Render plan state: 7 day cards (Mon–Sun), each showing breakfast/lunch/dinner with name + calories and a daily total; show generation timestamp; show "Regenerate" button POSTing to the same route
- [x] 4.4 Show flash success/error messages from the controller
- [x] 4.5 Include the partial in `resources/views/profile/edit.blade.php`, passing the latest plan
- [x] 4.6 Style with existing Tailwind conventions used by other profile partials

## 5. Localization

- [x] 5.1 Create `resources/lang/en/meal_plan.php` with keys for: title, empty_state, generate_button, regenerate_button, generated_at, days (mon–sun), meal labels (breakfast/lunch/dinner), calories_unit, daily_total, errors.generation_failed
- [x] 5.2 Create `resources/lang/my/meal_plan.php` with Burmese translations
- [x] 5.3 Create `resources/lang/ja/meal_plan.php` with Japanese translations

## 6. Verification

- [ ] 6.1 Manually generate a plan as an `en` user; confirm row inserted, plan rendered, calories near target
- [ ] 6.2 Switch locale to `my`, regenerate; confirm new row with `locale = "my"` and Burmese meal names
- [ ] 6.3 Switch locale to `ja`, regenerate; confirm new row with `locale = "ja"` and Japanese meal names
- [ ] 6.4 Switch locale back to `en`; confirm the latest (Japanese) plan still displays in Japanese while the surrounding chrome shows English labels
- [ ] 6.5 Force a Gemini failure (e.g. temporarily break the API key) and confirm error flash appears with no new row
- [ ] 6.6 Delete a test user and verify their `meal_plans` rows are removed via cascade
- [ ] 6.7 Verify food parsing (text + image) still works end-to-end after the `callGeminiJson` refactor
