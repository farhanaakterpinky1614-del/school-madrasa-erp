<div>
    <div class="sme-page-header mb-6 flex flex-col gap-3 border-b border-sme/70 pb-5 sm:flex-row sm:items-start sm:justify-between">
        <div>
            <p class="sme-page-eyebrow mb-1.5">UI kit</p>
            <h1 class="sme-page-title">{{ __('ui.components_title') }}</h1>
            <p class="sme-page-desc mt-1.5">{{ __('ui.components_subtitle') }}</p>
        </div>
        <div class="sme-page-actions">
            <x-ui.button type="button" @click="$dispatch('open-modal', 'confirm-demo')">
                <x-lucide-message-square class="h-4 w-4" />
                {{ __('ui.open_modal') }}
            </x-ui.button>
        </div>
    </div>

    <div class="grid gap-5 lg:grid-cols-2 lg:gap-6">
        <x-ui.form-section :title="__('ui.form_demo')" :description="__('ui.form_demo_help')">
            <form wire:submit="save" class="space-y-4">
                <x-ui.input
                    wire:model="name"
                    :label="__('ui.field_name')"
                    :error="$errors->first('name')"
                    id="demo-name"
                />
                <x-ui.input
                    type="email"
                    wire:model="email"
                    :label="__('ui.field_email')"
                    :error="$errors->first('email')"
                    id="demo-email"
                />
                <x-ui.select wire:model="status" :label="__('ui.field_status')" id="demo-status">
                    <option value="active">{{ __('ui.status_active') }}</option>
                    <option value="pending">{{ __('ui.status_pending') }}</option>
                    <option value="archived">{{ __('ui.status_archived') }}</option>
                </x-ui.select>
                <x-ui.textarea wire:model="notes" :label="__('ui.field_notes')" id="demo-notes" />

                <div class="sme-form-actions pt-1">
                    <x-ui.button type="submit">{{ __('ui.save') }}</x-ui.button>
                    <x-ui.button type="button" variant="outline">{{ __('ui.cancel') }}</x-ui.button>
                    <x-ui.button type="button" variant="danger">{{ __('ui.delete') }}</x-ui.button>
                </div>
            </form>
        </x-ui.form-section>

        <div class="space-y-5 lg:space-y-6">
            <x-ui.form-section :title="__('ui.badges_title')">
                <div class="flex flex-wrap gap-2">
                    <x-ui.badge tone="primary">Primary</x-ui.badge>
                    <x-ui.badge tone="success">{{ __('ui.status_active') }}</x-ui.badge>
                    <x-ui.badge tone="warning">{{ __('ui.status_pending') }}</x-ui.badge>
                    <x-ui.badge tone="danger">{{ __('ui.status_archived') }}</x-ui.badge>
                    <x-ui.badge>Slate</x-ui.badge>
                </div>
            </x-ui.form-section>

            <x-ui.filter-bar>
                <x-ui.input name="q" :label="__('ui.search')" value="" class="min-w-[12rem]" />
                <x-ui.select name="status" :label="__('ui.col_status')">
                    <option value="">{{ __('ui.all') }}</option>
                    <option value="active">{{ __('ui.status_active') }}</option>
                </x-ui.select>
                <x-slot:actions>
                    <x-ui.button type="button" variant="secondary">{{ __('ui.filter') }}</x-ui.button>
                </x-slot:actions>
            </x-ui.filter-bar>

            <x-ui.table :headers="[__('ui.col_name'), __('ui.col_status'), __('ui.col_action')]" :mobile-cards="true">
                <tr>
                    <td class="px-4 py-3.5 font-medium" data-label="{{ __('ui.col_name') }}">Ayesha Rahman</td>
                    <td class="px-4 py-3.5" data-label="{{ __('ui.col_status') }}"><x-ui.badge tone="success">{{ __('ui.status_active') }}</x-ui.badge></td>
                    <td class="sme-td-actions px-4 py-3.5" data-label="{{ __('ui.col_action') }}">
                        <x-ui.button size="sm" variant="ghost" type="button">{{ __('ui.view') }}</x-ui.button>
                    </td>
                </tr>
                <tr>
                    <td class="px-4 py-3.5 font-medium" data-label="{{ __('ui.col_name') }}">মোহাম্মদ করিম</td>
                    <td class="px-4 py-3.5" data-label="{{ __('ui.col_status') }}"><x-ui.badge tone="warning">{{ __('ui.status_pending') }}</x-ui.badge></td>
                    <td class="sme-td-actions px-4 py-3.5" data-label="{{ __('ui.col_action') }}">
                        <x-ui.button size="sm" variant="ghost" type="button">{{ __('ui.view') }}</x-ui.button>
                    </td>
                </tr>
                <tr>
                    <td class="px-4 py-3.5 font-medium" data-label="{{ __('ui.col_name') }}">عبد الله</td>
                    <td class="px-4 py-3.5" data-label="{{ __('ui.col_status') }}"><x-ui.badge tone="primary">Primary</x-ui.badge></td>
                    <td class="sme-td-actions px-4 py-3.5" data-label="{{ __('ui.col_action') }}">
                        <x-ui.button size="sm" variant="ghost" type="button">{{ __('ui.view') }}</x-ui.button>
                    </td>
                </tr>
            </x-ui.table>

            <x-ui.empty-state icon="inbox" :title="__('ui.no_records')" description="Polish empty states with one sentence + one CTA.">
                <x-slot:action>
                    <x-ui.button type="button" size="sm">{{ __('ui.new_record') }}</x-ui.button>
                </x-slot:action>
            </x-ui.empty-state>
        </div>
    </div>

    <x-ui.modal name="confirm-demo" :title="__('ui.modal_title')">
        <p class="text-sm text-muted">{{ __('ui.modal_body') }}</p>
        <x-slot:footer>
            <x-ui.button type="button" variant="outline" @click="$dispatch('close-modal', 'confirm-demo')">
                {{ __('ui.cancel') }}
            </x-ui.button>
            <x-ui.button type="button" @click="$dispatch('close-modal', 'confirm-demo')">
                {{ __('ui.confirm') }}
            </x-ui.button>
        </x-slot:footer>
    </x-ui.modal>
</div>
