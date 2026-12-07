<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('admin.settings') }}</h2>
    </x-slot>

    @php
        $locales = LaravelLocalization::getSupportedLocales();
        $default = function (string $key, string $locale) {
            $text = trans("front.$key", [], $locale);
            return $text === "front.$key" ? '' : $text;
        };
        $inputClass = 'block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm';
    @endphp

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if ($errors->any())
                <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-lg">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <p class="mb-6 text-sm text-gray-600">{{ __('admin.settings_help') }}</p>

            <form action="{{ route('dashboard.settings.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')

                @foreach ($groups as $group => $fields)
                    <div class="bg-white shadow-sm sm:rounded-lg p-6">
                        <h3 class="text-lg font-bold text-gray-800 mb-4 pb-2 border-b">{{ __("admin.settings_group_$group") }}</h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-4">
                            @foreach ($fields as $key => $field)
                                @if ($field['type'] === 'image')
                                    <div>
                                        <x-input-label :for="$key" :value="__('admin.setting_' . $key)" />
                                        <input id="{{ $key }}" type="file" name="{{ $key }}" accept="image/*" class="{{ $inputClass }} p-2 border">
                                        @if (! empty($values[$key]))
                                            <div class="flex items-center gap-3 mt-2">
                                                <img src="{{ asset($values[$key]) }}" class="h-16 rounded border object-cover" alt="">
                                                <label class="text-sm text-red-600"><input type="checkbox" name="remove_{{ $key }}" value="1" class="me-1">{{ __('admin.remove') }}</label>
                                            </div>
                                        @endif
                                    </div>
                                @elseif (! empty($field['translatable']))
                                    @foreach ($locales as $locale => $props)
                                        @php $name = "{$key}_{$locale}"; @endphp
                                        <div>
                                            <x-input-label :for="$name" :value="__('admin.setting_' . $key) . ' (' . $props['native'] . ')'" />
                                            @if ($field['type'] === 'textarea')
                                                <textarea id="{{ $name }}" name="{{ $name }}" rows="3" dir="{{ $locale === 'ar' ? 'rtl' : 'ltr' }}"
                                                    placeholder="{{ $default($key, $locale) }}" class="{{ $inputClass }}">{{ old($name, $values[$name] ?? '') }}</textarea>
                                            @else
                                                <input id="{{ $name }}" name="{{ $name }}" type="text" dir="{{ $locale === 'ar' ? 'rtl' : 'ltr' }}"
                                                    value="{{ old($name, $values[$name] ?? '') }}" placeholder="{{ $default($key, $locale) }}" class="{{ $inputClass }}">
                                            @endif
                                        </div>
                                    @endforeach
                                @else
                                    <div>
                                        <x-input-label :for="$key" :value="__('admin.setting_' . $key)" />
                                        <input id="{{ $key }}" name="{{ $key }}" type="{{ $field['type'] }}" dir="{{ $field['dir'] ?? 'ltr' }}"
                                            value="{{ old($key, $values[$key] ?? '') }}"
                                            placeholder="{{ $field['type'] === 'url' ? 'https://' : '' }}" class="{{ $inputClass }}">
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>
                @endforeach

                <div class="flex justify-end">
                    <x-primary-button class="px-10">{{ __('admin.save') }}</x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
