<!-- DARK STATS BAND (Full Width) -->
<div class="w-full bg-[#111] py-24 md:py-32 relative overflow-hidden mt-12 mb-12">
    <div class="absolute inset-0 bg-gradient-to-b from-black/20 to-transparent pointer-events-none"></div>
    
    <div class="max-w-[1600px] mx-auto px-6 md:px-12 lg:px-20 relative z-10">
        <div class="grid grid-cols-1 md:grid-cols-3 divide-y md:divide-y-0 md:divide-x divide-white/10">
            @foreach($stats as $index => $stat)
                <div class="group flex flex-col items-center justify-center pt-12 md:pt-0 {{ $index === count($stats) - 1 ? '' : 'md:border-r border-white/10' }}">
                    <div class="font-serif text-6xl md:text-7xl lg:text-8xl text-[#D19034] leading-none mb-6 transition-transform duration-500 group-hover:scale-105">
                        {{ $stat['value'] }}
                    </div>
                    <div class="text-[10px] md:text-xs text-white/40 uppercase tracking-[0.25em] font-medium group-hover:text-white/70 transition-colors duration-300">
                        {{ $stat['label'] }}
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>