@extends('layouts.backend')

@section('content')

<div class="container mt-4">

    <div class="text-center mb-4">
        <h1>Data Mahasiswa</h1>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    {{-- Form Edit Mahasiswa --}}
    @isset($editData)

        <div class="card mb-4">
            <div class="card-header">
                <h4>Edit Data Mahasiswa</h4>
            </div>

            <div class="card-body">

                <form method="POST"
                    action="{{ route('updatemahasiswa', $editData->id) }}"
                    enctype="multipart/form-data">

                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Nama</label>
                        <input type="text" name="nama"
                            class="form-control"
                            value="{{ old('nama', $editData->nama) }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">NIM</label>
                        <input type="text" name="nim"
                            class="form-control"
                            value="{{ old('nim', $editData->nim) }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Prodi</label>
                        <input type="text" name="prodi"
                            class="form-control"
                            value="{{ old('prodi', $editData->prodi) }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email"
                            class="form-control"
                            value="{{ old('email', $editData->email) }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">No HP</label>
                        <input type="tel" name="nohp"
                            class="form-control"
                            value="{{ old('nohp', $editData->nohp) }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Foto</label>

                        @if ($editData->foto)
                            <div class="mb-2">
                                <img src="{{ asset('storage/' . $editData->foto) }}"
                                    width="100" alt="Foto Mahasiswa">
                            </div>
                        @endif

                        <input type="file" name="foto"
                            class="form-control" accept="image/*">

                        <div class="form-text">
                            Kosongkan jika tidak ingin mengganti foto.
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        Simpan Perubahan
                    </button>

                    <a href="{{ route('datamahasiswa') }}"
                        class="btn btn-secondary">
                        Batal
                    </a>

                </form>

            </div>
        </div>

    @endisset

    {{-- Tombol Tambah Data --}}
    <a href="{{ route('tambahdata') }}" class="btn btn-primary mb-3">
        Tambah Data Mahasiswa
    </a>

    {{-- Tabel Data Mahasiswa --}}
    <div class="table-responsive">
        <table class="table table-bordered table-striped">

            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>NIM</th>
                    <th>Prodi</th>
                    <th>Email</th>
                    <th>No HP</th>
                    <th>Foto</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($datas as $data)

                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $data->nama }}</td>
                        <td>{{ $data->nim }}</td>
                        <td>{{ $data->prodi }}</td>
                        <td>{{ $data->email }}</td>
                        <td>{{ $data->nohp }}</td>

                        <td>
                            @if ($data->foto)
                                <img src="{{ asset('storage/' . $data->foto) }}"
                                    width="70" alt="Foto Mahasiswa">
                            @else
                                Tidak ada foto
                            @endif
                        </td>

                        <td>
                            <a href="{{ route('editmahasiswa', $data->id) }}"
                                class="btn btn-warning btn-sm mb-1">
                                Edit
                            </a>

                            <form action="{{ route('hapusmahasiswa', $data->id) }}"
                                method="POST"
                                class="d-inline"
                                onsubmit="return confirm('Yakin ingin menghapus data mahasiswa ini?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                    class="btn btn-danger btn-sm">
                                    Hapus
                                </button>

                            </form>
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="8" class="text-center">
                            Belum ada data mahasiswa.
                        </td>
                    </tr>

                @endforelse
            </tbody>

        </table>
    </div>

</div>

@endsection
