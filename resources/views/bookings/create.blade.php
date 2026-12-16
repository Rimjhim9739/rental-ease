@extends('layouts.app')

@section('content')
<section class="section">
    <div class="container">
        <div class="booking-card">
            <div class="booking-header">
                <h1>Book {{ $bike->name }}</h1>
                <p>Choose your dates and check availability before booking.</p>
            </div>

            <div class="booking-details">
                <p><strong>Bike:</strong> {{ $bike->name }}</p>
                <p><strong>Price per day:</strong> ₹{{ number_format($bike->price_per_day, 2) }}</p>
            </div>

            <div class="booking-form-wrapper">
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
    const bookingForm = document.getElementById('booking-form');

    const pricePerDay = {{ (float) $bike->price_per_day }};
    const availabilityUrl = @json(route('api.bikes.availability', ['bikeId' => $bike->id]));

    let availabilityConfirmed = false;
    let checkedDates = '';
    let requestNumber = 0;

    function resetAvailability() {
        availabilityConfirmed = false;
        checkedDates = '';
        requestNumber++;
        submitButton.disabled = true;
        message.textContent = '';
    }

    function updateEstimate() {
        resetAvailability();

        const startValue = startInput.value;
        const endValue = endInput.value;

        endInput.min = startValue || "{{ now()->toDateString() }}";

        if (!startValue || !endValue || endValue < startValue) {
            daysDisplay.textContent = '—';
            totalDisplay.textContent = '—';
            return;
        }

        const start = new Date(startValue + 'T00:00:00');
        const end = new Date(endValue + 'T00:00:00');

        const days = Math.round((end - start) / 86400000) + 1;

        daysDisplay.textContent = days + (days === 1 ? ' day' : ' days');

        totalDisplay.textContent = '₹' + (days * pricePerDay).toLocaleString('en-IN', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }

    startInput.addEventListener('change', updateEstimate);
    endInput.addEventListener('change', updateEstimate);

    checkButton.addEventListener('click', async function () {
        const startValue = startInput.value;
        const endValue = endInput.value;

        if (!startValue || !endValue || endValue < startValue) {
            resetAvailability();
            message.textContent = 'Please select valid pickup and return dates.';
            return;
        }

        resetAvailability();

        const currentRequest = requestNumber;
        const requestedDates = startValue + '|' + endValue;

        checkButton.disabled = true;
        checkButton.textContent = 'Checking...';
        message.textContent = '';

        try {
            const url = new URL(availabilityUrl, window.location.origin);
            url.searchParams.set('start_date', startValue);
            url.searchParams.set('end_date', endValue);

            const response = await fetch(url);
            const result = await response.json();

            if (
                currentRequest !== requestNumber ||
                requestedDates !== startInput.value + '|' + endInput.value
            ) {
                return;
            }

            if (!response.ok) {
                throw new Error(result.message || 'Unable to check availability.');
            }

            message.textContent = result.message;

            availabilityConfirmed = result.available === true;
            checkedDates = availabilityConfirmed ? requestedDates : '';

            submitButton.disabled = !availabilityConfirmed;

        } catch (error) {
            if (currentRequest === requestNumber) {
                message.textContent = error.message || 'Something went wrong. Please try again.';
                resetAvailability();
            }
        } finally {
            checkButton.disabled = false;
            checkButton.textContent = 'Check availability';
        }
    });

    bookingForm.addEventListener('submit', function (event) {
        const currentDates = startInput.value + '|' + endInput.value;

        if (!availabilityConfirmed || checkedDates !== currentDates) {
            event.preventDefault();
            resetAvailability();
            message.textContent = 'Please check bike availability before submitting your booking.';
        }
    });

    if (startInput.value || endInput.value) {
        updateEstimate();
    }
});
</script>
@endsection
