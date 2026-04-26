## ADDED Requirements

### Requirement: Food history list grouped by date
The system SHALL display a paginated list of food log dates, each showing the date and the total calories consumed across all log entries for that date.

#### Scenario: History list rendered
- **WHEN** a user navigates to the food history page
- **THEN** each unique log_date is shown as a row with the summed total_calories and a View Details button, ordered by date descending

#### Scenario: No logs exist
- **WHEN** a user has no food log entries
- **THEN** an empty state message is shown

### Requirement: Date filter
The system SHALL allow users to filter the history list by a specific date or date range.

#### Scenario: Filter by specific date
- **WHEN** a user selects a date in the filter control and submits
- **THEN** only the log entry for that date is shown (or empty state if no log on that date)

### Requirement: Detail modal popup
The system SHALL display a modal dialog when the user clicks the View Details button for a history date. The modal SHALL show each individual daily_food_logs entry for that date, including the food item breakdown from gemini_response, the entry's subtotal, and the day's total vs the user's daily calorie target.

#### Scenario: Modal shows per-entry breakdown
- **WHEN** a user clicks View Details for a date with two log entries
- **THEN** a modal opens showing both entries with their respective Gemini food item lists, per-item calorie estimates, entry subtotals, and the combined day total

#### Scenario: Modal shows gap vs target
- **WHEN** the modal is open
- **THEN** the modal footer displays the day total calories, the user's daily_calorie_target, and the difference (remaining or exceeded)

#### Scenario: Modal shows input type indicator
- **WHEN** the modal displays a log entry
- **THEN** each entry shows whether it was logged via text or image input

#### Scenario: Modal close
- **WHEN** a user clicks the close button or clicks outside the modal
- **THEN** the modal closes and the history list remains visible
