<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rental Bookings - TeluCar System</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; padding: 30px; }
        h1 { color: #222; }
        .top-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; background: #1e293b; padding: 12px 20px; border-radius: 6px; }
        .top-bar a { color: #cbd5e1; text-decoration: none; margin-right: 16px; font-size: 14px; }
        .top-bar a:hover, .top-bar a.active { color: #ffffff; font-weight: bold; }
        .alert-success { background: #dcfce7; color: #166534; padding: 12px 16px; border-left: 4px solid #22c55e; margin-bottom: 16px; }
        table { width: 100%; border-collapse: collapse; background: white; }
        th, td { padding: 12px; border: 1px solid #ddd; text-align: left; font-size: 14px; }
        th { background: #2563eb; color: white; }
        .badge { padding: 4px 10px; border-radius: 999px; font-size: 12px; font-weight: bold; text-transform: capitalize; background: #e0f2fe; color: #0369a1; }
    </style>
</head>
<body>
    @auth
        <div class="top-bar">
            <div>
                <a href="{{ route('dashboard') }}">Dashboard</a>
                @if(strtolower(trim(Auth::user()->role)) === 'admin')
                    <a href="{{ route('cars.index') }}">Cars</a>
                    <a href="{{ route('drivers.index') }}">Drivers</a>
                @endif
                <a href="{{ route('bookings.index') }}" class="active">Bookings</a>
            </div>
            <div style="display:flex;align-items:center;gap:12px;">
                <span style="color:white;font-size:14px;">{{ Auth::user()->name }}</span>
                <form action="{{ route('logout') }}" method="POST" style="margin:0;">
                    @csrf
                    <button type="submit" style="background:#dc2626;color:white;border:none;padding:8px 14px;border-radius:4px;cursor:pointer;">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    @endauth

    <h1>Rental Bookings</h1>

    @if (session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    <p>
        <a href="{{ route('bookings.create') }}"
           style="display:inline-block;background:#2563eb;color:white;padding:12px 20px;text-decoration:none;border-radius:4px;margin-bottom:15px;font-weight:bold;">
            + Create New Booking
        </a>
    </p>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Customer</th>
                <th>Mobil</th>
                <th>Supir</th>
                <th>Start Date</th>
                <th>End Date</th>
                <th>Total Harga</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($bookings as $booking)
                <tr>
                    <td>{{ $booking->id }}</td>
                    <td>{{ $booking->user->name ?? '-' }}</td>
                    <td>{{ $booking->car ? $booking->car->nama_mobil . ' (' . $booking->car->plat_nomor . ')' : '-' }}</td>
                    <td>{{ $booking->driver ? ($booking->driver->nama_driver ?? $booking->driver->name) : 'Lepas Kunci' }}</td>
                    <td>{{ $booking->start_date }}</td>
                    <td>{{ $booking->end_date }}</td>
                    <td>Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                    <td><span class="badge">{{ $booking->status }}</span></td>
                    <td>
                        @if(strtolower(trim(Auth::user()->role)) === 'admin' || Auth::id() === $booking->user_id)
                            <a href="{{ route('bookings.edit', $booking->id) }}"
                               style="background:#f59e0b;color:white;padding:7px 12px;text-decoration:none;border-radius:4px;font-size:13px;">
                                Edit
                            </a>
                            <form action="{{ route('bookings.destroy', $booking->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Hapus booking ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="background:#dc2626;color:white;border:none;padding:7px 12px;border-radius:4px;cursor:pointer;margin-left:6px;font-size:13px;">
                                    Delete
                                </button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" style="text-align:center;color:#64748b;">Belum ada data booking.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>