<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f5f3ef">
    <title>@yield('title', 'RentalEase') — Bike rentals, made easy</title>
    <meta name="description" content="@yield('meta_description', 'Find your ride with RentalEase. Explore bikes and scooters for your next city trip or weekend escape.')">
    @vite(['resources/css/app.css', 'resources/css/milestone-feedback.css', 'resources/js/app.js'])
</head>
<body>
    <header class="site-header">
        <div class="container nav-wrap">
            <a class="brand" href="{{ route('home') }}" aria-label="RentalEase home">
                <span class="brand-mark" aria-hidden="true">
                    <svg viewBox="0 0 32 32" fill="none">
                        <path d="M5 22.5 10 10h8l5 12.5M9 17h12M13 10l2-4h5" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <circle cx="7" cy="23" r="3" stroke="currentColor" stroke-width="2.5"/>
                        <circle cx="25" cy="23" r="3" stroke="currentColor" stroke-width="2.5"/>
                    </svg>
                </span>
                <span>Rental<span class="brand-accent">Ease</span></span>
            </a>

            <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="primary-navigation" aria-label="Open navigation">
                <span></span><span></span><span></span>
            </button>

            <nav class="main-nav" id="primary-navigation" aria-label="Main navigation">
                <a class="{{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a>
                <a class="{{ request()->routeIs('bikes') ? 'active' : '' }}" href="{{ route('bikes') }}">Browse bikes</a>
                <a href="{{ route('home') }}#how-it-works">How it works</a>
            </nav>

            @auth
                <div class="nav-cta">
                    <span>Hi, {{ auth()->user()->name }}</span>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="button button-dark" type="submit">
                            Logout
                        </button>
                    </form>
                </div>
            @else
                <a class="button button-dark nav-cta" href="{{ route('account') }}">
                    Sign in <span aria-hidden="true">↗</span>
                </a>
            @endauth
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container footer-main">
            <div class="footer-brand">
                <a class="brand brand-light" href="{{ route('home') }}">
                    <span class="brand-mark" aria-hidden="true">
                        <svg viewBox="0 0 32 32" fill="none">
                            <path d="M5 22.5 10 10h8l5 12.5M9 17h12M13 10l2-4h5" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <circle cx="7" cy="23" r="3" stroke="currentColor" stroke-width="2.5"/>
                            <circle cx="25" cy="23" r="3" stroke="currentColor" stroke-width="2.5"/>
                        </svg>
                    </span>
                    <span>Rental<span class="brand-accent">Ease</span></span>
                </a>
                <p>Your city, your pace. Find a ride that makes getting there part of the fun.</p>
            </div>

            <div class="footer-links">
                <div>
                    <h2>Explore</h2>
                    <a href="{{ route('home') }}">Home</a>
                    <a href="{{ route('bikes') }}">Browse bikes</a>
                </div>
                <div>
                    <h2>Get started</h2>
                    <a href="{{ route('account') }}">Create an account</a>
                    <a href="{{ route('home') }}#how-it-works">How it works</a>
                </div>
            </div>

            <div class="footer-note">
                <span class="eyebrow eyebrow-light">THE OPEN ROAD IS CALLING</span>
                <p>Pick a bike. Pick a direction.<br>Make a day of it.</p>
                <a class="text-link text-link-light" href="{{ route('bikes') }}">
                    Find your ride <span aria-hidden="true">↗</span>
                </a>
            </div>
        </div>

        <div class="container footer-bottom">
            <span>© {{ date('Y') }} RentalEase. Made for the way you move.</span>
            <span>Ride easy. Ride happy.</span>
        </div>
    </footer>
</body>
</html>
