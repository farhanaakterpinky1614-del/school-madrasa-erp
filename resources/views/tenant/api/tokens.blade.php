@extends('layouts.app')

@section('title', __('ui.nav.api_tokens'))

@section('page-header')
    <div>
        <h1 class="sme-page-title">{{ __('ui.nav.api_tokens') }}</h1>
        <p class="sme-page-desc mt-1.5">{{ __('ui.api_tokens_help') }}</p>
    </div>
@endsection

@section('content')
    @if (! $canApi)
        <x-ui.form-section :title="__('ui.api_access_locked')" :description="__('ui.api_access_locked_help')">
            <p class="text-sm text-muted">{{ __('ui.upgrade_for_api') }}</p>
        </x-ui.form-section>
    @else
        @if ($plainTextToken)
            <x-ui.alert tone="warning" :dismissible="false">
                <p class="font-semibold">{{ __('ui.api_token_once') }}</p>
                <code class="mt-2 block break-all font-mono text-xs">{{ $plainTextToken }}</code>
            </x-ui.alert>
        @endif

        <div class="grid gap-5 lg:grid-cols-3 lg:gap-6">
            <div class="lg:col-span-2 space-y-5">
                <x-ui.table :headers="[__('ui.name'), __('ui.created'), __('ui.last_used'), __('ui.col_action')]" :mobile-cards="true">
                    @forelse ($tokens as $token)
                        <tr>
                            <td class="px-4 py-3.5 font-medium" data-label="{{ __('ui.name') }}">{{ $token->name }}</td>
                            <td class="px-4 py-3.5 text-muted" data-label="{{ __('ui.created') }}">{{ $token->created_at?->timezone('Asia/Dhaka')->format('Y-m-d H:i') }}</td>
                            <td class="px-4 py-3.5 text-muted" data-label="{{ __('ui.last_used') }}">{{ $token->last_used_at?->timezone('Asia/Dhaka')->format('Y-m-d H:i') ?? '—' }}</td>
                            <td class="sme-td-actions px-4 py-3.5" data-label="{{ __('ui.col_action') }}">
                                <form method="POST" action="{{ route('tenant.api.tokens.destroy', $token->id) }}" onsubmit="return confirm('Revoke this token?')">
                                    @csrf
                                    @method('DELETE')
                                    <x-ui.button type="submit" size="sm" variant="outline">{{ __('ui.revoke') }}</x-ui.button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="!p-0" data-label="">
                                <x-ui.empty-state class="m-0 rounded-none border-0" icon="key-square" :title="__('ui.no_api_tokens')" />
                            </td>
                        </tr>
                    @endforelse
                </x-ui.table>

                <div class="overflow-hidden rounded-2xl border border-dashed border-primary-200/70 bg-primary-50/30 p-4 text-sm dark:border-primary-500/20 dark:bg-primary-950/20">
                    <p class="font-semibold tracking-tight">{{ __('ui.api_docs_title') }}</p>
                    <p class="mt-1 text-muted">{{ __('ui.api_docs_help') }}</p>
                    <ul class="mt-3 list-inside list-disc space-y-1 font-mono text-xs text-muted">
                        <li>GET /api/v1/students</li>
                        <li>POST /api/v1/students</li>
                        <li>GET|POST /api/v1/attendance</li>
                        <li>GET /api/v1/fees/summary</li>
                        <li>POST /api/v1/fees/invoices/{id}/payments</li>
                    </ul>
                </div>
            </div>

            <aside>
                <x-ui.form-section :title="__('ui.create_api_token')" :description="__('ui.create_api_token_help')">
                    <form method="POST" action="{{ route('tenant.api.tokens.store') }}" class="space-y-4">
                        @csrf
                        <x-ui.input name="name" :label="__('ui.name')" :value="old('name')" required :error="$errors->first('name')" hint="mobile-app, accounting-sync…" />
                        <div class="sme-form-actions">
                            <x-ui.button type="submit">{{ __('ui.create_token') }}</x-ui.button>
                        </div>
                    </form>
                </x-ui.form-section>
            </aside>
        </div>
    @endif
@endsection
