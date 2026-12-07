
@extends('layouts.app')

@section('title', 'Tambah Data Guru')

@section('content')

<style>
    .form-page {
        min-height: 100vh;
        background: #d9d9d9;
        padding: 30px 20px 60px;
    }

    .form-title {
        text-align: center;
        font-size: 18px;
        font-weight: 800;
        color: #263b3c;
        margin-bottom: 25px;
    }

    .form-card {
        max-width: 650px;
        margin: auto;
        padding: 30px;
        background: #5ba5a8;
        border-radius: 20px;
    }

    .form-group {
        margin-bottom: 18px;
    }

    .form-group label {
        display: block;
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 8px;
        color: white;
    }

    .form-group input,
    .form-group select,
    .form-group textarea {
        width: 100%;
        padding: 12px;
        border: none;
        border-radius: 7px;
        font-family: inherit;
        font-size: 12px;
        outline: none;
    }

    .form-group textarea {
        min-height: 90px;
        resize: vertical;
    }

    .form-actions {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        margin-top: 25px;
    }

    .btn-simpan,
    .btn-kembali {
        padding: 11px 22px;
        border: none;
        border-radius: 7px;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
    }

    .btn-simpan {
        background: #a5c6c8;
        color: #263b3c;
    }

    .btn-kembali {
        background: white;
        color: #263b3c;
    }

    .error-message {
        color: #8b0000;
        font-size: 11px;
        margin-top: 5px;
    }
</style>

<div class="form-page">

    <h1 class="form-title">TAMBAH DATA GURU</h1>

    <div class="form-card">

        <form action="{{ route('guru.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>NIP</label>
                <input type="text" name="nip" value="{{ old('nip') }}" placeholder="Masukkan NIP">
                @error('nip')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Nama Guru</label>
                <input type="text" name="nama_guru" value="{{ old('nama_guru') }}" placeholder="Masukkan nama guru">
                @error('nama_guru')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Mata Pelajaran</label>
                <select name="id_mapel">
                    <option value="">-- Pilih Mata Pelajaran --</option>
                    @foreach ($mapel as $item)
                        <option value="{{ $item->id_mapel }}"
                            {{ old('id_mapel') == $item->id_mapel ? 'selected' : '' }}>
                            {{ $item->nama_mapel }}
                        </option>
                    @endforeach
                </select>
                @error('id_mapel')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Jenis Kelamin</label>
                <select name="jenis_kelamin">
                    <option value="">-- Pilih Jenis Kelamin --</option>
                    <option value="L" {{ old('jenis_kelamin') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                    <option value="P" {{ old('jenis_kelamin') == 'P' ? 'selected' : '' }}>Perempuan</option>
                </select>
                @error('jenis_kelamin')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Alamat</label>
                <textarea name="alamat" placeholder="Masukkan alamat guru">{{ old('alamat') }}</textarea>
                @error('alamat')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-actions">
                <a href="{{ route('guru.index') }}" class="btn-kembali">KEMBALI</a>
                <button type="submit" class="btn-simpan">SIMPAN DATA</button>
            </div>

        </form>

    </div>
</div>

@endsection
