@php
    use App\Core\Support\Locale;
    $dir = Locale::direction();
    $locale = app()->getLocale();
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', $locale) }}" dir="{{ $dir }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name'))</title>
    <script>
        (function () {
            const theme = localStorage.getItem('sme-theme') || 'light';
            if (theme === 'dark') document.documentElement.classList.add('dark');
        })();
    </script>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full text-[color:var(--sme-text)]">
    <div class="relative flex min-h-screen flex-col items-center justify-center px-4 py-10">
        <div class="pointer-events-none absolute inset-0 overflow-hidden">
            <div class="absolute -top-28 start-1/2 h-80 w-[40rem] -translate-x-1/2 rounded-full bg-gradient-to-br from-primary-400/22 via-secondary-400/14 to-transparent blur-3xl dark:from-primary-500/18 dark:via-secondary-500/10"></div>
            <div class="absolute bottom-0 end-0 h-64 w-64 rounded-full bg-gradient-to-tl from-secondary-400/10 to-transparent blur-3xl"></div>
        </div>

        <div class="relative mb-8 flex items-center gap-3">
            <div class="sme-brand-mark flex h-12 w-12 items-center justify-center rounded-xl text-white">
                <x-lucide-graduation-cap class="h-6 w-6" />
            </div>
            <div>
                <p class="text-lg font-semibold tracking-tight sm:text-xl">{{ __('ui.app_name') }}</p>
                <p class="text-xs text-muted sm:text-sm">{{ __('ui.tagline') }}</p>
            </div>
        </div>

        <div class="relative w-full max-w-md">
            @if (session('status'))
                <x-ui.alert tone="success" class="mb-4">{{ session('status') }}</x-ui.alert>
            @endif

            @yield('content')
        </div>
    </div>
</body>
</html>
