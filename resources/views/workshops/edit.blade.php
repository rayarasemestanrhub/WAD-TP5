<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Bengkel Mitra - TeluCar System</title>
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
        <h2>Edit Bengkel Mitra</h2>

        @if ($errors->any())
            <div class="error-box">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('workshops.update', $workshop->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label>Nama Bengkel</label>
                <input type="text" name="nama_bengkel" value="{{ old('nama_bengkel', $workshop->nama_bengkel) }}" required>
            </div>

            <div class="form-group">
                <label>Lokasi / Alamat</label>
                <input type="text" name="lokasi" value="{{ old('lokasi', $workshop->lokasi) }}" required>
            </div>

            <div class="form-group">
                <label>Kontak (Telepon / WhatsApp)</label>
                <input type="text" name="kontak" value="{{ old('kontak', $workshop->kontak) }}" required>
            </div>

            <div class="form-group">
                <label>Jenis Layanan</label>
                <select name="jenis_layanan" required>
                    @foreach (['Servis Berkala & Ganti Oli', 'Perbaikan Mesin & Transmisi', 'Body Repair & Cat', 'Spooring, Balancing & Ban', 'Full Maintenance (Semua Layanan)'] as $layanan)
                        <option value="{{ $layanan }}" @selected(old('jenis_layanan', $workshop->jenis_layanan) == $layanan)>
                            {{ $layanan }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Status Langganan</label>
                <select name="status_langganan" required>
                    <option value="aktif" @selected(old('status_langganan', $workshop->status_langganan) == 'aktif')>Aktif</option>
                    <option value="nonaktif" @selected(old('status_langganan', $workshop->status_langganan) == 'nonaktif')>Nonaktif</option>
                </select>
            </div>

            <div class="btn-group">
                <button type="submit" class="btn btn-primary">Update Bengkel</button>
                <a href="{{ route('workshops.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</body>
</html>