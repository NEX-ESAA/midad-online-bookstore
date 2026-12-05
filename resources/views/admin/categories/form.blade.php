<x-admin-layout :title="$category->exists ? __('Edit category') : __('Add category')">
    <form method="POST" action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}" class="card grid max-w-3xl gap-4 p-6 sm:grid-cols-2" x-data="{ icon: '{{ old('icon', $category->icon) }}', color: '{{ old('color', $category->color) }}' }">
        @csrf
        @if ($category->exists) @method('PUT') @endif
        <div><label for="name" class="label">{{ __('Name (Arabic)') }} <span class="text-red-500">*</span></label><input id="name" name="name" value="{{ old('name', $category->name) }}" class="input" required><x-input-error :messages="$errors->get('name')" class="mt-1" /></div>
        <div><label for="name_en" class="label">{{ __('Name (English)') }}</label><input id="name_en" name="name_en" dir="ltr" value="{{ old('name_en', $category->exists ? $category->getTranslation('name', 'en') : '') }}" class="input"><x-input-error :messages="$errors->get('name_en')" class="mt-1" /></div>
        <div><label for="slug" class="label">{{ __('URL slug') }}</label><input id="slug" name="slug" dir="ltr" value="{{ old('slug', $category->slug) }}" class="input" placeholder="computer-science"><p class="mt-1 text-xs text-gray-500">{{ __('Leave empty to build it from the English name.') }}</p><x-input-error :messages="$errors->get('slug')" class="mt-1" /></div>
        <div><label for="sort_order" class="label">{{ __('Display order') }}</label><input id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $category->sort_order) }}" class="input"></div>
        <div class="sm:col-span-2"><label for="description" class="label">{{ __('Description') }}</label><textarea id="description" name="description" rows="2" class="input">{{ old('description', $category->description) }}</textarea></div>
        <fieldset class="sm:col-span-2">
            <legend class="label">{{ __('Icon') }}</legend>
            <div class="flex flex-wrap gap-2">
                @foreach ($icons as $icon)
                    <label class="cursor-pointer rounded-xl border-2 p-2" :class="icon === '{{ $icon }}' ? 'border-brand-500 bg-brand-50' : 'border-gray-200'">
                        <input type="radio" name="icon" value="{{ $icon }}" x-model="icon" @checked(old('icon', $category->icon) === $icon) class="sr-only">
                        <img src="{{ asset('images/icons/'.$icon.'.svg') }}" alt="{{ $icon }}" class="h-8 w-8">
                    </label>
                @endforeach
            </div>
        </fieldset>
        <div><label for="color" class="label">{{ __('Color') }}</label><div class="flex items-center gap-2"><input id="color" type="color" name="color" value="{{ old('color', $category->color) }}" x-model="color" class="h-10 w-14 rounded border border-gray-300"><span class="font-mono text-sm" x-text="color"></span></div><x-input-error :messages="$errors->get('color')" class="mt-1" /></div>
        <label class="flex items-center gap-2 self-end text-sm"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $category->is_active)) class="rounded text-brand-500"> {{ __('Visible in the store') }}</label>
        <div class="flex gap-2 sm:col-span-2"><button class="btn-primary">{{ __('Save') }}</button><a href="{{ route('admin.categories.index') }}" class="btn-outline">{{ __('Cancel') }}</a></div>
    </form>
</x-admin-layout>
