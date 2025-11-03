<section id="news" class="w-full py-16 2xl:px-30 md:px-16 px-4">
    <div class="flex flex-col items-center justify-center rounded-full border border-surface-300 w-fit p-1 px-4 mb-4 mx-auto">
        <p class="text-gray-200 font-medium text-sm">News & Updates</p>
    </div>

    <h2 class="text-gray-100 font-[ClashDisplay] md:font-bold font-semibold text-center md:text-6xl text-4xl mb-12">
        Latest News
    </h2>

    <div class="grid md:grid-cols-3 grid-cols-1 gap-6 mb-8">
        <div class="rounded-lg overflow-hidden bg-surface-200 border border-surface-300 hover:border-primary transition-colors duration-300 flex flex-col">
            <img src="{{ asset('/images/img-1.jpg') }}" alt="ASHR Run and Drive" class="w-full h-48 object-cover">
            <div class="p-6">
                <h3 class="text-gray-100 font-semibold text-lg font-[ClashDisplay] mb-2">
                    ASHR Run and Drive adds new fleet of SUVs for 2025.
                </h3>
                <p class="text-gray-200 text-sm">
                    Expanding our automotive offerings with a premium selection of SUVs designed for comfort and performance.
                </p>
            </div>
        </div>

        <div class="rounded-lg overflow-hidden bg-surface-200 border border-surface-300 hover:border-primary transition-colors duration-300 flex flex-col">
            <img src="{{ asset('/images/img-2.jpg') }}" alt="High Taste Ceramics" class="w-full h-48 object-cover">
            <div class="p-6">
                <h3 class="text-gray-100 font-semibold text-lg font-[ClashDisplay] mb-2">
                    High Taste Ceramics launches new luxury tiles collection.
                </h3>
                <p class="text-gray-200 text-sm">
                    Discover our latest premium tile designs that combine elegance with durability for modern spaces.
                </p>
            </div>
        </div>

        <div class="rounded-lg overflow-hidden bg-surface-200 border border-surface-300 hover:border-primary transition-colors duration-300 flex flex-col">
            <img src="{{ asset('/images/img-3.jpg') }}" alt="Simtex" class="w-full h-48 object-cover">
            <div class="p-6">
                <h3 class="text-gray-100 font-semibold text-lg font-[ClashDisplay] mb-2">
                    Simtex expands industrial partnerships across Nigeria.
                </h3>
                <p class="text-gray-200 text-sm">
                    Strengthening our industrial manufacturing network with new strategic partnerships nationwide.
                </p>
            </div>
        </div>
    </div>

    <div class="flex justify-center mt-8">
        <a href="/news" 
            class="text-white bg-gray-100 rounded-full py-3 px-8 font-semibold hover:text-surface-300 transition-colors duration-300 inline-flex items-center gap-2">
            View All Updates
            <i class="ri-arrow-right-line"></i>
        </a>
    </div>
</section>

