## ADDED Requirements

### Requirement: On-demand AI suggestion generation
The system SHALL provide an on-demand button on the dashboard that triggers a Gemini API call to generate personalized diet and exercise suggestions. Suggestions SHALL NOT be persisted — they are shown in the UI only.

#### Scenario: User requests suggestions
- **WHEN** a user clicks the Get AI Tips button
- **THEN** a loading indicator is shown and a Gemini API call is made; upon success the suggestion text is displayed on the page

#### Scenario: No profile available
- **WHEN** a user without a completed profile clicks Get AI Tips
- **THEN** the system shows a prompt to complete their profile first without calling Gemini

### Requirement: Suggestion context payload
The system SHALL include the following context in the Gemini suggestion prompt:
- Current weight_kg, target_weight_kg, days remaining (target_duration_days minus days since profile created)
- BMI and BMI category
- Average daily calories over the last 14 days from daily_food_logs
- User's daily_calorie_target (TDEE)
- Weight trend from user_profile_history (earliest recorded weight vs current weight)
- User's age (derived from date_of_birth), gender, activity_level
- Active locale instruction directing Gemini to respond in the user's language

#### Scenario: Suggestion includes calorie guidance
- **WHEN** suggestions are generated and the user's average intake is below their target
- **THEN** the suggestion text includes guidance to increase calorie intake toward the target

#### Scenario: Suggestion includes exercise recommendation
- **WHEN** suggestions are generated
- **THEN** the suggestion text includes at least one exercise recommendation (e.g. cardio, walking, gym) appropriate to the user's goal

#### Scenario: Suggestion in user's locale
- **WHEN** the user's locale is set to Myanmar (my)
- **THEN** the Gemini response and all suggestion text is in Myanmar language

### Requirement: Calorie deficit / surplus goal calculation
Before calling Gemini, the system SHALL compute in PHP whether the user's weight goal is achievable within the target duration, and include this assessment in the prompt context.

#### Scenario: Goal feasibility computed
- **WHEN** the suggestion payload is built
- **THEN** the system calculates required daily deficit/surplus as (target_weight_kg − current_weight_kg) × 7700 / target_duration_days and passes it to Gemini as context
