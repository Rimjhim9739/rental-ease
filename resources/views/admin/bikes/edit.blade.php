
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Bike | RentalEase Admin</title>
    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            padding: 30px;
            font-family: Arial, sans-serif;
            background: #f4f6fb;
            color: #202938;
        }

        .container { max-width: 850px; margin: auto; }

        .card {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 3px 15px rgba(0,0,0,.05);
        }

        h1 { margin-top: 0; }
        .subtitle { color: #687386; margin-bottom: 25px; }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 18px;
        }

        .field { margin-bottom: 18px; }

        label {
            display: block;
            margin-bottom: 7px;
            font-weight: 600;
            font-size: 14px;
        }

        input, select, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #d5dbe5;
            border-radius: 7px;
            font-size: 14px;
        }

        textarea { resize: vertical; min-height: 100px; }
        .full { grid-column: 1 / -1; }

        .checkbox {
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .checkbox input { width: auto; }

        .error-text {
            color: #dc2626;
            font-size: 13px;
            margin-top: 5px;
        }

        .actions {
            display: flex;
            gap: 12px;
            margin-top: 15px;
        }

        .btn {
            display: inline-block;
            padding: 12px 18px;
            border: none;
            border-radius: 7px;
            cursor: pointer;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
        }

        .btn-primary { background: #2563eb; color: white; }
        .btn-secondary { background: #e8edf5; color: #374151; }

        @media(max-width: 600px) {
            body { padding: 15px; }
            .card { padding: 20px; }
            .form-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
<div class="container">
    <div class="card">
        <h1>Edit Bike</h1>
        <p class="subtitle">Update the bike details and availability.</p>

        <form action="{{ route('admin.bikes.update', $bike) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-grid">
                <div class="field">
                    <label for="name">Bike Name *</label>
                    <input type="text" id="name" name="name"
                           value="{{ old('name', $bike->name) }}" required>
                    @error('name') <div class="error-text">{{ $message }}</div> @enderror
                </div>

                <div class="field">
                    <label for="brand">Brand *</label>
                    <input type="text" id="brand" name="brand"
                           value="{{ old('brand', $bike->brand) }}" required>
                    @error('brand') <div class="error-text">{{ $message }}</div> @enderror
                </div>

                <div class="field">
                    <label for="category">Category *</label>
                    <input type="text" id="category" name="category"
                           value="{{ old('category', $bike->category) }}" required>
                    @error('category') <div class="error-text">{{ $message }}</div> @enderror
                </div>

                <div class="field">
                    <label for="registration_number">Registration Number *</label>
                    <input type="text" id="registration_number" name="registration_number"
                           value="{{ old('registration_number', $bike->registration_number) }}" required>
                    @error('registration_number') <div class="error-text">{{ $message }}</div> @enderror
                </div>

                <div class="field">
                    <label for="price_per_day">Price Per Day (₹) *</label>
                    <input type="number" id="price_per_day" name="price_per_day"
                           min="1" step="0.01"
                           value="{{ old('price_per_day', $bike->price_per_day) }}" required>
                    @error('price_per_day') <div class="error-text">{{ $message }}</div> @enderror
                </div>

                <div class="field">
                    <label for="location">Location *</label>
                    <input type="text" id="location" name="location"
                           value="{{ old('location', $bike->location) }}" required>
                    @error('location') <div class="error-text">{{ $message }}</div> @enderror
                </div>

                <div class="field full">
                    <label for="image_url">Bike Image URL</label>
                    <input type="url" id="image_url" name="image_url"
                           value="{{ old('image_url', $bike->image_url) }}">
                    @error('image_url') <div class="error-text">{{ $message }}</div> @enderror
                </div>

                <div class="field full">
                    <label for="description">Description</label>
                    <textarea id="description" name="description">{{ old('description', $bike->description) }}</textarea>
                    @error('description') <div class="error-text">{{ $message }}</div> @enderror
                </div>

                <div class="field full">
                    <label class="checkbox">
                        <input type="hidden" name="is_available" value="0">
                        <input type="checkbox" name="is_available" value="1"
                            {{ old('is_available', (string) (int) $bike->is_available) == '1' ? 'checked' : '' }}>
                        Bike is available for booking
                    </label>
                    @error('is_available') <div class="error-text">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="actions">
                <button type="submit" class="btn btn-primary">Update Bike</button>
                <a href="{{ route('admin.bikes.index') }}" class="btn btn-secondary">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
</body>
</html>
