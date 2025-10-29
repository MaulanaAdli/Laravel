@include('layouts.header')

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-lg border-0">
            <div class="card-header text-center bg-primary text-white">
                <h3>Data Diri</h3>
            </div>
            <div class="card-body text-center">
                <!-- Foto Profil -->
                <img src="{{ asset('images/foto.jpeg') }}" 
                 alt="Foto Profil" 
                 class="rounded-circle mb-3 shadow-sm" 
                 width="150" height="150">


                <!-- Data Diri -->
                <h4 class="mb-1">Maulana Adli Nawawi</h4>
                <p class="text-muted">Mahasiswa Universitas Sains Al Qur'an</p>

                <table class="table table-striped mt-4">
                    <tbody>
                        <tr>
                            <th width="30%">Nama</th>
                            <td>Maulana Adli Nawawi</td>
                        </tr>
                        <tr>
                            <th>NIM</th>
                            <td>2023150104</td>
                        </tr>
                        <tr>
                            <th>Email</th>
                            <td>maulanaadli503@gmail.com</td>
                        </tr>
                        <tr>
                            <th>Alamat</th>
                            <td>Kembaran RT 03 Rw 04 Kembaran Kalikajar Wonosobo</td>
                        </tr>
                        <tr>
                            <th>Hobi</th>
                            <td>Ngoding</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@include('layouts.footer')
