## ADDED Requirements

### Requirement: User registration
The system SHALL allow new users to register with a name, email address, and password. Upon successful registration the user SHALL be automatically logged in and redirected to the profile setup page. The system SHALL store a `locale` field on the user record defaulting to `en`.

#### Scenario: Successful registration
- **WHEN** a visitor submits valid name, email, password, and password confirmation
- **THEN** a new user record is created, the user is authenticated, and they are redirected to the profile setup page

#### Scenario: Duplicate email registration
- **WHEN** a visitor submits an email address that already exists
- **THEN** registration fails with a validation error indicating the email is already taken

#### Scenario: Password confirmation mismatch
- **WHEN** a visitor submits a password and confirmation that do not match
- **THEN** registration fails with a validation error

### Requirement: User login
The system SHALL allow registered users to log in with their email and password. A "remember me" option SHALL be available.

#### Scenario: Successful login
- **WHEN** a registered user submits correct email and password
- **THEN** the user is authenticated and redirected to the dashboard

#### Scenario: Invalid credentials
- **WHEN** a user submits an incorrect email or password
- **THEN** login fails with a generic invalid credentials error (no indication of which field is wrong)

### Requirement: User logout
The system SHALL allow authenticated users to log out, invalidating their session.

#### Scenario: Successful logout
- **WHEN** an authenticated user clicks the logout action
- **THEN** the session is invalidated and the user is redirected to the login page

### Requirement: Authenticated route protection
The system SHALL redirect unauthenticated visitors who attempt to access protected routes to the login page.

#### Scenario: Unauthenticated access attempt
- **WHEN** a visitor accesses any route requiring authentication without a valid session
- **THEN** they are redirected to the login page
