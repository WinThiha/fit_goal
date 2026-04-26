## 1. Setup Tailwind and Layout Dependencies

- [x] 1.1 Update `tailwind.config.js` to extend `colors`, `borderRadius`, `spacing`, `fontFamily`, and `fontSize` with the new design values.
- [x] 1.2 Update the root view layout (`app.blade.php` or `dashboard.blade.php`) to embed `Inter` and `Lexend` Google Fonts.
- [x] 1.3 Update the root view layout to embed the Material Symbols style link.

## 2. Update the Food Logging UI

- [x] 2.1 Refactor the `/food/log` (or corresponding view route) blade file to match the reference HTML markup.
- [x] 2.2 Add the desktop top navigation bar (`nav`), matching HTML classes.
- [x] 2.3 Add the core layout classes (`bg-background`, `text-on-background`, etc.) to the `body` or wrapper component.
- [x] 2.4 Add the main Fuel Entry header and format switching buttons (Text/Image).
- [x] 2.5 Add the main card representing the text box and the Analysis Breakdown tabular format. 
- [x] 2.6 Add the Mobile bottom navigation bar, making sure it holds `md:hidden`.
- [x] 2.7 Verify CSS applies properly via `npm run build` or `npm run dev` and ensure responsive classes hide the menus smoothly.

## 3. Update the History UI

- [x] 3.1 Update the History page view (`history.blade.php` or similar) to match the provided HTML structure.
- [x] 3.2 Ensure the History page includes the date picker header and specific layout.
- [x] 3.3 Recreate the entry list UI components indicating individual logged items (e.g. 8:30 AM entry, calories breakdown).
- [x] 3.4 Build the Details Modal overlay design and verify the hidden capability (CSS hidden/flex toggle).
- [x] 3.5 Ensure responsive desktop top nav and mobile bottom nav are consistent on the History view.