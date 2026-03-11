@extends('layouts.app')

@section('title', 'Daftar Mata Kuliah')

@section('content')
<div class="card">
    <div class="card-header">
        <span style="font-weight:600;">Daftar Mata Kuliah</span>
        <a href="{{ route('matkul.create') }}" class="btn btn-primary">+ Tambah Matkul</a>
    </div>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Kode</th>
                <th>Nama Mata Kuliah</th>
                <th>Jurusan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($matkul as $mk)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $mk->kode }}</td>
                <td>{{ $mk->nama }}</td>
                <td>{{ $mk->jurusan }}</td>
                <td style="display:flex; gap:8px;">
                    <a href="{{ route('matkul.edit', $mk) }}" class="btn btn-warning">Edit</a>
                    <form action="{{ route('matkul.destroy', $mk) }}" method="POST"
                          onsubmit="return confirm('Yakin ingin menghapus?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align:center; color:#9ca3af; padding:40px;">
                    Belum ada data mata kuliah.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection