
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | RentalEase</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: Arial, sans-serif;
            background: #f4f6fa;
            color: #172033;
        }

        header {
            background: #172033;
            color: white;
            padding: 22px 6%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        header h1 { font-size: 24px; }

        header a {
            color: white;
            text-decoration: none;
            border: 1px solid #64748b;
            padding: 9px 16px;
            border-radius: 7px;
        }

        main {
            max-width: 1200px;
            margin: 35px auto;
            padding: 0 20px;
        }

        .welcome { margin-bottom: 25px; }
        .welcome h2 { margin-bottom: 8px; }
        .welcome p { color: #64748b; }

        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
            gap: 20px;
            margin-bottom: 35px;
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,.05);
        }

        .stat-card p { color: #64748b; margin-bottom: 12px; }
        .stat-card h3 { font-size: 30px; }

        .section {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,.05);
            overflow-x: auto;
            margin-bottom: 25px;
        }

        .section h2 { margin-bottom: 15px; }

        .section-description {
            color: #64748b;
            margin-bottom: 18px;
        }

        .action-link {
            display: inline-block;
            background: #2563eb;
            color: white;
            text-decoration: none;
            padding: 11px 18px;
            border-radius: 7px;
            font-weight: 600;
        }

        .action-link:hover { background: #1d4ed8; }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 600px;
        }

        th, td {
            text-align: left;
            padding: 14px;
            border-bottom: 1px solid #e8edf3;
        }

        th { color: #64748b; font-size: 13px; }
        .empty { color: #64748b; padding: 20px 0; }

        @media (max-width: 600px) {
            header { padding: 18px 5%; }
            main { margin: 25px auto; }
            .section { padding: 18px; }
        }
    </style>
</head>
<body>

<header>
    <h1>RentalEase Admin</h1>
    <a href="{{ route('home') }}">Back to Website</a>
</header>

<main>
    <div class="welcome">
        <h2>Admin Dashboard</h2>
        <p>Overview of your rental operations.</p>
    </div>

    <div class="stats">
        <div class="stat-card">
            <p>Total Bikes</p>
            <h3>{{ $totalBikes }}</h3>
        </div>

        <div class="stat-card">
            <p>Available Bikes</p>
            <h3>{{ $availableBikes }}</h3>
        </div>

        <div class="stat-card">
            <p>Total Bookings</p>
            <h3>{{ $totalBookings }}</h3>
        </div>

        <div class="stat-card">
            <p>Pending Bookings</p>
            <h3>{{ $pendingBookings }}</h3>
        </div>
    </div>

    <!-- Fleet Management -->
    <section class="section">
        <h2>Fleet Management</h2>
        <p class="section-description">
            Add new bikes, update bike information, manage availability and maintain your fleet.
        </p>

        <a href="{{ route('admin.bikes.index') }}" class="action-link">
            Manage Bikes
        </a>

        <a href="{{ route('admin.bikes.create') }}"
           class="action-link"
           style="margin-left: 8px;">
            + Add New Bike
        </a>
    </section>

    <!-- Recent Bookings -->
    <section class="section">
        <h2>Recent Bookings</h2>

        @if ($recentBookings->isEmpty())
            <p class="empty">No bookings have been recorded yet.</p>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Customer</th>
                        <th>Bike</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($recentBookings as $booking)
                        <tr>
                            <td>{{ $booking->user->name }}</td>
                            <td>{{ $booking->bike->name }}</td>
                            <td>{{ $booking->start_date->format('d M Y') }}</td>
                            <td>{{ $booking->end_date->format('d M Y') }}</td>
                            <td>{{ ucfirst($booking->status) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </section>
</main>

</body>
</html>
