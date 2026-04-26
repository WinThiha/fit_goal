import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';
import containerQueries from '@tailwindcss/container-queries';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    darkMode: 'class',

    theme: {
        extend: {
            colors: {
                "primary-fixed-dim": "#ffb2bf",
                "tertiary-fixed": "#e2e2e2",
                "tertiary": "#c6c6c7",
                "on-primary-container": "#fff2f3",
                "on-tertiary-fixed": "#1a1c1c",
                "surface-container-lowest": "#180a0d",
                "secondary-container": "#4a4949",
                "surface-bright": "#473437",
                "on-tertiary-container": "#f5f5f5",
                "surface": "#1e0f12",
                "surface-container-highest": "#423033",
                "on-tertiary-fixed-variant": "#454747",
                "surface-container-low": "#27171a",
                "error-container": "#93000a",
                "outline-variant": "#5a4044",
                "primary": "#ffb2bf",
                "surface-variant": "#423033",
                "secondary": "#c8c6c5",
                "on-primary": "#660028",
                "on-secondary": "#313030",
                "on-secondary-fixed-variant": "#474646",
                "on-error-container": "#ffdad6",
                "surface-tint": "#ffb2bf",
                "inverse-primary": "#bc004f",
                "on-background": "#f9dbdf",
                "on-tertiary": "#2f3131",
                "on-secondary-container": "#bab8b7",
                "error": "#ffb4ab",
                "surface-dim": "#1e0f12",
                "tertiary-container": "#6f7070",
                "outline": "#aa888d",
                "secondary-fixed-dim": "#c8c6c5",
                "on-surface-variant": "#e3bdc3",
                "on-surface": "#f9dbdf",
                "surface-container": "#2b1b1e",
                "inverse-surface": "#f9dbdf",
                "on-secondary-fixed": "#1c1b1b",
                "primary-container": "#d81b60",
                "secondary-fixed": "#e5e2e1",
                "inverse-on-surface": "#3e2c2f",
                "surface-container-high": "#372528",
                "on-primary-fixed-variant": "#90003b",
                "on-primary-fixed": "#3f0016",
                "background": "#1e0f12",
                "on-error": "#690005",
                "tertiary-fixed-dim": "#c6c6c7",
                "primary-fixed": "#ffd9de"
            },
            borderRadius: {
                "DEFAULT": "0.125rem",
                "lg": "0.25rem",
                "xl": "0.5rem",
                "full": "0.75rem"
            },
            spacing: {
                "stack-sm": "8px",
                "unit": "8px",
                "stack-lg": "32px",
                "container-padding": "24px",
                "stack-md": "16px",
                "gutter": "16px"
            },
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
                "body-lg": ["Inter"],
                "label-caps": ["Lexend"],
                "body-md": ["Inter"],
                "headline-md": ["Lexend"],
                "display-bold-italic": ["Lexend"],
                "headline-lg": ["Lexend"]
            },
            fontSize: {
                "body-lg": ["18px", {"lineHeight": "1.6", "fontWeight": "400"}],
                "label-caps": ["12px", {"lineHeight": "1", "letterSpacing": "0.1em", "fontWeight": "700"}],
                "body-md": ["16px", {"lineHeight": "1.5", "fontWeight": "400"}],
                "headline-md": ["24px", {"lineHeight": "1.3", "fontWeight": "600"}],
                "display-bold-italic": ["48px", {"lineHeight": "1.1", "letterSpacing": "-0.02em", "fontWeight": "800", "fontStyle": "italic"}],
                "headline-lg": ["32px", {"lineHeight": "1.2", "letterSpacing": "-0.01em", "fontWeight": "700"}]
            }
        },
    },

    plugins: [forms, containerQueries],
};
