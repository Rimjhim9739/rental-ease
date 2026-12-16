<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Blocked Dates | RentalEase</title>
    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            padding: 30px 16px;
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            color: #1f2937;
        }

        .container {
            max-width: 1000px;
            margin: auto;
        }

        .header, .panel {
            background: white;
            padding: 24px;
            border-radius: 12px;
            margin-bottom: 22px;
            box-shadow: 0 2px 10px rgba(0,0,0,.05);
        }

        h1, h2 { margin-top: 0; }

        .links {
            display: flex;
            flex-wrap: wrap;
            gap: 16px;
            margin-top: 15px;
        }

        a { color: #2563eb; text-decoration: none; }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 16px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 7px;
        }

        input, select {
            width: 100%;
            padding: 12px;
            border: 1px solid #d1d5db;
            border-radius: 7px;
        }

        button {
            padding: 11px 17px;
            border: 0;
            border-radius: 7px;
            cursor: pointer;
            font-weight: bold;
        }

        .primary { background: #2563eb; color: white; }
        .danger { background: #fee2e2; color: #b91c1c; }

        .success-message {
            background: #dcfce7;
            color: #166534;
            padding: 13px;
            border-radius: 7px;
            margin-bottom: 15px;
        }

        .error-message {
            color: #b91c1c;
            font-size: 14px;
            margin-top: 5px;
        }

        .table-wrap { overflow-x: auto; }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 600px;
        }

        th, td {
            padding: 13px;
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
        }

        th { background: #f9fafb; }

        @media (max-width: 600px) {
            .form-grid { grid-template-columns: 1fr; }
            .header, .panel { padding: 18px; }
        }
    </style>
</head>
<body>
<div class="container">

    <div class="header">
        <h1>Blocked Dates Management</h1>
        <p>Manage dates when bikes are unavailable for rental.</p>

        <div class="links">
            <a href="{{ route('admin.dashboard') }}">Admin Dashboard</a>
            <a href="{{ route('admin.bikes.index') }}">Manage Bikes</a>
        </div>
    </div>

    @if(session('success'))
        <div class="success-message">{{ session('success') }}</div>
    @endif

    <div class="panel">
        <h2>Block a Bike Date</h2>

        <form method="POST" action="{{ route('admin.blocked-dates.store') }}">
            @csrf

            <div class="form-grid">
                <div>
                    <label for="bike_id">Select Bike</label>
                    <select name="bike_id" id="bike_id" required>
                        <option value="">Choose a bike</option>
                        @foreach($bikes as $bike)
                            <option value="{{ $bike->id }}"
                                {{ old('bike_id') == $bike->id ? 'selected' : '' }}>
                                {{ $bike->name }} - {{ $bike->registration_number }}
                            </option>
                        @endforeach
                    </select>
                    @error('bike_id')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div>
                    <label for="blocked_date">Date to Block</label>
                    <input
                        type="date"
                        name="blocked_date"
                        id="blocked_date"
                        min="{{ now()->toDateString() }}"
                        value="{{ old('blocked_date') }}"
                        required
                    >
                    @error('blocked_date')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div>
                    <label for="reason">Reason (Optional)</label>
                    <input
                        type="text"
                        name="reason"
                        id="reason"
                        value="{{ old('reason') }}"
                        placeholder="Maintenance, repair, etc."
                    >
                    @error('reason')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <br>
            <button type="submit" class="primary">Block Date</button>
        </form>
    </div>

    <div class="panel">
        <h2>Currently Blocked Dates</h2>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Bike</th>
                        <th>Date</th>
                        <th>Reason</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($blockedDates as $blockedDate)
                        <tr>
                            <td>{{ $blockedDate->bike->name }}</td>
                            <td>{{ $blockedDate->blocked_date->format('d M Y') }}</td>
                            <td>{{ $blockedDate->reason ?? 'Not specified' }}</td>
                            <td>
                                <form
                                    method="POST"
                                    action="{{ route('admin.blocked-dates.destroy', $blockedDate) }}"
                                    onsubmit="return confirm('Remove this blocked date?')"
                                >
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="danger">
                                        Unblock
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4">No blocked dates found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $blockedDates->links() }}
    </div>

</div>
</body>
</html>
