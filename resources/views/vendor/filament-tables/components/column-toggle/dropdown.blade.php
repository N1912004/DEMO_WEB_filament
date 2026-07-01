@props([
    'form',
    'maxHeight' => null,
    'triggerAction',
    'width' => 'xs',
])

<x-filament::dropdown
    :max-height="$maxHeight"
    placement="bottom-end"
    shift
    :width="$width"
    wire:key="{{ $this->getId() }}.table.column-toggle"
    {{ $attributes->class(['fi-ta-col-toggle']) }}
>
    <x-slot name="trigger">
        {{ $triggerAction }}
    </x-slot>

    <div class="grid gap-y-4 p-6" x-data="{
        toggleAll(checked) {
            const checkboxes = $el.querySelectorAll('input[type=checkbox]');
            checkboxes.forEach(cb => {
                if (cb.checked !== checked) {
                    cb.checked = checked;
                    cb.dispatchEvent(new Event('change', { bubbles: true }));
                    cb.dispatchEvent(new Event('input', { bubbles: true }));
                }
            });
        }
    }">
        <div class="flex items-center justify-between gap-x-4">
            <h4
                class="text-base font-semibold leading-6 text-gray-950 dark:text-white"
            >
                {{ __('filament-tables::table.column_toggle.heading') }}
            </h4>
            
            <div class="flex items-center gap-x-2 shrink-0">
                <button
                    type="button"
                    class="text-xs text-primary-600 dark:text-primary-400 font-medium hover:underline cursor-pointer"
                    x-on:click="toggleAll(true)"
                >
                    {{ __('patient.select_all') }}
                </button>
                <span class="text-gray-300 dark:text-gray-700">|</span>
                <button
                    type="button"
                    class="text-xs text-gray-500 dark:text-gray-400 font-medium hover:underline cursor-pointer"
                    x-on:click="toggleAll(false)"
                >
                    {{ __('patient.deselect_all') }}
                </button>
            </div>
        </div>

        {{ $form }}
    </div>
</x-filament::dropdown>
