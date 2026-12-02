<header class="nav">
    <a class="brand" href="{{ route('home') }}" aria-label="{{ config('app.name') }} — Home">
        <img src="{{ asset('images/logo3.png') }}" 
             alt="{{ config('app.name') }}" 
             class="brand-logo"
             width="120" 
             height="30">
    </a>
    <button class="nav-toggle" type="button" data-nav-toggle aria-expanded="false" aria-controls="site-nav">Menu</button>
    
    <nav id="site-nav" class="nav-links" data-nav>
        <a href="{{ route('home') }}" @class(['is-active' => request()->routeIs('home')])>Home</a>
        <a href="{{ route('about') }}" @class(['is-active' => request()->routeIs('about')])>About</a>
        
        <!-- CUSTOM DROPDOWN -->
        <div class="menu" id="services-menu">
            <button class="menu-toggle" id="services-toggle">Services</button>
            <div class="menu-panel" id="services-panel">
                @foreach ($navOfferings as $item)
                    <a href="{{ route('services.show', $item) }}">{{ $item->title }}</a>
                @endforeach
                <div style="height: 1px; background: rgba(0,0,0,0.1); margin: 4px 0;"></div>
                @foreach ($navSegments as $item)
                    <a href="{{ route('services.show', $item) }}">{{ $item->title }}</a>
                @endforeach
            </div>
        </div>

        <a href="{{ route('projects') }}" @class(['is-active' => request()->routeIs('projects*')])>Projects</a>
        <a href="{{ route('media') }}" @class(['is-active' => request()->routeIs('media*')])>Media</a>
        <a href="{{ route('careers') }}" @class(['is-active' => request()->routeIs('careers')])>Careers</a>
        <a href="{{ route('contact') }}" @class(['is-active' => request()->routeIs('contact')])>Contact</a>
    </nav>
</header>