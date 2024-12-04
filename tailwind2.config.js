const defaultTheme = require("tailwindcss/defaultTheme");
const colors = require("tailwindcss/colors");
import forms from '@tailwindcss/forms'; // Import the Tailwind CSS Forms plugin
import typography from '@tailwindcss/typography'; // Import the Tailwind CSS Typography plugin
import daisyui from 'daisyui'; // Import the DaisyUI plugin

// import preset from './vendor/filament/support/tailwind.config.preset'
// import preset from 'tailwind.config.preset'

export default {
    // presets: [preset],
    content: [
        "./vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php",
        "./storage/framework/views/*.php",
        './app/Filament/**/*.php',
        './resources/views/**/*.blade.php',
        './vendor/filament/**/*.blade.php',
        './packages/**/*.blade.php'
    ],
    theme: {
        extend: {
            fontFamily: {
                sans: ["Nunito", ...defaultTheme.fontFamily.sans],
            },
            colors: {
                danger: colors.rose,
                primary: colors.blue,
                success: colors.green,
                warning: colors.yellow,
                pink: colors.pink,
            },
        },
    },

    plugins: [
        require('tailwindcss/nesting'), // Use the official nesting plugin
        forms,
        typography,
        // daisyui,
    ],

    // daisyui: {
    //     themes: ["emerald", "dark", "cmyk","wireframe"],
    //     darkTheme: "class",
    // },
}
