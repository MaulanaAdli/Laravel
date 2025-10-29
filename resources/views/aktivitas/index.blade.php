<body>
    @include('layouts.header')

    <div class="container mt-5 mb-5">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2>Daftar Aktivitas</h2>
            <a href="{{ route('aktivitas.create') }}" class="btn btn-primary">Tambah Aktivitas</a>
        </div>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Nama Aktivitas</th>
                    <th>Deskripsi</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th>Aksi</th> <!-- Kolom baru untuk tombol -->
                </tr>
            </thead>
            <tbody>
                @foreach($aktivitas as $item)
                    <tr>
                        <td>{{ $item->nama_aktivitas }}</td>
                        <td>{{ $item->deskripsi }}</td>
                        <td>{{ date('d-m-Y', strtotime($item->tanggal)) }}</td>
                        <td>{{ $item->status ? 'Selesai' : 'Belum Selesai' }}</td>
                        <td>
                            <a href="{{ route('aktivitas.show', $item->id) }}" class="btn btn-info btn-sm">Lihat</a>
                            <a href="{{ route('aktivitas.edit', $item->id) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{ route('aktivitas.destroy', $item->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus aktivitas ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @include('layouts.footer')
</body>
