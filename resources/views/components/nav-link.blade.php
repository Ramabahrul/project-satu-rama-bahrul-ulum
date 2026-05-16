@props(['active' => false])

<a href="{{ $attributes['href'] }}"
   class="{{ $active
        ? 'bg-gray-900 text-white px-3 py-2 rounded font-medium'
        : 'text-gray-300 hover:bg-white/5 hover:text-white px-3 py-2 rounded' }}">
    {{ $slot }}
</a>