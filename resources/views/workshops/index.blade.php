<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maintenance Workshops - TeluCar System</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f6f9; color: #333; padding: 20px; }
        .navbar { background-color: #1e293b; padding: 14px 24px; border-radius: 8px; margin-bottom: 24px; display: flex; justify-content: space-between; align-items: center; }
        .navbar-links a { color: #cbd5e1; text-decoration: none; margin-right: 18px; font-weight: 500; font-size: 14px; }
        .navbar-links a:hover, .navbar-links a.active { color: #ffffff; font-weight: 600; }
        .logout-btn { background-color: #ef4444; color: white; border: none; padding: 7px 14px; border-radius: 5px; cursor: pointer; font-size: 13px; }
        .container { max-width: 1100px; margin: 0 auto; background-color: #ffffff; padding: 24px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.06); }
        .header-row { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .btn { display: inline-block; padding: 8px 14px; border-radius: 6px; text-decoration: none; font-size: 13px; font-weight: 600; cursor: pointer; border: none; }
        .btn-primary { background-color: #2563eb; color: #fff; }
        .btn-warning { background-color: #f59e0b; color: #fff; }
        .btn-danger { background-color: #ef4444; color: #fff; }
        .alert-success { background-color: #dcfce7; color: #166534; padding: 12px 16px; border-radius: 6px; margin-bottom: 18px; border-left: 4px solid #22c55e; font-size: 14px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { padding: 12px 14px; text-align: left; border-bottom: 1px solid #e2e8f0; font-size: 14px; }
        th { background-color: #f8fafc; color: #475569; font-weight: 600; text-transform: uppercase; font-size: 12px; }
        .badge { padding: 4px 10px; border-radius: 999px; font-size: 12px; font-weight: 600; text-transform: capitalize; }
        .badge-aktif { background-color: #dcfce7; color: #15803d; }
        .badge-nonaktif { background-color: #fee2e2; color: #b91c1c; }
        .actions { display: flex; gap: 6px; }
    </style>
</head>
<body>
    <div class="navbar">
        <div class="navbar-links">
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <a href="{{ route('cars.index') }}">Cars</a>
            <a href="{{ route('drivers.index') }}">Drivers</a>
            <a href="{{ route('workshops.index') }}" class="active">Workshops</a>
            <a href="{{ route('bookings.index') }}">Bookings</a>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout-btn">Logout</button>
        </form>
    </div>

    <div class="container">
        <div class="header-row">
            <h2>Admin Panel - Maintenance Workshops</h2>
            <a href="{{ route('workshops.create') }}" class="btn btn-primary">+ Tambah Bengkel Mitra</a>
        </div>

        @if (session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Bengkel</th>
                    <th>Lokasi</th>
                    <th>Kontak</th>
                    <th>Jenis Layanan</th>
                    <th>Status Langganan</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($workshops as $index => $workshop)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td><strong>{{ $workshop->nama_bengkel }}</strong></td>
                        <td>{{ $workshop->lokasi }}</td>
                        <td>{{ $workshop->kontak }}</td>
                        <td>{{ $workshop->jenis_layanan }}</td>
                        <td>
                            <span class="badge {{ $workshop->status_langganan === 'aktif' ? 'badge-aktif' : 'badge-nonaktif' }}">
                                {{ $workshop->status_langganan }}
                            </span>
                        </td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('workshops.edit', $workshop->id) }}" class="btn btn-warning">Edit</a>
                                <form action="{{ route('workshops.destroy', $workshop->id) }}" method="POST" onsubmit="return confirm('Hapus bengkel mitra ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 24px; color: #64748b;">Belum ada data bengkel mitra.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>