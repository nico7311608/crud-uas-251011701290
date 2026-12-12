@php($p = $parkir ?? null)
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Nomor Plat</label>
        <input type="text" name="nomor_plat" value="{{ old('nomor_plat', $p?->nomor_plat) }}"
               class="form-control @error('nomor_plat') is-invalid @enderror" placeholder="B 1234 ABC">
        @error('nomor_plat') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">Jenis Kendaraan</label>
        <select name="jenis_kendaraan" class="form-select @error('jenis_kendaraan') is-invalid @enderror">
            <option value="">-- Pilih --</option>
            @foreach (['Motor','Mobil','Truk','Bus'] as $j)
                <option value="{{ $j }}" @selected(old('jenis_kendaraan', $p?->jenis_kendaraan) == $j)>{{ $j }}</option>
            @endforeach
        </select>
        @error('jenis_kendaraan') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-12">
        <label class="form-label">Nama Pemilik</label>
        <input type="text" name="nama_pemilik" value="{{ old('nama_pemilik', $p?->nama_pemilik) }}"
               class="form-control @error('nama_pemilik') is-invalid @enderror">
        @error('nama_pemilik') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">Jam Masuk</label>
        <input type="datetime-local" name="jam_masuk"
               value="{{ old('jam_masuk', $p?->jam_masuk?->format('Y-m-d\TH:i')) }}"
               class="form-control @error('jam_masuk') is-invalid @enderror">
        @error('jam_masuk') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">Jam Keluar <small class="text-muted">(opsional)</small></label>
        <input type="datetime-local" name="jam_keluar"
               value="{{ old('jam_keluar', $p?->jam_keluar?->format('Y-m-d\TH:i')) }}"
               class="form-control @error('jam_keluar') is-invalid @enderror">
        @error('jam_keluar') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-12">
        <label class="form-label">Gambar <small class="text-muted">(jpg/png/webp, maks 2 MB)</small></label>
        <input type="file" name="gambar" accept="image/*"
               class="form-control @error('gambar') is-invalid @enderror">
        @error('gambar') <div class="invalid-feedback">{{ $message }}</div> @enderror
        @if ($p?->gambar)
            <img src="{{ asset('storage/'.$p->gambar) }}" width="120" class="mt-2 rounded">
        @endif
    </div>
</div>
<div class="mt-4">
    <button class="btn btn-primary">Simpan</button>
    <a href="{{ route('parkir.index') }}" class="btn btn-secondary">Batal</a>
</div>