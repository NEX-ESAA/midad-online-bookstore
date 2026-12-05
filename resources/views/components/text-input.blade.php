@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-gray-300 focus:border-ink-500 focus:ring-ink-500 rounded-lg shadow-sm']) }}>
