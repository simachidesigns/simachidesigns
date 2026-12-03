
<section class="how-we-work-section relative w-full bg-white py-4 md:py-4 lg:py-8 px-6 md:px-12 lg:px-20 overflow-hidden">

    <div class="max-w-[1440px] mx-auto">

        <!-- MAIN EDITORIAL LAYOUT -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-20 items-center">

            <!-- LEFT: ARCHITECTURAL IMAGE -->
            <div class="lg:col-span-6 relative how-work-reveal">

                <div class="relative pr-4 pb-5 md:pr-7 md:pb-7">

                    <!-- Decorative frame -->
                    <div class="absolute top-5 left-5 right-0 bottom-0 border border-[#D19034]/40"></div>

                    <!-- Main image -->
                    <div class="relative z-10 h-[380px] sm:h-[480px] md:h-[570px] lg:h-[650px] overflow-hidden bg-[#E8DCCB]">

                        <img
                            src="{{ asset($image) }}"
                            alt="Simachi Design and Build architectural interior"
                            class="w-full h-full object-cover object-center transition-transform duration-[1200ms] hover:scale-[1.04]"
                            loading="lazy"
                        >

                        <div class="absolute inset-0 bg-gradient-to-t from-black/35 via-transparent to-transparent"></div>

                        <!-- Image caption -->
                        <div class="absolute bottom-0 left-0 right-0 p-6 md:p-9">
                            <div class="flex items-center gap-3">
                                <span class="w-8 h-[1px] bg-white"></span>
                                <p class="text-white text-[9px] md:text-[10px] tracking-[0.24em] uppercase">
                                    {{ $imageCaption }}
                                </p>
                            </div>
                        </div>

                    </div>

                    <!-- Floating brand detail -->
                    <div class="absolute z-20 -bottom-1 left-0 md:left-8 bg-[#D19034] text-white px-6 md:px-9 py-5 md:py-6 shadow-xl">

                        <p class="text-[9px] uppercase tracking-[0.22em] text-white/75 mb-2">
                            Our philosophy
                        </p>

                        <p class="font-serif text-xl md:text-2xl italic">
                            {{ $imageStatement }}
                        </p>

                    </div>

                </div>

            </div>


            <!-- RIGHT: HOW WE WORK CONTENT -->
            <div class="lg:col-span-6 relative z-10 how-work-reveal">

                <!-- Kicker -->
                <div class="flex items-center gap-4 mb-7">

                    <span class="w-10 h-[1px] bg-[#D19034]"></span>

                    <p class="text-[#D19034] text-[10px] md:text-[11px] font-semibold tracking-[0.28em] uppercase">
                        {{ $kicker }}
                    </p>

                </div>


                <!-- Heading -->
                <h2 class="font-serif text-4xl sm:text-5xl md:text-6xl lg:text-[62px] leading-[1.1] tracking-tight text-[#202124] mb-8">

                    {{ $heading }}

                    <span class="block italic text-[#D19034]">
                        {{ $headingAccent }}
                    </span>

                </h2>


                <!-- Description -->
                <p class="text-[#5F5B55] text-base md:text-lg leading-[1.95] font-light mb-6 max-w-xl">
                    {{ $description }}
                </p>

                <p class="text-[#77716A] text-sm md:text-base leading-[1.9] mb-10 max-w-xl">
                    {{ $secondaryDescription }}
                </p>


                <!-- CORE PRINCIPLES -->
                <div class="border-t border-[#D19034]/25">

                    @foreach($principles as $principle)

                        <div class="flex items-start gap-5 py-5 border-b border-[#D19034]/25 group">

                            <span class="font-serif text-xl italic text-[#D19034]">
                                {{ $principle['number'] }}
                            </span>

                            <div>
                                <h3 class="font-serif text-xl md:text-2xl text-[#202124] mb-1 transition-colors duration-300 group-hover:text-[#D19034]">
                                    {{ $principle['title'] }}
                                </h3>

                                <p class="text-[#77716A] text-sm leading-[1.8]">
                                    {{ $principle['text'] }}
                                </p>
                            </div>

                        </div>

                    @endforeach

                </div>


                <!-- Closing line -->
                <div class="mt-9 flex items-center gap-4">
                    <span class="w-8 h-[2px] bg-[#D19034]"></span>

                    <p class="text-[#202124] text-[10px] font-semibold tracking-[0.17em] uppercase">
                        {{ $closingLine }}
                    </p>
                </div>

            </div>

        </div>

    </div>

</section>


<!-- SUBTLE ENTRANCE ANIMATION -->
<style>
    .how-work-reveal {
        animation: howWorkReveal 1s ease both;
    }

    .how-work-reveal:nth-child(2) {
        animation-delay: 0.15s;
    }

    @keyframes howWorkReveal {
        from {
            opacity: 0;
            transform: translateY(22px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .how-work-reveal {
            animation: none !important;
        }

        .how-work-section img {
            transition: none !important;
        }
    }
</style>
