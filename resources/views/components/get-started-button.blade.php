@props([
    'href' => '/contact-us',
    'text' => 'Get Started',
    'icon' => '/images/arrow-right.svg',
    'class' => '',
    'iconClass' => 'w-10 h-10',
    'containerClass' => 'bg-white w-fit text-gray-100 py-1 pl-1 font-semibold text-base rounded-full pr-1 mt-10 border border-surface-300'
])

<div class="{{ $containerClass }}">
    <a href="{{ $href }}"
        class="flex items-center gap-2 bg-transparent hover:bg-primary-300 hover:text-white transition-colors duration-300 w-full pr-4 rounded-full {{ $class }}">
        <div class="flex items-center justify-center rounded-full bg-primary-300 {{ $iconClass }}">
            <img src="{{ asset($icon) }}" alt="">
        </div>
        <p>{{ $text }}</p>
    </a>
</div>
