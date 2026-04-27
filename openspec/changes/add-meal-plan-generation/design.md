## Context

FitGoal is a Laravel + Tailwind app where each user has a `UserProfile` (weight, target weight, activity level, daily calorie target, gender, DOB) and logs food via `DailyFoodLog`. AI features go through a single `GeminiService` that already does two things:

1. Parses food (text + image) into structured JSON via the Gemini API.
2. Generates freeform textual suggestions via `generateSuggestions()`.

The profile edit page (`profile/edit.blade.php`) is composed of partials. Locale support exists for `en`, `my`, `ja`, and `GeminiService` already injects locale-specific instructions into prompts via `getLocaleInstruction()`.

This change adds a third Gemini-backed feature — meal plan generation — and persists results to the database so the latest plan is shown on every visit and history is preserved for free.

## Goals / Non-Goals

**Goals:**
- Generate a 7-day (Mon–Sun) meal plan with breakfast/lunch/dinner per day, each with name + calorie estimate, plus a daily total.
- Persist every generated plan; profile page always renders the most recent.
- Tailor plan to user profile (calorie target, weight goal direction, activity, age, gender) and locale cuisine.
- One-click regenerate, producing a fresh row.
- Share JSON-coercion logic between food parsing and meal plans so both have identical resilience to Gemini's markdown-wrapped output.

**Non-Goals:**
- Ingredient-level recipes, shopping lists, prep times, macros beyond calories.
- Editing or rating individual meals.
- Auto-logging plan meals into `DailyFoodLog`.
- Background / scheduled regeneration. All generation is user-initiated.
- Plan retention policy (pruning old rows). Out of scope; revisit if storage becomes a concern.

## Decisions

### 1. Persist plans (one row per generation) instead of upserting

A new `meal_plans` table with `(user_id, locale, plan_data JSON, timestamps)`. Each regenerate INSERTs a new row; the UI queries the latest by `created_at`.

**Why:** Mirrors the `UserProfileHistory` pattern already in the codebase, gives history for free, and avoids the complexity of an "active plan" flag. Storage cost is negligible (one JSON blob per regeneration).

**Alternative considered:** Single row per user, upsert on regenerate. Rejected — loses history and adds no real simplicity.

### 2. New private `callGeminiJson(string $prompt): array` helper in `GeminiService`

The existing food-parsing methods inline the call to Gemini, the markdown-fence stripping, and the `json_decode` validation. The new meal plan method needs the same logic. Extract it once.

**Why:** Avoids three copies of the same fragile parsing code. Makes the meal-plan method a one-liner over a prompt string. Refactor existing `parseTextFood`/`parseImageFood` to use it as part of this change so the helper is genuinely shared, not "added but unused."

**Alternative considered:** Extend `callGemini()` to optionally return JSON. Rejected — overloads a single method with two return shapes; harder to type.

### 3. Plan shape stored as raw JSON (no per-meal table)

```json
{
  "monday":  { "breakfast": {"name":"...","calories":350}, "lunch": {...}, "dinner": {...}, "total": 1300 },
  "tuesday": { ... },
  ...
  "sunday":  { ... }
}
```

**Why:** The plan is an opaque, read-only artifact — never queried by meal, never aggregated, never edited. A normalized `meal_plan_meals` table would add joins and migrations for zero benefit. JSON column matches how `DailyFoodLog` stores parsed food items.

**Alternative considered:** Normalized `meal_plan_days` + `meal_plan_meals`. Rejected as over-engineering.

### 4. Locale snapshot stored on the row

The `locale` column captures the locale active at generation time, separate from the user's current `app()->getLocale()`.

**Why:** A user who regenerates after switching language should get a new plan in the new language, but past plans should display in the language they were generated in. Storing locale per row makes this trivial.

### 5. Calorie target as a soft constraint in the prompt

The prompt instructs Gemini to aim for the user's `daily_calorie_target` ± ~10%, but the app does not validate or reject plans that miss the target.

**Why:** Gemini's calorie estimates are themselves approximations; rejecting/retrying on a numeric mismatch would hide a working plan behind brittle validation. The user can regenerate if they don't like it.

### 6. Synchronous generation, no queue

The `store` action calls Gemini inline and redirects when done.

**Why:** Matches the existing `parseTextFood` / `parseImageFood` flow. Gemini latency is a few seconds — acceptable for an explicit user click. Adding queues + polling is unjustified complexity at this stage.

## Risks / Trade-offs

- **[Gemini returns malformed JSON]** → `callGeminiJson` throws; controller catches, flashes a localized error message, no row inserted. User can retry.
- **[Prompt drift across locales — Myanmar/Japanese cuisine quality varies]** → Accepted. Locale instruction is best-effort; if quality issues surface we tighten the prompt later.
- **[Plan rows accumulate indefinitely]** → Accepted for now. One row is small; revisit retention if a user regenerates hundreds of times.
- **[Synchronous Gemini call ties up a PHP worker for ~3–8s]** → Accepted; matches existing food-parsing UX. Move to a queued job only if it becomes a real bottleneck.
- **[Refactoring `parseTextFood`/`parseImageFood` to use the new helper risks breaking existing food parsing]** → Mitigation: keep the helper's behaviour byte-for-byte identical to the inlined code, and rely on existing food-parsing tests / manual verification before merge.

## Migration Plan

- Single forward migration creating `meal_plans`. No data backfill needed — the table starts empty and fills as users generate plans.
- Rollback: drop the table; remove the route, controller, model, partial, and `GeminiService` additions. The `callGeminiJson` extraction can stay (pure refactor).
