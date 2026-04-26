## Why

The `/profile/health` page needs an updated UI to match the new design system exported from Google Stich. This will replace the old layout with a modern, dark-themed, responsive design that aligns with the rest of the Fit Goal application.

## What Changes

- Update `/profile/health` (or corresponding auth/profile route) Blade view to use the new HTML structure.
- Add necessary Tailwind CSS plugins (`forms`, `container-queries`) to `tailwind.config.js` or via CDN.
- Integrate the provided color scheme, fonts (Inter, Lexend), and Material Symbols into the application setup.
- Convert plain HTML static inputs (like inputs for gender, date of birth, weight, height, activity level, and goals) to use proper Laravel forms/components handling user data.

## Capabilities

### New Capabilities
- `profile-health-ui`: Requirements for the updated physical metrics and goals form fields on the profile page, tracking visual structure, activity level toggles, and new responsive layout adjustments.

### Modified Capabilities
- (None - no existing specs to modify)

## Impact

- Frontend: `tailwind.config.js` will need updates to include custom colors, fonts, spacing, and borderRadius parameters.
- Blade Templates: Changes to profile settings views (`resources/views/profile/` or similar), and potentially `resources/views/layouts/` if the global header/nav needs updating to match the design.
- Dependencies: Adding `@tailwindcss/forms` and `@tailwindcss/container-queries` to `package.json`.