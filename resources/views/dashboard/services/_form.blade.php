<!-- Title -->
<div class="grid grid-cols-2 gap-4">
    <!-- Title English  -->
    <div class="mt-4">
        <x-input-label for="title_en" :value="__('admin.english title')" />
        <x-text-input id="title_en" class="block mt-1 w-full" type="text" name="title_en" :value="old('title_en', $service->title['en'] ?? '')" required
            autofocus />
        <x-input-error :messages="$errors->get('title_en')" class="mt-2" />
    </div>
    <!-- Title Arabic  -->
    <div class="mt-4">
        <x-input-label for="title_ar" :value="__('admin.arabic title')" />
        <x-text-input id="title_ar" class="block mt-1 w-full" type="text" name="title_ar" :value="old('title_ar', $service->title['ar'] ?? '')" required
            autofocus />
        <x-input-error :messages="$errors->get('title_ar')" class="mt-2" />
    </div>
</div>
<!-- Icon: Font Awesome class or uploaded image -->
@php $isIconClass = \Illuminate\Support\Str::startsWith((string) $service->icon, 'fa'); @endphp
<div class="grid grid-cols-2 gap-4">
    <div class="mt-4">
        <x-input-label for="icon_class" :value="__('admin.icon_class')" />
        <x-text-input id="icon_class" class="block mt-1 w-full" type="text" name="icon_class" dir="ltr"
            placeholder="fa-solid fa-bowl-food" :value="old('icon_class', $isIconClass ? $service->icon : '')" />
        <p class="text-xs text-gray-500 mt-1">{{ __('admin.icon_class_help') }}</p>
        <x-input-error :messages="$errors->get('icon_class')" class="mt-2" />
    </div>
    <div class="mt-4">
        <x-input-label for="icon" :value="__('admin.icon_image')" />
        <x-text-input id="icon" class="block mt-1 w-full" type="file" name="icon" accept="image/*" />
        <x-input-error :messages="$errors->get('icon')" class="mt-2" />
    </div>
</div>
@if ($service->icon)
    <div class="mt-2">
        @if ($isIconClass)
            <i class="{{ $service->icon }} fa-2x text-gray-700"></i>
        @else
            <img class="w-16 h-16 object-contain rounded-md border" src="{{ asset($service->icon) }}" alt="">
        @endif
    </div>
@endif
<!-- Content -->
<div class="grid grid-cols-2 gap-4">
    <!-- English Content -->
    <div class="mt-4">
        <x-input-label for="content_en" :value="__('admin.english content')" />
        <x-textarea id="content_en" class="block mt-1 w-full" name="content_en"
            rows=5>{{ old('content_en', $service->content['en'] ?? '') }}</x-textarea>
        <x-input-error :messages="$errors->get('content_en')" class="mt-2" />
    </div>
    <!-- Arabic Content -->
    <div class="mt-4">
        <x-input-label for="content_ar" :value="__('admin.arabic content')" />
        <x-textarea id="content_ar" class="block mt-1 w-full" name="content_ar"
            rows=5>{{ old('content_ar', $service->content['ar'] ?? '') }}</x-textarea>
        <x-input-error :messages="$errors->get('content_ar')" class="mt-2" />
    </div>
</div>
