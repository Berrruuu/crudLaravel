<!DOCTYPE html>
<html>
<head>
    <title>CRUD Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-5">

    <h2 class="text-center mb-4">Tabel Mahasiswa</h2>

    {{-- Pesan sukses --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Tabel --}}
    <table class="table table-bordered bg-white">
        <thead>
        <tr>
            <th>NIM</th>
            <th>Nama</th>
            <th>Jurusan</th>
            <th>Asal Provinsi</th>
            <th width="160px">Aksi</th>
        </tr>
        </thead>

        <tbody>

        {{-- Data Lama --}}
        @foreach($data as $mhs)
            <tr>
                <form action="{{ route('mahasiswa.update',$mhs->id) }}" method="POST">
                    @csrf

                    <td><input type="text" name="nim" class="form-control" value="{{ $mhs->nim }}"></td>
                    <td><input type="text" name="nama" class="form-control" value="{{ $mhs->nama }}"></td>
                    <td><input type="text" name="jurusan" class="form-control" value="{{ $mhs->jurusan }}"></td>
                    <td><input type="text" name="provinsi" class="form-control" value="{{ $mhs->provinsi }}"></td>

                    <td>
                        <button class="btn btn-success btn-sm">Simpan</button>
                        <a href="{{ route('mahasiswa.delete',$mhs->id) }}"
                           class="btn btn-danger btn-sm">Hapus</a>
                    </td>

                </form>
            </tr>
        @endforeach

        {{-- Form Tambah --}}
        <tr>
            <form action="{{ route('mahasiswa.store') }}" method="POST">
                @csrf
                <td>
                    <input type="text" name="nim" class="form-control" value="{{ old('nim') }}">
                    @error('nim') <small class="text-danger">{{ $message }}</small> @enderror
                </td>
                <td>
                    <input type="text" name="nama" class="form-control" value="{{ old('nama') }}">
                    @error('nama') <small class="text-danger">{{ $message }}</small> @enderror
                </td>
                <td>
                    <input type="text" name="jurusan" class="form-control" value="{{ old('jurusan') }}">
                    @error('jurusan') <small class="text-danger">{{ $message }}</small> @enderror
                </td>
                <td>
                    <input type="text" name="provinsi" class="form-control" value="{{ old('provinsi') }}">
                    @error('provinsi') <small class="text-danger">{{ $message }}</small> @enderror
                </td>

                <td>
                    <button class="btn btn-primary btn-sm">Tambah</button>
                </td>
            </form>
        </tr>

        </tbody>
    </table>

</div>

</body>
</html>
