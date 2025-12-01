@if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
    @vite(['resources/css/app.css', 'resources/js/app.js'])
@else
    @verbatim
    <style>
        /*! tailwindcss v4.0.7 | MIT License | https://tailwindcss.com */
        @layer theme {
            :root, :host {
                --font-sans: 'Instrument Sans', ui-sans-serif, system-ui, sans-serif,"Apple Color Emoji","Segoe UI Emoji","Segoe UI Symbol","Noto Color Emoji";
                /* ... rest of your giant compiled CSS ... */
            }
        }
        @layer base { /* ... */ }
        @layer components { /* ... */ }
        @layer utilities { /* ... */ }
        @keyframes spin { to { transform:rotate(360deg) } }
        /* ... etc ... */
    </style>
    @endverbatim
@endif
