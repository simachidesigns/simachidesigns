@extends('layouts.site')

@section('title', 'About Simachi Designs — The Store Makers')

@section('content')

    <!-- ===================================================== -->
    <!-- 01. PAGE BANNER -->
    <!-- ===================================================== -->

  <x-about-banner
    kicker="ABOUT SIMACHI"
    title="Spaces shaped by <br><span class='text-[#B58A4A]'>vision and purpose.</span>"
    description="We are a design-and-build studio bringing ideas to life through considered design, technical expertise and exceptional craftsmanship. From the first concept to the final detail, we create environments that inspire, connect and endure."
    :images="[
        'images/about-section.png',
        'images/1.jpg',
        'images/QSR.png',
    ]"
/>
   
   
   
        <!-- ===================================================== -->

    <x-section-heading kicker="THE SIMACHI APPROACH" title="How We Work."
        description="From the first conversation to the final handover, we bring design, planning and craftsmanship together through a considered process — creating spaces that reflect your vision and are built to last." />
    <x-how-we-work></x-how-we-work>
    <!-- ===================================================== -->





    


    <!-- ===================================================== -->
    <!-- 03. WHERE WE WORK -->
    <!-- ===================================================== -->

    <section class="w-full bg-[#202124] py-20 md:py-28 lg:py-32 overflow-hidden">

        <div class="w-full max-w-[1500px] mx-auto px-6 md:px-12 lg:pl-[150px] lg:pr-20">

            <!-- SECTION INTRO -->

            <div class="max-w-3xl mb-14 md:mb-20">

                <p class="text-[#D6B77D] text-[11px] font-bold tracking-[0.25em] uppercase mb-7 flex items-center gap-3">
                    <span class="w-9 h-[1px] bg-[#D6B77D]"></span>
                    WHERE WE WORK
                </p>

                <h2 class="font-serif text-4xl md:text-5xl lg:text-6xl text-white leading-[1.15] mb-7">
                    Different environments.
                    <span class="block italic text-[#D6B77D]">
                        One considered approach.
                    </span>
                </h2>

                <p class="text-white/60 text-sm md:text-base leading-8 max-w-2xl">
                    From distinctive retail destinations to thoughtfully
                    planned workspaces and hospitality environments, we
                    create spaces shaped around the people and brands
                    they serve.
                </p>

            </div>


            <!-- SEGMENT CARDS -->

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">

                @forelse ($segments as $index => $segment)

                    <a href="{{ route('services.show', $segment) }}"
                        class="group relative min-h-[280px] md:min-h-[320px] bg-white/[0.04] border border-white/10 p-8 md:p-10 flex flex-col justify-between hover:bg-white/[0.08] hover:border-[#D19034]/60 transition-all duration-500">

                        <div class="flex items-center justify-between">

                            <span class="text-[#D6B77D] text-[10px] font-bold tracking-[0.2em] uppercase">
                                OUR EXPERTISE
                            </span>

                            <span class="font-serif text-2xl text-white/25 group-hover:text-[#D6B77D] transition-colors">
                                {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                            </span>

                        </div>


                        <div>

                            <h3
                                class="font-serif text-3xl md:text-4xl text-white mb-5 group-hover:text-[#D6B77D] transition-colors duration-300">
                                {{ $segment->title }}
                            </h3>

                            <p class="text-white/55 text-sm leading-7 mb-7">
                                {{ $segment->excerpt }}
                            </p>

                            <span
                                class="inline-flex items-center gap-3 text-[10px] font-bold tracking-[0.2em] uppercase text-[#D6B77D]">
                                Explore Solutions
                                <span class="text-lg transition-transform duration-300 group-hover:translate-x-2">
                                    →
                                </span>
                            </span>

                        </div>

                    </a>

                @empty

                    <div class="col-span-full border border-white/10 p-10 text-center">
                        <p class="text-white/60 text-sm">
                            Our service segments will be available here soon.
                        </p>
                    </div>

                @endforelse

            </div>

        </div>

    </section>


    <!-- ===================================================== -->
    <!-- 04. PART OF THE SIMACHI GROUP -->
    <!-- ===================================================== -->

    <section class="w-full bg-[#F9F9F7] py-20 md:py-28 lg:py-32 overflow-hidden">

        <div class="w-full max-w-[1500px] mx-auto px-6 md:px-12 lg:pl-[150px] lg:pr-20">

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-14 lg:gap-20 items-center">


                <!-- LEFT: MAIN CONTENT -->

                <div class="lg:col-span-7">

                    <p
                        class="text-[#B58A4A] text-[11px] font-bold tracking-[0.25em] uppercase mb-7 flex items-center gap-3">
                        <span class="w-9 h-[1px] bg-[#B58A4A]"></span>
                        PART OF THE SIMACHI GROUP
                    </p>

                    <h2 class="font-serif text-4xl md:text-5xl lg:text-6xl text-[#202124] leading-[1.15] mb-8">
                        A wider perspective.
                        <span class="block italic text-[#B58A4A]">
                            A stronger foundation.
                        </span>
                    </h2>

                    <p class="text-[#6F6B65] text-base md:text-lg leading-8 mb-7">
                        Simachi Design & Build works alongside the wider
                        Simachi group, bringing together complementary
                        expertise in flooring, furniture and interior
                        environments.
                    </p>

                    <p class="text-[#77736D] text-sm md:text-base leading-8">
                        This connection allows us to approach projects with
                        a broader understanding of materials, finishes and
                        furnishings, helping coordinate different elements
                        within a considered design-and-build programme.
                    </p>

                </div>


                <!-- RIGHT: GROUP HIGHLIGHT -->

                <div class="lg:col-span-5">

                    <div
                        class="relative bg-[#202124] p-8 md:p-12 lg:p-14 min-h-[360px] flex flex-col justify-between overflow-hidden">

                        <!-- DECORATIVE ELEMENT -->

                        <div class="absolute -right-16 -top-16 w-64 h-64 rounded-full border border-[#D6B77D]/20">
                        </div>

                        <div class="absolute -right-8 -top-8 w-48 h-48 rounded-full border border-[#D6B77D]/20">
                        </div>


                        <div class="relative z-10">

                            <p class="text-[#D6B77D] text-[10px] font-bold tracking-[0.25em] uppercase mb-8">
                                THE SIMACHI GROUP
                            </p>

                            <h3 class="font-serif text-4xl md:text-5xl text-white leading-tight">
                                Connected
                                <span class="block italic text-[#D6B77D]">
                                    by expertise.
                                </span>
                            </h3>

                        </div>


                        <div class="relative z-10 border-t border-white/15 pt-7 mt-12">

                            <p class="text-white/65 text-sm leading-7">
                                Design. Materials. Furniture.
                                A more connected approach to creating
                                considered spaces.
                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>


    <!-- ===================================================== -->
    <!-- 05. THE DRIVING FORCE - LEADERSHIP -->
    <!-- ===================================================== -->

    <section class="w-full bg-white py-20 md:py-28 lg:py-32 overflow-hidden">

        <div class="w-full max-w-[1500px] mx-auto px-6 md:px-12 lg:pl-[150px] lg:pr-20">


            <!-- SECTION INTRO -->

            <div class="max-w-3xl mb-16 md:mb-20">

                <p class="text-[#B58A4A] text-[11px] font-bold tracking-[0.25em] uppercase mb-7 flex items-center gap-3">
                    <span class="w-9 h-[1px] bg-[#B58A4A]"></span>
                    THE DRIVING FORCE
                </p>

                <h2 class="font-serif text-4xl md:text-5xl lg:text-6xl text-[#202124] leading-[1.15] mb-7">
                    People behind
                    <span class="italic text-[#B58A4A]">
                        the possibilities.
                    </span>
                </h2>

                <p class="text-[#77736D] text-sm md:text-base leading-8 max-w-2xl">
                    Behind every considered space is a team of people
                    bringing experience, direction and commitment to
                    the work. Meet the leadership shaping our vision
                    and guiding our journey.
                </p>

            </div>


            <!-- LEADERSHIP PROFILES -->

            <div class="space-y-20 md:space-y-28">

                @forelse ($team as $member)

                    <article class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-20 items-center">

                        <!-- MEMBER DETAILS -->

                        <div class="lg:col-span-6 {{ $loop->even ? 'lg:order-2' : '' }}">

                            <p class="text-[#B58A4A] text-[10px] font-bold tracking-[0.2em] uppercase mb-6">
                                LEADERSHIP / {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                            </p>

                            <h3 class="font-serif text-4xl md:text-5xl lg:text-6xl text-[#202124] leading-tight mb-4">
                                {{ $member->name }}
                            </h3>

                            <p class="text-[#B58A4A] text-xs md:text-sm font-bold tracking-[0.18em] uppercase mb-9">
                                {{ $member->role }}
                            </p>

                            <div class="space-y-5 text-[#77736D] text-sm md:text-base leading-8">

                                @foreach (preg_split('/\r\n|\r|\n\s*\n/', trim($member->bio ?? '')) as $paragraph)

                                    @if (trim($paragraph) !== '')
                                        <p>{{ trim($paragraph) }}</p>
                                    @endif

                                @endforeach

                            </div>

                        </div>


                        <!-- MEMBER IMAGE / VISUAL -->

                        <div class="lg:col-span-6 {{ $loop->even ? 'lg:order-1' : '' }}">

                            <div class="relative group">

                                <div class="absolute -right-3 -bottom-3 w-full h-full border border-[#D19034] hidden md:block">
                                </div>

                                <div class="relative h-[380px] md:h-[500px] lg:h-[560px] overflow-hidden bg-[#F1EEE8]">

                                    <img src="https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1400&q=85"
                                        alt="Leadership and collaborative working environment"
                                        class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">

                                </div>

                            </div>

                        </div>

                    </article>

                @empty

                    <div class="border border-[#E8E3DB] bg-[#F9F9F7] p-10 md:p-16 text-center">

                        <h3 class="font-serif text-3xl text-[#202124] mb-4">
                            Our leadership team
                        </h3>

                        <p class="text-sm text-[#77736D]">
                            Leadership profiles will be introduced here soon.
                        </p>

                    </div>

                @endforelse

            </div>

        </div>

    </section>


    <!-- ===================================================== -->
    <x-closing-band />

@endsection