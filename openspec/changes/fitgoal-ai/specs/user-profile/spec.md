## ADDED Requirements

### Requirement: Profile creation
The system SHALL require authenticated users without a profile to complete profile setup before accessing other features. The profile SHALL capture: date_of_birth, gender (male/female), weight_kg, height_cm, target_weight_kg, target_duration_days, and optionally activity_level.

#### Scenario: First-time profile setup
- **WHEN** a newly registered user accesses the application
- **THEN** they are redirected to the profile setup page and cannot access other features until profile is saved

#### Scenario: Profile saved successfully
- **WHEN** a user submits valid profile data
- **THEN** a user_profiles record is created and the user is redirected to the dashboard

### Requirement: BMI auto-calculation
The system SHALL calculate BMI using PHP whenever profile data is saved or displayed. BMI SHALL NOT be stored as a column; it SHALL be computed from weight_kg and height_cm. Age SHALL be derived from date_of_birth using Carbon at calculation time.

#### Scenario: BMI displayed on profile
- **WHEN** a user views their profile page
- **THEN** BMI is shown computed as weight_kg / (height_m²) alongside the BMI category label (Underweight / Normal / Overweight / Obese)

### Requirement: Daily calorie target calculation
The system SHALL calculate the user's daily calorie target (TDEE) in PHP using the Harris-Benedict formula and the activity level multiplier. If activity_level is not set, a sedentary multiplier of 1.2 SHALL be used. The result SHALL be stored on user_profiles as daily_calorie_target when the profile is saved.

#### Scenario: TDEE calculation on profile save
- **WHEN** a user saves their profile
- **THEN** daily_calorie_target is computed and stored using Harris-Benedict × activity multiplier

#### Scenario: TDEE displayed on dashboard
- **WHEN** a user views the dashboard
- **THEN** their daily calorie target is shown as a reference value

### Requirement: Profile editing
The system SHALL allow authenticated users to edit all profile fields at any time.

#### Scenario: Weight update triggers history snapshot
- **WHEN** a user saves their profile with a changed weight_kg value
- **THEN** a snapshot of the current profile is written to user_profile_history with the current timestamp before the update is applied

#### Scenario: Target weight update triggers history snapshot
- **WHEN** a user saves their profile with a changed target_weight_kg value
- **THEN** a snapshot is written to user_profile_history before the update is applied

#### Scenario: Non-weight field update does not trigger snapshot
- **WHEN** a user saves their profile with only non-weight fields changed (e.g. activity_level, target_duration_days)
- **THEN** no snapshot is written to user_profile_history

### Requirement: Weight history display
The system SHALL display the user's weight change over time on the profile page using data from user_profile_history combined with the current user_profiles record.

#### Scenario: Weight history shown
- **WHEN** a user views their profile page and has at least one history record
- **THEN** a chronological list of past weight entries with dates is displayed

#### Scenario: No history available
- **WHEN** a user has never changed their weight
- **THEN** the weight history section shows only the current weight with no prior entries
