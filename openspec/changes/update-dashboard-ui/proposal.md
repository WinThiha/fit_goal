## Why

The current Fit Goal dashboard's UI design needs to be updated to match the new stylistic direction defined by the provided Google Stitch mockup. This will enhance the overall user experience, visually modernize the application, and improve daily metric tracking visualization for users, matching the "dark mode" bento-grid theme provided.

## What Changes

- Update the dashboard's main layout to a bento grid style.
- Apply the new design system colors, typography, borders, and rounded corners according to the `#tailwind-config` from the reference layout.
- Incorporate Google Fonts (Inter, Lexend) and Material Symbols Outlined icons.
- Add Top and Bottom Navigation Bars as defined in the mockup, ensuring responsive toggling (Desktop top nav, Mobile bottom nav).
- Add new dashboard card components:
  - BMI/Weight indicator card with current status.
  - Daily Calories progress card with a slanted progress indicator.
  - AI Performance Insights section with dynamically styled suggestions and tips.
- Utilize existing CSS and library implementations mostly, modifying and adding only when necessary to fulfill the bento grid interface and styling rules.

## Capabilities

### New Capabilities
- `dashboard-ui-bento`: The new bento grid layout and styling rules for the dashboard page.

### Modified Capabilities
- `dashboard`: The dashboard behavior/view will be modified to match the updated visual requirements and metrics display.

## Impact

- **Views**: Modified Laravel Blade view (e.g. `resources/views/dashboard.blade.php`, or whichever main dashboard view exists).
- **CSS / Config**: `tailwind.config.js` may need updates or extensions for fonts and colors. `resources/css/app.css` to add the fonts/icons imports.
- **Layouts**: Main app layouts might need updates to include the new navigation bars.