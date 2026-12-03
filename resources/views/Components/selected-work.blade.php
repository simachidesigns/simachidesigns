
<section class="w-full bg-white overflow-hidden">

    <!-- FULL WIDTH AUTO-SCROLLING PROJECT CARDS -->
    <div class="w-full relative bg-white">

        <div class="w-full overflow-hidden flex">

            <!-- MOVING TRACK -->
            <div class="flex w-max animate-marquee hover:[animation-play-state:paused]">

                @foreach([1, 2] as $loopIndex)

                    @foreach($featuredProjects as $project)

                        <a href="{{ route('projects') }}"
                            class="group relative h-[450px] md:h-[550px] lg:h-[600px]
                                   w-[80vw] sm:w-[60vw] md:w-[35vw] lg:w-[30vw]
                                   shrink-0 overflow-hidden block
                                   border-r border-white/10">

                            <!-- PROJECT IMAGE -->
                            <img
                                src="{{ $project['image'] }}"
                                alt="{{ $project['title'] }}"
                                class="w-full h-full object-cover
                                       transition-transform duration-1000
                                       group-hover:scale-105">

                            <!-- HOVER OVERLAY -->
                            <div class="absolute inset-0 bg-black/0
                                        group-hover:bg-black/40
                                        transition-colors duration-500
                                        flex items-center justify-center">

                                <span class="opacity-0 group-hover:opacity-100
                                             transform translate-y-4
                                             group-hover:translate-y-0
                                             transition-all duration-500
                                             bg-white text-[#111]
                                             px-6 py-3 text-[11px]
                                             font-bold tracking-[0.15em] uppercase">

                                    View Project

                                </span>

                            </div>

                        </a>

                    @endforeach

                @endforeach

            </div>

        </div>

    </div>

</section>
