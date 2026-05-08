<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Welcome</title>

    <!-- Step 1: Load Vite assets to compile app.css and Livewire/Alpine logic -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-bg text-text antialiased min-h-screen flex items-center justify-center p-6">

    <!-- Step 2: Build the main container card using the card and border variables -->
    <div class="bg-card border border-border rounded-xl shadow-2xl p-10 max-w-3xl w-full text-center">

        <!-- Step 3: Add your hero title. Notice how we use text-primary to tap into --color-primary -->
        <h1 class="text-5xl font-extrabold text-primary mb-4 tracking-tight">
            {{-- Your Title Goes Here --}}
        </h1>

        <!-- Step 4: Add a subtitle using text-muted for visual hierarchy -->
        <p class="text-text-muted text-lg mb-10 max-w-xl mx-auto">
            {{-- Your Description Goes Here. E.g., "Manage your merchandise efficiently." --}}
        </p>

        <!-- Step 5: Create interactive buttons with accent and secondary colors -->
        <div class="flex flex-wrap justify-center gap-4">
            <a href="#" class="bg-accent text-accent-fg px-8 py-3 rounded-lg font-semibold hover:opacity-90 transition shadow-sm">
                {{-- Primary Action (e.g., Get Started) --}}
            </a>

            <a href="#" class="bg-secondary text-secondary-fg px-8 py-3 rounded-lg font-semibold hover:opacity-90 transition shadow-sm">
                {{-- Secondary Action (e.g., Documentation) --}}
            </a>
        </div>

        <!-- Step 6: Add a demonstration of status colors (good/warn/bad) -->
        <div class="mt-12 text-left bg-card2 p-6 rounded-lg border border-border">
            <h3 class="text-sm font-semibold text-text uppercase tracking-wider mb-4">System Status Example</h3>
            <ul class="space-y-3">
                <li class="flex items-center gap-3">
                    <span class="w-3 h-3 rounded-full bg-good ring-2 ring-good-fg"></span>
                    <span class="text-text-muted text-sm">{{-- Good Status Text --}}</span>
                </li>
                <li class="flex items-center gap-3">
                    <span class="w-3 h-3 rounded-full bg-warn ring-2 ring-warn-fg"></span>
                    <span class="text-text-muted text-sm">{{-- Warning Status Text --}}</span>
                </li>
                <li class="flex items-center gap-3">
                    <span class="w-3 h-3 rounded-full bg-bad ring-2 ring-bad-fg"></span>
                    <span class="text-text-muted text-sm">{{-- Error Status Text --}}</span>
                </li>
            </ul>
        </div>

    </div>

</body>
</html>
