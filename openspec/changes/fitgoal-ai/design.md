## Context

FitGoal AI is a greenfield Laravel application. There is no existing codebase to migrate. The application targets users in Myanmar, Japan, and English-speaking regions who want to track calorie intake and receive AI-powered diet/exercise guidance. The primary external dependency is the Google Gemini API for food parsing (text and image) and AI suggestion generation.

## Goals / Non-Goals

**Goals:**
- Full Laravel MVC application with Blade templates and MySQL
- Deterministic calorie/BMI math in PHP; Gemini used only for food parsing and narrative suggestions
- Single-table food log design — no centralized food catalogue, calories stored per log entry
- Profile history snapshots on weight or target weight changes (not on every edit)
- Multi-language support: EN, Myanmar (my), Japanese (ja) — stored per user, applied globally

**Non-Goals:**
- Mobile app or API-only mode (Blade-rendered web only)
- Social/sharing features
- Paid plans or subscription logic
- Offline mode or PWA
- Exercise logging (only exercise *suggestions*, not tracking)
- Barcode scanning

## Decisions

### D1: No centralized `foods` table
**Decision:** Store food data as JSON inside `daily_food_logs.gemini_response`. No `foods` or `daily_food_items` tables.
**Rationale:** Gemini returns estimates, not authoritative nutrition data. A food catalogue implies false precision and requires deduplication logic. Storing the raw Gemini JSON per log entry is simpler, auditable, and sufficient for history display.
**Alternative considered:** foods + daily_food_items relational model. Rejected — over-engineered for AI-estimated data.

### D2: No `ai_suggestions` table
**Decision:** AI suggestions are generated on-demand and displayed in the UI; not persisted.
**Rationale:** Suggestions are derived state — they can be regenerated at any time from profile + logs. Caching them adds write complexity and staleness risk.
**Alternative considered:** Cache suggestions with a `generated_at` TTL. Rejected — adds complexity without clear user benefit.

### D3: Harris-Benedict formula in PHP for calorie targets
**Decision:** BMI and daily calorie need (TDEE) calculated in a PHP service class, not via Gemini.
**Rationale:** These are deterministic formulas. Using Gemini for math is expensive, slow, and non-deterministic.
**Formula:**
- BMI = weight_kg / (height_m²)
- BMR (male): 66.5 + (13.75 × kg) + (5.003 × cm) − (6.75 × age)
- BMR (female): 655.1 + (9.563 × kg) + (1.850 × cm) − (4.676 × age)
- TDEE = BMR × activity_factor (1.2–1.9)
- Age derived from `date_of_birth` via Carbon at calculation time

### D4: date_of_birth instead of age column
**Decision:** Store `date_of_birth` (date) in `user_profiles` instead of an `age` integer.
**Rationale:** Age is a derived value that becomes stale. DOB is immutable and age can always be computed correctly with `Carbon::parse($dob)->age`.

### D5: Profile history snapshot trigger
**Decision:** Write to `user_profile_history` only when `weight_kg` or `target_weight_kg` changes.
**Rationale:** These are the two values that drive weight-trend analysis and goal tracking. Changes to name, gender, or DOB are not relevant to progress curves.
**Implementation:** In `UserProfile::saving()` observer, compare dirty fields before writing snapshot.

### D6: Multiple food log entries per day
**Decision:** Users can add multiple `daily_food_logs` rows per day (breakfast, lunch, dinner, snacks).
**Rationale:** Real eating patterns don't map to a single text entry per day. The history modal aggregates all entries for a date.

### D7: Gemini response structure contract
**Decision:** All Gemini food-parsing calls expect a structured JSON response:
```json
{
  "items": [
    { "name": "Boiled egg", "quantity": 2, "unit": "piece", "calories": 155 },
    { "name": "Oats bowl", "quantity": 1, "unit": "bowl", "calories": 300 }
  ],
  "total_calories": 455
}
```
The prompt enforces this schema. If Gemini returns malformed JSON, the UI shows an error and does not save the log entry.

### D8: Locale stored on users table
**Decision:** `users.locale` column (enum: `en`, `my`, `ja`), defaulting to `en`. Updated via AJAX on toggle click.
**Rationale:** Locale is a user preference, not a profile health attribute. Keeping it on `users` keeps it separate from the health data snapshot logic.

### D9: Gemini for AI suggestions — context payload
**Decision:** The AI suggestion prompt includes:
- Current weight, target weight, BMI, days remaining
- Average daily calories over last 14 days vs TDEE target
- Weight trend from `user_profile_history` (first recorded weight vs current)
- User's age (derived from DOB), gender, activity level
- Active locale instruction ("Respond in Myanmar language" / "日本語で答えてください" / "Respond in English")

### D10: Activity level is optional
**Decision:** `activity_level` defaults to `sedentary` (1.2 multiplier) if not set.
**Rationale:** Reduces onboarding friction. The profile edit page exposes it for users who want more accurate numbers.

## Risks / Trade-offs

- **Gemini API availability** → If Gemini is down, food logging is blocked. Mitigation: show clear error message; do not silently save a zero-calorie entry.
- **Gemini calorie accuracy** → AI estimates can be wrong. Mitigation: show the breakdown before saving so users can abort if obviously wrong. Future: allow manual calorie override.
- **Image upload size** → Large images slow Gemini calls. Mitigation: client-side resize to max 1024px before upload (JavaScript); store resized image.
- **Locale completeness** → Myanmar translations may be incomplete at launch. Mitigation: fall back to English for any missing key.
- **No suggestion persistence** → If a user wants to review past suggestions, they must regenerate. Mitigation: acceptable for v1; add caching in a future iteration if users request it.

## Migration Plan

Greenfield — no migration needed. Deployment steps:
1. `composer install`
2. Set `.env` (DB credentials, Gemini API key, APP_KEY)
3. `php artisan migrate`
4. `php artisan db:seed` (optional: seed demo data)
5. Configure web server (Apache/Nginx) with Laravel public/ root

## Open Questions

- None — all key decisions resolved during discovery.
