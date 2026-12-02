@extends('layouts.site')
@section('content')

    <!-- Hero section -->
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

        {{-- Hero Slider Component --}}
        <x-hero-slider :images="[
            asset('images/slider/modern apparel.png'),
            asset('images/slider/Hospitality.png'),
            asset('images/slider/QSR.png'),
            asset('images/slider/Jewellery.png'),

        ]" :projectCount="$projectCount" />
    </section>


    <!-- heading for the about Overview section -->
    <x-section-heading kicker="What we do" title="Design, build and deliver."  description="From the first concept sketch to the final handover, we manage every detail under one roof." />
    
    <!-- about overview section -->
    <x-about-overview />

    <!-- Start Band -->
     <x-stats-band/>
     
     <x-services-grid/>

    

    {{-- Clients Marquee --}}
    @if ($clients->isNotEmpty())
        <div class="marquee" aria-label="Clients">
            <div class="marquee-track">
                @foreach ($clients as $client)<span>{{ $client->name }}</span>@endforeach
                @foreach ($clients as $client)<span>{{ $client->name }}</span>@endforeach
            </div>
        </div>
    @endif

    {{-- Projects Mosaic --}}
    <section class="section">
        <div class="section-head">
            <div>
                <p class="kicker">02 — Selected work</p>
                <h2>Rooms with a point of view.</h2>
            </div>
            <a class="btn btn-dark" href="{{ route('projects') }}">All projects</a>
        </div>
        <div class="mosaic">
            @foreach ($projects as $project)
                <a class="project-card" href="{{ route('projects.show', $project) }}">
                    <img src="{{ $project->image }}" alt="{{ $project->title }}">
                    <div class="project-meta">
                        <small>{{ $project->categoryLabel() }} @if($project->city) · {{ $project->city }} @endif</small>
                        <h3>{{ $project->title }}</h3>
                    </div>
                </a>
            @endforeach
        </div>
    </section>

    {{-- Pillars Section --}}
    <section class="section band">
        <div class="pillars">
            <div>
                <p class="kicker">03 — Excellence in action</p>
                <h2 class="quote">We shape a brand’s idea into a room people remember.</h2>
                <p class="lede">Design, manufacturing, sourcing, and project management stay under one roof, so the drawing
                    and the delivered space still recognise each other.</p>
            </div>
            <div class="pillar-list">
                <article class="pillar">
                    <h3>Design</h3>
                    <p>Intent first. Planning that protects the feeling of the brand.</p>
                </article>
                <article class="pillar">
                    <h3>Make</h3>
                    <p>Fixtures and furniture from an in-house factory, tuned to the last detail.</p>
                </article>
                <article class="pillar">
                    <h3>Source</h3>
                    <p>Materials chosen for how they age, not only how they photograph.</p>
                </article>
                <article class="pillar">
                    <h3>Lead</h3>
                    <p>One team from site measure to handover, on time and in budget.</p>
                </article>
            </div>
        </div>
    </section>

    {{-- Media/Stories Section --}}
    <section class="section">
        <div class="section-head">
            <div>
                <p class="kicker">04 — In the press</p>
                <h2>Featured conversations.</h2>
            </div>
            <a class="btn btn-dark" href="{{ route('media') }}">All stories</a>
        </div>
        <div class="stories">
            @foreach ($articles as $article)
                <a class="story" href="{{ route('media.show', $article) }}">
                    <img src="{{ $article->image }}" alt="">
                    <div>
                        <time>{{ $article->published_on->format('F j, Y') }}</time>
                        <h3>{{ $article->title }}</h3>
                        <p>{{ $article->excerpt }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </section>

    {{-- FAQ Section --}}
    <section class="section" style="padding-top: 0;">
        <div class="section-head">
            <div>
                <p class="kicker">05 — Questions</p>
                <h2>Clear answers, before the first drawing.</h2>
            </div>
        </div>
        <div class="faq">
            @foreach ($faqs as $faq)
                <details>
                    <summary>{{ $faq->question }}</summary>
                    <p>{{ $faq->answer }}</p>
                </details>
            @endforeach
        </div>
    </section>
@endsection