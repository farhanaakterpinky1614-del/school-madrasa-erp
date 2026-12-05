@extends('layouts.app')

@section('title', __('ui.nav.fee_invoices'))

@section('page-header')
    <div>
        <p class="sme-page-eyebrow mb-1.5">Phase 11</p>
        <h1 class="sme-page-title">{{ __('ui.nav.fee_invoices') }}</h1>
        <p class="sme-page-desc mt-1.5">{{ __('ui.fee_invoices_help') }}</p>
    </div>
    @can('fees.invoice.manage')
        <div class="sme-page-actions">
            <a href="{{ route('tenant.fees.invoices.create') }}"><x-ui.button type="button">{{ __('ui.new_invoice') }}</x-ui.button></a>
        </div>
    @endcan
@endsection

@section('content')
    <x-ui.filter-bar>
        <x-ui.select name="status" :label="__('ui.col_status')">
            <option value="">{{ __('ui.all_statuses') }}</option>
            @foreach ($invoiceStatuses as $st)
                <option value="{{ $st }}" @selected($filterStatus === $st)>{{ __('ui.invoice_status_'.$st) }}</option>
            @endforeach
        </x-ui.select>
        <x-ui.select name="student_id" :label="__('ui.col_student')">
            <option value="">{{ __('ui.all_students') }}</option>
            @foreach ($students as $student)
                <option value="{{ $student->id }}" @selected((int) $filterStudentId === (int) $student->id)>{{ $student->full_name }}</option>
            @endforeach
        </x-ui.select>
        <x-slot:actions>
            <x-ui.button type="submit" variant="secondary">{{ __('ui.filter') }}</x-ui.button>
        </x-slot:actions>
    </x-ui.filter-bar>

    <x-ui.table :headers="[__('ui.invoice_number'), __('ui.col_student'), __('ui.title'), __('ui.col_status'), __('ui.total_bdt'), __('ui.balance_bdt'), __('ui.due_date'), __('ui.col_action')]" :mobile-cards="true">
        @forelse ($invoices as $invoice)
            <tr>
                <td class="px-4 py-3.5 font-medium" data-label="{{ __('ui.invoice_number') }}">{{ $invoice->invoice_number }}</td>
                <td class="px-4 py-3.5" data-label="{{ __('ui.col_student') }}">{{ $invoice->student?->full_name }}</td>
                <td class="px-4 py-3.5 text-muted" data-label="{{ __('ui.title') }}">{{ $invoice->title }}</td>
                <td class="px-4 py-3.5" data-label="{{ __('ui.col_status') }}">
                    <x-ui.badge tone="primary">{{ __('ui.invoice_status_'.$invoice->status) }}</x-ui.badge>
                </td>
                <td class="px-4 py-3.5 tabular-nums" data-label="{{ __('ui.total_bdt') }}">{{ \Modules\Fees\Support\Money::formatBdt($invoice->total) }}</td>
                <td class="px-4 py-3.5 tabular-nums" data-label="{{ __('ui.balance_bdt') }}">{{ \Modules\Fees\Support\Money::formatBdt($invoice->balance) }}</td>
                <td class="px-4 py-3.5 text-muted" data-label="{{ __('ui.due_date') }}">{{ $invoice->due_date?->format('Y-m-d') ?? '—' }}</td>
                <td class="sme-td-actions px-4 py-3.5" data-label="{{ __('ui.col_action') }}">
                    <a href="{{ route('tenant.fees.invoices.show', $invoice) }}" class="sme-link-action">{{ __('ui.view') }}</a>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="8" class="!p-0" data-label="">
                    <x-ui.empty-state class="m-0 rounded-none border-0 shadow-none" icon="file-text" :title="__('ui.no_records')" />
                </td>
            </tr>
        @endforelse
    </x-ui.table>
    <div class="mt-4">{{ $invoices->links() }}</div>
@endsection
