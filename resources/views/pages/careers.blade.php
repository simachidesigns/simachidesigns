@extends('layouts.site')

@section('title', 'Careers — Simachi Design & Build')

@section('content')

    <!-- ===================================================== -->

    <!-- ===================================================== -->
    <!-- CAREERS HERO -->
    <!-- ===================================================== -->

    <section class="w-full bg-[#F9F9F7] overflow-hidden mt-20 md:mt-24 lg:mt-28">

        <div class="w-full max-w-[1500px] mx-auto px-6 md:px-12 lg:px-20">

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-center min-h-[600px] lg:min-h-[680px]">

                <!-- LEFT: CONTENT -->

                <div class="py-16 md:py-20 lg:py-24">

                    <p class="text-[#B58A4A] text-xs font-bold tracking-[0.28em] uppercase mb-8">
                        CAREERS AT SIMACHI
                    </p>

                    <h1 class="font-serif text-5xl md:text-6xl xl:text-7xl text-[#202124] leading-[1.08] mb-8">
                        Build your future.
                        <span class="block italic text-[#B58A4A]">
                            Shape what comes next.
                        </span>
                    </h1>

                    <p class="text-[#6F6B65] text-base md:text-lg leading-8 max-w-xl mb-10">
                        Great spaces are created by great people. At Simachi,
                        we bring together creative minds, skilled professionals
                        and thoughtful collaborators to turn ideas into
                        meaningful spaces.
                    </p>

                    <div class="flex flex-wrap gap-4">

                        <a href="#opportunities"
                            class="inline-flex items-center justify-center bg-[#B58A4A] border border-[#B58A4A] text-white px-8 py-5 text-[11px] font-bold tracking-[0.15em] uppercase hover:bg-white transition duration-300">
                            Explore Opportunities
                        </a>

                        <a href="#apply"
                            class="inline-flex items-center justify-center border border-[#202124]/20 text-[#202124] px-8 py-5 text-[11px] font-bold tracking-[0.15em] uppercase hover:bg-black hover:border-[#B58A4A] hover:text-white transition duration-300">
                            Send Your Profile
                        </a>

                    </div>

                </div>


                <!-- RIGHT: IMAGE -->

                <div class="relative h-[380px] sm:h-[480px] lg:h-[580px] w-full mb-8 lg:mb-0">

                    <img src="{{ asset('images/career-1.1.png') }}"
                        alt="Creative team collaborating on an interior design project"
                        class="w-full h-full object-contain object-center">

                    <!-- IMAGE OVERLAY -->

                    <div class="absolute inset-0 "></div>

                    <!-- IMAGE CAPTION -->

                    <div class="absolute bottom-0 left-0 bg-[#202124] px-6 py-5 md:px-8 md:py-6">

                        <p class="text-[#D6B77D] text-[10px] font-bold tracking-[0.2em] uppercase mb-2">
                            PEOPLE. IDEAS. POSSIBILITIES.
                        </p>

                        <p class="text-white font-serif text-xl md:text-2xl">
                            Create something meaningful.
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </section>



    <!-- ===================================================== -->
    <!-- INTRODUCTION / OUR CULTURE -->
    <!-- ===================================================== -->

    <section class="w-full bg-white py-20 md:py-28">

        <div class="max-w-[1500px] mx-auto px-6 md:px-12 lg:px-20">

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-20 items-center">

                <div class="lg:col-span-5">

                    <p class="text-[#B58A4A] text-xs font-bold tracking-[0.25em] uppercase mb-6">
                        MORE THAN A WORKPLACE
                    </p>

                    <h2 class="font-serif text-4xl md:text-5xl text-[#202124] leading-[1.2] mb-8">
                        A place to create,
                        <span class="italic text-[#B58A4A]">contribute</span>
                        and grow.
                    </h2>

                    <p class="text-[#77736D] text-base leading-8 mb-5">
                        We believe the best work happens when people feel valued,
                        supported and inspired to do their best.
                    </p>

                    <p class="text-[#77736D] text-base leading-8">
                        From design and planning to execution and delivery,
                        every role contributes to creating spaces that make
                        a lasting impression.
                    </p>

                </div>

                <div class="lg:col-span-7">

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                        <div class="bg-[#F9F9F7] p-8 md:p-10 min-h-[220px]">
                            <span class="text-[#B58A4A] text-sm font-semibold">01</span>

                            <h3 class="font-serif text-2xl text-[#202124] mt-7 mb-4">
                                Creative Thinking
                            </h3>

                            <p class="text-[#77736D] text-sm leading-7">
                                Bring fresh perspectives, new ideas and thoughtful
                                solutions to every project.
                            </p>
                        </div>

                        <div class="bg-[#F9F9F7] p-8 md:p-10 min-h-[220px]">
                            <span class="text-[#B58A4A] text-sm font-semibold">02</span>

                            <h3 class="font-serif text-2xl text-[#202124] mt-7 mb-4">
                                Shared Purpose
                            </h3>

                            <p class="text-[#77736D] text-sm leading-7">
                                Work collaboratively with people who care about
                                quality and the details.
                            </p>
                        </div>

                        <div class="bg-[#F9F9F7] p-8 md:p-10 min-h-[220px]">
                            <span class="text-[#B58A4A] text-sm font-semibold">03</span>

                            <h3 class="font-serif text-2xl text-[#202124] mt-7 mb-4">
                                Professional Growth
                            </h3>

                            <p class="text-[#77736D] text-sm leading-7">
                                Take on meaningful responsibilities and continue
                                developing your expertise.
                            </p>
                        </div>

                        <div class="bg-[#F9F9F7] p-8 md:p-10 min-h-[220px]">
                            <span class="text-[#B58A4A] text-sm font-semibold">04</span>

                            <h3 class="font-serif text-2xl text-[#202124] mt-7 mb-4">
                                Quality First
                            </h3>

                            <p class="text-[#77736D] text-sm leading-7">
                                Be part of a team that values craftsmanship,
                                precision and lasting results.
                            </p>
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>


    <!-- ===================================================== -->
    <!-- DARK CAREER STATEMENT -->
    <!-- ===================================================== -->


    <section class="w-full bg-[#202124] py-4 md:py-8 flex items-center justify-center">

        <div class="w-full max-w-[1200px] mx-auto px-6 md:px-12 flex flex-col items-center text-center">

            <!-- KICKER -->
            <p class="w-full text-center text-[#B58A4A] text-xs font-bold tracking-[0.28em] uppercase mb-8">
                THE SIMACHI APPROACH
            </p>

            <!-- HEADING -->
            <h2
                class="w-full max-w-4xl mx-auto font-serif text-3xl md:text-4xl lg:text-5xl !text-white leading-[1.3] text-center mb-8">
                Different skills. Shared ambition.
                <span class="block italic text-[#D6B77D] mt-1">
                    One vision.
                </span>
            </h2>

            <!-- DESCRIPTION -->
            <p class="w-full max-w-2xl mx-auto text-center text-white/60 text-sm md:text-base leading-8">
                We bring together the people, ideas and expertise needed to
                transform spaces and deliver work we can be proud of.
            </p>

        </div>

    </section>



    <!-- ===================================================== -->
    <!-- JOB OPPORTUNITIES -->
    <!-- ===================================================== -->

    <section id="opportunities" class="w-full bg-[#F9F9F7] py-20 md:py-28">

        <div class="max-w-[1500px] mx-auto px-6 md:px-12 lg:px-20">

            <!-- SECTION HEADING -->

            <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-8 mb-14">

                <div>

                    <p class="text-[#B58A4A] text-xs font-bold tracking-[0.25em] uppercase mb-5">
                        JOIN OUR TEAM
                    </p>

                    <h2 class="font-serif text-4xl md:text-5xl text-[#202124] leading-tight mb-5 ">
                        Explore opportunities.
                    </h2>

                    <p class="text-[#77736D] text-sm md:text-base leading-7 max-w-xl">
                        Discover current openings and find a role where your
                        experience, interests and ambitions can make a difference.
                    </p>

                </div>

                <div class="text-sm text-[#77736D]">
                    <span id="job-count" class="text-[#202124] font-semibold">
                        {{ $openings->count() }}
                    </span>
                    <span> opportunities listed</span>
                </div>

            </div>


            <!-- SEARCH AND FILTERS -->

            <div class="bg-white border border-[#E8E3DB] p-5 md:p-7 mb-10">

                <div class="grid grid-cols-1 md:grid-cols-12 gap-4">

                    <!-- SEARCH -->

                    <div class="md:col-span-8">

                        <label for="job-search"
                            class="block text-[10px] font-bold tracking-[0.18em] uppercase text-[#77736D] mb-3">
                            Search opportunities
                        </label>

                        <div class="relative">

                            <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-[#A39B91]" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <circle cx="11" cy="11" r="7" stroke-width="1.5"></circle>
                                <path d="m16 16 4 4" stroke-width="1.5" stroke-linecap="round"></path>
                            </svg>

                            <input id="job-search" type="search" placeholder="Search by job title, department or keyword..."
                                class="w-full h-14 pl-12 pr-4 bg-[#F9F9F7] border border-[#E8E3DB] text-sm text-[#202124] outline-none focus:border-[#B58A4A] transition">

                        </div>

                    </div>


                    <!-- DEPARTMENT FILTER -->

                    <div class="md:col-span-4">

                        <label for="department-filter"
                            class="block text-[10px] font-bold tracking-[0.18em] uppercase text-[#77736D] mb-3">
                            Filter by department
                        </label>

                        <select id="department-filter"
                            class="w-full h-14 px-4 bg-[#F9F9F7] border border-[#E8E3DB] text-sm text-[#202124] outline-none focus:border-[#B58A4A] transition">

                            <option value="">All Departments</option>

                            @foreach ($openings->pluck('department')->filter()->unique()->sort() as $department)
                                <option value="{{ strtolower($department) }}">
                                    {{ $department }}
                                </option>
                            @endforeach

                        </select>

                    </div>

                </div>

            </div>


            <!-- JOB CARDS -->

            <div id="job-list" class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                @forelse ($openings as $opening)

                    <article
                        class="job-card bg-white border border-[#E8E3DB] p-7 md:p-9 hover:border-[#B58A4A]/60 hover:shadow-[0_12px_35px_rgba(32,33,36,0.05)] transition-all duration-300 flex flex-col"
                        data-title="{{ strtolower($opening->title) }}"
                        data-department="{{ strtolower($opening->department ?? '') }}"
                        data-content="{{ strtolower($opening->summary . ' ' . $opening->qualifications . ' ' . $opening->responsibilities) }}">

                        <!-- JOB META -->

                        <div class="flex flex-wrap items-center justify-between gap-3 mb-7">

                            <span
                                class="inline-flex items-center bg-[#F6F1E9] text-[#A17A3F] px-4 py-2 text-[10px] font-bold tracking-[0.15em] uppercase">
                                {{ $opening->department ?: 'General' }}
                            </span>

                            <span class="text-[11px] text-[#99928A] tracking-wider uppercase">
                                Career Opportunity
                            </span>

                        </div>


                        <!-- JOB TITLE -->

                        <h3 class="font-serif text-2xl md:text-3xl text-[#202124] mb-4">
                            {{ $opening->title }}
                        </h3>

                        <p class="text-sm text-[#77736D] leading-7 mb-7">
                            {{ $opening->summary }}
                        </p>


                        <!-- JOB DETAILS -->

                        <div class="border-t border-[#EAE5DD] pt-6 mt-auto">

                            <details class="group">

                                <summary class="list-none cursor-pointer flex items-center justify-between gap-4">

                                    <span
                                        class="text-xs font-bold tracking-[0.15em] uppercase text-[#202124] group-hover:text-[#B58A4A] transition">
                                        View role details
                                    </span>

                                    <span
                                        class="w-8 h-8 border border-[#E8E3DB] flex items-center justify-center text-[#B58A4A] transition-transform duration-300 group-open:rotate-45">
                                        +
                                    </span>

                                </summary>


                                <div class="pt-7">

                                    <!-- RESPONSIBILITIES -->

                                    <h4 class="text-[11px] font-bold tracking-[0.18em] uppercase text-[#B58A4A] mb-4">
                                        Responsibilities
                                    </h4>

                                    <ul class="space-y-3 mb-8">

                                        @foreach (preg_split("/\r\n|\n|\r/", $opening->responsibilities ?? '') as $line)

                                            @if (trim($line) !== '')

                                                <li class="flex gap-3 text-sm text-[#77736D] leading-6">
                                                    <span class="text-[#B58A4A] mt-0.5">—</span>
                                                    <span>{{ $line }}</span>
                                                </li>

                                            @endif

                                        @endforeach

                                    </ul>


                                    <!-- QUALIFICATIONS -->

                                    <h4 class="text-[11px] font-bold tracking-[0.18em] uppercase text-[#B58A4A] mb-4">
                                        What You Bring
                                    </h4>

                                    <p class="text-sm text-[#77736D] leading-7 mb-7">
                                        {{ $opening->qualifications }}
                                    </p>

                                </div>

                            </details>


                            <!-- APPLY BUTTON -->

                            <a href="#apply"
                                class="inline-flex items-center gap-3 mt-6 text-xs font-bold tracking-[0.15em] uppercase text-[#202124] hover:text-[#B58A4A] transition">

                                Apply for this role

                                <span class="text-lg">→</span>

                            </a>

                        </div>

                    </article>

                @empty

                    <div class="col-span-full bg-white border border-[#E8E3DB] p-10 md:p-16 text-center">

                        <p class="text-[#B58A4A] text-xs font-bold tracking-[0.2em] uppercase mb-5">
                            NO CURRENT OPENINGS
                        </p>

                        <h3 class="font-serif text-3xl text-[#202124] mb-5">
                            Your next opportunity may start here.
                        </h3>

                        <p class="text-[#77736D] text-sm leading-7 max-w-xl mx-auto mb-8">
                            We don't have any advertised positions right now,
                            but we're always interested in connecting with
                            talented people.
                        </p>

                        <a href="#apply"
                            class="inline-flex bg-[#B58A4A] border border-[#B58A4A] text-white px-8 py-4 text-xs font-bold tracking-[0.15em] uppercase hover:bg-white transition">
                            Introduce Yourself
                        </a>

                    </div>

                @endforelse

            </div>


            <!-- NO SEARCH RESULTS -->

            <div id="no-job-results" class="hidden bg-white border border-[#E8E3DB] p-10 md:p-14 text-center mt-6">

                <h3 class="font-serif text-2xl text-[#202124] mb-3">
                    No matching opportunities found.
                </h3>

                <p class="text-sm text-[#77736D] mb-6">
                    Try a different keyword or select another department.
                </p>

                <button type="button" id="clear-job-filters"
                    class="text-xs font-bold uppercase tracking-widest text-[#B58A4A] hover:text-[#202124] transition">
                    Clear filters
                </button>

            </div>

        </div>

    </section>


    <!-- ===================================================== -->
    <!-- APPLICATION PROCESS -->
    <!-- ===================================================== -->

    <section class="w-full bg-white py-20 md:py-28">

        <div class="max-w-[1500px] mx-auto px-6 md:px-12 lg:px-20">

            <div class="text-center max-w-3xl mx-auto mb-16">

                <p class="text-[#B58A4A] text-xs font-bold tracking-[0.25em] uppercase mb-6">
                    THE NEXT STEP
                </p>

                <h2 class="font-serif text-4xl md:text-5xl text-[#202124] leading-tight mb-6">
                    Your journey starts here.
                </h2>

                <p class="text-[#77736D] text-sm md:text-base leading-7">
                    We aim to make the application process straightforward
                    and focused on getting to know you.
                </p>

            </div>


            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

                <div class="border-t border-[#DCD4C8] pt-8">

                    <span class="font-serif text-4xl text-[#B58A4A]">01</span>

                    <h3 class="font-serif text-2xl text-[#202124] mt-6 mb-4">
                        Find Your Role
                    </h3>

                    <p class="text-sm text-[#77736D] leading-7">
                        Explore our available opportunities and identify
                        a position that matches your experience and interests.
                    </p>

                </div>


                <div class="border-t border-[#DCD4C8] pt-8">

                    <span class="font-serif text-4xl text-[#B58A4A]">02</span>

                    <h3 class="font-serif text-2xl text-[#202124] mt-6 mb-4">
                        Share Your Profile
                    </h3>

                    <p class="text-sm text-[#77736D] leading-7">
                        Complete the application form and tell us about
                        your background, skills and professional goals.
                    </p>

                </div>


                <div class="border-t border-[#DCD4C8] pt-8">

                    <span class="font-serif text-4xl text-[#B58A4A]">03</span>

                    <h3 class="font-serif text-2xl text-[#202124] mt-6 mb-4">
                        Let's Connect
                    </h3>

                    <p class="text-sm text-[#77736D] leading-7">
                        Our team can review your application and get in touch
                        if your profile matches an opportunity.
                    </p>

                </div>

            </div>

        </div>

    </section>


    <!-- ===================================================== -->
    <!-- APPLICATION FORM -->
    <!-- ===================================================== -->

    <section id="apply" class="w-full bg-[#F9F9F7] py-20 md:py-28">

        <div class="max-w-[1500px] mx-auto px-6 md:px-12 lg:px-20">

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-20">

                <!-- LEFT INFORMATION -->

                <div class="lg:col-span-5">

                    <p class="text-[#B58A4A] text-xs font-bold tracking-[0.25em] uppercase mb-6">
                        WORK WITH US
                    </p>

                    <h2 class="font-serif text-4xl md:text-5xl text-[#202124] leading-[1.2] mb-8">
                        Tell us about
                        <span class="italic text-[#B58A4A]">yourself.</span>
                    </h2>

                    <p class="text-[#77736D] text-sm md:text-base leading-8 mb-10">
                        Have a passion for design, craftsmanship, project
                        execution or creating meaningful spaces?
                        We'd love to hear from you.
                    </p>


                    <div class="border-t border-[#DDD7CE] pt-7 mb-7">

                        <h3 class="font-serif text-xl text-[#202124] mb-3">
                            Open applications welcome
                        </h3>

                        <p class="text-sm text-[#77736D] leading-7">
                            Don't see a suitable position? You can still
                            introduce yourself through our open application.
                        </p>

                    </div>


                    <div class="border-t border-[#DDD7CE] pt-7">

                        <h3 class="font-serif text-xl text-[#202124] mb-3">
                            Make your next move
                        </h3>

                        <p class="text-sm text-[#77736D] leading-7">
                            Share your experience and let us know how
                            you would like to contribute to Simachi.
                        </p>

                    </div>

                </div>


                <!-- RIGHT: FORM -->

                <div class="lg:col-span-7">

                    <form class="bg-white border border-[#E8E3DB] p-6 md:p-10 lg:p-12" method="post"
                        action="{{ route('careers.apply') }}">

                        @csrf

                        <div class="mb-9">

                            <p class="text-[#B58A4A] text-[10px] font-bold tracking-[0.2em] uppercase mb-3">
                                APPLICATION FORM
                            </p>

                            <h3 class="font-serif text-3xl text-[#202124]">
                                Let's start a conversation.
                            </h3>

                        </div>

                        @if (session('status'))
                            <div class="bg-green-50 border border-green-200 text-green-800 text-sm p-4 mb-7">
                                {{ session('status') }}
                            </div>
                        @endif


                        @if ($errors->any())

                            <div class="bg-red-50 border border-red-200 text-red-700 text-sm p-5 mb-7">

                                <p class="font-semibold mb-2">
                                    Please check the following:
                                </p>

                                <ul class="list-disc pl-5 space-y-1">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>

                            </div>

                        @endif


                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">


                            <!-- NAME -->

                            <div class="md:col-span-2">

                                <label for="application-name"
                                    class="block text-[10px] font-bold tracking-[0.15em] uppercase text-[#77736D] mb-3">
                                    Full Name <span class="text-[#B58A4A]">*</span>
                                </label>

                                <input id="application-name" type="text" name="name" value="{{ old('name') }}" required
                                    autocomplete="name" placeholder="Enter your full name"
                                    class="w-full h-14 px-5 bg-[#F9F9F7] border border-[#E8E3DB] text-sm text-[#202124] outline-none focus:border-[#B58A4A] transition">

                            </div>


                            <!-- EMAIL -->

                            <div>

                                <label for="application-email"
                                    class="block text-[10px] font-bold tracking-[0.15em] uppercase text-[#77736D] mb-3">
                                    Email Address <span class="text-[#B58A4A]">*</span>
                                </label>

                                <input id="application-email" type="email" name="email" value="{{ old('email') }}" required
                                    autocomplete="email" placeholder="your@email.com"
                                    class="w-full h-14 px-5 bg-[#F9F9F7] border border-[#E8E3DB] text-sm text-[#202124] outline-none focus:border-[#B58A4A] transition">

                            </div>


                            <!-- PHONE -->

                            <div>

                                <label for="application-phone"
                                    class="block text-[10px] font-bold tracking-[0.15em] uppercase text-[#77736D] mb-3">
                                    Phone Number
                                </label>

                                <input id="application-phone" type="tel" name="phone" value="{{ old('phone') }}"
                                    autocomplete="tel" placeholder="Enter your phone number"
                                    class="w-full h-14 px-5 bg-[#F9F9F7] border border-[#E8E3DB] text-sm text-[#202124] outline-none focus:border-[#B58A4A] transition">

                            </div>


                            <!-- POSITION -->

                            <div class="md:col-span-2">

                                <label for="application-role"
                                    class="block text-[10px] font-bold tracking-[0.15em] uppercase text-[#77736D] mb-3">
                                    Position of Interest
                                </label>

                                <select id="application-role" name="opening_id"
                                    class="w-full h-14 px-5 bg-[#F9F9F7] border border-[#E8E3DB] text-sm text-[#202124] outline-none focus:border-[#B58A4A] transition">

                                    <option value="">Open Application / General Interest</option>

                                    @foreach ($openings as $opening)

                                        <option value="{{ $opening->id }}" @selected(old('opening_id') == $opening->id)>

                                            {{ $opening->title }}

                                        </option>

                                    @endforeach

                                </select>

                            </div>


                            <!-- MESSAGE -->

                            <div class="md:col-span-2">

                                <label for="application-message"
                                    class="block text-[10px] font-bold tracking-[0.15em] uppercase text-[#77736D] mb-3">
                                    Tell Us About Yourself
                                </label>

                                <textarea id="application-message" name="message" rows="6"
                                    placeholder="Share a little about your experience, skills and what interests you about joining Simachi..."
                                    class="w-full p-5 bg-[#F9F9F7] border border-[#E8E3DB] text-sm text-[#202124] outline-none focus:border-[#B58A4A] transition resize-y">{{ old('message') }}</textarea>

                            </div>

                        </div>


                        <!-- SUBMIT -->

                        <div class="mt-8">

                            <button type="submit"
                                class="w-full md:w-auto inline-flex items-center justify-center gap-5 bg-[#B58A4A] border border-[#B58A4A] text-white px-10 py-5 text-xs font-bold tracking-[0.15em] uppercase hover:bg-white transition duration-300">

                                Submit Application

                                <span class="text-lg">→</span>

                            </button>

                            <p class="text-[11px] text-[#99928A] leading-6 mt-5">
                                By submitting this form, you agree that Simachi
                                may use the information provided to review your
                                application.
                            </p>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </section>


   <x-closing-band></x-closing-band>


    <!-- ===================================================== -->
    <!-- JOB SEARCH FILTER SCRIPT -->
    <!-- ===================================================== -->

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const searchInput = document.getElementById('job-search');
            const departmentFilter = document.getElementById('department-filter');
            const jobCards = document.querySelectorAll('.job-card');
            const jobCount = document.getElementById('job-count');
            const noResults = document.getElementById('no-job-results');
            const clearButton = document.getElementById('clear-job-filters');

            function filterJobs() {

                const searchValue = searchInput.value.trim().toLowerCase();
                const selectedDepartment = departmentFilter.value.toLowerCase();

                let visibleCount = 0;

                jobCards.forEach(function (card) {

                    const title = card.dataset.title || '';
                    const department = card.dataset.department || '';
                    const content = card.dataset.content || '';

                    const matchesSearch =
                        title.includes(searchValue) ||
                        department.includes(searchValue) ||
                        content.includes(searchValue);

                    const matchesDepartment =
                        !selectedDepartment ||
                        department === selectedDepartment;

                    const isVisible = matchesSearch && matchesDepartment;

                    card.classList.toggle('hidden', !isVisible);

                    if (isVisible) {
                        visibleCount++;
                    }

                });

                jobCount.textContent = visibleCount;

                noResults.classList.toggle(
                    'hidden',
                    visibleCount !== 0 || jobCards.length === 0
                );

            }

            searchInput.addEventListener('input', filterJobs);
            departmentFilter.addEventListener('change', filterJobs);

            clearButton.addEventListener('click', function () {

                searchInput.value = '';
                departmentFilter.value = '';

                filterJobs();

            });

        });
    </script>

@endsection