<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - TeluCar System</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f6f9;
            color: #333;
            padding: 20px;
        }
        .navbar {
            background-color: #1e293b;
            padding: 14px 24px;
            border-radius: 8px;
            margin-bottom: 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .navbar-left {
            display: flex;
            align-items: center;
            gap: 18px;
        }
        .brand-logo {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: #ffffff;
            font-weight: 700;
            font-size: 16px;
            padding-right: 16px;
            border-right: 1px solid #334155;
        }
        .brand-logo img {
            height: 34px;
            width: auto;
            object-fit: contain;
        }
        .navbar-links a {
            color: #cbd5e1;
            text-decoration: none;
            margin-right: 18px;
            font-weight: 500;
            font-size: 14px;
            transition: color 0.2s;
        }
        .navbar-links a:hover, .navbar-links a.active {
            color: #ffffff;
            font-weight: 600;
        }
        .user-info {
            display: flex;
            align-items: center;
            gap: 14px;
            color: #f8fafc;
            font-size: 14px;
        }
        .logout-btn {
            background-color: #ef4444;
            color: white;
            border: none;
            padding: 7px 14px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 13px;
        }
        .logout-btn:hover {
            background-color: #dc2626;
        }
        .container {
            max-width: 1100px;
            margin: 0 auto;
        }
        .welcome-card {
            background-color: #ffffff;
            padding: 24px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.06);
            margin-bottom: 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
        }
        .profile-wrapper {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
            flex-shrink: 0;
        }
        .profile-box {
            width: 72px;
            height: 72px;
            border-radius: 50%;
            background-color: #f1f5f9;
            border: 2px solid #cbd5e1;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .profile-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .profile-role-badge {
            background-color: #1e293b;
            color: #38bdf8;
            padding: 3px 12px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .welcome-card h2 {
            color: #0f172a;
            margin-bottom: 6px;
        }
        .welcome-card p {
            color: #64748b;
            font-size: 14px;
        }
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 18px;
            margin-bottom: 24px;
        }
        .menu-card {
            background-color: #ffffff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.06);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .menu-card h3 {
            color: #0f172a;
            margin-bottom: 8px;
            font-size: 18px;
        }
        .menu-card p {
            color: #64748b;
            font-size: 13px;
            margin-bottom: 16px;
            line-height: 1.5;
        }
        .btn {
            display: inline-block;
            text-align: center;
            padding: 9px 14px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            background-color: #eefb00;
            color: #000000;
            transition: background-color 0.2s;
        }
        .btn:hover {
            background-color: #d9e600;
        }
        .table-card {
            background-color: #ffffff;
            padding: 24px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.06);
        }
        .table-card h3 {
            margin-bottom: 14px;
            color: #0f172a;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 12px 14px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
            font-size: 14px;
        }
        th {
            background-color: #f8fafc;
            color: #475569;
            font-size: 12px;
            text-transform: uppercase;
        }
        .badge-status {
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
            text-transform: capitalize;
        }
        .badge-available {
            background-color: #dcfce7;
            color: #15803d;
        }
        .badge-rented {
            background-color: #fef3c7;
            color: #b45309;
        }
    </style>
</head>
<body>

    <div class="navbar">
        <div class="navbar-left">
            <a href="{{ route('dashboard') }}" class="brand-logo">
                <img src="{{ asset('images/TELU_CAR_LOGO.png') }}" alt="TeluCar Logo">
                <span>TeluCar Rent</span>
            </a>

            <div class="navbar-links">
                <a href="{{ route('dashboard') }}" class="active">Dashboard</a>
                @if(strtolower(trim(Auth::user()->role)) === 'admin')
                    <a href="{{ route('cars.index') }}">Cars</a>
                    <a href="{{ route('drivers.index') }}">Drivers</a>
                    <a href="{{ route('workshops.index') }}">Workshops</a>
                @endif
                <a href="{{ strtolower(trim(Auth::user()->role)) === 'admin' ? route('bookings.index') : route('bookings.create') }}">Bookings</a>
            </div>
        </div>

        <div class="user-info">
           
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="logout-btn">Logout</button>
            </form>
        </div>
    </div>

    <div class="container">
        <div class="welcome-card">
            <div>
                <h2>WELCOME : {{ Auth::user()->name }}!</h2>
                <p>TeluCar Integrated Rental Management System</p>
                <p><span id="realtime-clock">Memuat waktu...</span></p>
            </div>

            <div class="profile-wrapper">
                <div class="profile-box">
                    <img src="{{ asset('images/profile-dummy.png') }}"
                         alt="Foto Profil"
                         onerror="this.style.display='none'; this.parentElement.innerHTML='<span style=\'font-size:11px;color:#64748b;text-align:center;\'>Foto<br>Profil</span>';">
                </div>
                <span class="profile-role-badge">{{ Auth::user()->role ?? 'user' }}</span>
            </div>
        </div>

        @if (session('success'))
            <div style="background-color: #dcfce7; color: #166534; padding: 12px 16px; border-radius: 6px; margin-bottom: 18px; border-left: 4px solid #22c55e; font-size: 14px;">
                {{ session('success') }}
            </div>
        @endif

        <div class="menu-grid">
            <div class="menu-card">
                <div>
                    <h3>Rental Bookings</h3>
                    <p>Buat pemesanan rental mobil baru, pilih paket, serta pantau riwayat transaksi.</p>
                </div>
                <a href="{{ strtolower(trim(Auth::user()->role)) === 'admin' ? route('bookings.index') : route('bookings.create') }}" class="btn">
                    {{ strtolower(trim(Auth::user()->role)) === 'admin' ? 'Buka Halaman Booking' : 'Buat Booking Baru' }}
                </a>
            </div>

            @if(strtolower(trim(Auth::user()->role)) === 'admin')
                <div class="menu-card">
                    <div>
                        <h3>Fleet / Cars Management</h3>
                        <p>Kelola daftar armada mobil, nomor plat, harga sewa per hari, dan ketersediaan.</p>
                    </div>
                    <a href="{{ route('cars.index') }}" class="btn">Kelola Mobil</a>
                </div>

                <div class="menu-card">
                    <div>
                        <h3>Drivers Directory</h3>
                        <p>Kelola data profil supir, nomor SIM, kontak, serta status keaktifan supir.</p>
                    </div>
                    <a href="{{ route('drivers.index') }}" class="btn">Kelola Supir</a>
                </div>

                <div class="menu-card">
                    <div>
                        <h3>Maintenance Workshops</h3>
                        <p>Kelola data bengkel mitra langganan, lokasi, kontak, dan jenis layanan perawatan.</p>
                    </div>
                    <a href="{{ route('workshops.index') }}" class="btn">Kelola Bengkel</a>
                </div>
            @endif
        </div>

        <div class="table-card">
            <h3>Daftar Armada Mobil Tersedia</h3>
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Mobil</th>
                        <th>Nomor Plat</th>
                        <th>Harga / Hari</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($cars ?? [] as $index => $car)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td><strong>{{ $car->nama_mobil ?? '-' }}</strong></td>
                            <td>{{ $car->plat_nomor ?? '-' }}</td>
                            <td>Rp {{ number_format($car->harga_per_hari ?? 0, 0, ',', '.') }}</td>
                            <td>
                                <span class="badge-status {{ ($car->status ?? '') === 'tersedia' ? 'badge-available' : 'badge-rented' }}">
                                    {{ $car->status ?? 'tersedia' }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align: center; color: #64748b; padding: 24px;">
                                Belum ada data mobil di database.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script>
        function updateClock() {
            const now = new Date();
            const hariList = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
            const bulanList = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

            const hari = hariList[now.getDay()];
            const tanggal = now.getDate();
            const bulan = bulanList[now.getMonth()];
            const tahun = now.getFullYear();

            const jam = String(now.getHours()).padStart(2, '0');
            const menit = String(now.getMinutes()).padStart(2, '0');
            const detik = String(now.getSeconds()).padStart(2, '0');

            document.getElementById('realtime-clock').textContent =
                `${hari}, ${tanggal} ${bulan} ${tahun} • ${jam}:${menit}:${detik} WIB`;
        }

        updateClock();
        setInterval(updateClock, 1000);
    </script>

</body>
</html>