@include('layouts.header')

<div class="container mt-5">
    <div class="card shadow-lg border-0 rounded-4">
        <div class="card-header bg-info text-white text-center rounded-top-4">
            <h4>Detail Aktivitas</h4>
        </div>
        <div class="card-body">
            <table class="table table-borderless">
                <tr>
                    <th style="width: 200px;">Nama Aktivitas</th>
                    <td>{{ $aktivitas->nama_aktivitas }}</td>
                </tr>
                <tr>
                    <th>Deskripsi</th>
                    <td>{{ $aktivitas->deskripsi }}</td>
                </tr>
                <tr>
                    <th>Tanggal</th>
                    <td>{{ $aktivitas->tanggal }}</td>
                </tr>
                <tr>
                    <th>Status</th>
                    <td>
                        @if($aktivitas->status)
                            <span class="badge bg-success">Selesai</span>
                        @else
                            <span class="badge bg-warning text-dark">Belum Selesai</span>
                        @endif
                    </td>
                </tr>
            </table>

            <div class="text-center mt-4">
                <a href="{{ route('aktivitas') }}" class="btn btn-secondary px-4">Kembali</a>
                <a href="{{ route('aktivitas.edit', $aktivitas->id) }}" class="btn btn-primary px-4">Edit</a>
            </div>
        </div>
    </div>
</div>

@include('layouts.footer')
