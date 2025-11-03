<div class="md:py-12 2xl:px-30 md:px-16 px-4 py-4 fixed top-0 left-0 right-0 bg-transparent z-1000">
    <nav class="bg-surface-300/60 border border-surface-300 md:px-10 px-4 py-2 rounded-full flex justify-between items-center relative z-10"
        style="box-shadow: 0px 4px 4px 0px #1A1A1A0D; backdrop-filter: blur(35px); -webkit-backdrop-filter: blur(35px);">
        <a href="/" class="w-fit z-50 {{ request()->is('/') ? 'opacity-100' : 'opacity-90 hover:opacity-100' }}" aria-label="AHR Group Home">
            <img class="w-12" src="{{ asset('/images/logo.png') }}" alt="AHR Group" class="{{ request()->is('/') ? 'filter brightness-110' : '' }}">
        </a>

        <!-- Desktop Navigation -->
        <div class="md:flex hidden items-center gap-25 z-10">
            <ul class="flex items-center gap-8">
                <li>
                    <a href="/about" class="font-semibold text-base {{ request()->is('about') ? 'text-primary-300' : 'text-gray-100 hover:text-primary-300' }}">About</a>
                </li>

                <li class="relative group">
                    <span class="font-semibold text-base text-gray-100 flex items-center gap-1 cursor-pointer">
                        Our Businesses <i class="ri-arrow-down-s-line transition-transform duration-200 group-hover:rotate-180"></i>
                    </span>

                    <div class="absolute rounded-lg p-2 top-14 right-0 min-w-[800px] max-w-[900px] bg-surface-100 flex gap-2 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300"
                        style="box-shadow: 0px 10px 18px -2px #10192812;">
                        <div class="bg-surface-200 rounded-lg p-4 flex-1 min-w-0">
                            <h6 class="font-semibold text-lg text-primary-300 mb-4">ASHR Run and Drive</h6>
                            <p class="text-gray-200 font-normal text-xs mb-4">Trusted car sales and automotive solutions for your lifestyle.</p>
                            <span class="text-gray-100 font-semibold text-sm">Coming Soon</span>
                        </div>
                        <div class="bg-surface-200 rounded-lg p-4 flex-1 min-w-0">
                            <h6 class="font-semibold text-lg text-primary-300 mb-4">ASHR Designs</h6>
                            <p class="text-gray-200 font-normal text-xs mb-4">Modern interiors and lifestyle solutions that redefine spaces.</p>
                            <span class="text-gray-100 font-semibold text-sm">Coming Soon</span>
                        </div>
                        <div class="bg-surface-200 rounded-lg p-4 flex-1 min-w-0">
                            <h6 class="font-semibold text-lg text-primary-300 mb-4">High Taste Ceramics</h6>
                            <p class="text-gray-200 font-normal text-xs mb-4">Premium ceramics, tiles, and bathroom fittings for every space.</p>
                            <span class="text-gray-100 font-semibold text-sm">Coming Soon</span>
                        </div>
                        <div class="bg-surface-200 rounded-lg p-4 flex-1 min-w-0">
                            <h6 class="font-semibold text-lg text-primary-300 mb-4">Simtex Manhole Cover</h6>
                            <p class="text-gray-200 font-normal text-xs mb-4">Durable FRP manhole & gully covers engineered for safety and strength.</p>
                            <span class="text-gray-100 font-semibold text-sm">Coming Soon</span>
                        </div>
                    </div>
                </li>

                <li>
                    <a href="/contact" class="font-semibold text-base {{ request()->is('contact') ? 'text-primary-300' : 'text-gray-100 hover:text-primary-300' }}">Contact</a>
                </li>

            </ul>
        </div>

        <!-- Mobile Menu Toggles -->
        <div class="md:hidden flex items-center gap-10">
            <img class="cursor-pointer z-10" id="mobile-menu-toggle" src="{{ asset('/images/ci_hamburger-md.svg') }}"
                alt="Menu">
        </div>

        <!-- Menu Container for home-menu (mobile only) -->

    </nav>

</div>

<!-- Mobile Menu Backdrop -->
<div class="md:hidden fixed inset-0 bg-black bg-opacity-50 z-40 opacity-0 transition-opacity duration-[1000ms] ease-in-out pointer-events-none"
    id="mobile-menu-backdrop"></div>

<!-- Mobile Menu -->
<div class="md:hidden bg-white p-4 w-screen h-screen z-50 fixed top-0 left-0 opacity-0 transition-opacity duration-[1000ms] ease-in-out pointer-events-none"
    id="mobile-menu">
    <div style="box-shadow: 0px 4px 4px 0px #1A1A1A0D; backdrop-filter: blur(35px); -webkit-backdrop-filter: blur(35px);"
        class="bg-surface-300/20 border border-surface-300 md:px-10 px-4 py-2 rounded-full flex justify-between items-center relative z-10">
        <a href="/">
            <img src="{{ asset('/images/69-logo.svg') }}" alt="69-logo">
        </a>
        <img src="{{ asset('/images/close-icon.svg') }}" alt="close icon" class="cursor-pointer" id="mobile-menu-close">
    </div>

    <ul class="mt-10 flex flex-col gap-4 z-100">
        <li><a href="/about"
                class="font-semibold text-lg flex flex-row gap-2 items-center transition-all duration-500 group overflow-hidden {{ request()->is('about') ? 'text-gray-100' : 'text-gray-200' }}">
                <div
                    class="bg-primary-300 w-1.5 h-1.5 rounded-full transition-all duration-500 ease-out {{ request()->is('about') ? 'opacity-100' : 'opacity-0' }}">
                </div>
                <p class="transition-transform duration-500 ease-out">About</p>
            </a>
        </li>

        <li>
            <div class="font-semibold text-lg flex flex-row gap-2 items-center transition-all duration-500 group overflow-hidden cursor-pointer {{ request()->is('businesses*') ? 'text-gray-100' : 'text-gray-200' }}"
                id="businesses-dropdown-toggle">
                <div class="bg-primary-300 w-1.5 h-1.5 rounded-full transition-all duration-500 ease-out {{ request()->is('businesses*') ? 'opacity-100' : 'opacity-0' }}">
                </div>
                <p class="transition-transform duration-500 ease-out">Our Businesses</p>
                <i class="ri-arrow-right-s-line transition-transform duration-300" id="businesses-arrow"></i>
            </div>

            <ul class="mt-1 mb-2 ml-8 flex-col gap-4 transition-all duration-300 hidden" id="businesses-dropdown">
                <li>
                    <span class="font-semibold text-gray-200 flex flex-row gap-2 items-center transition-all duration-500 group overflow-hidden">
                        <p class="transition-transform duration-500 ease-out">ASHR Run and Drive</p>
                        <span class="text-xs text-gray-300">Coming Soon</span>
                    </span>
                </li>

                <li>
                    <span class="font-semibold text-gray-200 flex flex-row gap-2 items-center transition-all duration-500 group overflow-hidden">
                        <p class="transition-transform duration-500 ease-out">ASHR Designs</p>
                        <span class="text-xs text-gray-300">Coming Soon</span>
                    </span>
                </li>

                <li>
                    <span class="font-semibold text-gray-200 flex flex-row gap-2 items-center transition-all duration-500 group overflow-hidden">
                        <p class="transition-transform duration-500 ease-out">High Taste Ceramics</p>
                        <span class="text-xs text-gray-300">Coming Soon</span>
                    </span>
                </li>

                <li>
                    <span class="font-semibold text-gray-200 flex flex-row gap-2 items-center transition-all duration-500 group overflow-hidden">
                        <p class="transition-transform duration-500 ease-out">Simtex Manhole Cover</p>
                        <span class="text-xs text-gray-300">Coming Soon</span>
                    </span>
                </li>
            </ul>
        </li>

        <li><a href="/contact"
                class="font-semibold text-lg flex flex-row gap-2 items-center transition-all duration-500 group overflow-hidden {{ request()->is('contact') ? 'text-gray-100' : 'text-gray-200' }}">
                <div
                    class="bg-primary-300 w-1.5 h-1.5 rounded-full transition-all duration-500 ease-out {{ request()->is('contact') ? 'opacity-100' : 'opacity-0' }}">
                </div>
                <p class="transition-transform duration-500 ease-out">Contact</p>
            </a>
        </li>
    </ul>

    <div class="w-full h-0.25 bg-gray-300 mt-7"></div>

    <div class="flex items-center justify-between mt-10 mb-40">
        <h6 class="text-gray-100 text-lg">Join Us</h6>

        <div class="flex items-center gap-4">
            <a target="_blank" href="https://web.facebook.com/69Entertainment69/?_rdc=1&_rdr#">
                <img src="{{ asset('/images/facebook-dark.svg') }}" alt="">
            </a>
            <a target="_blank" href="https://www.instagram.com/69entertainmentbrand">
                <img src="{{ asset('/images/instagram-dark.svg') }}" alt="">
            </a>
            <a target="_blank" href="https://www.youtube.com/channel/UClYR37HoeKQeKkJSNpXqZdQ">
                <img src="{{ asset('/images/youtube-dark.svg') }}" alt="">
            </a>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Get elements
        const mobileMenuToggle = document.getElementById('mobile-menu-toggle');
        const mobileMenu = document.getElementById('mobile-menu');
        const mobileMenuBackdrop = document.getElementById('mobile-menu-backdrop');
        const mobileMenuClose = document.getElementById('mobile-menu-close');
        const businessesDropdownToggle = document.getElementById('businesses-dropdown-toggle');
        const businessesDropdown = document.getElementById('businesses-dropdown');
        const businessesArrow = document.getElementById('businesses-arrow');

        // Mobile menu toggle
        function toggleMobileMenu() {
            if (mobileMenu.classList.contains('opacity-0')) {
                // Show menu with fade in
                mobileMenuBackdrop.classList.remove('opacity-0', 'pointer-events-none');
                mobileMenuBackdrop.classList.add('opacity-100', 'pointer-events-auto');
                mobileMenu.classList.remove('opacity-0', 'pointer-events-none');
                mobileMenu.classList.add('opacity-100', 'pointer-events-auto');
                document.body.style.overflow = 'hidden';
            } else {
                // Hide menu with fade out
                mobileMenuBackdrop.classList.remove('opacity-100', 'pointer-events-auto');
                mobileMenuBackdrop.classList.add('opacity-0', 'pointer-events-none');
                mobileMenu.classList.remove('opacity-100', 'pointer-events-auto');
                mobileMenu.classList.add('opacity-0', 'pointer-events-none');
                document.body.style.overflow = '';
            }
        }

        // Businesses dropdown toggle
        function toggleBusinessesDropdown() {
            if (businessesDropdown.classList.contains('hidden')) {
                businessesDropdown.classList.remove('hidden');
                businessesDropdown.classList.add('flex');
                businessesArrow.classList.add('rotate-90');
            } else {
                businessesDropdown.classList.add('hidden');
                businessesDropdown.classList.remove('flex');
                businessesArrow.classList.remove('rotate-90');
            }
        }

        // Event listeners
        if (mobileMenuToggle) {
            mobileMenuToggle.addEventListener('click', toggleMobileMenu);
        }

        if (mobileMenuClose) {
            mobileMenuClose.addEventListener('click', toggleMobileMenu);
        }

        if (businessesDropdownToggle) {
            businessesDropdownToggle.addEventListener('click', toggleBusinessesDropdown);
        }

        // Close menu when clicking backdrop
        if (mobileMenuBackdrop) {
            mobileMenuBackdrop.addEventListener('click', toggleMobileMenu);
        }

        // Close mobile menu when clicking outside
        document.addEventListener('click', function(event) {
            if (!mobileMenu.contains(event.target) && !mobileMenuToggle.contains(event.target)) {
                if (mobileMenu.classList.contains('opacity-100')) {
                    mobileMenuBackdrop.classList.remove('opacity-100', 'pointer-events-auto');
                    mobileMenuBackdrop.classList.add('opacity-0', 'pointer-events-none');
                    mobileMenu.classList.remove('opacity-100', 'pointer-events-auto');
                    mobileMenu.classList.add('opacity-0', 'pointer-events-none');
                    document.body.style.overflow = '';
                }
            }
        });

        // Close mobile menu on escape key
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape' && mobileMenu.classList.contains('opacity-100')) {
                mobileMenuBackdrop.classList.remove('opacity-100', 'pointer-events-auto');
                mobileMenuBackdrop.classList.add('opacity-0', 'pointer-events-none');
                mobileMenu.classList.remove('opacity-100', 'pointer-events-auto');
                mobileMenu.classList.add('opacity-0', 'pointer-events-none');
                document.body.style.overflow = '';
            }
        });
    });
</script>
