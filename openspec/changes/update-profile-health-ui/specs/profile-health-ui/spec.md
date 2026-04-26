## ADDED Requirements

### Requirement: Profile view renders physical metrics and goals

The system SHALL render a physical metrics and goals form to capture user data, using the specified Tailwind configuration.

#### Scenario: Renders physical metrics fields
- **WHEN** the user visits the `/profile/health` (or `/profile/edit`) page
- **THEN** they see fields for Gender, Date of Birth, Weight, and Height styled with the `surface-container-low` background and an underline focus state.

#### Scenario: Renders activity level radio group
- **WHEN** the user visits the page
- **THEN** they see an Activity Level selection group with custom radio buttons (Sedentary, Lightly Active, Moderately Active, Very Active, Extra Active).

#### Scenario: Renders goals fields
- **WHEN** the user visits the page
- **THEN** they see Target Weight and Target Duration fields representing their physical objectives.

#### Scenario: Submits profile updates
- **WHEN** the user clicks "Save Profile"
- **THEN** the form submits a POST/PUT request to store the updated metrics.