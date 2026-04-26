## MODIFIED Requirements

### Requirement: Food Logging UI
The system SHALL display a modern dark-themed interface for food logging incorporating the Inter and Lexend font styles and the custom Tailwind color palette.

#### Scenario: User visits the food log page on a desktop
- **WHEN** the user visits `/food/log` using a viewport `md` or larger
- **THEN** they see the top navigation bar at the top of the browser window
- **THEN** the mobile bottom navigation bar is completely hidden

#### Scenario: User visits the food log page on a mobile device
- **WHEN** the user visits `/food/log` using a viewport smaller than `md`
- **THEN** they see the bottom navigation bar at the bottom of the visible screen
- **THEN** the desktop top navigation bar is completely hidden
