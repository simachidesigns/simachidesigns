
<footer class="w-full bg-[#202124] text-white">

    <!-- MAIN FOOTER -->
    <div class="w-full max-w-[1500px] mx-auto px-6 md:px-12 lg:px-20 pt-16 md:pt-20 pb-12">

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-12 lg:gap-10">

            <!-- BRAND -->
            <div class="lg:col-span-4">

                <a href="{{ route('home') }}" aria-label="{{ config('app.name') }} — Home">
                    <img
                        src="{{ asset('images/logo1.png') }}"
                        alt="{{ config('app.name') }}"
                        class="w-[150px] h-auto object-contain"
                        width="150"
                        height="40">
                </a>

                <p class="text-[#BDBDB8] text-sm leading-7 mt-7 max-w-sm font-light">
                    Premium design and build solutions, bringing together creativity,
                    craftsmanship and thoughtful execution to create meaningful spaces.
                </p>

                <p class="text-[#D19034] text-xs font-semibold tracking-[0.2em] uppercase mt-7">
                    Your Vision. Our Commitment.
                </p>

            </div>

            <!-- NAVIGATION -->
            <div class="lg:col-span-2">

                <h3 class="text-white text-sm font-semibold tracking-[0.15em] uppercase mb-7">
                    Explore
                </h3>

                <div class="flex flex-col gap-4">

                    <a href="{{ route('home') }}" class="footer-link">Home</a>
                    <a href="{{ route('about') }}" class="footer-link">About Us</a>
                    <a href="{{ route('projects') }}" class="footer-link">Projects</a>
                    <a href="{{ route('media') }}" class="footer-link">Media</a>
                    <a href="{{ route('careers') }}" class="footer-link">Careers</a>

                </div>

            </div>

            <!-- CONTACT -->
            <div class="lg:col-span-3">

                <h3 class="text-white text-sm font-semibold tracking-[0.15em] uppercase mb-7">
                    Contact
                </h3>

                <div class="flex flex-col gap-5">

                    <div>
                        <p class="text-[#D19034] text-[11px] uppercase tracking-[0.15em] mb-2">
                            Office
                        </p>
                        <p class="text-[#BDBDB8] text-sm leading-6">
                            {{ $site['office'] }}
                        </p>
                    </div>

                    <div>
                        <p class="text-[#D19034] text-[11px] uppercase tracking-[0.15em] mb-2">
                            Factory
                        </p>
                        <p class="text-[#BDBDB8] text-sm leading-6">
                            {{ $site['factory'] }}
                        </p>
                    </div>

                    <a href="mailto:{{ $site['email'] }}" class="footer-link">
                        {{ $site['email'] }}
                    </a>

                    <a href="tel:{{ $site['phone_href'] }}" class="footer-link">
                        {{ $site['phone'] }}
                    </a>

                </div>

            </div>

            <!-- SOCIAL -->
            <div class="lg:col-span-3">

                <h3 class="text-white text-sm font-semibold tracking-[0.15em] uppercase mb-7">
                    Follow Us
                </h3>

                <div class="flex flex-col gap-4">

                    <a href="{{ $site['instagram'] }}" target="_blank" rel="noopener" class="footer-link">
                        Instagram <span>↗</span>
                    </a>

                    <a href="{{ $site['linkedin'] }}" target="_blank" rel="noopener" class="footer-link">
                        LinkedIn <span>↗</span>
                    </a>

                    <a href="{{ $site['facebook'] }}" target="_blank" rel="noopener" class="footer-link">
                        Facebook <span>↗</span>
                    </a>

                    <a href="{{ $site['youtube'] }}" target="_blank" rel="noopener" class="footer-link">
                        YouTube <span>↗</span>
                    </a>

                    <a href="{{ $site['pinterest'] }}" target="_blank" rel="noopener" class="footer-link">
                        Pinterest <span>↗</span>
                    </a>

                </div>

            </div>

        </div>

        <!-- FOOTER DIVIDER -->
        <div class="w-full h-px bg-white/10 mt-16 mb-7"></div>

        <!-- BOTTOM FOOTER -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-5">

            <p class="text-[#999995] text-xs leading-6">
                © {{ date('Y') }} Simachi Designs India Pvt Ltd. All rights reserved.
            </p>

            <div class="flex items-center gap-4 text-xs">

                <a href="{{ route('privacy') }}" class="footer-link">
                    Privacy Policy
                </a>

                <span class="text-[#D19034]">|</span>

                <a href="{{ route('terms') }}" class="footer-link">
                    Terms & Conditions
                </a>

            </div>

        </div>

    </div>

</footer>

<style>
    .footer-link {
        color: #BDBDB8;
        font-size: 14px;
        font-weight: 300;
        transition: color 0.3s ease;
    }

    .footer-link:hover {
        color: #D19034;
    }
</style>
