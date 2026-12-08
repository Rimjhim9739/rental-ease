@extends('layouts.app')

@section('title', 'Browse bikes')
@section('meta_description', 'Browse a handpicked collection of bikes and scooters for your next ride with RentalEase.')

@section('content')
    <section class="browse-hero">
        <div class="container browse-hero-inner">
            <div>
                <span class="eyebrow"><span class="eyebrow-dot"></span> THE GOOD RIDES ARE RIGHT HERE</span>
                <h1>Find a bike.<br><span>Find your way.</span></h1>
            </div>
            <p>City errands, slow Sundays or a spontaneous getaway — meet the ride that fits the day.</p>
            <div class="browse-scribble" aria-hidden="true">↘</div>
        </div>
    </section>

    <section class="browse-section section-pad">
        <div class="container">
            <div class="browse-toolbar">
                <div>
                    <span class="eyebrow">A LITTLE SOMETHING FOR EVERY RIDE</span>
                    <h2>Our bikes <span>({{ count($bikes) }})</span></h2>
                </div>
                <div class="filter-controls" aria-label="Bike search and filters">
                    <label class="search-control">
                        <span class="sr-only">Search bikes</span>
                        <span aria-hidden="true">⌕</span>
                        <input type="search" placeholder="Search bikes..." aria-label="Search bikes">
                    </label>
                    <label class="select-control">
                        <span class="sr-only">Choose a bike type</span>
                        <select aria-label="Choose a bike type">
                            <option>All types</option>
                            <option>Classic</option>
                            <option>Cruiser</option>
                            <option>Scooter</option>
                            <option>Street</option>
                        </select>
                    </label>
                    <label class="select-control location-select">
                        <span class="sr-only">Choose a location</span>
                        <select aria-label="Choose a location">
                            <option>All locations</option>
                            <option>Bengaluru</option>
                            <option>Hyderabad</option>
                            <option>Mumbai</option>
                        </select>
                    </label>
                </div>
            </div>
            <div class="bike-grid browse-bike-grid">
                @foreach ($bikes as $bike)
                    @include('components.bike-card', ['bike' => $bike])
                @endforeach
            </div>
            <div class="browse-note">
                <span class="note-spark" aria-hidden="true">✳</span>
                <p><strong>Just browsing?</strong> Perfect. Your next favourite ride isn't going anywhere.</p>
            </div>
        </div>
    </section>
@endsection
