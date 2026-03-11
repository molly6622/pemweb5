@extends('layouts.app')

@section('title', 'Edit Mata Kuliah')

@section('content')
<div class="card">
    <div class="card-header">
        <span style="font-weight:600;">Edit Mata Kuliah</span>
    </div>
    <div class="card-body">
        <form action="{{ route('matkul.update', $matkul) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label>Kode Mata Kuliah</label>
                <input type="text" class="form-control" value="{{ $matkul->kode }}" disabled>
            </div>
            <div class="form-group">
                <label>Nama Mata Kuliah</label>
                <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror"
                       value="{{ old('nama', $matkul->nama) }}">
                @error('nama')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="form-group">
                <label>Jurusan</label>
                <select name="jurusan" class="form-control @error('jurusan') is-invalid @enderror">
                    <option value="">-- Pilih Jurusan --</option>
                    @foreach(['Informatika', 'Sistem Informasi', 'Teknik Industri', 'Teknik Elektro', 'Manajemen'] as $j)
                        <option value="{{ $j }}" {{ old('jurusan', $matkul->jurusan) == $j ? 'selected' : '' }}>{{ $j }}</option>
                    @endforeach
                </select>
                @error('jurusan')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div style="display:flex; gap:12px;">
                <button type="submit" class="btn btn-primary">💾 Update</button>
                <a href="{{ route('matkul.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection