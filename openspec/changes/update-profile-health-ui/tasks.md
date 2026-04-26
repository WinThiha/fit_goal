## 1. Environment Setup

- [x] 1.1 Install `@tailwindcss/forms` and `@tailwindcss/container-queries` via `npm install`
- [x] 1.2 Update `tailwind.config.js` to include the downloaded colors, fonts, borderRadius, and spacing values. Add the new plugins.
- [x] 1.3 Add Inter and Lexend font links and Google Material Symbols links to the main Layout view's `<head>`.
- [x] 1.4 Add `material-symbols-outlined` style modifications to `app.css` (for `FILL` and `.filled` classes).

## 2. Profile View UI Update

- [x] 2.1 Identify the target blade file for the profile UI (identified: `resources/views/profile/health-edit.blade.php`).
- [x] 2.2 Replace HTML markup for Physical Metrics and Goals to use the new exact Tailwind classes exported from the reference.
- [x] 2.3 Connect Laravel's existing old values and bindings to the new form inputs (i.e. `value="{{ old('height', $user->height) }}"`).
- [x] 2.4 Verify activity level radio buttons are mapped properly and visually checked correctly based on the user's data.

## 3. Responsive Layout & Clean Up

- [x] 3.1 Implement new Desktop Navigation rules if it sits in the Layout file.
- [x] 3.2 Implement the Mobile Bottom Navigation Bar replacing the older responsive menus, or merge elements depending on the current global layout component.
- [x] 3.3 Ensure the dark theme (`class="dark"` or specific bg-colors) is properly managed and applied. 
- [x] 3.4 Build assets using `npm run build` and manually verify that rendering works in the browser.