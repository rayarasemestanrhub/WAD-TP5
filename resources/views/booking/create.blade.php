<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Booking - TeluCar System</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; padding: 30px; }
        form { max-width: 550px; background: white; padding: 25px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.06); }
        label { display: block; margin-top: 15px; font-weight: bold; font-size: 14px; }
        input, select { width: 100%; padding: 10px; margin-top: 5px; box-sizing: border-box; border: 1px solid #cbd5e1; border-radius: 5px; }
        button { background: #2563eb; color: white; padding: 12px 20px; border: none; margin-top: 20px; cursor: pointer; border-radius: 5px; font-weight: bold; }
        .btn-back { display: inline-block; background: #64748b; color: white; padding: 12px 20px; text-decoration: none; border-radius: 5px; margin-left: 8px; font-size: 14px; }
    </style>
</head>
<body>
    <h1>Create New Booking</h1>

    @if ($errors->any())
        <ul style="color: #dc2626; margin-bottom: 16px;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('bookings.store') }}" method="POST">
        @csrf

        <label>Pilih Mobil</label>
        <select name="car_id" required>
            <option value="">-- Pilih Mobil Tersedia --</option>
            @foreach ($cars ?? [] as $car)
                <option value="{{ $car->id }}" @selected(old('car_id') == $car->id)>
                    {{ $car->nama_mobil }} ({{ $car->plat_nomor }}) - Rp {{ number_format($car->harga_per_hari, 0, ',', '.') }}/hari
                </option>
            @endforeach
        </select>

        <label>Pilih DRIVER</label>
        <select name="driver_id">
            <option value=""> Lepas Kunci (SELF DRIVE) </option>
            @foreach ($drivers ?? [] as $driver)
                <option value="{{ $driver->id }}" @selected(old('driver_id') == $driver->id)>
                    {{ $driver->nama_driver ?? $driver->name ?? 'Driver #' . $driver->id }}
                </option>
            @endforeach
        </select>

        <label>Tanggal Mulai Sewa (Start Date)</label>
        <input type="date" name="start_date" value="{{ old('start_date') }}" required>

        <label>Tanggal Selesai Sewa (End Date)</label>
        <input type="date" name="end_date" value="{{ old('end_date') }}" required>

        <button type="submit">Simpan Booking</button>
        <a href="{{ route('bookings.index') }}" class="btn-back">Batal</a>
    </form>
</body>
</html>