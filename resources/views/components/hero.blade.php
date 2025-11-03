@props([
    'cta' => '#',
    'tag' => '# Global 360° Marketing, PR & Creative Excellence',
    'desc' =>
        'We combine creativity, culture, and data to deliver campaigns that help startups, brands, and artists grow with measurable and lasting impact.',
    'typingTexts' => [],
    'heading' => 'Result-driven marketing solutions for ',
    'isHome' => false,
    'ctaAlt' => '',
    'hasBackground' => true,
])

<section class="w-full -mt-42 pb-36 pt-32 2xl:px-30 md:px-16 px-4 py-4 bg-gray-100 bg-spiral relative z-0 {{ isset($isHome) && $isHome ? '' : 'max-h-fit' }}">

    <div class="flex flex-col items-center justify-center max-w-[980px] mx-auto {{ $hasBackground ? 'text-white' : 'text-gray-100' }} text-center">
        @if($tag)
            <div class="mt-24 bg-surface-100 py-1 px-4 w-fit rounded-full">
                <p class="text-primary font-medium text-sm">{{ $tag }}</p>
            </div>
        @endif

        <h1 class="font-bold md:text-[80px] font-[ClashDisplay] text-5xl leading-tight {{ $tag ? 'mt-6' : 'mt-24' }} text-center capitalize {{ $hasBackground ? 'text-white' : 'text-gray-100' }}">
            {{ $heading }}
        </h1>

        <h1 class="font-bold md:text-[80px] font-[ClashDisplay] text-5xl leading-tight text-center capitalize">
            @if ($isHome && !empty($typingTexts))
                <span id="typing-text" class="text-accent"></span><span id="typing-cursor" class="text-accent">|</span>
            @endif
        </h1>

        <p class="text-center font-normal font-base mt-6 mb-2 max-w-2xl {{ $hasBackground ? 'text-surface-100' : 'text-gray-200' }}">
            {{ $desc }}
        </p>

        @if($cta && $ctaAlt)
            <x-get-started-button href="{{ $cta }}" text="{{ $ctaAlt }}" />
        @endif
    </div>
</section>


@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const texts = @json($typingTexts);
            let i = 0,
                j = 0,
                current = '',
                isDeleting = false;
            const el = document.getElementById('typing-text');
            const cursor = document.getElementById('typing-cursor');

            function blinkCursor() {
                if (!cursor) return;
                cursor.style.opacity = cursor.style.opacity === '0' ? '1' : '0';
            }
            setInterval(blinkCursor, 500);

            function type() {
                if (!el) return;
                if (!isDeleting && j < texts[i].length) {
                    current += texts[i][j++];
                    el.textContent = current;
                    setTimeout(type, 100);
                } else if (isDeleting && j > 0) {
                    current = current.slice(0, --j);
                    el.textContent = current;
                    setTimeout(type, 50);
                } else if (!isDeleting && j === texts[i].length) {
                    isDeleting = true;
                    setTimeout(type, 1000);
                } else if (isDeleting && j === 0) {
                    isDeleting = false;
                    i = (i + 1) % texts.length;
                    setTimeout(type, 500);
                }
            }
            type();
        });
    </script>
@endsection
