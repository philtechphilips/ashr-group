<section class="w-full py-16 2xl:px-30 md:px-16 px-4 flex flex-col items-center">
    <div class="flex flex-col items-center justify-center rounded-full border border-surface-300 w-fit p-1 px-4">
        <p class="text-gray-200 font-medium text-sm">About Us</p>
    </div>

    <div class="mt-12 overflow-x-auto scrollbar-hide text-center">
        <h2
            class="text-gray-100 font-[ClashDisplay] md:font-bold font-semibold text-center md:text-6xl text-4xl mb-12">
            Who We Are
        </h2>
        <div class="flex md:flex-row flex-col items-center justify-center md:gap-16 gap-12">
            <div class="md:w-1/2 w-full rounded-lg relative">
                <img src="{{ asset('/images/img-1.jpg') }}" alt="Who we are" id="who-we-are-img-1" class="mx-auto rounded-lg w-full h-auto opacity-100 transition-opacity duration-1000 absolute inset-0">
                <img src="{{ asset('/images/img-2.jpg') }}" alt="Who we are" id="who-we-are-img-2" class="mx-auto rounded-lg w-full h-auto opacity-0 transition-opacity duration-1000 absolute inset-0">
                <img src="{{ asset('/images/img-3.jpg') }}" alt="Who we are" id="who-we-are-img-3" class="mx-auto rounded-lg w-full h-auto opacity-0 transition-opacity duration-1000 absolute inset-0">
                <img src="{{ asset('/images/img-4.jpg') }}" alt="Who we are" id="who-we-are-img-4" class="mx-auto rounded-lg w-full h-auto opacity-0 transition-opacity duration-1000 absolute inset-0">
                <!-- Placeholder to maintain aspect ratio -->
                <img src="{{ asset('/images/img-1.jpg') }}" alt="" class="mx-auto rounded-lg w-full h-auto opacity-0 pointer-events-none">
            </div>
            <div class="md:w-1/2 w-full">
                <p class="text-left text-gray-200 font-normal text-base mb-2">
                    ASHR Group is a diversified company with businesses in automotive, interior design, ceramics, and industrial manufacturing. Our mission is to deliver trusted solutions that improve lifestyles and strengthen communities. Guided by innovation, customer trust, and quality, we continue to grow across different industries.
                </p>

                <div class="w-full h-0.25 bg-surface-300 my-12"></div>

                <x-feature-list />

                <x-cta-button url="/about-us" text="Read More About Us" />
            </div>
        </div>

    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const images = [
            document.getElementById('who-we-are-img-1'),
            document.getElementById('who-we-are-img-2'),
            document.getElementById('who-we-are-img-3'),
            document.getElementById('who-we-are-img-4')
        ];

        let currentIndex = 0;

        function switchImage() {
            // Fade out current image
            images[currentIndex].classList.remove('opacity-100');
            images[currentIndex].classList.add('opacity-0');

            // Move to next image
            currentIndex = (currentIndex + 1) % images.length;

            // Fade in next image
            images[currentIndex].classList.remove('opacity-0');
            images[currentIndex].classList.add('opacity-100');
        }

        // Switch image every 4 seconds (4000ms)
        setInterval(switchImage, 4000);
    });
</script>
