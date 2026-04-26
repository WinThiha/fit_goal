## Why

The current food logging page UI lacks a modern and engaging user experience. We are adopting a more visually appealing and accessible design system based on Material Symbols, Inter/Lexend fonts, and a highly customizable Tailwind color palette (primary-container, surface-container, etc.) with a dark mode base to improve usability and motivation for users recording their daily food intake.

## What Changes

- Update the `/food/log` (Fuel Entry) view and the new History view `/food/history` to match the new dark mode UI reference provided from Google design.
- Add and configure the requested Google Fonts (`Inter` and `Lexend`).
- Add and configure Material Symbols for icons.
- Update `tailwind.config.js` to include the extensive custom color schema, border radii, spacing, fonts, and typography configurations.
- Ensure the layout includes a top navigation bar (for desktop), a bottom navigation bar (for mobile), and the interactive logging card with Text/Image tabs, text input, analyze button, and tabular breakdown of food analysis.

## Capabilities

### New Capabilities
- `food-logging-ui`: The specific presentation and styling implementation for the food logging feature, handling both mobile and desktop layouts for daily food logs.

### Modified Capabilities
- `food-logging`: Modifying existing views and visual interactions, potentially affecting how the user inputs text or image references for their meals.

## Impact

- **Views**: The main logging view (likely around `app/resources/views/` handling `/food/log`) will be rewritten.
- **Frontend Configuration**: Requires changes to `tailwind.config.js`, adding a Google Fonts request and Material Symbols link in the main app layout.
- **CSS Framework**: We are heavily extending the Tailwind configuration.
