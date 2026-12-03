
<header class="relative w-full bg-[#FAF9F6] overflow-hidden border-b border-[#E8E3DB] mt-16 sm:mt-20 lg:mt-28">

    <div class="grid grid-cols-1 lg:grid-cols-12 min-h-[520px] lg:min-h-[620px]">

        <!-- LEFT: CONTENT -->
        <div class="lg:col-span-7 flex flex-col justify-center px-6 md:px-12 lg:pl-[150px] lg:pr-16 py-24 md:py-28 lg:py-32">

            @if($kicker)
                <p class="flex items-center gap-4 text-[#B58A4A] text-[10px] md:text-[11px] font-bold tracking-[0.28em] uppercase mb-8">
                    <span class="w-10 h-[1px] bg-[#B58A4A]"></span>
                    {{ $kicker }}
                </p>
            @endif

            <h1 class="font-serif text-5xl sm:text-6xl md:text-7xl xl:text-[82px] text-[#202124] leading-[1.04] tracking-[-0.04em] mb-8">
                {!! $title !!}
            </h1>

            @if($description)
                <p class="text-[#6F6B65] text-base md:text-lg leading-[1.9] font-light max-w-2xl">
                    {{ $description }}
                </p>
            @endif

            <!-- BRAND SIGNATURE -->
            <div class="flex items-center gap-4 mt-12 md:mt-16">
                <span class="w-10 h-[2px] bg-[#B58A4A]"></span>
                <span class="text-[#99928A] text-[9px] md:text-[10px] font-semibold tracking-[0.22em] uppercase">
                    SIMACHI DESIGN & BUILD
                </span>
            </div>

        </div>

        <!-- RIGHT: AUTOMATIC IMAGE SLIDESHOW -->
        <div class="lg:col-span-5 relative min-h-[380px] md:min-h-[480px] lg:min-h-full bg-[#D8D0C5] overflow-hidden">

            <div class="about-slideshow absolute inset-0">

                @forelse($images as $index => $image)
                    <img
                        src="{{ asset($image) }}"
                        alt="{{ $imageAlt }}"
                        class="about-slide"
                        style="animation-delay: {{ $index * 6 }}s;"
                        loading="{{ $index === 0 ? 'eager' : 'lazy' }}"
                    >
                @empty
                    <img
                        src="{{ asset($image) }}"
                        alt="{{ $imageAlt }}"
                        class="absolute inset-0 w-full h-full object-cover"
                    >
                @endforelse

            </div>

            <!-- PREMIUM OVERLAY -->
            <div class="absolute inset-0 bg-gradient-to-t from-black/55 via-black/10 to-black/10 pointer-events-none"></div>

            <!-- TOP BRAND DETAIL -->
            <div class="absolute top-8 right-8 md:top-12 md:right-12 w-14 h-14 border border-white/60 flex items-center justify-center z-10">
                <span class="font-serif text-xl text-white">S.</span>
            </div>

            <!-- BOTTOM CAPTION -->
            <div class="absolute bottom-8 left-8 md:bottom-12 md:left-12 right-8 z-10">

                <p class="text-white/75 text-[9px] font-semibold tracking-[0.25em] uppercase mb-3">
                    Our Philosophy
                </p>

                <p class="font-serif text-2xl md:text-3xl text-white leading-snug max-w-sm">
                    Thoughtfully designed. Purposefully built.
                </p>

                <!-- SLIDESHOW INDICATORS -->
                <div class="flex items-center gap-2 mt-7">
                    @foreach($images as $index => $image)
                        <span class="w-7 h-[2px] bg-white/60"></span>
                    @endforeach
                </div>

            </div>

        </div>

    </div>

</header>

<style>
    .about-slide {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center;
        opacity: 0;
        animation: aboutImageFade 18s infinite;
    }

    @keyframes aboutImageFade {
        0% {
            opacity: 1;
        }

        30% {
            opacity: 1;
        }

        36% {
            opacity: 0;
        }

        100% {
            opacity: 0;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .about-slide {
            animation: none;
            opacity: 0;
        }

        .about-slide:first-child {
            opacity: 1;
        }
    }
</style>
