
@extends('layouts.site')

@section('title', 'Contact — Simachi Design & Build')

@section('content')

<!-- ===================================================== -->
<!-- CONTACT HERO -->
<!-- ===================================================== -->

<section class="w-full bg-[#F9F9F7] overflow-hidden">

    <div class="w-full max-w-[1500px] mx-auto px-6 md:px-12 lg:px-20 mt-16 sm:mt-20 lg:mt-24">

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-center min-h-[580px] lg:min-h-[650px]">

            <!-- LEFT: CONTENT -->

            <div class="py-16 md:py-20 lg:py-24">

                <p class="text-[#B58A4A] text-xs font-bold tracking-[0.28em] uppercase mb-8">
                    LET'S CONNECT
                </p>

                <h1 class="font-serif text-5xl md:text-6xl xl:text-7xl text-[#202124] leading-[1.1] mb-8">
                    Every great space
                    <span class="block italic text-[#B58A4A]">
                        starts with a conversation.
                    </span>
                </h1>

                <p class="text-[#6F6B65] text-base md:text-lg leading-8 max-w-xl mb-10">
                    Whether you have a project in mind, need expert guidance
                    or simply want to explore possibilities, we'd love to
                    hear from you.
                </p>

                <div class="flex flex-wrap gap-4">

                    <a href="#contact-form"
                        class="inline-flex items-center justify-center bg-[#B58A4A] border border-[#B58A4A] text-white px-8 py-5 text-[11px] font-bold tracking-[0.15em] uppercase hover:bg-white hover:text-white transition duration-300">
                        Start a Conversation
                    </a>

                    <a href="mailto:{{ $site['email'] }}"
                        class="inline-flex items-center justify-center border border-[#202124]/20 text-[#202124] px-8 py-5 text-[11px] font-bold tracking-[0.15em] uppercase hover:border-[#B58A4A] hover:text-[#B58A4A] transition duration-300">
                        Email Our Team
                    </a>

                </div>

            </div>


            <!-- RIGHT: IMAGE -->

            <div class="relative w-full h-[380px] sm:h-[480px] lg:h-[550px] mb-8 lg:mb-0">

                <img
                    src="{{ asset('images/contact-1.1.png') }}"
                    alt="Contemporary architectural interior designed with thoughtful detail"
                    class="w-full h-full object-contain object-center"
                >

                <div class="absolute inset-0 "></div>

                <!-- IMAGE CAPTION -->

                <div class="absolute bottom-0 left-0 bg-[#202124] px-6 py-5 md:px-8 md:py-6">

                    <p class="text-[#D6B77D] text-[10px] font-bold tracking-[0.2em] uppercase mb-2">
                        SIMACHI DESIGN & BUILD
                    </p>

                    <p class="text-white font-serif text-xl md:text-2xl">
                        Let's create something meaningful.
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>


<!-- ===================================================== -->
<!-- CONTACT INTRODUCTION -->
<!-- ===================================================== -->

<section class="w-full bg-white py-16 md:py-20">

    <div class="max-w-[1500px] mx-auto px-6 md:px-12 lg:px-20">

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

            <!-- EMAIL -->

            <a href="mailto:{{ $site['email'] }}"
                class="group border-t border-[#DED8CE] pt-7">

                <p class="text-[#B58A4A] text-[10px] font-bold tracking-[0.2em] uppercase mb-5">
                    EMAIL US
                </p>

                <h3 class="font-serif text-xl md:text-2xl text-[#202124] mb-3 group-hover:text-[#B58A4A] transition">
                    {{ $site['email'] }}
                </h3>

                <p class="text-sm text-[#77736D]">
                    Send us your enquiry or project brief.
                </p>

                <span class="inline-block text-[#B58A4A] mt-5 text-lg">↗</span>

            </a>


            <!-- PHONE -->

            <a href="tel:{{ $site['phone_href'] }}"
                class="group border-t border-[#DED8CE] pt-7">

                <p class="text-[#B58A4A] text-[10px] font-bold tracking-[0.2em] uppercase mb-5">
                    CALL OUR TEAM
                </p>

                <h3 class="font-serif text-xl md:text-2xl text-[#202124] mb-3 group-hover:text-[#B58A4A] transition">
                    {{ $site['phone'] }}
                </h3>

                <p class="text-sm text-[#77736D]">
                    Speak with our team about your requirements.
                </p>

                <span class="inline-block text-[#B58A4A] mt-5 text-lg">↗</span>

            </a>


            <!-- LOCATIONS -->

            <div class="border-t border-[#DED8CE] pt-7">

                <p class="text-[#B58A4A] text-[10px] font-bold tracking-[0.2em] uppercase mb-5">
                    OUR PRESENCE
                </p>

                <h3 class="font-serif text-xl md:text-2xl text-[#202124] mb-3">
                    India & Singapore
                </h3>

                <p class="text-sm text-[#77736D]">
                    Connecting people, ideas and projects across locations.
                </p>

                <span class="inline-block text-[#B58A4A] mt-5 text-lg">✦</span>

            </div>

        </div>

    </div>

</section>


<!-- ===================================================== -->
<!-- OFFICE DETAILS -->
<!-- ===================================================== -->

<section class="w-full bg-[#F9F9F7] py-20 md:py-28">

    <div class="max-w-[1500px] mx-auto px-6 md:px-12 lg:px-20">

        <div class="max-w-3xl mb-14">

            <p class="text-[#B58A4A] text-xs font-bold tracking-[0.25em] uppercase mb-6">
                WHERE TO FIND US
            </p>

            <h2 class="font-serif text-4xl md:text-5xl text-[#202124] leading-[1.2] mb-6">
                Connected through
                <span class="italic text-[#B58A4A]">collaboration.</span>
            </h2>

            <p class="text-[#77736D] text-sm md:text-base leading-8 max-w-2xl">
                Our office and factory locations bring together the people
                and capabilities behind our design and build work.
            </p>

        </div>


        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <!-- HEAD OFFICE -->

            <div class="bg-white border border-[#E8E3DB] p-8 md:p-10">

                <div class="flex items-center justify-between mb-10">

                    <p class="text-[#B58A4A] text-xs font-bold tracking-[0.2em] uppercase">
                        01 / HEAD OFFICE
                    </p>

                    <span class="text-[#B58A4A] text-2xl">↗</span>

                </div>

                <h3 class="font-serif text-3xl text-[#202124] mb-6">
                    Head Office
                </h3>

                <p class="text-[#77736D] text-sm md:text-base leading-8">
                    {{ $site['office'] }}
                </p>

                <div class="border-t border-[#EAE5DD] mt-8 pt-6">

                    <p class="text-[10px] text-[#A17A3F] font-bold tracking-[0.2em] uppercase mb-3">
                        CONTACT
                    </p>

                    <a href="mailto:{{ $site['email'] }}"
                        class="block text-sm text-[#202124] hover:text-[#B58A4A] transition mb-3">
                        {{ $site['email'] }}
                    </a>

                    <a href="tel:{{ $site['phone_href'] }}"
                        class="block text-sm text-[#202124] hover:text-[#B58A4A] transition">
                        {{ $site['phone'] }}
                    </a>

                </div>

            </div>


            <!-- FACTORY -->

            <div class="bg-[#202124] p-8 md:p-10">

                <div class="flex items-center justify-between mb-10">

                    <p class="!text-white text-xs font-bold tracking-[0.2em] uppercase">
                        02 / FACTORY
                    </p>

                    <span class="text-[#D6B77D] text-2xl">↗</span>

                </div>

                <h3 class="font-serif text-3xl !text-white mb-6">
                    Factory
                </h3>

                <p class="text-white/65 text-sm md:text-base leading-8">
                    {{ $site['factory'] }}
                </p>

                <div class="border-t border-white/15 mt-8 pt-6">

                    <p class="text-[10px] text-[#D6B77D] font-bold tracking-[0.2em] uppercase mb-3">
                        SIMACHI DESIGN & BUILD
                    </p>

                    <p class="text-sm text-white/60 leading-7">
                        Thoughtful design, quality craftsmanship
                        and coordinated execution.
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>


<!-- ===================================================== -->
<!-- CONTACT FORM -->
<!-- ===================================================== -->

<section id="contact-form" class="w-full bg-white py-20 md:py-28">

    <div class="max-w-[1500px] mx-auto px-6 md:px-12 lg:px-20">

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-20 items-start">


            <!-- LEFT: FORM INTRODUCTION -->

            <div class="lg:col-span-5 lg:sticky lg:top-28">

                <p class="text-[#B58A4A] text-xs font-bold tracking-[0.25em] uppercase mb-6">
                    START A PROJECT
                </p>

                <h2 class="font-serif text-4xl md:text-5xl text-[#202124] leading-[1.2] mb-8">
                    Tell us what
                    <span class="italic text-[#B58A4A]">you're imagining.</span>
                </h2>

                <p class="text-[#77736D] text-sm md:text-base leading-8 mb-10">
                    Every project begins with an idea. Share a little about
                    what you have in mind, and our team will have a better
                    understanding of how we can help.
                </p>


                <!-- SUPPORTING DETAILS -->

                <div class="border-t border-[#DED8CE] pt-7 mb-7">

                    <p class="text-[#B58A4A] text-[10px] font-bold tracking-[0.2em] uppercase mb-4">
                        WHAT HAPPENS NEXT
                    </p>

                    <h3 class="font-serif text-2xl text-[#202124] mb-3">
                        We listen. We understand. We respond.
                    </h3>

                    <p class="text-sm text-[#77736D] leading-7">
                        Our team will review your enquiry and use the
                        information you share to understand your
                        requirements and discuss the next steps.
                    </p>

                </div>


                <div class="border-t border-[#DED8CE] pt-7">

                    <p class="text-[#B58A4A] text-[10px] font-bold tracking-[0.2em] uppercase mb-4">
                        DIRECT ENQUIRIES
                    </p>

                    <a href="mailto:{{ $site['email'] }}"
                        class="block font-serif text-xl text-[#202124] hover:text-[#B58A4A] transition mb-3">
                        {{ $site['email'] }}
                    </a>

                    <a href="tel:{{ $site['phone_href'] }}"
                        class="block text-sm text-[#77736D] hover:text-[#B58A4A] transition">
                        {{ $site['phone'] }}
                    </a>

                </div>

            </div>


            <!-- RIGHT: FORM -->

            <div class="lg:col-span-7">

                <form method="post"
                    action="{{ route('contact.store') }}"
                    class="bg-[#F9F9F7] border border-[#E8E3DB] p-6 md:p-10 lg:p-12">

                    @csrf

                    <!-- FORM HEADING -->

                    <div class="mb-9">

                        <p class="text-[#B58A4A] text-[10px] font-bold tracking-[0.2em] uppercase mb-3">
                            CONTACT FORM
                        </p>

                        <h3 class="font-serif text-3xl text-[#202124]">
                            Let's talk about your project.
                        </h3>

                    </div>


                    <!-- SUCCESS MESSAGE -->

                    @if (session('status'))

                        <div class="bg-green-50 border border-green-200 text-green-800 text-sm p-4 mb-7">
                            {{ session('status') }}
                        </div>

                    @endif


                    <!-- VALIDATION ERRORS -->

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

                            <label for="contact-name"
                                class="block text-[10px] font-bold tracking-[0.15em] uppercase text-[#77736D] mb-3">

                                Full Name <span class="text-[#B58A4A]">*</span>

                            </label>

                            <input
                                id="contact-name"
                                type="text"
                                name="name"
                                value="{{ old('name') }}"
                                required
                                autocomplete="name"
                                placeholder="Enter your full name"
                                class="w-full h-14 px-5 bg-white border border-[#E8E3DB] text-sm text-[#202124] outline-none focus:border-[#B58A4A] transition">

                        </div>


                        <!-- EMAIL -->

                        <div>

                            <label for="contact-email"
                                class="block text-[10px] font-bold tracking-[0.15em] uppercase text-[#77736D] mb-3">

                                Email Address <span class="text-[#B58A4A]">*</span>

                            </label>

                            <input
                                id="contact-email"
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                required
                                autocomplete="email"
                                placeholder="your@email.com"
                                class="w-full h-14 px-5 bg-white border border-[#E8E3DB] text-sm text-[#202124] outline-none focus:border-[#B58A4A] transition">

                        </div>


                        <!-- PHONE -->

                        <div>

                            <label for="contact-phone"
                                class="block text-[10px] font-bold tracking-[0.15em] uppercase text-[#77736D] mb-3">

                                Phone Number

                            </label>

                            <input
                                id="contact-phone"
                                type="tel"
                                name="phone"
                                value="{{ old('phone') }}"
                                autocomplete="tel"
                                placeholder="Enter your phone number"
                                class="w-full h-14 px-5 bg-white border border-[#E8E3DB] text-sm text-[#202124] outline-none focus:border-[#B58A4A] transition">

                        </div>


                        <!-- COMPANY -->

                        <div class="md:col-span-2">

                            <label for="contact-company"
                                class="block text-[10px] font-bold tracking-[0.15em] uppercase text-[#77736D] mb-3">

                                Company / Organisation

                            </label>

                            <input
                                id="contact-company"
                                type="text"
                                name="company"
                                value="{{ old('company') }}"
                                autocomplete="organization"
                                placeholder="Your company name"
                                class="w-full h-14 px-5 bg-white border border-[#E8E3DB] text-sm text-[#202124] outline-none focus:border-[#B58A4A] transition">

                        </div>


                        <!-- INTEREST -->

                        <div class="md:col-span-2">

                            <label for="contact-interest"
                                class="block text-[10px] font-bold tracking-[0.15em] uppercase text-[#77736D] mb-3">

                                Area of Interest

                            </label>

                            <select
                                id="contact-interest"
                                name="interest"
                                class="w-full h-14 px-5 bg-white border border-[#E8E3DB] text-sm text-[#202124] outline-none focus:border-[#B58A4A] transition">

                                <option value="">Select a service</option>

                                @foreach ($offerings as $service)

                                    <option
                                        value="{{ $service->title }}"
                                        @selected(old('interest') === $service->title)>

                                        {{ $service->title }}

                                    </option>

                                @endforeach

                                <option value="General Enquiry"
                                    @selected(old('interest') === 'General Enquiry')>
                                    General Enquiry
                                </option>

                            </select>

                        </div>


                        <!-- MESSAGE -->

                        <div class="md:col-span-2">

                            <label for="contact-message"
                                class="block text-[10px] font-bold tracking-[0.15em] uppercase text-[#77736D] mb-3">

                                Tell Us About Your Project
                                <span class="text-[#B58A4A]">*</span>

                            </label>

                            <textarea
                                id="contact-message"
                                name="message"
                                rows="6"
                                required
                                placeholder="Share your project ideas, requirements, location or any details that will help us understand your vision..."
                                class="w-full p-5 bg-white border border-[#E8E3DB] text-sm text-[#202124] outline-none focus:border-[#B58A4A] transition resize-y">{{ old('message') }}</textarea>

                        </div>

                    </div>


                    <!-- SUBMIT BUTTON -->

                    <div class="mt-8">

                        <button type="submit"
                            class="w-full md:w-auto inline-flex items-center justify-center gap-5 bg-[#B58A4A] border border-[#B58A4A] text-white px-10 py-5 text-[11px] font-bold tracking-[0.15em] uppercase hover:bg-white hover:text-[#B58A4A] transition duration-300">

                            Send Your Enquiry

                            <span class="text-lg">→</span>

                        </button>

                        <p class="text-[11px] text-[#99928A] leading-6 mt-5">
                            By submitting this form, you agree that Simachi
                            may use your information to respond to your enquiry.
                        </p>

                    </div>

                </form>

            </div>

        </div>

    </div>

</section>


<!-- ===================================================== -->
<x-closing-band />
<!-- ===================================================== -->

@endsection
