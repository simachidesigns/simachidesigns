<div class="w-full bg-[#F9F9F7] px-6 md:px-12 lg:px-20 py-16 md:py-24">
    <div class="flex flex-col {{ $align === 'center' ? 'items-center text-center' : '' }}">
        
        <!-- Massive Bold Heading -->
        <div class="w-full max-w-[1400px]">
            
            <!-- Kicker -->
            @if($kicker)
                <p class="text-[#D19034] text-[13px] md:text-[14px] font-bold tracking-[0.25em] uppercase mb-4 flex items-center {{ $align === 'center' ? 'justify-center' : '' }} gap-3">
                    <span class="w-8 h-[1px] bg-[#D19034]"></span>
                    {{ $kicker }}
                </p>
            @endif
            
            <!-- Huge Sans-Serif Heading -->
            <h2 class="font-sans font-extrabold text-5xl md:text-7xl lg:text-[90px] text-[#111] leading-[1.05] tracking-tight mb-8">
                {!! $title !!}
            </h2>
            
            <!-- Thin Divider Line -->
            <div class="w-full max-w-[200px] h-[1px] bg-gray-300 mb-8 {{ $align === 'center' ? 'mx-auto' : '' }}"></div>
        </div>

        <!-- Full Width Description -->
        @if($description)
            <div class="w-full max-w-[1400px]">
                <p class="text-[#444] text-lg md:text-2xl leading-relaxed font-light w-full max-w-[1400px] {{ $align === 'center' ? 'mx-auto' : '' }}">
                    {{ $description }}
                </p>
            </div>
        @endif

    </div>
</div>