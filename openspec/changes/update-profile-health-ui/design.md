## Context

Fit Goal requires updating the Profile Settings UI to match the new dark-themed, responsive design exported from Google Stich. The exported HTML uses a custom set of colors, font configurations, Material Symbols, and Tailwind CSS plugins (`@tailwindcss/forms`, `@tailwindcss/container-queries`), embedded inline. Since we use Laravel with Vite and Tailwind builds, we need to port these configurations to the project's build pipeline and translate the HTML into proper Blade templates.

## Goals / Non-Goals

**Goals:**
- Migrate the static inline Tailwind configuration into `tailwind.config.js`.
- Add required Tailwind plugins and font dependencies.
- Update the Profile template view to use the UI blocks defined in the reference HTML.
- Ensure the layout remains responsive and fits well within the existing or new Layout Blade template.

**Non-Goals:**
- Implementing entirely new backend logic (we will just map existing profile routes to the new view UI).
- Rewriting other application pages beyond what is needed to support the new layout standard.

## Decisions

- **Tailwind Config Extension**: We will map the `extend.colors`, `extend.borderRadius`, `extend.spacing`, `extend.fontFamily`, and `extend.fontSize` values from the exported JSON object directly to the `tailwind.config.js` `theme.extend` section. 
- **Dependencies**: We will install `@tailwindcss/forms` and `@tailwindcss/container-queries` via npm/yarn to ensure form elements like select inputs and radio buttons match the exact look from the export.
- **Blade Component Refactoring**: The reference HTML contains a `TopNavBar` and `BottomNavBar`. If similar navigation bars exist, they will be updated; otherwise, the layout view (`resources/views/layouts/app.blade.php` or similar) will be adapted to include this new layout.
- **Custom CSS/Fonts**: Fonts and Material Symbols link tags will be added to the `<head>` of the main layout document. The inline `.material-symbols-outlined` styles will be added to `app.css`.

## Risks / Trade-offs

- **Risk: Global Styling Impact** -> Mitigation: Incorporating the extensive color palette and base styles might slightly affect other pages. We will ensure the new styling is scoped properly or is universally accepted as the new standard theme (`class="dark"` layout).
- **Risk: Plugin Conflicts** -> Mitigation: The `@tailwindcss/forms` plugin resets defaults on form inputs. We'll verify existing forms outside this profile view so they aren't broken by this global reset. 