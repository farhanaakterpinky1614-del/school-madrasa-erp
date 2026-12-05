@php
    use App\Core\Support\Locale;
    use App\Core\Tenancy\CurrentTenant;
    use Modules\Platform\Services\ThemePack;
    $dir = Locale::direction();
    $locale = app()->getLocale();
    $tenant = app(CurrentTenant::class)->get();
    $themePackClass = $tenant ? app(ThemePack::class)->bodyClass($tenant) : 'sme-theme-pack-indigo_slate';
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', $locale) }}" dir="{{ $dir }}" class="h-full" data-theme-pack="{{ str_replace('sme-theme-pack-', '', $themePackClass) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta http-equiv="X-Content-Type-Options" content="nosniff">
    <title>@yield('title', __('ui.app_name')) — {{ config('app.name') }}</title>
    <script>
        (function () {
            const theme = localStorage.getItem('sme-theme') || 'light';
            if (theme === 'dark') document.documentElement.classList.add('dark');
        })();
    </script>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    @stack('head')
</head>
<body
    class="h-full text-[color:var(--sme-text)] {{ $themePackClass }}"
    x-data
    x-init="$store.theme.init()"
>
    <div class="min-h-full lg:flex">
        <div class="print:hidden">
            @include('layouts.partials.sidebar')
        </div>

        <div class="relative flex min-h-screen min-w-0 flex-1 flex-col transition-sidebar print:!ms-0"
             :class="$store.sidebar.collapsed ? 'lg:ms-20' : 'lg:ms-64'">
            <div class="print:hidden">
                @include('layouts.partials.topbar')
            </div>

            <main class="relative flex-1 px-3 py-5 sm:px-6 sm:py-6 lg:px-8 print:p-0">
                @hasSection('page-header')
                    <div class="sme-page-header mb-5 flex flex-col gap-3 border-b border-sme/70 pb-5 sm:mb-6 sm:flex-row sm:items-start sm:justify-between print:hidden">
                        @yield('page-header')
                    </div>
                @endif

                @if (session('status'))
                    <x-ui.alert tone="success">{{ session('status') }}</x-ui.alert>
                @endif

                @isset($slot)
                    {{ $slot }}
                @else
                    @yield('content')
                @endisset
            </main>
        </div>
    </div>

    <div
        x-show="$store.sidebar.open && window.innerWidth < 1024"
        x-transition.opacity
        class="fixed inset-0 z-30 bg-slate-950/50 backdrop-blur-[3px] lg:hidden print:hidden"
        @click="$store.sidebar.closeMobile()"
        style="display: none;"
    ></div>

    @stack('modals')

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.store('theme', {
                mode: localStorage.getItem('sme-theme') || 'light',
                init() { this.apply(); },
                toggle() {
                    this.mode = this.mode === 'dark' ? 'light' : 'dark';
                    localStorage.setItem('sme-theme', this.mode);
                    this.apply();
                },
                apply() {
                    document.documentElement.classList.toggle('dark', this.mode === 'dark');
                },
            });

            Alpine.store('sidebar', {
                open: window.innerWidth >= 1024,
                collapsed: localStorage.getItem('sme-sidebar-collapsed') === '1',
                toggleMobile() { this.open = !this.open; },
                toggleCollapse() {
                    this.collapsed = !this.collapsed;
                    localStorage.setItem('sme-sidebar-collapsed', this.collapsed ? '1' : '0');
                },
                closeMobile() {
                    if (window.innerWidth < 1024) this.open = false;
                },
            });
        });
    </script>
    @livewireScripts
</body>
</html>
