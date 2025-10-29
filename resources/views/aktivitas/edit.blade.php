@include('layouts.header')
<div class="container mt-1">
    <h2>Edit Aktivitas</h2>

    <form action="{{ route('aktivitas.update', $aktivitas->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="nama_aktivitas" class="form-label">Nama Aktivitas</label>
            <input type="text" name="nama_aktivitas" id="nama_aktivitas" class="form-control" value="{{ $aktivitas->nama_aktivitas }}" required>
        </div>

        <div class="mb-3">
            <label for="deskripsi" class="form-label">Deskripsi</label>
            <textarea name="deskripsi" id="deskripsi" class="form-control" rows="4" required>{{ $aktivitas->deskripsi }}</textarea>
        </div>

        <div class="mb-3">
            <label for="tanggal" class="form-label">Tanggal</label>
            <input type="date" name="tanggal" id="tanggal" class="form-control" value="{{ date('Y-m-d', strtotime($aktivitas->tanggal)) }}" required>
        </div>

        <div class="mb-3">
            <label for="status" class="form-label">Status</label>
            <select name="status" id="status" class="form-select" required>
                <option value="0" {{ ($aktivitas->status ?? 0) == 0 ? 'selected' : '' }}>Belum Selesai</option>
                <option value="1" {{ ($aktivitas->status ?? 0) == 1 ? 'selected' : '' }}>Selesai</option>
            </select>
        </div>

        <button type="submit" class="btn btn-success">Simpan Perubahan</button>
        <a href="{{ route('aktivitas') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@include('layouts.footer')