<?php

namespace App\Http\Controllers;

use App\Models\Bike;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Validation\Rule;

class AdminBikeController extends Controller
{
    public function index(): View
    {
        $bikes = Bike::withCount('bookings')
            ->latest()
            ->paginate(10);

        return view('admin.bikes.index', compact('bikes'));
    }

    public function create(): View
    {
        return view('admin.bikes.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'brand' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:255'],
            'registration_number' => ['required', 'string', 'max:255', 'unique:bikes,registration_number'],
            'description' => ['nullable', 'string'],
            'price_per_day' => ['required', 'numeric', 'min:1'],
            'location' => ['required', 'string', 'max:255'],
            'image_url' => ['nullable', 'url', 'max:2048'],
            'is_available' => ['required', 'boolean'],
        ]);

        Bike::create($validated);

        return redirect()->route('admin.bikes.index')
            ->with('success', 'Bike added successfully.');
    }

    public function edit(Bike $bike): View
    {
        return view('admin.bikes.edit', compact('bike'));
    }

    public function update(Request $request, Bike $bike): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'brand' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:255'],
            'registration_number' => [
                'required',
                'string',
                'max:255',
                Rule::unique('bikes', 'registration_number')->ignore($bike->id),
            ],
            'description' => ['nullable', 'string'],
            'price_per_day' => ['required', 'numeric', 'min:1'],
            'location' => ['required', 'string', 'max:255'],
            'image_url' => ['nullable', 'url', 'max:2048'],
            'is_available' => ['required', 'boolean'],
        ]);

        $bike->update($validated);

        return redirect()->route('admin.bikes.index')
            ->with('success', 'Bike updated successfully.');
    }

    public function destroy(Bike $bike): RedirectResponse
    {
        if ($bike->bookings()->exists()) {
            return back()->with(
                'error',
                'This bike cannot be deleted because it has booking records.'
            );
        }

        $bike->delete();

        return redirect()->route('admin.bikes.index')
            ->with('success', 'Bike deleted successfully.');
    }
}
