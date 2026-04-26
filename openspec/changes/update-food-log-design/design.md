## Context

The UI for the food logging page (`/food/log`) currently doesn't reflect the new dark-mode design system. The updated reference requires a specific Tailwind color configuration, custom fonts (Inter, Lexend), Material Symbols, and responsive navigation (a top nav for desktop and bottom nav for mobile). There are also specific design details like a linear gradient above the logging card and tabular display of analysis breakdown.

## Goals / Non-Goals

**Goals:**
- Implement the exact design from the provided HTML reference for `/food/log` and History view.
- Extract the large object of custom colors (`primary-fixed-dim`, `on-surface`, etc.), typography sizes, and spacing unit definitions, configuring them properly within `tailwind.config.js`.
- Update the layout or root template (`dashboard.blade.php` or `app.blade.php`) to load Inter, Lexend, and Material Symbols.
- Build the responsive UI for the `food-log` and History views.

**Non-Goals:**
- Altering the backend `GeminiService.php` or `DailyFoodLog.php` behaviour in this PR, purely styling and presentation. 
- Redesigning other non-food pages (like Profile) at this time.## Decisions

- **Tailwind Config Update**: Instead of using arbitrary values in templates, we will port the provided Tailwind configuration directly into our `tailwind.config.js`. This allows the exact classes (`text-on-background`, `bg-surface-container-highest`) to be used globally.
- **Root Layout Update**: We will load Google Fonts and Material Symbols via CDNs in the main view or layout component so that they are accessible throughout the application.
- **Responsive Navigation**: Use an approach where both NavBars (desktop at the top, mobile at the bottom) are present in the DOM but toggled via Tailwind's `md:hidden` and `hidden md:flex` utility classes, as specified in the reference.

## Risks / Trade-offs

- Overwriting existing Tailwind configuration settings (e.g. colors) might break styling on other pages if they rely on default Tailwind colors that are overridden. 
  - *Mitigation*: The custom color configuration is added under `extend:` where possible, although since the new theme redefines many colors like `primary`, it is a breaking visual change that will need follow-up on other pages.
