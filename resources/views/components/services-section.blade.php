@props([
    'services' => [],
    'title' => 'Explore Our Businesses',
    'subtitle' => 'Automotive, Interiors, and Industrial solutions designed to elevate lifestyles and strengthen communities.'
])

<section id="our-businesses" class="w-full 2xl:px-30 md:px-16 px-4 py-26">
    <div class="grid md:grid-cols-3 grid-cols-1 gap-8 items-start">
        <div class="md:col-span-1">
            <h2 class="font-bold text-3xl md:text-4xl text-gray-100 font-[ClashDisplay] ">{{ $title }}</h2>
            <p class="mt-4 text-gray-200">{{ $subtitle }}</p>
            <span class="inline-flex items-center gap-2 mt-6 text-gray-100 font-semibold">
                Explore Businesses <i class="ri-arrow-right-line text-primary"></i>
            </span>
        </div>

        <div class="md:col-span-2 grid md:grid-cols-3 sm:grid-cols-2 grid-cols-1 gap-4">
            @foreach($services as $service)
                <div class="group rounded-lg p-5 bg-surface-200 border border-surface-300 hover:border-primary transition-colors duration-300">
                    <div class="w-12 h-12 rounded-full flex items-center justify-center bg-primary-300/10 group-hover:bg-primary-300/20 transition-colors">
                        @if(!empty($service['icon']))
                            @if(str_starts_with($service['icon'], 'ri-'))
                                <i class="{{ $service['icon'] }} text-2xl text-primary-300"></i>
                            @else
                                <img src="{{ asset($service['icon']) }}" alt="" class="w-6 h-6">
                            @endif
                        @endif
                    </div>
                    <h3 class="mt-4 font-semibold text-lg font-[ClashDisplay] text-gray-100">{{ $service['title'] }}</h3>
                    <p class="mt-2 text-sm text-gray-200">{{ $service['description'] }}</p>
                    <span class="inline-flex items-center gap-1 mt-3 text-sm text-gray-300">Coming Soon</span>
                </div>
            @endforeach
        </div>
    </div>
</section>


