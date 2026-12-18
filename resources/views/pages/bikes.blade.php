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
                        <select id="bike-category-filter" aria-label="Choose a bike type">
                            <option>All types</option>
                            <option>Classic</option>
                            <option>Cruiser</option>
                            <option>Scooter</option>
                            <option>Street</option>
                        </select>
                    </label>
                    <label class="select-control location-select">
                        <span class="sr-only">Choose a location</span>
                        <select id="bike-location-filter" aria-label="Choose a location">
                            <option>All locations</option>
                            @foreach ($bikes->pluck('location')->unique() as $location)
                                <option value="{{ strtolower($location) }}">{{ $location }}</option>
                            @endforeach
                        </select>
                    </label>
                </div>
            </div>
            <p id="bike-filter-status" class="status-message" role="status" aria-live="polite" hidden></p>
            <div class="bike-grid browse-bike-grid">
                @foreach ($bikes as $bike)
                    @include('components.bike-card', ['bike' => $bike])
                @endforeach
                @if (count($bikes) === 0)
                    <div class="empty-state filter-empty-state">
                        <h2>No bikes available right now</h2>
                        <p>Please check back soon. We are adding more rides to the fleet.</p>
                    </div>
                @endif
            </div>
            <div class="browse-note">
                <span class="note-spark" aria-hidden="true">✳</span>
                <p><strong>Just browsing?</strong> Perfect. Your next favourite ride isn't going anywhere.</p>
            </div>
        </div>
    </section>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const search = document.querySelector('.search-control input');
    const category = document.getElementById('bike-category-filter');
    const location = document.getElementById('bike-location-filter');
    const cards = [...document.querySelectorAll('.browse-bike-grid .bike-card')];
    const status = document.getElementById('bike-filter-status');

    function filterBikes() {
        const term = search.value.trim().toLowerCase();
        const type = category.value.toLowerCase();
        const place = location.value.toLowerCase();
        let visible = 0;

        cards.forEach((card) => {
            const matches = card.dataset.bikeName.includes(term)
                && (type === 'all types' || card.dataset.bikeCategory.includes(type))
                && (place === 'all locations' || card.dataset.bikeLocation === place);
            card.hidden = !matches;
            if (matches) visible++;
        });

        status.hidden = visible > 0 || cards.length === 0;
        status.textContent = visible === 0
            ? 'No bikes match your search. Try another name or change the filters.'
            : visible + (visible === 1 ? ' bike found.' : ' bikes found.');
    }

    [search, category, location].forEach((control) => control.addEventListener('input', filterBikes));
});
</script>
@endsection
