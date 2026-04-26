## ADDED Requirements

### Requirement: Dual-mode food input
The system SHALL provide a food logging interface with two input modes selectable via a tab toggle: text (natural language) and image (photo upload). Both modes SHALL share the same Gemini-powered analysis flow and result confirmation step.

#### Scenario: User selects text mode
- **WHEN** a user clicks the Text tab on the food log page
- **THEN** a textarea is shown for natural language food description and the image upload area is hidden

#### Scenario: User selects image mode
- **WHEN** a user clicks the Image tab on the food log page
- **THEN** an image upload control is shown and the textarea is hidden

### Requirement: Text-based food analysis
The system SHALL send the user's natural language food description to the Gemini API and return a structured breakdown of food items with calorie estimates.

#### Scenario: Successful text analysis
- **WHEN** a user submits a non-empty text description and clicks Analyze
- **THEN** the system calls Gemini API with the text and displays the returned food item breakdown (name, quantity, estimated calories per item, total)

#### Scenario: Empty text submission
- **WHEN** a user submits an empty text field
- **THEN** validation error is shown without calling Gemini

### Requirement: Image-based food analysis
The system SHALL accept an image upload (JPEG, PNG, WEBP), resize it client-side to a maximum of 1024px before upload, and send it to the Gemini Vision API for food identification and calorie estimation.

#### Scenario: Successful image analysis
- **WHEN** a user uploads a valid food image and clicks Analyze
- **THEN** the system sends the image to Gemini Vision and displays the food item breakdown

#### Scenario: Invalid file type
- **WHEN** a user uploads a non-image file
- **THEN** an error is shown and the file is rejected without calling Gemini

### Requirement: AI result confirmation before saving
The system SHALL display the Gemini breakdown to the user before persisting the log entry. The user MUST confirm or abort. The system SHALL NOT save a log entry without explicit user confirmation.

#### Scenario: User confirms AI result
- **WHEN** the Gemini breakdown is shown and the user clicks Save
- **THEN** a daily_food_logs record is created with raw_input, input_type, gemini_response (JSON), total_calories, and log_date set to today

#### Scenario: User aborts after AI result
- **WHEN** the Gemini breakdown is shown and the user clicks Cancel
- **THEN** no record is saved and the form is reset

### Requirement: Multiple entries per day
The system SHALL allow users to add multiple food log entries for the same date. Each entry is an independent daily_food_logs row. There is no limit on entries per day.

#### Scenario: Second entry on same day
- **WHEN** a user submits a second food log on the same date
- **THEN** a second daily_food_logs row is created for that date alongside the first

### Requirement: Gemini API error handling
The system SHALL display a clear error message if the Gemini API call fails or returns malformed JSON. The system SHALL NOT save a log entry on error.

#### Scenario: Gemini API failure
- **WHEN** the Gemini API returns an error or unparseable response
- **THEN** an error message is shown to the user and no log entry is created
