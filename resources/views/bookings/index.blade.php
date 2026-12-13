
@extends('layouts.app')

@section('content')
<section class="section">
    <div class="container">
        <div class="section-heading">
            <div>
                <p class="eyebrow">YOUR RENTALS</p>
                <h1>My Bookings</h1>
                <p>Track your bike rental requests and booking details.</p>
            </div>
            <a href="{{ route('bikes') }}" class="button button-dark">
                Browse Bikes
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if ($bookings->isEmpty())
            <div class="empty-state">
                <h2>No bookings yet</h2>
                <p>You haven't booked a bike yet. Explore our fleet and find your ride.</p>
                <a href="{{ route('bikes') }}" class="button button-dark">
                    Explore Bikes
                </a>
            </div>
        @else
            <div class="booking-list">
                @foreach ($bookings as $booking)
                    <article class="booking-card">
                        <div class="booking-card-header">
                            <div>
                                <p class="eyebrow">BOOKING #{{ $booking->id }}</p>
                                <h2>{{ $booking->bike->name }}</h2>
                            </div>
                            <span class="booking-status">
                                {{ ucfirst($booking->status) }}
                            </span>
                        </div>

                        <div class="booking-details">
                            <p>
                                <strong>Start date:</strong>
                                {{ $booking->start_date->format('d M Y') }}
                            </p>
                            <p>
                                <strong>End date:</strong>
                                {{ $booking->end_date->format('d M Y') }}
                            </p>
                            <p>
                                <strong>Total amount:</strong>
                                ₹{{ number_format((float) $booking->total_amount, 2) }}
                            </p>
                            <p>
                                <strong>Payment:</strong>
                                {{ ucfirst($booking->payment_status) }}
                            </p>
                        </div>

                        @if ($booking->notes)
                            <p><strong>Notes:</strong> {{ $booking->notes }}</p>
                        @endif
                    </article>
                @endforeach
            </div>
        @endif
    </div>
</section>
@endsection
