## Context

The Fit Goal app currently has a basic dashboard. We are shifting to a modern styling following a new "bento grid" design mockup in dark mode. The mockup specifies Google Fonts (Inter, Lexend), Material Symbols Outlined, and custom Tailwind colors. 

## Goals / Non-Goals

**Goals:**
- Implement the comprehensive bento grid layout outlined in the mock HTML.
- Adopt the new dark theme color scheme by updating `tailwind.config.js`.
- Add global fonts to the application and ensure they apply correctly.
- Ensure responsive behavior (e.g. desktop top nav vs mobile bottom nav).

**Non-Goals:**
- Completely rewriting the underlying Blade view logic if not necessary.
- Changing backend data processing or dashboard controllers unless mapping to new UI elements is strictly required.

## Decisions

- **Tailwind Config Update**: We will integrate the large set of custom color tokens from `<script id="tailwind-config">` in the mockup into the project's `tailwind.config.js` properly (using `theme.extend`).
- **Font & Icon inclusion**: We'll add Google font `<link>` tags and Material Symbol imports to the main layout file (`resources/views/layouts/app.blade.php` or similar default layout) so they are available application-wide.
- **Unified responsive navigations**: Instead of distinct apps, we will incorporate the `TopNavBar` (desktop only) and `BottomNavBar` (mobile only) into the global app wrapper, controlling visibility via standard Tailwind responsive classes like `hidden md:flex`.
- **Bento Grid**: Use CSS Grid on the Main Content Canvas. Tailwind's `grid-cols-1 md:grid-cols-12` approach will handle the grid layout seamlessly.

## Risks / Trade-offs

- **Risk: Styling conflicts** → The new Tailwind colors and layout might conflict with some existing dashboard components. We will overwrite the old `resources/views/dashboard.blade.php` content with the new HTML structure mapped to Blade directives where necessary.
- **Risk: Icon/Font loading delays** → Relying on Google Fonts introduces external dependency delay. We'll load them with `preconnect`.