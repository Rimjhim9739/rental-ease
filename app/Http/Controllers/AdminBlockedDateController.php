<?php

namespace App\Http\Controllers;

use App\Models\Bike;
use App\Models\BlockedDate;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Validation\Rule;

class AdminBlockedDateController extends Controller
{
    public function index(): View
    {
        $bikes = Bike::orderBy('name')->get();

        $blockedDates = BlockedDate::with('bike')
            ->orderBy('blocked_date')
            ->paginate(15);

        return view('admin.blocked-dates.index', compact(
            'bikes',
            'blockedDates'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'bike_id' => ['required', 'exists:bikes,id'],
            'blocked_date' => [
                'required',
                'date',
                'after_or_equal:today',
                Rule::unique('blocked_dates', 'blocked_date')
                    ->where('bike_id', $request->input('bike_id')),
            ],
            'reason' => ['nullable', 'string', 'max:255'],
        ]);

        BlockedDate::create($validated);

        return redirect()->route('admin.blocked-dates.index')
            ->with('success', 'Bike date blocked successfully.');
    }

    public function destroy(BlockedDate $blockedDate): RedirectResponse
    {
        $blockedDate->delete();

        return redirect()->route('admin.blocked-dates.index')
            ->with('success', 'Blocked date removed successfully.');
    }
}
