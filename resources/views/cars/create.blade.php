<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Mobil - TeluCar System</title>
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
        <h2>Tambah Mobil Baru</h2>

        @if ($errors->any())
            <div class="error-box">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('cars.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="nama_mobil">Nama Mobil</label>
                <select id="nama_mobil" name="nama_mobil" required>
                    <option value="">-- Pilih Nama Mobil --</option>
                    <optgroup label="Toyota">
                        <option value="Toyota Avanza" @selected(old('nama_mobil') == 'Toyota Avanza')>Toyota Avanza</option>
                        <option value="Toyota Veloz" @selected(old('nama_mobil') == 'Toyota Veloz')>Toyota Veloz</option>
                        <option value="Toyota Innova Reborn" @selected(old('nama_mobil') == 'Toyota Innova Reborn')>Toyota Innova Reborn</option>
                        <option value="Toyota Innova Zenix" @selected(old('nama_mobil') == 'Toyota Innova Zenix')>Toyota Innova Zenix</option>
                        <option value="Toyota Calya" @selected(old('nama_mobil') == 'Toyota Calya')>Toyota Calya</option>
                        <option value="Toyota Rush" @selected(old('nama_mobil') == 'Toyota Rush')>Toyota Rush</option>
                        <option value="Toyota Fortuner" @selected(old('nama_mobil') == 'Toyota Fortuner')>Toyota Fortuner</option>
                        <option value="Toyota Hiace" @selected(old('nama_mobil') == 'Toyota Hiace')>Toyota Hiace</option>
                    </optgroup>
                    <optgroup label="Honda">
                        <option value="Honda Brio" @selected(old('nama_mobil') == 'Honda Brio')>Honda Brio</option>
                        <option value="Honda Mobilio" @selected(old('nama_mobil') == 'Honda Mobilio')>Honda Mobilio</option>
                        <option value="Honda BR-V" @selected(old('nama_mobil') == 'Honda BR-V')>Honda BR-V</option>
                        <option value="Honda HR-V" @selected(old('nama_mobil') == 'Honda HR-V')>Honda HR-V</option>
                        <option value="Honda CR-V" @selected(old('nama_mobil') == 'Honda CR-V')>Honda CR-V</option>
                    </optgroup>
                    <optgroup label="Daihatsu & Mitsubishi & Suzuki">
                        <option value="Daihatsu Xenia" @selected(old('nama_mobil') == 'Daihatsu Xenia')>Daihatsu Xenia</option>
                        <option value="Daihatsu Sigra" @selected(old('nama_mobil') == 'Daihatsu Sigra')>Daihatsu Sigra</option>
                        <option value="Daihatsu Terios" @selected(old('nama_mobil') == 'Daihatsu Terios')>Daihatsu Terios</option>
                        <option value="Mitsubishi Xpander" @selected(old('nama_mobil') == 'Mitsubishi Xpander')>Mitsubishi Xpander</option>
                        <option value="Mitsubishi Pajero Sport" @selected(old('nama_mobil') == 'Mitsubishi Pajero Sport')>Mitsubishi Pajero Sport</option>
                        <option value="Suzuki Ertiga" @selected(old('nama_mobil') == 'Suzuki Ertiga')>Suzuki Ertiga</option>
                        <option value="Suzuki XL7" @selected(old('nama_mobil') == 'Suzuki XL7')>Suzuki XL7</option>
                    </optgroup>
                </select>
            </div>

            <div class="form-group">
                <label>Nomor Plat</label>
                <input type="text" name="plat_nomor" value="{{ old('plat_nomor') }}" placeholder="Contoh: D 1234 ABC" required>
            </div>

            <div class="form-group">
                <label>Harga Sewa / Hari (Rp)</label>
                <input type="number" name="harga_per_hari" value="{{ old('harga_per_hari') }}" placeholder="Contoh: 350000" required>
            </div>

            <div class="form-group">
                <label>Status</label>
                <select name="status" required>
                    <option value="tersedia" @selected(old('status') == 'tersedia')>Tersedia</option>
                    <option value="disewa" @selected(old('status') == 'disewa')>Disewa</option>
                </select>
            </div>

            <div class="btn-group">
                <button type="submit" class="btn btn-primary">Simpan Mobil</button>
                <a href="{{ route('cars.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</body>
</html>