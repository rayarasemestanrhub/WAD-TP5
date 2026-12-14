<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Bengkel Mitra - TeluCar System</title>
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
        <h2>Tambah Bengkel Mitra Baru</h2>

        @if ($errors->any())
            <div class="error-box">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('workshops.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>Nama Bengkel</label>
                <input type="text" name="nama_bengkel" value="{{ old('nama_bengkel') }}" placeholder="" required>
            </div>

            <div class="form-group">
                <label>Lokasi / Alamat</label>
                <input type="text" name="lokasi" value="{{ old('lokasi') }}" placeholder="" required>
            </div>

            <div class="form-group">
                <label>Kontak (Telepon / WhatsApp)</label>
                <input type="text" name="kontak" value="{{ old('kontak') }}" placeholder="08xxxxxxxx" required>
            </div>

            <div class="form-group">
                <label>Jenis Layanan</label>
                <select name="jenis_layanan" required>
                    <option value="">-- Pilih Jenis Layanan --</option>
                    <option value="Servis Berkala & Ganti Oli" @selected(old('jenis_layanan') == 'Servis Berkala & Ganti Oli')>Servis Berkala & Ganti Oli</option>
                    <option value="Perbaikan Mesin & Transmisi" @selected(old('jenis_layanan') == 'Perbaikan Mesin & Transmisi')>Perbaikan Mesin & Transmisi</option>
                    <option value="Body Repair & Cat" @selected(old('jenis_layanan') == 'Body Repair & Cat')>Body Repair & Cat</option>
                    <option value="Spooring, Balancing & Ban" @selected(old('jenis_layanan') == 'Spooring, Balancing & Ban')>Spooring, Balancing & Ban</option>
                    <option value="Full Maintenance (Semua Layanan)" @selected(old('jenis_layanan') == 'Full Maintenance (Semua Layanan)')>Full Maintenance (Semua Layanan)</option>
                </select>
            </div>

            <div class="form-group">
                <label>Status Langganan</label>
                <select name="status_langganan" required>
                    <option value="aktif" @selected(old('status_langganan') == 'aktif')>Aktif</option>
                    <option value="nonaktif" @selected(old('status_langganan') == 'nonaktif')>Nonaktif</option>
                </select>
            </div>

            <div class="btn-group">
                <button type="submit" class="btn btn-primary">Simpan Bengkel</button>
                <a href="{{ route('workshops.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</body>
</html>