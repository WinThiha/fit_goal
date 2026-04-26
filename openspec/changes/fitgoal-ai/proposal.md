## Why

Users need a simple, intelligent tool to track daily calorie intake, set weight goals, and receive personalized diet and exercise guidance — FitGoal AI delivers this as a Laravel web application powered by the Gemini API, with multi-language support for English, Myanmar, and Japanese users.

## What Changes

- New Laravel application built from scratch (no existing codebase)
- User authentication (register, login, logout) via Laravel Breeze/Auth
- User profile management with date-of-birth, weight, height, gender, target weight, target duration, and optional activity level
- Auto-calculated BMI using PHP (not AI)
- Daily calorie needs calculated via Harris-Benedict formula in PHP
- Daily food logging via natural language text or image upload, parsed by Gemini API
- Food log history list grouped by date with per-day calorie totals and detail modal popup
- User profile history snapshots recorded automatically on weight or target weight changes
- On-demand AI suggestions powered by Gemini, reading profile + history + food logs
- Localization with EN / Myanmar / Japanese toggle stored on the user record
- Gemini API prompted to respond in the user's active locale

## Capabilities

### New Capabilities

- `user-auth`: Register, login, logout with Laravel Auth; stores locale preference on users table
- `user-profile`: Profile CRUD with date_of_birth, weight, height, gender, target_weight, target_duration, activity_level; auto BMI and daily calorie target calculation in PHP; profile history snapshot on weight/target change
- `food-logging`: Dual-mode food entry (text or image) sent to Gemini API; AI breakdown shown before saving; multiple entries per day; stores raw_input, input_type, gemini_response JSON, total_calories in daily_food_logs
- `food-history`: History list grouped by log_date showing daily calorie totals; date filter; detail modal showing per-entry Gemini breakdown and day total vs target gap
- `ai-suggestions`: On-demand Gemini call using user profile, profile history (weight trend), and recent food logs; narrative response in user's locale with calorie and exercise recommendations
- `localization`: EN / Myanmar / JP language files under resources/lang; toggle switch in navbar updates users.locale; Gemini prompts include locale instruction

### Modified Capabilities

- None (greenfield project)

## Impact

- **New dependencies**: Laravel (latest), Gemini PHP SDK or HTTP client for Gemini API, Laravel localization
- **Database**: users, user_profiles, user_profile_history, daily_food_logs tables (MySQL)
- **External API**: Google Gemini API (food parsing, image analysis, AI suggestions)
- **No existing code affected** — greenfield build
