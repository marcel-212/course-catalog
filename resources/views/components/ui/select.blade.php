@props([
    'name',
    'options' => [],
    'selected' => null,
    'placeholder' => 'Wybierz opcję',
    'id' => null,
    'valueKey' => 'id',
    'labelKey' => 'name',
    'invalid' => false,
    'disabled' => false,
])

@php
    $optionItems = collect($options)
        ->map(function ($option, $key) use ($valueKey, $labelKey) {
            if (is_array($option) || is_object($option)) {
                $value = data_get($option, $valueKey);
                $label = data_get($option, $labelKey);
            } else {
                $value = $key;
                $label = $option;
            }

            return [
                'value' => (string) $value,
                'label' => (string) $label,
            ];
        })
        ->values()
        ->all();

    $normalizedOptions = array_merge([
        ['value' => '', 'label' => $placeholder],
    ], $optionItems);

    $selectedValue = $selected === null ? '' : (string) $selected;
    $selectedIndex = collect($normalizedOptions)->search(
        fn ($option) => $option['value'] === $selectedValue
    );

    if ($selectedIndex === false) {
        $selectedValue = '';
        $selectedIndex = 0;
    }

    $selectedLabel = $normalizedOptions[$selectedIndex]['label'];
    $id = $id ?? str_replace(['[', ']', '.'], '-', $name);
@endphp

<div
    {{ $attributes->class('relative w-full') }}
    x-data="{
        open: false,
        value: @js($selectedValue),
        label: @js($selectedLabel),
        activeIndex: {{ $selectedIndex }},
        options: @js($normalizedOptions),
        typeahead: '',
        typeaheadTimer: null,

        openList(fromEnd = false) {
            if (@js($disabled) || this.options.length === 0) return;

            this.activeIndex = fromEnd && !this.value
                ? this.options.length - 1
                : Math.max(0, this.options.findIndex(option => option.value === this.value));
            this.open = true;
            this.focusActive();
        },

        toggle() {
            if (this.open) {
                this.close();
                return;
            }

            this.openList();
        },

        moveActive(direction) {
            this.activeIndex = (this.activeIndex + direction + this.options.length) % this.options.length;
            this.focusActive();
        },

        focusActive() {
            this.$nextTick(() => this.$el.querySelectorAll('[data-option-index]')[this.activeIndex]?.focus());
        },

        select(value, label, index) {
            this.value = value;
            this.label = label;
            this.activeIndex = index;
            this.close(true);
        },

        close(restoreFocus = false) {
            this.open = false;

            if (restoreFocus) {
                this.$nextTick(() => this.$refs.trigger.focus());
            }
        },

        search(event) {
            if (event.key.length !== 1 || event.ctrlKey || event.metaKey || event.altKey || event.key === ' ') return;

            clearTimeout(this.typeaheadTimer);
            this.typeahead += event.key.toLocaleLowerCase();

            const matchIndex = this.options.findIndex(option =>
                option.label.toLocaleLowerCase().startsWith(this.typeahead)
            );

            if (matchIndex !== -1) {
                this.activeIndex = matchIndex;

                if (this.open) {
                    this.focusActive();
                } else {
                    this.select(
                        this.options[matchIndex].value,
                        this.options[matchIndex].label,
                        matchIndex
                    );
                }
            }

            this.typeaheadTimer = setTimeout(() => this.typeahead = '', 650);
        },
    }"
    @click.outside="close()"
>
    <input
        type="hidden"
        name="{{ $name }}"
        x-bind:value="value"
        @disabled($disabled)
    >

    <button
        id="{{ $id }}"
        x-ref="trigger"
        type="button"
        aria-haspopup="listbox"
        aria-controls="{{ $id }}-options"
        aria-invalid="{{ $invalid ? 'true' : 'false' }}"
        x-bind:aria-expanded="open.toString()"
        x-on:click="toggle()"
        x-on:keydown.arrow-down.prevent="openList()"
        x-on:keydown.arrow-up.prevent="openList(true)"
        x-on:keydown.enter.prevent="toggle()"
        x-on:keydown.space.prevent="toggle()"
        x-on:keydown="search($event)"
        @disabled($disabled)
        @class([
            'flex h-11 w-full items-center justify-between gap-3 rounded-lg border bg-white px-3 text-left text-base shadow-sm outline-none transition focus:ring-2 disabled:cursor-not-allowed disabled:bg-gray-50 disabled:text-gray-500',
            'border-red-500 focus:border-red-500 focus:ring-red-100' => $invalid,
            'border-gray-300 focus:border-indigo-500 focus:ring-indigo-100' => !$invalid,
        ])
    >
        <span class="truncate" x-text="label"></span>

        <x-heroicon-o-chevron-down
            class="h-4 w-4 shrink-0 text-gray-500 transition-transform duration-150 motion-reduce:transition-none"
            x-bind:class="{ 'rotate-180': open }"
        />
    </button>

    <div
        id="{{ $id }}-options"
        x-cloak
        x-show="open"
        x-on:keydown.escape.prevent.stop="close(true)"
        x-on:keydown.tab="close()"
        x-transition:enter="transition ease-out duration-150 motion-reduce:transition-none"
        x-transition:enter-start="-translate-y-1 scale-95 opacity-0"
        x-transition:enter-end="translate-y-0 scale-100 opacity-100"
        x-transition:leave="transition ease-in duration-100 motion-reduce:transition-none"
        x-transition:leave-start="translate-y-0 scale-100 opacity-100"
        x-transition:leave-end="-translate-y-1 scale-95 opacity-0"
        class="absolute z-30 mt-1 max-h-60 w-full overflow-y-auto rounded-lg border border-gray-200 bg-white p-1 shadow-lg"
    >
        <div role="listbox" aria-labelledby="{{ $id }}">
            @foreach ($normalizedOptions as $index => $option)
                <button
                    type="button"
                    role="option"
                    data-option-index="{{ $index }}"
                    data-value="{{ $option['value'] }}"
                    data-label="{{ $option['label'] }}"
                    x-bind:aria-selected="value === $el.dataset.value"
                    x-bind:class="value === $el.dataset.value
                        ? 'bg-indigo-50 text-indigo-700'
                        : (activeIndex === Number($el.dataset.optionIndex)
                            ? 'bg-gray-50 text-gray-900'
                            : 'text-gray-700')"
                    x-on:click="select($el.dataset.value, $el.dataset.label, Number($el.dataset.optionIndex))"
                    x-on:keydown.arrow-down.prevent="moveActive(1)"
                    x-on:keydown.arrow-up.prevent="moveActive(-1)"
                    x-on:keydown.home.prevent="activeIndex = 0; focusActive()"
                    x-on:keydown.end.prevent="activeIndex = options.length - 1; focusActive()"
                    x-on:keydown="search($event)"
                    class="flex min-h-10 w-full items-center justify-between gap-3 rounded-md px-3 py-2 text-left text-base transition-colors"
                >
                    <span class="truncate">{{ $option['label'] }}</span>

                    <x-heroicon-s-check
                        class="h-4 w-4 shrink-0 text-indigo-600"
                        x-show="value === $el.closest('[role=option]').dataset.value"
                    />
                </button>
            @endforeach
        </div>
    </div>
</div>
