<!-- FEATURED IN (DARK PRESS BAND) -->
<section class="w-full bg-[#0a0a0a] py-16 md:py-20">

    <div class="w-full max-w-[1400px] mx-auto px-6 md:px-12">

        <!-- HEADING -->
        <div class="text-center mb-12">

            <h3 class="font-sans text-3xl md:text-4xl font-semibold !text-white mb-4">
                Featured in
            </h3>

            <div class="w-12 h-[1px] bg-gray-600 mx-auto"></div>

        </div>

        <!-- PRESS LOGOS GRID -->
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4 md:gap-6">

            @foreach($pressLogos as $logo)

                <a href="{{ $logo['url'] }}"
                    class="group flex flex-col items-center justify-center
                           bg-[#151515] border border-white/5
                           hover:border-[#D19034]/50
                           transition-colors duration-300
                           h-[180px] p-6">

                    <span class="text-white text-center font-bold
                                 tracking-widest text-sm uppercase
                                 group-hover:text-[#D19034]
                                 transition-colors">
                        {{ $logo['name'] }}
                    </span>

                    <span class="mt-auto text-[10px] text-gray-400
                                 uppercase tracking-widest
                                 group-hover:text-white transition-colors
                                 flex items-center gap-2">

                        Read More

                        <span class="text-[#D19034]">→</span>

                    </span>

                </a>

            @endforeach

        </div>

    </div>

</section>