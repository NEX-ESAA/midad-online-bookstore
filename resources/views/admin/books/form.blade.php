<x-admin-layout :title="$book->exists ? __('Edit book') : __('Add book')">
    <form method="POST" enctype="multipart/form-data" action="{{ $book->exists ? route('admin.books.update', $book) : route('admin.books.store') }}" class="grid gap-6 xl:grid-cols-[1fr_320px]">
        @csrf
        @if ($book->exists) @method('PUT') @endif
        <div class="card grid gap-4 p-6 sm:grid-cols-2">
            @php
                $fields = [
                    ['title', __('Title'), 'text', true, 'sm:col-span-2'],
                    ['author', __('Author'), 'text', true, ''],
                    ['publisher', __('Publisher'), 'text', false, ''],
                    ['isbn', __('ISBN'), 'text', true, ''],
                    ['published_year', __('Publication year'), 'number', false, ''],
                    ['pages', __('Pages'), 'number', false, ''],
                    ['price', __('Price').' ('.__(config('midad.currency')).')', 'number', true, ''],
                    ['stock', __('Stock'), 'number', true, ''],
                    ['low_stock_threshold', __('Low stock alert at'), 'number', true, ''],
                ];
            @endphp
            @foreach ($fields as [$name, $label, $type, $required, $span])
                <div class="{{ $span }}">
                    <label for="{{ $name }}" class="label">{{ $label }}@if ($required) <span class="text-red-500">*</span>@endif</label>
                    <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ old($name, $book->$name) }}" class="input" @required($required) @if ($name === 'price') step="50" min="0" @elseif ($type === 'number') min="0" @endif @if ($name === 'isbn') dir="ltr" @endif>
                    <x-input-error :messages="$errors->get($name)" class="mt-1" />
                </div>
            @endforeach
            <div>
                <label for="category_id" class="label">{{ __('Category') }} <span class="text-red-500">*</span></label>
                <select id="category_id" name="category_id" class="input" required>
                    @foreach ($categories as $c)<option value="{{ $c->id }}" @selected(old('category_id', $book->category_id) == $c->id)>{{ $c->label() }}</option>@endforeach
                </select>
                <x-input-error :messages="$errors->get('category_id')" class="mt-1" />
            </div>
            <div>
                <label for="language" class="label">{{ __('Book language') }}</label>
                <select id="language" name="language" class="input">
                    <option value="ar" @selected(old('language', $book->language) === 'ar')>{{ __('Arabic') }}</option>
                    <option value="en" @selected(old('language', $book->language) === 'en')>{{ __('English') }}</option>
                </select>
            </div>
            <div class="sm:col-span-2">
                <label for="description" class="label">{{ __('Description') }}</label>
                <textarea id="description" name="description" rows="5" class="input">{{ old('description', $book->description) }}</textarea>
                <x-input-error :messages="$errors->get('description')" class="mt-1" />
            </div>
        </div>

        <aside class="grid h-fit gap-4">
            <div class="card p-5" x-data="{ preview: '{{ $book->exists ? $book->coverUrl() : '' }}' }">
                <h2 class="mb-3 font-semibold">{{ __('Cover image') }}</h2>
                <div class="mb-3 grid aspect-[2/3] place-items-center overflow-hidden rounded-lg bg-gray-100">
                    <img x-show="preview" src="{{ $book->exists ? $book->coverUrl() : '' }}" :src="preview" alt="" class="h-full w-full object-cover">
                    <span x-show="!preview" class="text-sm text-gray-400">{{ __('No cover yet') }}</span>
                </div>
                <input type="file" name="cover_file" accept="image/jpeg,image/png,image/webp" class="block w-full text-sm file:me-3 file:rounded-lg file:border-0 file:bg-brand-50 file:px-3 file:py-2 file:text-brand-500"
                       @change="preview = $event.target.files[0] ? URL.createObjectURL($event.target.files[0]) : preview" aria-label="{{ __('Cover image') }}">
                <p class="mt-1 text-xs text-gray-500">{{ __('JPG, PNG or WebP, up to 4 MB.') }}</p>
                <x-input-error :messages="$errors->get('cover_file')" class="mt-1" />
            </div>
            <div class="card grid gap-3 p-5">
                <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $book->is_active)) class="rounded text-brand-500"> {{ __('Visible in the store') }}</label>
                <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $book->is_featured)) class="rounded text-brand-500"> {{ __("Show in editors' picks") }}</label>
                <button class="btn-primary">{{ __('Save') }}</button>
                <a href="{{ route('admin.books.index') }}" class="btn-outline">{{ __('Cancel') }}</a>
            </div>
        </aside>
    </form>
</x-admin-layout>
