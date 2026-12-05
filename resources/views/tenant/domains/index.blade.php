@extends('layouts.app')

@section('title', __('ui.nav.domains'))

@section('page-header')
    <div>
        <h1 class="sme-page-title">{{ __('ui.nav.domains') }}</h1>
        <p class="sme-page-desc mt-1.5">{{ __('ui.domains_help') }}</p>
    </div>
@endsection

@section('content')
    <div class="grid gap-5 lg:grid-cols-3 lg:gap-6">
        <div class="space-y-4 lg:col-span-2">
            <x-ui.table :headers="[__('ui.host'), __('ui.type'), __('ui.col_status'), __('ui.col_action')]" :mobile-cards="true">
                @foreach ($domains as $domain)
                    <tr>
                        <td class="px-4 py-3.5 font-medium" data-label="{{ __('ui.host') }}">
                            <span class="inline-flex flex-wrap items-center gap-2">
                                {{ $domain->host }}
                                @if ($domain->is_primary)
                                    <x-ui.badge tone="success">primary</x-ui.badge>
                                @endif
                            </span>
                        </td>
                        <td class="px-4 py-3.5 text-muted" data-label="{{ __('ui.type') }}">{{ $domain->type }}</td>
                        <td class="px-4 py-3.5" data-label="{{ __('ui.col_status') }}">
                            <x-ui.badge :tone="$domain->isVerified() ? 'success' : ($domain->verification_status === 'failed' ? 'danger' : 'warning')">{{ $domain->verification_status }}</x-ui.badge>
                        </td>
                        <td class="sme-td-actions px-4 py-3.5" data-label="{{ __('ui.col_action') }}">
                            @if ($domain->type === 'custom' && ! $domain->isVerified())
                                <form method="POST" action="{{ route('tenant.domains.verify', $domain) }}">
                                    @csrf
                                    <x-ui.button type="submit" size="sm" variant="outline">{{ __('ui.verify_domain') }}</x-ui.button>
                                </form>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </x-ui.table>

            @php
                $pendingCustom = $domains->first(fn ($d) => $d->type === 'custom' && ! $d->isVerified() && $d->verification_token);
            @endphp
            @if ($pendingCustom)
                <div class="overflow-hidden rounded-2xl border border-dashed border-primary-200/70 bg-primary-50/30 p-4 text-sm dark:border-primary-500/20 dark:bg-primary-950/20">
                    <p class="font-semibold tracking-tight">{{ __('ui.dns_instructions_title') }}</p>
                    <p class="mt-1 text-muted">{{ __('ui.dns_instructions_help') }}</p>
                    <dl class="mt-3 space-y-2 font-mono text-xs">
                        <div>
                            <dt class="text-muted">TXT name</dt>
                            <dd class="break-all">{{ $verification->txtName($pendingCustom) }}</dd>
                        </div>
                        <div>
                            <dt class="text-muted">TXT value</dt>
                            <dd class="break-all">{{ $verification->expectedTxtValue($pendingCustom) }}</dd>
                        </div>
                        <div>
                            <dt class="text-muted">HTTP fallback</dt>
                            <dd class="break-all">https://{{ $pendingCustom->host }}{{ $verification->httpChallengePath() }} → {{ $pendingCustom->verification_token }}</dd>
                        </div>
                    </dl>
                </div>
            @endif
        </div>

        <aside>
            <x-ui.form-section :title="__('ui.add_custom_domain')" :description="__('ui.custom_domain_verify_help')">
                @if ($canCustomDomain)
                    <form method="POST" action="{{ route('tenant.domains.store') }}" class="space-y-4">
                        @csrf
                        <x-ui.input name="host" :label="__('ui.host')" :value="old('host')" required :error="$errors->first('host')" hint="example.edu.bd" />
                        <div class="sme-form-actions">
                            <x-ui.button type="submit">{{ __('ui.add_domain') }}</x-ui.button>
                        </div>
                    </form>
                @else
                    <p class="text-sm text-muted">{{ __('ui.custom_domain_enterprise_only') }}</p>
                @endif
            </x-ui.form-section>
        </aside>
    </div>
@endsection
