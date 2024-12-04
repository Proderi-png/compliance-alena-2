const defaultTheme = require("tailwindcss/defaultTheme");
const colors = require("tailwindcss/colors");
import forms from '@tailwindcss/forms'; // Import the Tailwind CSS Forms plugin
import typography from '@tailwindcss/typography'; // Import the Tailwind CSS Typography plugin
import daisyui from 'daisyui'; // Import the DaisyUI plugin
import preset from './vendor/filament/support/tailwind.config.preset'

export default {
    darkMode: 'class',
    presets: [preset],
    content: [
        "./vendor/filament/**/*.blade.php",
        "./vendor/filament/**/**/**/**/*.blade.php",
        "./vendor/filament/**/**/**/**/**/*.blade.php",
        "./vendor/filament/**/**/**/*.blade.php",
        './app/Filament/**/*.php',
        './app/Filament/**/*.php',
        './resources/views/filament/**/*.blade.php',
        "./vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php",
        "./storage/framework/views/*.php",
        './resources/views/**/*.blade.php',
        './resources/views/layouts/**/*.blade.php',
        './packages/**/*.blade.php'
    ],
    theme: {
        extend: {
            fontFamily: {
                sans: ["Nunito", ...defaultTheme.fontFamily.sans],
            },
            colors: {
                'warning-50': 'var(--bg-warning text-gray-900-50)',
                'warning-400': 'var(--bg-warning text-gray-900-400)',
                'warning-600': 'var(--bg-warning text-gray-900-600)',
            },
        },
        // darkMode: false,
    },
    plugins: [
        require('tailwindcss/nesting'),
        forms,
        typography,
        daisyui,
    ],
    daisyui: {
        themes: ["emerald"],
        darkTheme: false,
        base: true, // applies background color and foreground color for root element by default
        styled: true, // include daisyUI colors and design decisions for all components
        utils: true, // adds responsive and modifier utility classes
        // prefix: "", // prefix for daisyUI classnames (components, modifiers and responsive class names. Not colors)
        logs: true, // Shows info about daisyUI version and used config in the console when building your CSS
        themeRoot: ":root", // The element that receives theme color CSS variables
    },
}

