
<section class="our-process-section relative w-full bg-white py-4 md:py-8 lg:py-8 px-6 md:px-12 lg:px-20 overflow-hidden">

    <div class="max-w-[1440px] mx-auto">

        <!-- SECTION INTRODUCTION -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-16 items-end mb-14 md:mb-20">

            <div class="lg:col-span-7">

                <div class="flex items-center gap-4 mb-6">
                    <span class="w-10 h-[1px] bg-[#D19034]"></span>
                    <p class="text-[#D19034] text-[10px] md:text-[11px] font-semibold tracking-[0.27em] uppercase">
                        {{ $kicker }}
                    </p>
                </div>

                <h2 class="font-serif text-4xl sm:text-5xl md:text-6xl lg:text-[66px] leading-[1.08] text-[#202124]">
                    {{ $heading }}
                    <span class="block italic text-[#D19034]">
                        {{ $headingAccent }}
                    </span>
                </h2>

            </div>

            <div class="lg:col-span-5 lg:pb-2">
                <p class="text-[#69645D] text-sm md:text-base leading-[1.95] max-w-lg">
                    {{ $description }}
                </p>
            </div>

        </div>


        <!-- PROCESS OVERVIEW -->
        <div class="relative">

            <!-- Connecting line on desktop -->
            <div class="hidden lg:block absolute top-[31px] left-[12.5%] right-[12.5%] h-[1px] bg-[#D19034]/40"></div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-5">

                @foreach($stages as $stage)

                    <article class="process-stage group relative">

                        <!-- Stage number and connector -->
                        <div class="relative z-10 flex items-center justify-between mb-6">

                            <div class="w-[62px] h-[62px] rounded-full border border-[#D19034]/50 bg-white flex items-center justify-center transition-all duration-500 group-hover:bg-[#D19034] group-hover:border-[#D19034]">

                                <span class="font-serif italic text-xl text-[#D19034] transition-colors duration-500 group-hover:text-white">
                                    {{ $stage['number'] }}
                                </span>

                            </div>

                            <span class="text-[9px] font-semibold tracking-[0.2em] uppercase text-[#A39B91] lg:hidden">
                                {{ $stage['label'] }}
                            </span>

                        </div>


                        <!-- Image -->
                        <div class="relative h-[280px] md:h-[330px] overflow-hidden bg-[#E8DCCB]">

                            <img
                                src="{{ asset($stage['image']) }}"
                                alt="{{ $stage['image_alt'] }}"
                                class="w-full h-full object-cover transition-transform duration-1000 ease-out group-hover:scale-110"
                                loading="lazy"
                            >

                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>

                            <div class="absolute top-5 left-5">
                                <span class="text-white/80 text-[9px] tracking-[0.22em] uppercase">
                                    {{ $stage['label'] }}
                                </span>
                            </div>

                            <div class="absolute bottom-5 left-5 right-5">

                                <p class="text-white/65 text-[9px] tracking-[0.2em] uppercase mb-2">
                                    Stage {{ $stage['number'] }}
                                </p>

                                <h3 class="font-serif text-3xl md:text-4xl text-white">
                                    {{ $stage['title'] }}
                                </h3>

                            </div>

                            <div class="absolute bottom-0 left-0 w-0 h-[3px] bg-[#D19034] transition-all duration-500 group-hover:w-full"></div>

                        </div>


                        <!-- Text -->
                        <div class="pt-6 pb-5">

                            <h4 class="font-serif text-xl md:text-2xl text-[#202124] mb-3 transition-colors duration-300 group-hover:text-[#D19034]">
                                {{ $stage['subtitle'] }}
                            </h4>

                            <p class="text-[#77716A] text-sm leading-[1.9]">
                                {{ $stage['text'] }}
                            </p>

                            @if(!empty($stage['details']))
                                <ul class="mt-5 space-y-2">
                                    @foreach($stage['details'] as $detail)
                                        <li class="flex items-start gap-3 text-xs text-[#68635D] leading-relaxed">
                                            <span class="w-1.5 h-1.5 rounded-full bg-[#D19034] mt-1.5 shrink-0"></span>
                                            {{ $detail }}
                                        </li>
                                    @endforeach
                                </ul>
                            @endif

                        </div>

                    </article>

                @endforeach

            </div>

        </div>


        <!-- PROCESS PRINCIPLE STRIP -->
        <div class="mt-12 md:mt-16 bg-[#F9F8F5] border border-[#EAE5DC] p-7 md:p-10 lg:p-12">

            <div class="grid grid-cols-1 md:grid-cols-12 gap-8 items-center">

                <div class="md:col-span-5">
                    <p class="text-[#D19034] text-[10px] font-semibold tracking-[0.24em] uppercase mb-4">
                        The bigger picture
                    </p>

                    <h3 class="font-serif text-3xl md:text-4xl text-[#202124] leading-tight">
                        Every stage works towards
                        <span class="italic text-[#D19034]">one shared vision.</span>
                    </h3>
                </div>

                <div class="md:col-span-7 md:pl-8 md:border-l border-[#D19034]/30">

                    <p class="text-[#69645D] text-sm md:text-base leading-[1.9] mb-6">
                        {{ $closingDescription }}
                    </p>

                    <div class="flex flex-wrap gap-3">
                        @foreach($processTags as $tag)
                            <span class="px-4 py-2 border border-[#D19034]/30 text-[#514A40] text-[9px] md:text-[10px] tracking-[0.12em] uppercase">
                                {{ $tag }}
                            </span>
                        @endforeach
                    </div>

                </div>

            </div>

        </div>

    </div>

</section>


<style>
    .process-stage {
        animation: processStageReveal 0.8s ease both;
    }

    .process-stage:nth-child(2) {
        animation-delay: 0.12s;
    }

    .process-stage:nth-child(3) {
        animation-delay: 0.24s;
    }

    .process-stage:nth-child(4) {
        animation-delay: 0.36s;
    }

    @keyframes processStageReveal {
        from {
            opacity: 0;
            transform: translateY(20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .process-stage {
            animation: none !important;
        }

        .process-stage img {
            transition: none !important;
        }
    }
</style>
