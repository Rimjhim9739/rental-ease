<article class="bike-card" data-bike-name="{{ strtolower($bike['name']) }}" data-bike-category="{{ strtolower($bike['category']) }}" data-bike-location="{{ strtolower($bike['location']) }}">
    <a class="bike-image-wrap"
       href="{{ auth()->check() ? route('bookings.create', $bike['id']) : route('account') }}"
       aria-label="View {{ $bike['name'] }}">

        <img class="bike-image"
             src="{{ $bike['image'] }}"
             alt="{{ $bike['alt'] }}"
             loading="lazy">

        <span class="bike-badge">{{ $bike['badge'] }}</span>
        <span class="bike-image-arrow" aria-hidden="true">↗</span>
    </a>

    <div class="bike-card-body">
        <div class="bike-card-topline">
            <span class="bike-category">{{ $bike['category'] }}</span>
            <span class="availability"><i></i> Available</span>
        </div>

        <h3>{{ $bike['name'] }}</h3>

        <p class="bike-location">
            <span aria-hidden="true">⌖</span>
            {{ $bike['location'] }}
        </p>

        <div class="bike-card-footer">
            <p class="bike-price">
                <strong>₹{{ number_format($bike['price']) }}</strong>
                <span> / day</span>
            </p>

            <a class="button button-outline button-small"
               href="{{ auth()->check() ? route('bookings.create', $bike['id']) : route('account') }}">
                Book now <span aria-hidden="true">↗</span>
            </a>
        </div>
    </div>
</article>
