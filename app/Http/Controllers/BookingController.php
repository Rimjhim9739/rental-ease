<?php

namespace App\Http\Controllers;

use App\Models\Bike;
use App\Models\Booking;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Carbon\Carbon;

class BookingController extends Controller
{
    // Check bike availability for selected dates
    public function checkAvailability(Request $request, int $bikeId): JsonResponse
    {
        $validated = $request->validate([
            'start_date' => ['required', 'date', 'after_or_equal:today'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
        ]);

        $bike = Bike::findOrFail($bikeId);

        if (! $bike->is_available) {
            return response()->json([
                'available' => false,
                'message' => 'This bike is currently unavailable.',
            ]);
        }

        $hasConflict = $bike->bookings()
            ->whereIn('status', ['pending', 'confirmed'])
            ->whereDate('start_date', '<=', $validated['end_date'])
            ->whereDate('end_date', '>=', $validated['start_date'])
            ->exists();

        if ($hasConflict) {
            return response()->json([
                'available' => false,
                'message' => 'This bike is already booked for the selected dates.',
            ]);
        }

        return response()->json([
            'available' => true,
            'message' => 'Great! This bike is available for your selected dates.',
            'bike' => [
                'id' => $bike->id,
                'name' => $bike->name,
                'price_per_day' => $bike->price_per_day,
            ],
        ]);
    }

    // Display booking form for a selected bike
    public function create(int $bikeId): View
    {
        $bike = Bike::findOrFail($bikeId);

        if (! $bike->is_available) {
            abort(404, 'This bike is currently unavailable.');
        }

        return view('bookings.create', compact('bike'));
    }

    // Save a new booking
    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'bike_id' => ['required', 'integer', 'exists:bikes,id'],
            'start_date' => ['required', 'date', 'after_or_equal:today'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $booking = DB::transaction(function () use ($request, $validated) {
            $bike = Bike::whereKey($validated['bike_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if (! $bike->is_available) {
                throw ValidationException::withMessages([
                    'bike_id' => 'This bike is currently unavailable.',
                ]);
            }

            $hasConflict = $bike->bookings()
                ->whereIn('status', ['pending', 'confirmed'])
                ->whereDate('start_date', '<=', $validated['end_date'])
                ->whereDate('end_date', '>=', $validated['start_date'])
                ->exists();

            if ($hasConflict) {
                throw ValidationException::withMessages([
                    'start_date' => 'This bike is already booked for those dates. Please choose different dates.',
                ]);
            }

            $startDate = Carbon::parse($validated['start_date']);
            $endDate = Carbon::parse($validated['end_date']);

            // Both start and end dates are included in rental days
            $rentalDays = $startDate->diffInDays($endDate) + 1;

            $totalAmount = $rentalDays * (float) $bike->price_per_day;

            return Booking::create([
                'user_id' => $request->user()->id,
                'bike_id' => $bike->id,
                'start_date' => $validated['start_date'],
                'end_date' => $validated['end_date'],
                'total_amount' => $totalAmount,
                'status' => 'pending',
                'payment_status' => 'unpaid',
                'notes' => $validated['notes'] ?? null,
            ]);
        });

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Your booking has been created successfully.',
                'booking' => $booking,
            ], 201);
        }

        return redirect()->route('bookings.index')
            ->with('success', 'Your booking request has been submitted!');
    }

    // Display logged-in customer's bookings
    public function index(): View
    {
        $bookings = auth()->user()
            ->bookings()
            ->with('bike')
            ->latest()
            ->get();

        return view('bookings.index', compact('bookings'));
    }
}
