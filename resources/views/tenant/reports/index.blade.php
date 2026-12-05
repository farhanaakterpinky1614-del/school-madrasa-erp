@extends('layouts.app')

@section('title', __('ui.nav.reports_hub'))

@section('page-header')
    <div>
        <p class="sme-page-eyebrow mb-1.5">Phase 15</p>
        <h1 class="sme-page-title">{{ __('ui.nav.reports_hub') }}</h1>
        <p class="sme-page-desc mt-1.5">{{ __('ui.reports_hub_help') }}</p>
    </div>
@endsection

@section('content')
    <div class="grid gap-3 sm:gap-4 md:grid-cols-2 xl:grid-cols-4">
        <a href="{{ route('tenant.reports.id-cards.students.index') }}" class="sme-hub-tile">
            <p class="sme-page-eyebrow">{{ __('ui.student_id_cards') }}</p>
            <p class="mt-2 text-lg font-semibold tracking-tight">{{ __('ui.batch_print_id_cards') }}</p>
            <p class="mt-1 text-sm text-muted">{{ __('ui.student_id_cards_hub_help') }}</p>
        </a>
        <a href="{{ route('tenant.reports.id-cards.staff.index') }}" class="sme-hub-tile">
            <p class="sme-page-eyebrow">{{ __('ui.staff_id_cards') }}</p>
            <p class="mt-2 text-lg font-semibold tracking-tight">{{ __('ui.staff_credentials') }}</p>
            <p class="mt-1 text-sm text-muted">{{ __('ui.staff_id_cards_hub_help') }}</p>
        </a>
        <a href="{{ route('tenant.reports.certificates.templates.index') }}" class="sme-hub-tile">
            <p class="sme-page-eyebrow">{{ __('ui.certificates') }}</p>
            <p class="mt-2 text-lg font-semibold tracking-tight">{{ $templateCount }} {{ __('ui.templates') }} · {{ $issueCount }} {{ __('ui.issued') }}</p>
            <p class="mt-1 text-sm text-muted">{{ __('ui.certificates_hub_help') }}</p>
        </a>
        <a href="{{ route('tenant.reports.exports.index') }}" class="sme-hub-tile">
            <p class="sme-page-eyebrow">{{ __('ui.exports') }}</p>
            <p class="mt-2 text-lg font-semibold tracking-tight">{{ $completedExports }} / {{ $exportCount }} {{ __('ui.completed') }}</p>
            <p class="mt-1 text-sm text-muted">{{ __('ui.exports_hub_help') }}</p>
        </a>
    </div>

    <div class="mt-6 overflow-hidden rounded-2xl sme-surface">
        <div class="sme-panel-header px-5 py-4">
            <h2 class="text-sm font-semibold tracking-tight">{{ __('ui.quick_links') }}</h2>
        </div>
        <div class="px-5 py-4">
            <ul class="flex flex-wrap gap-x-4 gap-y-2 text-sm">
                <li><a class="sme-link-action" href="{{ route('tenant.reports.certificates.issues.index') }}">{{ __('ui.nav.certificate_issues') }}</a></li>
                <li><a class="sme-link-action" href="{{ route('tenant.reports.id-cards.students.index') }}">{{ __('ui.nav.student_id_cards') }}</a></li>
                <li><a class="sme-link-action" href="{{ route('tenant.reports.exports.index') }}">{{ __('ui.nav.report_exports') }}</a></li>
            </ul>
            <p class="mt-4 text-xs text-muted">{{ __('ui.reports_branding_note') }}</p>
        </div>
    </div>
@endsection
