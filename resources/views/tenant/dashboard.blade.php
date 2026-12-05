@extends('layouts.app')

@section('title', __('ui.nav.dashboard'))

@section('page-header')
    <div>
        <p class="sme-page-eyebrow mb-1.5">Phase 02</p>
        <h1 class="sme-page-title">{{ $tenant->name }}</h1>
        <p class="sme-page-desc mt-1.5 max-w-2xl">{{ __('ui.tenant_dashboard_help') }}</p>
    </div>
    <x-ui.badge tone="success">{{ $tenant->plan?->name ?? '—' }}</x-ui.badge>
@endsection

@section('content')
    <div class="mb-6 grid gap-3 sm:grid-cols-3 sm:gap-4">
        @foreach ($usage as $key => $row)
            <div class="sme-kpi sme-kpi-indigo px-4 py-4 ps-5">
                <p class="text-xs font-semibold uppercase tracking-wide text-muted">{{ __('ui.usage_'.$key) }}</p>
                <p class="mt-2 text-2xl font-semibold tracking-tight tabular-nums">{{ number_format($row['current']) }}</p>
                <p class="mt-1 text-xs text-muted">
                    {{ __('ui.limit') }}:
                    {{ $row['limit'] === null ? '∞' : number_format($row['limit']) }}
                </p>
            </div>
        @endforeach
    </div>

    <div class="grid gap-5 lg:grid-cols-3 lg:gap-6">
        <div class="space-y-5 lg:col-span-2 lg:space-y-6">
            <x-ui.form-section :title="__('ui.institution_name')" :description="$tenant->institution?->name">
                <dl class="grid gap-4 text-sm sm:grid-cols-2">
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-wide text-muted">{{ __('ui.institution_type') }}</dt>
                        <dd class="mt-1 font-medium">{{ config('sme.institution_types.'.$tenant->institution_type) }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-wide text-muted">{{ __('ui.col_slug') }}</dt>
                        <dd class="mt-1 font-medium">{{ $tenant->slug }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-wide text-muted">{{ __('ui.primary_domain') }}</dt>
                        <dd class="mt-1 font-medium">{{ $tenant->primaryDomain?->host }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-wide text-muted">{{ __('ui.subscription_status') }}</dt>
                        <dd class="mt-1 font-medium">{{ $tenant->currentSubscription?->status ?? '—' }}</dd>
                    </div>
                </dl>
                <div class="mt-5">
                    <a href="{{ route('tenant.institution.edit') }}" class="sme-link-action">{{ __('ui.edit_institution') }}</a>
                </div>
            </x-ui.form-section>

            <x-ui.form-section :title="__('ui.module_access')">
                <div class="grid gap-2 sm:grid-cols-2">
                    @foreach ($modules as $module)
                        <div class="flex min-h-11 items-center justify-between rounded-xl border border-sme bg-surface/50 px-3 py-2.5 text-sm">
                            <span class="font-medium">{{ $module['name'] }}</span>
                            <x-ui.badge :tone="$module['accessible'] ? 'success' : 'warning'">
                                {{ $module['accessible'] ? __('ui.enabled') : __('ui.locked') }}
                            </x-ui.badge>
                        </div>
                    @endforeach
                </div>
            </x-ui.form-section>
        </div>

        <aside>
            <x-ui.form-section :title="__('ui.quick_links')">
                <ul class="space-y-1 text-sm">
                    <li><a class="sme-link-action inline-flex min-h-10 items-center" href="{{ route('tenant.domains.index') }}">{{ __('ui.nav.domains') }}</a></li>
                    <li><a class="sme-link-action inline-flex min-h-10 items-center" href="{{ route('tenant.subscription.show') }}">{{ __('ui.nav.subscription') }}</a></li>
                    <li><a class="sme-link-action inline-flex min-h-10 items-center" href="{{ route('tenant.usage.index') }}">{{ __('ui.nav.usage') }}</a></li>
                </ul>
            </x-ui.form-section>
        </aside>
    </div>
@endsection
