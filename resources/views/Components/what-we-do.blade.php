
<section class="w-full bg-[#F9F9F7] py-16 md:py-20 lg:py-24 overflow-hidden">

    <div class="w-full max-w-[1500px] mx-auto px-6 md:px-12 lg:px-16">

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 xl:gap-20 items-center">

            <!-- LEFT: EDITORIAL CONTENT -->
            <div class="lg:col-span-6 relative z-10">

                <!-- Section Kicker -->
                <div class="flex items-center gap-4 mb-8">
                    <span class="w-10 h-[1px] bg-[#D19034]"></span>
                    <p class="text-[#D19034] text-[11px] font-semibold tracking-[0.3em] uppercase">
                        SIMACHI DESIGN & BUILD
                    </p>
                </div>

                <!-- Main Heading -->
                <h2 class="font-serif text-4xl md:text-5xl lg:text-[54px] xl:text-[62px] leading-[1.15] tracking-tight text-[#202124] mb-8">
                    One team that designs, engineers, builds and furnishes, so
                    <span class="italic text-[#D19034]">
                        projects are handed over
                    </span>
                    within the planned timeline.
                </h2>

                <!-- Decorative Divider -->
                <div class="flex items-center gap-4 mb-8">
                    <div class="w-16 h-[2px] bg-[#D19034]"></div>
                    <div class="w-2 h-2 rotate-45 border border-[#D19034]"></div>
                </div>

                <!-- Description -->
                <p class="text-[#555555] text-base md:text-lg leading-[1.9] font-light mb-10 max-w-xl">
                    Simachi Design & Build brings together design-led fit-out, programme management, millwork, and fixture engineering under a single point of ownership.
                </p>

                <!-- Key Highlights -->
                <div class="border-t border-[#D19034]/20">

                    <!-- Point 01 -->
                    <div class="flex items-start gap-5 py-5 border-b border-[#D19034]/20">
                        <span class="font-serif text-xl text-[#D19034] italic">01</span>
                        <p class="text-[#333333] text-sm md:text-base leading-[1.8]">
                            Clients deal with one team from the first sketch to the final handover.
                        </p>
                    </div>

                    <!-- Point 02 -->
                    <div class="flex items-start gap-5 py-5 border-b border-[#D19034]/20">
                        <span class="font-serif text-xl text-[#D19034] italic">02</span>
                        <p class="text-[#333333] text-sm md:text-base leading-[1.8]">
                            No managing a chain of separate agencies.
                        </p>
                    </div>

                    <!-- Point 03 -->
                    <div class="flex items-start gap-5 py-5 border-b border-[#D19034]/20">
                        <span class="font-serif text-xl text-[#D19034] italic">03</span>
                        <p class="text-[#333333] text-sm md:text-base leading-[1.8]">
                            Founders have delivered spaces across India and Singapore.
                        </p>
                    </div>

                    <!-- Point 04 -->
                    <div class="flex items-start gap-5 py-5 border-b border-[#D19034]/20">
                        <span class="font-serif text-xl text-[#D19034] italic">04</span>
                        <p class="text-[#333333] text-sm md:text-base leading-[1.8]">
                            Finishes and furniture are specified through the Simachi Group for a seamless programme.
                        </p>
                    </div>

                </div>

            </div>


            <!-- RIGHT: ARCHITECTURAL IMAGE -->
            <div class="lg:col-span-6 relative">

                <!-- Background Decorative Frame -->
                <div class="absolute -top-5 -right-5 w-full h-full border border-[#D19034]/30 hidden md:block"></div>

                <!-- Main Image -->
                <div class="relative h-[420px] md:h-[550px] lg:h-[650px] xl:h-[700px] w-full overflow-hidden bg-[#E8DCCB]">

                    <img
                        src="{{ $image }}"
                        alt="Simachi Design and Build interior"
                        class="w-full h-full object-contain transition-transform duration-1000 hover:scale-[1.04]"
                    >

                    <!-- Image Overlay -->
                    <div class="absolute inset-0 bg-gradient-to-t from-black/30 via-transparent to-transparent pointer-events-none"></div>

                    <!-- Image Caption -->
                    <div class="absolute bottom-0 left-0 right-0 p-6 md:p-8">
                        <div class="flex items-center gap-3">
                            <span class="w-8 h-[1px] bg-white"></span>
                            <span class="text-white text-[10px] tracking-[0.25em] uppercase font-medium">
                                Design. Build. Deliver.
                            </span>
                        </div>
                    </div>

                </div>

                <!-- Floating Brand Detail -->
                <div class="absolute -bottom-6 -left-4 md:-left-8 bg-[#D19034] text-white px-6 md:px-9 py-5 md:py-7 shadow-xl">
                    <p class="text-[9px] uppercase tracking-[0.25em] text-white/70 mb-2">
                        Our Approach
                    </p>
                    <p class="font-serif text-xl md:text-2xl italic">
                        One Point of Ownership
                    </p>
                </div>

            </div>

        </div>

    </div>

</section>
