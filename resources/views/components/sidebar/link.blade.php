@props([
    'href' => '#',
    'icon',
    'label',
    'danger' => false
])

<a href="{{ $href }}"
   class="p-2 rounded flex items-center gap-2
          {{ $danger ? 'hover:bg-red-600' : 'hover:bg-blue-600' }}
          hover:text-black transition-colors duration-300">
    <i class="fa-solid {{ $icon }}"></i>
    {{ $label }}
</a>
