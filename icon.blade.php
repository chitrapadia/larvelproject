@props(['name', 'size' => 18])
<svg {{ $attributes->merge(['class' => 'lucide-icon', 'width' => $size, 'height' => $size]) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><use href="#lucide-{{ $name }}" /></svg>
