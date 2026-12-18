@extends('layouts.app')

@section('title', 'Find your next ride')

@section('content')
    <section class="hero">
        <div class="container hero-grid">
            <div class="hero-copy">
                <span class="eyebrow"><span class="eyebrow-dot"></span> YOUR NEXT RIDE STARTS HERE</span>
                <h1>Take the scenic<br>route <span>for once.</span></h1>
                <p class="hero-description">The best way to see a place is on two wheels. Find a bike you love, pick your dates and let the good miles roll.</p>
                <div class="hero-actions">
                    <a class="button button-orange" href="{{ route('bikes') }}">Explore bikes <span aria-hidden="true">↗</span></a>
                    <a class="text-link" href="#how-it-works">How it works <span aria-hidden="true">↓</span></a>
                </div>
                <div class="hero-proof">
                    <div class="avatar-stack" aria-hidden="true">
                        <span>M</span><span>A</span><span>R</span><span>+</span>
                    </div>
                    <p><strong>A little more freedom.</strong><br><span>For every kind of day out.</span></p>
                </div>
            </div>
            <div class="hero-visual">
                <img src="https://images.unsplash.com/photo-1558981806-ec527fa84c39?auto=format&fit=crop&w=1500&q=90" alt="Motorcycle ready for a weekend road trip">
                <div class="hero-image-shade"></div>
                <div class="hero-sticker"><span>MAKE</span><strong>ROOM<br>TO ROAM</strong><span class="sticker-star">✳</span></div>
                <div class="hero-caption">
                    <span class="caption-icon" aria-hidden="true">✦</span>
                    <span><strong>Good rides, good days.</strong><small>It starts with the right bike.</small></span>
                    <span class="caption-arrow" aria-hidden="true">↗</span>
                </div>
                <span class="hero-side-note">LESS SCROLLING, MORE EXPLORING —</span>
            </div>
        </div>
        <div class="hero-bottom container">
            <span>MADE FOR THE WAY YOU MOVE</span>
            <span class="hero-bottom-line"></span>
            <span>YOUR CITY IS WAITING</span>
        </div>
    </section>

    <section class="intro-section section-pad">
        <div class="container intro-grid">
            <div>
                <span class="eyebrow">A BETTER WAY TO GET OUT THERE</span>
                <h2>Skip the usual.<br><span>Find your kind of ride.</span></h2>
            </div>
            <div class="intro-copy">
                <p>RentalEase makes it easy to find a bike for the plans you already have — or the ones you haven't made yet. Browse local rides, choose what feels right and make the day yours.</p>
                <a class="text-link" href="{{ route('bikes') }}">Get to know the bikes <span aria-hidden="true">↗</span></a>
            </div>
        </div>
        <div class="container value-strip">
            <div class="value-item"><span class="value-icon">01</span><span><strong>Good bikes, close by</strong><small>Find a ride around your neighbourhood.</small></span></div>
            <div class="value-item"><span class="value-icon">02</span><span><strong>Made for your kind of day</strong><small>From quick errands to long weekends.</small></span></div>
            <div class="value-item"><span class="value-icon">03</span><span><strong>Easy from the first click</strong><small>A simple start to your next adventure.</small></span></div>
        </div>
    </section>

    <section class="featured-section section-pad">
        <div class="container">
            <div class="section-heading">
                <div>
                    <span class="eyebrow">A FEW GOOD RIDES</span>
                    <h2>Meet your next <span>favourite.</span></h2>
                </div>
                <a class="button button-outline" href="{{ route('bikes') }}">See all bikes <span aria-hidden="true">↗</span></a>
            </div>
            @if ($featuredBikes->isNotEmpty())
                <div class="bike-grid">
                    @foreach ($featuredBikes as $bike)
                        @include('components.bike-card', ['bike' => $bike])
                    @endforeach
                </div>
            @else
                <div class="empty-state">
                    <h2>New rides are on the way</h2>
                    <p>There are no featured bikes at the moment. Please check the full fleet again soon.</p>
                    <a class="button button-outline" href="{{ route('bikes') }}">Browse all bikes</a>
                </div>
            @endif
        </div>
    </section>

    <section class="how-section section-pad" id="how-it-works">
        <div class="container how-grid">
            <div class="how-intro">
                <span class="eyebrow eyebrow-light">NO BIG PLAN REQUIRED</span>
                <h2>Three steps.<br><span>One great day.</span></h2>
                <p>Getting out there shouldn't be complicated. Pick the bike, plan your ride and enjoy the bit in between.</p>
                <a class="button button-orange" href="{{ route('bikes') }}">Find your bike <span aria-hidden="true">↗</span></a>
            </div>
            <div class="steps-list">
                <article class="step-item">
                    <span class="step-number">01</span>
                    <div><h3>Find your fit</h3><p>Browse local bikes and find the one that feels right for your plans.</p></div>
                    <span class="step-mark" aria-hidden="true">↗</span>
                </article>
                <article class="step-item">
                    <span class="step-number">02</span>
                    <div><h3>Pick your dates</h3><p>Choose when you want to ride and get ready for a change of pace.</p></div>
                    <span class="step-mark" aria-hidden="true">↗</span>
                </article>
                <article class="step-item">
                    <span class="step-number">03</span>
                    <div><h3>Make it a day</h3><p>Meet your ride, hit the road and take the long way home.</p></div>
                    <span class="step-mark" aria-hidden="true">✦</span>
                </article>
            </div>
        </div>
    </section>

    <section class="closing-cta">
        <div class="container closing-inner">
            <span class="eyebrow">YOUR NEXT STORY IS OUT THERE</span>
            <h2>Where will the road<br><span>take you?</span></h2>
            <a class="button button-dark" href="{{ route('bikes') }}">Choose your ride <span aria-hidden="true">↗</span></a>
            <span class="closing-sun" aria-hidden="true">✳</span>
        </div>
    </section>
@endsection
