<!-- INTERACTIVE SERVICES LIST -->
<div class="w-full px-6 md:px-12 lg:px-20 pb-32 pt-12">
    <div class="max-w-[1600px] mx-auto">
        
        <div class="mb-16 border-t border-gray-200 pt-8">
            <p class="text-[#D19034] text-[11px] font-bold tracking-[0.25em] uppercase mb-4">What We Deliver</p>
        </div>
        
        <div class="flex flex-col">
            @foreach($services as $service)
                <div class="group grid grid-cols-1 md:grid-cols-12 gap-6 md:gap-12 py-10 border-b border-gray-200 hover:bg-[#FAFAF9] transition-all duration-300 cursor-default px-4 md:px-8 -mx-4 md:-mx-8">
                    
                    <!-- Number & Title -->
                    <div class="md:col-span-5 flex items-start gap-6">
                        <span class="font-serif text-2xl text-[#D19034]/60 leading-none mt-1 group-hover:text-[#D19034] transition-colors">
                            {{ $service['number'] }}
                        </span>
                        <h3 class="text-xl md:text-2xl lg:text-3xl font-semibold text-[#111] leading-tight m-0 group-hover:text-[#D19034] transition-colors">
                            {{ $service['title'] }}
                        </h3>
                    </div>
                    
                    <!-- Description -->
                    <div class="md:col-span-7 flex items-center">
                        <p class="text-[15px] md:text-base text-[#666] leading-relaxed m-0 max-w-2xl">
                            {{ $service['text'] }}
                        </p>
                    </div>
                    
                </div>
            @endforeach
        </div>

        <div class="mt-16 text-center">
            <p class="text-[11px] text-gray-400 italic max-w-2xl mx-auto leading-relaxed">
                Projects featured were delivered by members of the Simachi Design & Build leadership team, including in previous roles.
            </p>
        </div>
    </div>
</div>