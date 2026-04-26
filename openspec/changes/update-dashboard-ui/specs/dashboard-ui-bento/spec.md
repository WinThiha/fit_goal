## ADDED Requirements

### Requirement: Implementation of Dark Mode Bento Grid UI
The system SHALL display the dashboard using a bento-grid layout, formatted in a dedicated dark mode theme.

#### Scenario: User views the dashboard on desktop
- **WHEN** user loads the dashboard on a viewport larger than mobile breakpoints
- **THEN** they see the bento grid arrangement with BMI card, calories card, and AI insights arranged in a 12-column CSS grid.

#### Scenario: Navigation display
- **WHEN** user views the app on desktop
- **THEN** the system displays the Top App Bar and hides the bottom mobile navigation.
- **WHEN** user views the app on mobile
- **THEN** the system displays the Bottom Navigation Bar and a fallback top header with the application name.

### Requirement: Implementation of New Color Tokens and Typography
The system SHALL use the extended set of color tokens and two font families (Inter, Lexend).

#### Scenario: Visual styling rendered
- **WHEN** the dashboard page renders
- **THEN** text, backgrounds, and structural elements are visually styled using the defined CSS tokens (e.g. `bg-surface-container`, `text-primary-container`, `font-headline-lg`).