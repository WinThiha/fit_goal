## 1. Project Scaffolding

- [x] 1.1 Create new Laravel project via `composer create-project laravel/laravel fitgoal-ai`
- [x] 1.2 Configure `.env` with MySQL database credentials and APP_KEY
- [x] 1.3 Add Gemini API key to `.env` as `GEMINI_API_KEY`
- [x] 1.4 Install Laravel Breeze for authentication scaffolding (`composer require laravel/breeze --dev` then `php artisan breeze:install blade`)
- [x] 1.5 Set up `resources/lang/en`, `resources/lang/my`, `resources/lang/ja` directories with base translation files (messages.php, auth.php, navigation.php, profile.php, food.php, suggestions.php)

## 2. Database Migrations

- [x] 2.1 Add `locale` column (enum: en/my/ja, default: en) to the `users` table migration
- [x] 2.2 Create migration for `user_profiles` table: id, user_id (FK), date_of_birth (date), gender (enum: male/female), weight_kg (decimal 5,2), height_cm (decimal 5,2), target_weight_kg (decimal 5,2), target_duration_days (int), activity_level (enum: sedentary/lightly_active/moderately_active/very_active/extra_active, nullable), daily_calorie_target (decimal 8,2), timestamps
- [x] 2.3 Create migration for `user_profile_history` table: id, user_id (FK), date_of_birth, gender, weight_kg, height_cm, target_weight_kg, target_duration_days, activity_level, daily_calorie_target, recorded_at (timestamp)
- [x] 2.4 Create migration for `daily_food_logs` table: id, user_id (FK), log_date (date), raw_input (text), input_type (enum: text/image), image_path (varchar, nullable), gemini_response (json), total_calories (decimal 8,2), timestamps
- [x] 2.5 Run `php artisan migrate` and verify all tables created correctly

## 3. Models and Relationships

- [x] 3.1 Update `User` model: add `locale` to `$fillable`; add `hasOne(UserProfile)` and `hasMany(DailyFoodLog)` and `hasMany(UserProfileHistory)` relationships
- [x] 3.2 Create `UserProfile` model: `$fillable` with all profile fields; `belongsTo(User)`; add computed `getBmiAttribute()` and `getBmiCategoryAttribute()` accessors; add `getAgeAttribute()` accessor using `Carbon::parse($this->date_of_birth)->age`
- [x] 3.3 Create `UserProfileHistory` model: `$fillable` with all snapshot fields; `belongsTo(User)`; disable auto-timestamps (use `recorded_at` only)
- [x] 3.4 Create `DailyFoodLog` model: `$fillable` with all log fields; `belongsTo(User)`; add `getGeminiItemsAttribute()` to decode gemini_response JSON
- [x] 3.5 Create `UserProfile` observer (`UserProfileObserver`): in `saving()` hook, check if `weight_kg` or `target_weight_kg` is dirty; if so, write snapshot to `user_profile_history` before saving; register observer in `AppServiceProvider`

## 4. Service Classes

- [x] 4.1 Create `App\Services\CalorieCalculator` with methods: `calculateBmi(float $weightKg, float $heightCm): float`, `calculateTdee(UserProfile $profile): float` (Harris-Benedict + activity multiplier), `calculateRequiredDailyDeficit(UserProfile $profile): float` (goal feasibility math)
- [x] 4.2 Create `App\Services\GeminiService` with methods: `parseTextFood(string $text, string $locale): array`, `parseImageFood(string $imagePath, string $locale): array`, `generateSuggestions(User $user, array $context): string`; all methods build prompts with locale instruction, call Gemini API via HTTP client, parse and validate JSON response, throw `GeminiException` on failure
- [x] 4.3 Write Gemini prompt templates as private methods in `GeminiService`: food parsing prompt (enforces JSON schema with items array + total_calories), suggestion prompt (includes all context fields from design D9)

## 5. Authentication

- [x] 5.1 Verify Breeze-generated register, login, logout routes and controllers work correctly
- [x] 5.2 Modify registration controller to set `locale = 'en'` as default on user creation
- [x] 5.3 Add middleware to redirect users without a completed profile to profile setup (apply to all routes except auth and profile-setup routes)

## 6. User Profile Feature

- [x] 6.1 Create `ProfileController` with methods: `create()` (show setup form for new users), `store()` (validate + save new profile, compute and store daily_calorie_target via CalorieCalculator), `edit()` (show edit form), `update()` (validate + save changes, recompute daily_calorie_target)
- [x] 6.2 Create `resources/views/profile/create.blade.php`: form with date_of_birth (date picker), gender (radio), weight_kg, height_cm, target_weight_kg, target_duration_days, activity_level (select, optional)
- [x] 6.3 Create `resources/views/profile/edit.blade.php`: same form pre-populated with current values; add weight history section listing `user_profile_history` records chronologically
- [x] 6.4 Add profile routes: `GET /profile/setup` → `ProfileController@create`, `POST /profile/setup` → `ProfileController@store`, `GET /profile/edit` → `ProfileController@edit`, `PUT /profile` → `ProfileController@update`

## 7. Dashboard

- [x] 7.1 Create `DashboardController` with `index()`: load user profile + today's food logs; compute today's total calories; pass daily_calorie_target, today_calories, bmi, bmi_category to view
- [x] 7.2 Create `resources/views/dashboard.blade.php`: show BMI card, today's calorie progress (eaten vs target with progress bar), Get AI Tips button
- [x] 7.3 Add dashboard route `GET /dashboard` → `DashboardController@index` as the post-login redirect

## 8. Food Logging Feature

- [x] 8.1 Create `FoodLogController` with methods: `create()` (show log form), `analyze()` (POST: call GeminiService, return JSON breakdown for preview), `store()` (POST: save confirmed log entry)
- [x] 8.2 Create `resources/views/food/create.blade.php`: tab toggle (Text / Image), textarea for text mode, file upload for image mode, Analyze button; result confirmation section (hidden until analysis returns); Save and Cancel buttons in confirmation section
- [x] 8.3 Implement JavaScript for the food log page: tab switching, AJAX call to `analyze` endpoint, render breakdown table from JSON response, show confirmation section, handle Cancel (reset form), image client-side resize to max 1024px before upload using Canvas API
- [x] 8.4 Add food log routes: `GET /food/log` → `FoodLogController@create`, `POST /food/analyze` → `FoodLogController@analyze`, `POST /food/log` → `FoodLogController@store`
- [x] 8.5 Handle image storage: save uploaded image to `storage/app/public/food-images/` with unique filename; store relative path in `daily_food_logs.image_path`

## 9. Food History Feature

- [x] 9.1 Create `FoodHistoryController` with `index()`: query daily_food_logs grouped by log_date with sum of total_calories; support date filter via query string; paginate results
- [x] 9.2 Create `resources/views/food/history.blade.php`: list of date rows (date + total calories + View Details button), date filter input, pagination controls
- [x] 9.3 Add `detail()` method to `FoodHistoryController`: accept `log_date` parameter, return all daily_food_logs for that date with decoded gemini_response items; used by modal via AJAX or Blade modal include
- [x] 9.4 Create detail modal component `resources/views/components/food-detail-modal.blade.php`: per-entry sections showing input type badge, food item list with calories, entry subtotal; modal footer showing day total, daily_calorie_target, and gap
- [x] 9.5 Add history routes: `GET /food/history` → `FoodHistoryController@index`, `GET /food/history/{date}` → `FoodHistoryController@detail`

## 10. AI Suggestions Feature

- [x] 10.1 Create `SuggestionController` with `generate()` (POST): build context array (current profile, TDEE, average 14-day intake from food logs, weight trend from profile history, goal feasibility from CalorieCalculator), call `GeminiService::generateSuggestions()`, return suggestion text as JSON
- [x] 10.2 Add JavaScript on dashboard to call suggestion endpoint on button click, show loading spinner, render returned suggestion text in a styled card below the button
- [x] 10.3 Add suggestion route: `POST /suggestions/generate` → `SuggestionController@generate`

## 11. Localization Feature

- [x] 11.1 Populate `resources/lang/en/*.php` with all translation keys for labels, navigation, validation messages, and UI text
- [x] 11.2 Populate `resources/lang/my/*.php` with Myanmar translations for all keys
- [x] 11.3 Populate `resources/lang/ja/*.php` with Japanese translations for all keys
- [x] 11.4 Create `LocaleController` with `update()` (PATCH): validate locale is one of en/my/ja, update `auth()->user()->locale`, set `App::setLocale()`, return JSON success
- [x] 11.5 Add locale middleware `SetLocale` that reads `auth()->user()->locale` on every request and calls `App::setLocale()`; register in the web middleware group
- [x] 11.6 Add language toggle to the main navigation layout (three buttons: EN / MY / JP); wire AJAX call to `LocaleController@update` on click; highlight active locale
- [x] 11.7 Add locale route: `PATCH /locale` → `LocaleController@update`
- [x] 11.8 Replace all hardcoded UI strings in Blade views with `__('key')` translation calls
## 12. Navigation and Layout

- [x] 12.1 Create main authenticated layout `resources/views/layouts/app.blade.php` with navbar (logo, nav links: Dashboard / Log Food / History / Profile / Logout), language toggle, and content slot
- [x] 12.2 Ensure all authenticated views extend `layouts.app`
- [x] 12.3 Add active state styling to nav links based on current route

## 12. Navigation and Layout

- [ ] 12.1 Create main authenticated layout `resources/views/layouts/app.blade.php` with navbar (logo, nav links: Dashboard / Log Food / History / Profile / Logout), language toggle, and content slot
- [ ] 12.2 Ensure all authenticated views extend `layouts.app`
- [ ] 12.3 Add active state styling to nav links based on current route

## 13. Final Verification

- [x] 13.1 Test full registration → profile setup → dashboard flow
- [x] 13.2 Test food logging: text mode with analysis preview, save, and history display
- [x] 13.3 Test food logging: image mode upload, analysis preview, save, and history detail modal
- [x] 13.4 Test profile update: weight change triggers history snapshot; verify on profile edit page
- [x] 13.5 Test AI suggestions: verify correct context is built and suggestion renders in UI
- [x] 13.6 Test locale switching: EN → MY → JP; verify UI strings and Gemini response language change
- [x] 13.7 Verify unauthenticated redirect to login on all protected routes
- [x] 13.8 Verify users without profile are redirected to profile setup
