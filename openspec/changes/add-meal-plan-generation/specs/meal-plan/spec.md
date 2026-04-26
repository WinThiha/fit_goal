## ADDED Requirements

### Requirement: Generate AI Meal Plan
The system SHALL allow an authenticated user to generate a 7-day (Monday through Sunday) meal plan from their profile page. Each generated plan MUST contain breakfast, lunch, and dinner for every day, with each meal having a name and an estimated calorie value, plus a daily total. The plan MUST be tailored to the user's profile (daily calorie target, weight goal direction, activity level, age, gender) and the active application locale at generation time.

#### Scenario: User generates first meal plan
- **WHEN** an authenticated user with a complete profile clicks "Generate Meal Plan" on the profile page
- **THEN** the system calls the Gemini API with a prompt derived from the user's profile and current locale
- **AND** persists the returned plan as a new `meal_plans` row owned by the user
- **AND** redirects back to the profile page where the new plan is displayed

#### Scenario: Plan covers all seven days with three meals each
- **WHEN** a meal plan is successfully generated
- **THEN** the stored `plan_data` JSON SHALL contain keys for `monday`, `tuesday`, `wednesday`, `thursday`, `friday`, `saturday`, and `sunday`
- **AND** each day SHALL contain `breakfast`, `lunch`, and `dinner` entries with `name` (string) and `calories` (integer) fields, plus a numeric `total` for the day

#### Scenario: Generation fails when AI returns invalid output
- **WHEN** the Gemini API returns a response that cannot be parsed into the expected meal-plan JSON shape
- **THEN** no `meal_plans` row is created
- **AND** the user is redirected back with a localized error flash message
- **AND** the previously displayed plan (if any) remains the latest

### Requirement: Display Latest Meal Plan
The profile edit page SHALL display the user's most recently generated meal plan. When no plan exists, the page SHALL show an empty state with a "Generate Meal Plan" call to action.

#### Scenario: User with existing plan visits profile
- **WHEN** an authenticated user with at least one persisted `meal_plans` row visits the profile edit page
- **THEN** the page renders the meal-plan partial showing the row with the most recent `created_at`
- **AND** displays a "Regenerate" button

#### Scenario: User with no plan visits profile
- **WHEN** an authenticated user with no `meal_plans` rows visits the profile edit page
- **THEN** the page renders the meal-plan partial in its empty state
- **AND** displays a "Generate Meal Plan" button

### Requirement: Regenerate Meal Plan
The system SHALL allow the user to regenerate their meal plan on demand. Regeneration MUST produce a new `meal_plans` row rather than modifying any existing row, so prior plans remain in the database as history.

#### Scenario: Regenerate produces a new row
- **WHEN** a user with at least one existing meal plan clicks "Regenerate"
- **THEN** a new `meal_plans` row is inserted with a new `created_at`
- **AND** existing rows for that user are not modified or deleted
- **AND** the profile page now displays the newly inserted plan

### Requirement: Locale-Aware Cuisine
Generated meal plans MUST reflect the locale active at the moment of generation. The locale used MUST be persisted on the `meal_plans` row so that historical plans display in the language they were generated in, independent of the user's current language setting.

#### Scenario: Myanmar locale produces Myanmar cuisine
- **WHEN** the application locale is `my` and the user generates a plan
- **THEN** the prompt sent to Gemini instructs it to suggest meals typical of Myanmar cuisine and respond in Burmese
- **AND** the resulting `meal_plans` row stores `locale = "my"`

#### Scenario: Japanese locale produces Japanese cuisine
- **WHEN** the application locale is `ja` and the user generates a plan
- **THEN** the prompt instructs Gemini to suggest Japanese cuisine and respond in Japanese
- **AND** the resulting `meal_plans` row stores `locale = "ja"`

#### Scenario: Locale of stored plan persists across language switches
- **WHEN** a plan was generated with `locale = "en"` and the user later switches the app to `my`
- **THEN** the displayed plan still shows the original English meal names from the stored `plan_data`
- **AND** only the surrounding UI chrome (labels, buttons) is translated to Burmese

### Requirement: Plans Owned by User
Every `meal_plans` row MUST belong to exactly one user via a `user_id` foreign key. When a user is deleted, all of that user's meal plans MUST be deleted with them. A user MUST NOT be able to view or regenerate another user's plans.

#### Scenario: Cascade delete on user removal
- **WHEN** a user account is deleted
- **THEN** all `meal_plans` rows where `user_id` matches that user are removed via cascade

#### Scenario: User cannot access another user's plan
- **WHEN** an authenticated user requests the profile page
- **THEN** only meal plans where `user_id` equals the authenticated user's id are considered when selecting "the latest plan"

### Requirement: Calorie Target Alignment
The prompt sent to Gemini SHALL instruct the model to size daily totals around the user's `daily_calorie_target` (within an approximate ±10% band). The system does not reject or retry plans that fall outside this band; the constraint is advisory.

#### Scenario: Prompt includes calorie target
- **WHEN** a plan is generated for a user whose profile has `daily_calorie_target = 2000`
- **THEN** the prompt sent to Gemini explicitly references the 2000 kcal daily target as the goal each day's total should approximate
