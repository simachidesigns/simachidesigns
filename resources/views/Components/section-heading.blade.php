<div class="w-full bg-white px-6 md:px-12 lg:pl-[150px] lg:pr-12 py-10 md:py-14 lg:py-16">

    <div class="w-full flex flex-col {{ $align === 'center' ? 'items-center text-center' : '' }}">

        <!-- Heading Section -->
        <div class="w-full {{ $align === 'center' ? 'mx-auto' : '' }}">

            <!-- Kicker -->
            @if($kicker)
                <p class="text-[#D19034] text-[13px] md:text-[14px] font-bold tracking-[0.25em] uppercase mb-3 flex items-center {{ $align === 'center' ? 'justify-center' : '' }} gap-3">
                    <span class="w-8 h-[1px] bg-[#D19034]"></span>
                    {{ $kicker }}
                </p>
            @endif

            <!-- Main Heading -->
            <h2 class="w-full font-sans font-extrabold text-4xl md:text-7xl lg:text-[70px] text-[#111] leading-[1.05] tracking-tight mb-5">
                {!! $title !!}
            </h2>

            <!-- Divider -->
            <div class="w-full h-[1px] bg-gray-300 mb-5"></div>

        </div>

        <!-- Full Width Description -->
        @if($description)
            <div class="w-full">
                <p class="w-full text-[#444] text-base md:text-xl lg:text-2xl leading-relaxed font-light">
                    {{ $description }}
                </p>
            </div>
        @endif

    </div>
</div>