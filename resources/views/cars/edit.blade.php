<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Mobil - TeluCar System</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f6f9; color: #333; padding: 20px; }
        .container { max-width: 600px; margin: 20px auto; background-color: #fff; padding: 28px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.06); }
        h2 { margin-bottom: 20px; color: #0f172a; }
        .form-group { margin-bottom: 16px; }
        label { display: block; margin-bottom: 6px; font-weight: 600; font-size: 14px; color: #334155; }
        input, select { width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 14px; }
        .btn-group { display: flex; gap: 10px; margin-top: 20px; }
        .btn { padding: 10px 16px; border-radius: 6px; text-decoration: none; font-size: 14px; font-weight: 600; border: none; cursor: pointer; }
        .btn-primary { background-color: #2563eb; color: #fff; }
        .btn-secondary { background-color: #64748b; color: #fff; }
        .error-box { background-color: #fee2e2; color: #b91c1c; padding: 12px; border-radius: 6px; margin-bottom: 16px; font-size: 13px; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Edit Data Mobil</h2>

        @if ($errors->any())
            <div class="error-box">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('cars.update', $car->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label>Brand (Merk)</label>
                <input type="text" name="brand" value="{{ old('brand', $car->brand) }}" required>
            </div>
            <div class="form-group">
                <label>Model</label>
                <input type="text" name="model" value="{{ old('model', $car->model) }}" required>
            </div>
            <div class="form-group">
                <label>Plate Number (Nomor Plat)</label>
                <input type="text" name="plate_number" value="{{ old('plate_number', $car->plate_number) }}" required>
            </div>
            <div class="form-group">
                <label>Price per Day (Harga Sewa / Hari)</label>
                <input type="number" name="price_per_day" value="{{ old('price_per_day', $car->price_per_day) }}" required>
            </div>
            <div class="form-group">
                <label>Status</label>
                <select name="status" required>
                    <option value="available" {{ $car->status === 'available' ? 'selected' : '' }}>Available</option>
                    <option value="rented" {{ $car->status === 'rented' ? 'selected' : '' }}>Rented</option>
                    <option value="maintenance" {{ $car->status === 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                </select>
            </div>
            <div class="btn-group">
                <button type="submit" class="btn btn-primary">Update Mobil</button>
                <a href="{{ route('cars.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</body>
</html>