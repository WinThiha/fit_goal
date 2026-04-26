## ADDED Requirements

### Requirement: Language toggle in navigation
The system SHALL display a language toggle in the navigation bar allowing users to switch between English (EN), Myanmar (MY), and Japanese (JP). Switching locale SHALL update the user record without a full page reload.

#### Scenario: User switches to Myanmar
- **WHEN** an authenticated user clicks MY in the language toggle
- **THEN** an AJAX request updates users.locale to 'my', Laravel sets the application locale to 'my', and all UI strings are rendered in Myanmar language on the next page load or navigation

#### Scenario: User switches to Japanese
- **WHEN** an authenticated user clicks JP in the language toggle
- **THEN** users.locale is set to 'ja' and the UI renders in Japanese

#### Scenario: Default locale for new users
- **WHEN** a new user registers
- **THEN** their locale defaults to 'en'

### Requirement: Laravel localization file structure
The system SHALL use Laravel's standard lang/ directory structure with one subfolder per locale. All user-facing strings, labels, validation messages, and navigation items SHALL use translation keys.

#### Scenario: Missing translation key fallback
- **WHEN** a translation key exists in English but is missing in Myanmar or Japanese
- **THEN** the English string is displayed as a fallback without throwing an error

### Requirement: Gemini locale instruction
The system SHALL include a locale-specific instruction in every Gemini API prompt so that Gemini responses (food breakdowns and AI suggestions) are returned in the user's active language.

#### Scenario: Gemini responds in Myanmar
- **WHEN** the user's locale is 'my' and a food analysis or suggestion call is made
- **THEN** the Gemini prompt includes the instruction to respond in Myanmar language and the returned text is in Myanmar

#### Scenario: Gemini responds in Japanese
- **WHEN** the user's locale is 'ja'
- **THEN** the Gemini prompt includes the instruction to respond in Japanese and the returned text is in Japanese
