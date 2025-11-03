@props(['url' => '#', 'text' => 'Learn More'])

<div class="w-full flex">
    <a href="{{ $url }}"
        class="text-white bg-gray-100 rounded-full py-3 px-8 font-semibold hover:text-surface-300">{{ $text }}</a>
</div>
