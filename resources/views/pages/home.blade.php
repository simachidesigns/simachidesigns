@extends('layouts.site')
@section('title', 'Simachi Design & Build | Design-led fit-out, India and Singapore')

@section('content')

    <!-- --------------------------------------------------------------------------------------------------------------------------------------------------- -->
    <!-- 1. HERO BANNER -->
    <section class="hero">
        <div class="hero-copy">
            <p class="kicker">{{ $site['hero_kicker'] }}</p>
            <h1>{!! str_replace('Concept', '<br>Concept', $site['hero_title']) !!}</h1>
            <p class="lede">{{ $site['hero_text'] }}</p>
            <div class="hero-actions">
                <a class="btn" href="{{ route('projects') }}">View projects</a>
                <a class="btn btn-ghost" href="{{ route('contact') }}">Start a Project</a>
            </div>
        </div>

        <x-hero-slider :images="[
            asset('images/slider/modern apparel.png'),
            asset('images/slider/Hospitality.png'),
            asset('images/slider/QSR.png'),
            asset('images/slider/Jewellery.png'),
        ]" :projectCount="$projectCount" />
    </section>
    <!-- --------------------------------------------------------------------------------------------------------------------------------------------------- -->




    <!-- --------------------------------------------------------------------------------------------------------------------------------------------------- -->

    <!-- 2. SECTION 01: WHAT WE DO -->
    <x-section-heading kicker="WHAT WE DO" title="Design, build and deliver."
        description="From the first concept sketch to the final handover, we manage every detail under one roof." />

    <x-what-we-do />
    <x-stats-band :segments="$segments" :projectCount="$projectCount" />

    <!-- --------------------------------------------------------------------------------------------------------------------------------------------------- -->




    <!-- --------------------------------------------------------------------------------------------------------------------------------------------------- -->
    <!-- 3. SECTION 02: OUR PORTFOLIO -->
    <x-section-heading kicker="OUR PORTFOLIO" title="Selected Work."
        description="Explore a selection of spaces we have designed, built and delivered across retail, hospitality and commercial environments." />

    <x-selected-work />

    <!-- --------------------------------------------------------------------------------------------------------------------------------------------------- -->




    
    <!-- --------------------------------------------------------------------------------------------------------------------------------------------------- -->
    <!-- 3. SECTION 04: Process -->
    <x-section-heading kicker="OUR PROCESS" title="A Thoughtful Process. From Vision to Reality."
        description="Every successful space begins with a clear vision. Our structured process brings design, expertise and craftsmanship together to transform ideas into thoughtfully executed spaces, with attention to every detail." />

    <x-our-process />>


    <!-- --------------------------------------------------------------------------------------------------------------------------------------------------- -->




    <!-- --------------------------------------------------------------------------------------------------------------------------------------------------- -->
    <!-- 7. SECTION 05: QUESTIONS (FAQ) -->
    <x-faq-section :faqs="$faqs" />
    <x-featured-in />
    <x-closing-band />
    <!-- --------------------------------------------------------------------------------------------------------------------------------------------------- -->


@endsection