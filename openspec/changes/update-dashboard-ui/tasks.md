## 1. Environment & Configuration Setup

- [x] 1.1 Update `tailwind.config.js` to include the extended colors, generic font families, and border radius configurations.
- [x] 1.2 Modify `resources/views/layouts/app.blade.php` (or base layout) to include Google Fonts (Inter, Lexend) and Material Symbols Outlined stylesheet links.

## 2. Navigation Layout Setup

- [x] 2.1 Update the base Blade layout to add the desktop `TopNavBar`.
- [x] 2.2 Update the base Blade layout to add the mobile `BottomNavBar` and the mobile header element.
- [x] 2.3 Adjust layout padding classes to ensure both navigation bars don't overlap with the main content (`pb-[80px] md:pb-0 pt-[72px] md:pt-[80px]`).

## 3. Dashboard View Update

- [x] 3.1 Replace current `dashboard.blade.php` structure with the main `<main>` wrapper and container padding specified in the mockup.
- [x] 3.2 Implement the "Daily Performance" header inside the dashboard.
- [x] 3.3 Implement the `BMI Card` in a 4-column layout (`md:col-span-4`) with static or dynamically parsed BMI data mockup.
- [x] 3.4 Implement the `Calories Card` in an 8-column layout (`md:col-span-8`) with the slanted progress indicator.
- [x] 3.5 Implement the `AI Tips Section` spanning 12 columns with blockquotes inside the dashboard view.

## 4. Final Review

- [x] 4.1 Verify dark mode styling applies fully and bento grid layout is responsive.
- [x] 4.2 Verify navigation toggles between mobile and desktop properly.