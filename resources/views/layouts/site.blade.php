<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Simachi Designs — The Store Makers')</title>
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('images/logo3.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo3.png') }}">


    <meta name="description"
        content="@yield('description', 'Simachi Designs designs and builds retail, jewellery, workspace, and hospitality spaces from India or Singapore.')">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;1,500&family=Outfit:wght@300;400;500;600&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/site.css') }}">
    <!-- Load Tailwind compiled assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- If you still want your custom site.css, load it AFTER Vite -->
    <link rel="stylesheet" href="{{ asset('css/site.css') }}">
</head>

<body>
    @include('partials.nav')
    @if (session('status'))
        <div class="toast">{{ session('status') }}</div>
    @endif
    <main>
        @yield('content')
    </main>
    @include('partials.footer')
    <a href="https://wa.me/6562981466" class="whatsapp" target="_blank" rel="noopener noreferrer"
        aria-label="Chat with us on WhatsApp">

        <svg viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg">
            <path
                d="M16 .5A15.5 15.5 0 0 0 2.7 24l-2 7.3 7.5-2A15.5 15.5 0 1 0 16 .5Zm0 28.3a12.8 12.8 0 0 1-6.5-1.8l-.5-.3-4.4 1.2 1.2-4.3-.3-.5A12.8 12.8 0 1 1 16 28.8Zm7-9.6c-.4-.2-2.1-1-2.4-1.1-.3-.1-.6-.2-.8.2-.2.4-.9 1.1-1.1 1.3-.2.2-.4.3-.8.1-.4-.2-1.5-.6-2.8-1.8-1-.9-1.7-2-1.9-2.3-.2-.4 0-.6.2-.8.2-.2.4-.4.6-.7.2-.2.2-.4.4-.6.1-.3.1-.5 0-.7-.1-.2-.8-1.9-1.1-2.6-.3-.7-.6-.6-.8-.6h-.7c-.3 0-.7.1-1 .5-.4.4-1.3 1.3-1.3 3.1s1.3 3.5 1.5 3.8c.2.2 2.6 4 6.3 5.5 3.7 1.5 3.7 1 4.4 1 .7-.1 2.1-.9 2.4-1.8.3-.9.3-1.7.2-1.8-.1-.2-.3-.3-.7-.5Z" />
        </svg>

    </a>
    <script src="{{ asset('js/site.js') }}"></script>
</body>

</html>