@include('layouts.header')

<div class="container mt-2">
    <div class="card shadow-lg border-0 rounded-4">
        <div class="card-header bg-primary text-white text-center rounded-top-4">
            <h4>Tambah Aktivitas Baru</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('aktivitas.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Nama Aktivitas</label>
                    <input type="text" name="nama_aktivitas" class="form-control" placeholder="Masukkan nama aktivitas">
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="3" placeholder="Tuliskan deskripsi aktivitas"></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Tanggal</label>
                    <input type="date" name="tanggal" class="form-control">
                </div>

                <div class="text-center">
                    <button type="submit" class="btn btn-success px-4">Simpan</button>
                    <a href="{{ route('aktivitas') }}" class="btn btn-secondary px-4">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>

@include('layouts.footer')
