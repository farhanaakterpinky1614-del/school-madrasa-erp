@extends('layouts.app')

@section('title', __('ui.nav.students'))

@section('page-header')
    <div>
        <p class="sme-page-eyebrow mb-1.5">Phase 05</p>
        <h1 class="sme-page-title">{{ __('ui.nav.students') }}</h1>
        <p class="sme-page-desc mt-1.5">{{ __('ui.students_help') }}</p>
    </div>
    <div class="sme-page-actions flex flex-wrap gap-2">
        <a href="{{ route('tenant.students.import.create') }}"><x-ui.button type="button" variant="outline">{{ __('ui.bulk_import') }}</x-ui.button></a>
        <a href="{{ route('tenant.students.create') }}"><x-ui.button type="button">{{ __('ui.new_record') }}</x-ui.button></a>
    </div>
@endsection

@section('content')
    <x-ui.filter-bar>
        <x-ui.input name="q" :label="__('ui.search')" :value="request('q')" class="min-w-[14rem]" />
        <x-ui.select name="status" :label="__('ui.col_status')">
            <option value="">{{ __('ui.all') }}</option>
            @foreach (['active','withdrawn','alumni','transferred'] as $st)
                <option value="{{ $st }}" @selected(request('status') === $st)>{{ __('ui.student_status_'.$st) }}</option>
            @endforeach
        </x-ui.select>
        <x-slot:actions>
            <x-ui.button type="submit" variant="secondary">{{ __('ui.filter') }}</x-ui.button>
        </x-slot:actions>
    </x-ui.filter-bar>

    <x-ui.table :headers="[__('ui.student_id'), __('ui.col_name'), __('ui.class_section'), __('ui.col_status'), __('ui.col_action')]" :mobile-cards="true">
        @forelse ($students as $student)
            <tr>
                <td class="px-4 py-3.5 font-mono text-sm" data-label="{{ __('ui.student_id') }}">{{ $student->student_code }}</td>
                <td class="px-4 py-3.5 font-medium" data-label="{{ __('ui.col_name') }}">{{ $student->full_name }}</td>
                <td class="px-4 py-3.5 text-muted" data-label="{{ __('ui.class_section') }}">
                    @if($student->currentEnrollment)
                        {{ $student->currentEnrollment->schoolClass?->name }}
                        @if($student->currentEnrollment->section) / {{ $student->currentEnrollment->section->name }} @endif
                    @else — @endif
                </td>
                <td class="px-4 py-3.5" data-label="{{ __('ui.col_status') }}"><x-ui.badge :tone="$student->status === 'active' ? 'success' : 'warning'">{{ __('ui.student_status_'.$student->status) }}</x-ui.badge></td>
                <td class="sme-td-actions px-4 py-3.5" data-label="{{ __('ui.col_action') }}"><a href="{{ route('tenant.students.show', $student) }}" class="sme-link-action">{{ __('ui.view') }}</a></td>
            </tr>
        @empty
            <tr>
                <td colspan="5" class="!p-0" data-label="">
                    <x-ui.empty-state class="m-0 rounded-none border-0 shadow-none" icon="users" :title="__('ui.no_records')" />
                </td>
            </tr>
        @endforelse
    </x-ui.table>
    <div class="mt-4">{{ $students->links() }}</div>
@endsection
