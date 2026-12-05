@extends('layouts.app')

@section('title', __('ui.nav.daily_attendance'))

@section('page-header')
    <div>
        <p class="sme-page-eyebrow mb-1.5">Phase 08</p>
        <h1 class="sme-page-title">{{ __('ui.nav.daily_attendance') }}</h1>
        <p class="sme-page-desc mt-1.5">{{ __('ui.daily_attendance_help') }}</p>
    </div>
@endsection

@section('content')
    @if ($scoped ?? false)
        <x-ui.alert tone="info" :dismissible="false">{{ __('ui.attendance_teacher_scope_hint') }}</x-ui.alert>
    @endif

    <x-ui.filter-bar>
        <x-ui.input name="date" type="date" :label="__('ui.attendance_date')" :value="$date" />
        <x-ui.select name="class_id" :label="__('ui.nav.classes')">
            @foreach ($classes as $class)
                <option value="{{ $class->id }}" @selected((int) $classId === (int) $class->id)>{{ $class->name }}</option>
            @endforeach
        </x-ui.select>
        <x-ui.select name="section_id" :label="__('ui.nav.sections')">
            <option value="">{{ __('ui.all_sections') }}</option>
            @foreach ($sections as $section)
                @if (! $classId || (int) $section->school_class_id === (int) $classId)
                    <option value="{{ $section->id }}" @selected((int) $sectionId === (int) $section->id)>{{ $section->name }}</option>
                @endif
            @endforeach
        </x-ui.select>
        <x-slot:actions>
            <x-ui.button type="submit" variant="secondary">{{ __('ui.load_register') }}</x-ui.button>
        </x-slot:actions>
    </x-ui.filter-bar>

    @if ($students->isEmpty())
        <x-ui.empty-state icon="clipboard-list" :title="__('ui.no_enrolled_students')" />
    @else
        <form
            method="POST"
            action="{{ route('tenant.attendance.daily.store') }}"
            class="space-y-4"
            x-data="attendanceRegister()"
            @keydown.window="onHotkey($event)"
        >
            @csrf
            <input type="hidden" name="attendance_date" value="{{ $date }}" />
            <input type="hidden" name="school_class_id" value="{{ $classId }}" />
            <input type="hidden" name="section_id" value="{{ $sectionId }}" />

            <div class="sme-toolbar">
                <button type="button" @click="markAll('present')" class="inline-flex min-h-10 items-center rounded-xl border border-sme bg-surface/90 px-3 py-2 text-sm font-semibold shadow-sme-soft transition hover:border-primary-300/60">
                    {{ __('ui.mark_all_present') }}
                </button>
                <button type="button" @click="markAll('absent')" class="inline-flex min-h-10 items-center rounded-xl border border-sme bg-surface/90 px-3 py-2 text-sm font-semibold shadow-sme-soft transition hover:border-primary-300/60">
                    {{ __('ui.mark_all_absent') }}
                </button>
                <p class="text-xs text-muted">{{ __('ui.attendance_keyboard_hint') }}</p>
            </div>

            <div class="sme-table-shell overflow-hidden rounded-2xl sme-surface">
                <div class="sme-table-scroll overflow-x-auto">
                    <table class="sme-table min-w-full text-sm">
                        <thead class="sme-panel-header">
                            <tr>
                                <th class="sme-th">#</th>
                                <th class="sme-th">{{ __('ui.col_name') }}</th>
                                <th class="sme-th">{{ __('ui.col_status') }}</th>
                                <th class="sme-th">{{ __('ui.notes') }}</th>
                            </tr>
                        </thead>
                        <tbody class="sme-tbody">
                            @foreach ($students as $i => $student)
                                @php $row = $existing->get($student->id); $current = $row?->status ?? 'present'; @endphp
                                <tr
                                    :class="{ 'ring-2 ring-inset ring-primary-400/50': focusIndex === {{ $i }} }"
                                    @click="focusIndex = {{ $i }}"
                                >
                                    <td class="px-4 py-3.5 text-muted">{{ $student->roll_number ?? ($i + 1) }}</td>
                                    <td class="px-4 py-3.5 font-medium">
                                        {{ $student->full_name }}
                                        <span class="ms-2 text-xs text-muted">{{ $student->student_code }}</span>
                                        <input type="hidden" name="entries[{{ $i }}][student_id]" value="{{ $student->id }}" />
                                    </td>
                                    <td class="px-4 py-3.5">
                                        <div class="flex flex-wrap gap-1.5" role="group" aria-label="{{ __('ui.col_status') }}">
                                            @foreach ($statuses as $st)
                                                @php
                                                    $abbr = match ($st) {
                                                        'present' => 'P',
                                                        'absent' => 'A',
                                                        'late' => 'L',
                                                        'excused' => 'E',
                                                        'leave' => 'V',
                                                        default => strtoupper(substr($st, 0, 1)),
                                                    };
                                                @endphp
                                                <label class="cursor-pointer">
                                                    <input
                                                        type="radio"
                                                        class="peer sr-only"
                                                        name="entries[{{ $i }}][status]"
                                                        value="{{ $st }}"
                                                        x-ref="status_{{ $i }}_{{ $st }}"
                                                        @checked($current === $st)
                                                    />
                                                    <span
                                                        class="inline-flex min-h-9 items-center gap-1 rounded-lg border border-sme px-2.5 py-1.5 text-xs font-semibold uppercase tracking-wide text-muted transition peer-checked:border-primary-500 peer-checked:bg-primary-50 peer-checked:text-primary-800 dark:peer-checked:border-primary-400 dark:peer-checked:bg-primary-950/40 dark:peer-checked:text-primary-200"
                                                    >
                                                        <span aria-hidden="true">{{ $abbr }}</span>
                                                        <span>{{ __('ui.att_'.$st) }}</span>
                                                    </span>
                                                </label>
                                            @endforeach
                                        </div>
                                    </td>
                                    <td class="px-4 py-3.5">
                                        <input type="text" name="entries[{{ $i }}][notes]" value="{{ $row?->notes ?? '' }}" class="sme-control min-h-10 min-w-[8rem]" />
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="sme-form-actions">
                <x-ui.button type="submit">{{ __('ui.mark_attendance') }}</x-ui.button>
            </div>
        </form>

        <script>
            function attendanceRegister() {
                return {
                    focusIndex: 0,
                    studentCount: {{ $students->count() }},
                    markAll(status) {
                        for (let i = 0; i < this.studentCount; i++) {
                            const el = this.$refs['status_' + i + '_' + status];
                            if (el) el.checked = true;
                        }
                    },
                    onHotkey(e) {
                        if (['INPUT', 'TEXTAREA', 'SELECT'].includes(e.target.tagName) && e.target.type !== 'radio') return;
                        const map = { p: 'present', a: 'absent', l: 'late', e: 'excused', v: 'leave' };
                        const key = e.key.toLowerCase();
                        if (map[key]) {
                            e.preventDefault();
                            const el = this.$refs['status_' + this.focusIndex + '_' + map[key]];
                            if (el) el.checked = true;
                            this.focusIndex = Math.min(this.focusIndex + 1, this.studentCount - 1);
                        }
                        if (e.key === 'ArrowDown') {
                            e.preventDefault();
                            this.focusIndex = Math.min(this.focusIndex + 1, this.studentCount - 1);
                        }
                        if (e.key === 'ArrowUp') {
                            e.preventDefault();
                            this.focusIndex = Math.max(this.focusIndex - 1, 0);
                        }
                    },
                };
            }
        </script>
    @endif
@endsection
