
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Bikes | RentalEase Admin</title>
    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            padding: 30px;
            font-family: Arial, sans-serif;
            background: #f4f6fb;
            color: #202938;
        }

        .container { max-width: 1200px; margin: auto; }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 25px;
        }

        h1 { margin: 0 0 8px; }
        .subtitle { color: #687386; margin: 0; }

        .btn {
            display: inline-block;
            padding: 11px 16px;
            border-radius: 7px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
        }

        .btn-primary { background: #2563eb; color: white; }
        .btn-edit { background: #e8efff; color: #2455b5; }
        .btn-delete { background: #fee2e2; color: #b91c1c; }

        .alert {
            padding: 13px 16px;
            border-radius: 7px;
            margin-bottom: 15px;
        }

        .success { background: #dcfce7; color: #166534; }
        .error { background: #fee2e2; color: #991b1b; }

        .table-wrapper {
            background: white;
            border-radius: 12px;
            overflow-x: auto;
            box-shadow: 0 3px 15px rgba(0,0,0,.05);
        }

        table { width: 100%; border-collapse: collapse; min-width: 850px; }

        th, td {
            padding: 16px;
            text-align: left;
            border-bottom: 1px solid #edf0f5;
        }

        th {
            background: #f8fafc;
            color: #526075;
            font-size: 13px;
        }

        td { font-size: 14px; }

        .status {
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .available { background: #dcfce7; color: #166534; }
        .unavailable { background: #fee2e2; color: #991b1b; }

        .actions { display: flex; gap: 8px; align-items: center; }
        .actions form { margin: 0; }

        .empty {
            padding: 35px;
            text-align: center;
            color: #687386;
        }

        .pagination { padding: 18px; }

        @media (max-width: 600px) {
            body { padding: 16px; }
            .header { align-items: flex-start; }
        }
    </style>
</head>
<body>
<div class="container">

    <div class="header">
        <div>
            <h1>Manage Bikes</h1>
            <p class="subtitle">Manage your RentalEase fleet and availability.</p>
        </div>

        <a href="{{ route('admin.bikes.create') }}" class="btn btn-primary">
            + Add New Bike
        </a>
    </div>

    @if(session('success'))
        <div class="alert success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert error">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="alert error">
            Please correct the errors in the form.
        </div>
    @endif

    <div class="table-wrapper">
        @if($bikes->count())
            <table>
                <thead>
                    <tr>
                        <th>Bike</th>
                        <th>Category</th>
                        <th>Registration</th>
                        <th>Price / Day</th>
                        <th>Bookings</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($bikes as $bike)
                        <tr>
                            <td>
                                <strong>{{ $bike->brand }} {{ $bike->name }}</strong>
                                <br>
                                <small>{{ $bike->location }}</small>
                            </td>

                            <td>{{ $bike->category }}</td>
                            <td>{{ $bike->registration_number }}</td>
                            <td>₹{{ number_format((float) $bike->price_per_day, 2) }}</td>
                            <td>{{ $bike->bookings_count }}</td>

                            <td>
                                @if($bike->is_available)
                                    <span class="status available">Available</span>
                                @else
                                    <span class="status unavailable">Unavailable</span>
                                @endif
                            </td>

                            <td>
                                <div class="actions">
                                    <a href="{{ route('admin.bikes.edit', $bike) }}"
                                       class="btn btn-edit">Edit</a>

                                    <form action="{{ route('admin.bikes.destroy', $bike) }}"
                                          method="POST"
                                          onsubmit="return confirm('Are you sure you want to delete this bike?');">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-delete">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="pagination">
                {{ $bikes->links() }}
            </div>
        @else
            <div class="empty">
                <h3>No bikes found</h3>
                <p>Add your first bike to start managing your fleet.</p>
            </div>
        @endif
    </div>

</div>
</body>
</html>
