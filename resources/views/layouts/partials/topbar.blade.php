@php
    use App\Core\Support\Locale;
    use App\Core\Tenancy\CurrentTenant;
    $locales = Locale::all();
    $user = auth()->user();
    $tenant = app(CurrentTenant::class)->get();
    $title = $tenant?->name
        ?? ($user?->is_platform_admin ? __('ui.platform_console') : __('ui.demo_tenant'));
    $subtitle = $user?->is_platform_admin
        ? __('ui.super_admin')
        : ($tenant?->slug ? $tenant->slug.'.'.config('sme.tenancy.base_domain') : __('ui.phase_02_engine'));
@endphp

<header class="sme-topbar-shell sticky top-0 z-20">
    <div class="sme-topbar-accent"></div>
    <div class="flex h-14 items-center gap-2.5 px-3 sm:h-16 sm:gap-3 sm:px-6 lg:px-8">
        <button
            type="button"
            class="sme-touch-target inline-flex items-center justify-center rounded-xl border border-sme bg-surface/80 p-2 text-muted shadow-sme-soft lg:hidden"
            @click="$store.sidebar.toggleMobile()"
            aria-label="{{ __('ui.open_menu') }}"
        >
            <x-lucide-menu class="h-5 w-5" />
        </button>

        <div class="min-w-0 flex-1">
            <p class="truncate text-sm font-semibold tracking-tight sm:text-[0.95rem]">{{ $title }}</p>
            <p class="truncate text-[11px] text-muted sm:text-xs">{{ $subtitle }}</p>
        </div>

        <div class="flex items-center gap-1.5 sm:gap-2">
            <div class="relative" x-data="{ open: false }">
                <button
                    type="button"
                    class="sme-touch-target inline-flex items-center gap-1.5 rounded-xl border border-sme bg-surface/90 px-2.5 py-2 text-xs font-medium text-[color:var(--sme-text)] shadow-sme-soft transition hover:border-primary-300/60"
                    @click="open = !open"
                    @keydown.escape.window="open = false"
                    :aria-expanded="open"
                    aria-haspopup="listbox"
                    aria-label="{{ __('ui.language') }}"
                >
                    <x-lucide-languages class="h-4 w-4 text-primary-600 dark:text-primary-400" />
                    <span class="hidden sm:inline">{{ $locales[app()->getLocale()]['native'] ?? strtoupper(app()->getLocale()) }}</span>
                </button>
                <div
                    x-show="open"
                    x-transition
                    @click.outside="open = false"
                    class="absolute end-0 z-30 mt-2 w-44 overflow-hidden rounded-xl sme-surface-solid shadow-sme"
                    style="display: none;"
                    role="listbox"
                >
                    @foreach ($locales as $code => $meta)
                        <a
                            href="{{ route('locale.update', $code) }}"
                            class="flex min-h-11 items-center justify-between px-3 py-2.5 text-sm transition hover:bg-primary-50/80 dark:hover:bg-primary-950/40 {{ app()->getLocale() === $code ? 'bg-gradient-to-r from-primary-50 to-secondary-50 text-primary-700 dark:from-primary-950/50 dark:to-secondary-950/30 dark:text-primary-300' : '' }}"
                            role="option"
                            aria-selected="{{ app()->getLocale() === $code ? 'true' : 'false' }}"
                        >
                            <span>{{ $meta['native'] }}</span>
                            <span class="text-xs text-muted uppercase">{{ $code }}</span>
                        </a>
                    @endforeach
                </div>
            </div>

            <button
                type="button"
                class="sme-touch-target inline-flex items-center justify-center rounded-xl border border-sme bg-surface/90 p-2 text-muted shadow-sme-soft transition hover:text-[color:var(--sme-text)] hover:border-primary-300/60"
                @click="$store.theme.toggle()"
                aria-label="{{ __('ui.toggle_theme') }}"
            >
                <x-lucide-sun class="h-4 w-4 dark:hidden" />
                <x-lucide-moon class="hidden h-4 w-4 dark:block" />
            </button>

            @if ($user)
                <div class="hidden items-center gap-2 rounded-xl border border-sme bg-surface/90 px-2.5 py-1.5 shadow-sme-soft sm:flex">
                    <span class="sme-brand-mark flex h-7 w-7 items-center justify-center rounded-full text-[10px] font-semibold text-white">
                        {{ strtoupper(substr($user->name, 0, 2)) }}
                    </span>
                    <div class="leading-tight">
                        <p class="text-xs font-semibold">{{ $user->name }}</p>
                        <p class="text-[11px] text-muted">
                            {{ $user->is_platform_admin ? __('ui.super_admin') : __('ui.tenant_admin') }}
                        </p>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="sme-touch-target inline-flex items-center justify-center rounded-xl border border-sme bg-surface/90 p-2 text-muted shadow-sme-soft transition hover:text-danger-600" aria-label="{{ __('ui.sign_out') }}">
                        <x-lucide-log-out class="h-4 w-4" />
                    </button>
                </form>
            @endif
        </div>
    </div>
</header>
