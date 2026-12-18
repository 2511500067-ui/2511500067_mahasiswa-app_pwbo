
@extends('layouts.app')

@section('title', 'Daftar Mahasiswa')

@section('content')
    <h3>{{ $judul }}</h3>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="mb-3">
        <div class="col-md-6">
            <form method="GET" action="{{ route('mahasiswa.index') }}" class="d-flex" role="search">
                <input type="text" name="search" value="{{ $search }}" class="form-control me-2" placeholder="Cari Mahasiswa">
                <button type="submit" class="btn btn-primary">Cari</button>
                @if (request('search'))
                    <a href="{{ route('mahasiswa.index') }}" class="btn btn-secondary ms-2">Reset</a>
                @endif
            </form>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3>{{ $judul }}</h3>
            <a href="{{ route('mahasiswa.create') }}" class="btn btn-success">Tambah Mahasiswa</a>
        </div>
    </div>

    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>NIM</th>
                <th>Nama Mahasiswa</th>
                <th>Jurusan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($mahasiswa as $mhs)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $mhs->nim }}</td>
                    <td>{{ $mhs->nama }}</td>
                    <td>{{ $mhs->jurusan->nama_jurusan ?? '-' }}</td>
                    <td>
                        <a href="{{ route('mahasiswa.show', $mhs->id) }}" class="btn btn-sm btn-info">Detail</a>

                        <a href="{{ route('mahasiswa.edit', $mhs->id) }}" class="btn btn-sm btn-warning">Edit</a>

                        <form method="POST" action="{{ route('mahasiswa.destroy', $mhs->id) }}" class="d-inline" onsubmit="return confirm('Hapus {{ $mhs->nama }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">Belum ada data mahasiswa.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $mahasiswa->links('pagination::simple-bootstrap-5') }}
@endsection
