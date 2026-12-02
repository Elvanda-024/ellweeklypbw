@extends('layouts.backend')

@section('content')
    <div class="text-center mt-4">
        <h1>Tambah Data Mahasiswa</h1>
    </div>

    <div class="row justify-content-center mt-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">

                    <form method="POST" action="{{ route('inserttambahmahasiswa') }}" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label for="Nama" class="form-label">Nama</label>
                            <input type="text" name="nama" class="form-control" id="Nama" required>
                        </div>

                        <div class="mb-3">
                            <label for="Nim" class="form-label">NIM</label>
                            <input type="text" name="nim" class="form-control" id="Nim" required>
                        </div>

                        <div class="mb-3">
                            <label for="Prodi" class="form-label">Prodi</label>
                            <input type="text" name="prodi" class="form-control" id="Prodi" required>
                        </div>

                        <div class="mb-3">
                            <label for="Email" class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" id="Email" required>
                        </div>

                        <div class="mb-3">
                            <label for="Number" class="form-label">Number</label>
                            <input type="tel" name="nohp" class="form-control" id="Number" required>
                        </div>

                        <div class="mb-3">
                            <label for="Foto" class="form-label">Foto</label>
                            <input type="file" name="foto" class="form-control" id="Foto" accept="image/*" required>
                        </div>

                        <button type="submit" class="btn btn-primary">Kirim</button>

                    </form>

                </div>
            </div>
        </div>
    </div>
@endsection
