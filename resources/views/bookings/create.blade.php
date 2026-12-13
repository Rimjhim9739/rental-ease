
@extends('layouts.app')

@section('title', 'Book ' . $bike->name)
@section('meta_description', 'Choose your rental dates and book your ride with RentalEase.')

@section('content')
<section class="section">
    <div class="container">
        <div class="section-heading">
            <div>
                <p class="eyebrow">RESERVE YOUR RIDE</p>
                <h1>Book your bike</h1>
                <p>Choose your dates and check availability before booking.</p>
            </div>
            <a href="{{ route('bikes') }}" class="button button-outline">
                Back to bikes
            </a>
        </div>

        <div class="booking-form-layout">
            <article class="booking-bike-summary">
                <p class="eyebrow">YOUR SELECTED RIDE</p>

                @if ($bike->image_url)
                    <img
                        src="{{ $bike->image_url }}"
                        alt="{{ $bike->name }}"
                        class="booking-bike-image"
                    >
                @endif

                <h2>{{ $bike->name }}</h2>
                <p>{{ $bike->brand }} · {{ $bike->category }}</p>
                <p>{{ $bike->location }}</p>

                <p class="booking-price">
                    ₹{{ number_format((float) $bike->price_per_day, 2) }}
                    <span>/ day</span>
                </p>
            </article>

            <div class="booking-form-card">
                <h2>Rental details</h2>

                @if ($errors->any())
                    <div class="alert alert-error">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('bookings.store') }}" id="booking-form">
                    @csrf

                    <input type="hidden" name="bike_id" value="{{ $bike->id }}">

                    <div class="form-group">
                        <label for="start_date">Pickup date</label>
                        <input
                            type="date"
                            id="start_date"
                            name="start_date"
                            min="{{ now()->toDateString() }}"
                            value="{{ old('start_date') }}"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="end_date">Return date</label>
                        <input
                            type="date"
                            id="end_date"
                            name="end_date"
                            min="{{ now()->toDateString() }}"
                            value="{{ old('end_date') }}"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="notes">Additional notes (optional)</label>
                        <textarea
                            id="notes"
                            name="notes"
                            rows="3"
                            placeholder="Any special requests?"
                        >{{ old('notes') }}</textarea>
                    </div>

                    <div class="booking-estimate">
                        <p>Estimated rental duration: <strong id="rental-days">—</strong></p>
                        <p>Estimated total: <strong id="rental-total">—</strong></p>
                    </div>

                    <div id="availability-message" role="status" aria-live="polite"></div>

                    <button type="button" class="button button-outline" id="check-availability">
                        Check availability
                    </button>

                    <button type="submit" class="button button-dark" id="submit-booking" disabled>
                        Confirm booking request
                    </button>

                    <p class="booking-disclaimer">
                        Your booking will be submitted as pending until confirmed.
                        Payment is not collected on this page.
                    </p>
                </form>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const startInput = document.getElementById('start_date');
    const endInput = document.getElementById('end_date');
    const checkButton = document.getElementById('check-availability');
    const submitButton = document.getElementById('submit-booking');
    const message = document.getElementById('availability-message');
    const daysDisplay = document.getElementById('rental-days');
    const totalDisplay = document.getElementById('rental-total');

    const pricePerDay = {{ (float) $bike->price_per_day }};
    const availabilityUrl = @json(route('api.bikes.availability', ['bikeId' => $bike->id]));

    let availabilityConfirmed = false;

    function updateEstimate() {
        availabilityConfirmed = false;
        submitButton.disabled = true;
        message.textContent = '';

        const start = new Date(startInput.value + 'T00:00:00');
        const end = new Date(endInput.value + 'T00:00:00');

        if (!startInput.value || !endInput.value || end < start) {
            daysDisplay.textContent = '—';
            totalDisplay.textContent = '—';
            return;
        }

        const days = Math.round((end - start) / 86400000) + 1;
        daysDisplay.textContent = days + (days === 1 ? ' day' : ' days');
        totalDisplay.textContent = '₹' + (days * pricePerDay).toLocaleString('en-IN', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }

    startInput.addEventListener('change', function () {
        endInput.min = startInput.value || startInput.min;
        updateEstimate();
    });

    endInput.addEventListener('change', updateEstimate);

    checkButton.addEventListener('click', async function () {
        if (!startInput.value || !endInput.value || endInput.value < startInput.value) {
            message.textContent = 'Please select valid pickup and return dates.';
            availabilityConfirmed = false;
            submitButton.disabled = true;
            return;
        }

        checkButton.disabled = true;
        checkButton.textContent = 'Checking...';
        message.textContent = '';

        try {
            const url = new URL(availabilityUrl, window.location.origin);
            url.searchParams.set('start_date', startInput.value);
            url.searchParams.set('end_date', endInput.value);

            const response = await fetch(url);
            const result = await response.json();

            if (!response.ok) {
                throw new Error(result.message || 'Unable to check availability.');
            }

            message.textContent = result.message;
            availabilityConfirmed = result.available === true;
            submitButton.disabled = !availabilityConfirmed;

        } catch (error) {
            message.textContent = error.message || 'Something went wrong. Please try again.';
            availabilityConfirmed = false;
            submitButton.disabled = true;
        } finally {
            checkButton.disabled = false;
            checkButton.textContent = 'Check availability';
        }
    });

    document.getElementById('booking-form').addEventListener('submit', function (event) {
        if (!availabilityConfirmed) {
            event.preventDefault();
            message.textContent = 'Please check bike availability before submitting your booking.';
        }
    });
});
</script>
@endsection
