
@extends('layouts.app')

@section('title', 'Data Guru')

@section('content')

<style>
    body { background: #d9d9d9; }

    .guru-page {
        min-height: 100vh;
        background: #d9d9d9;
        padding: 25px 20px 60px;
    }

    .guru-title {
        text-align: center;
        font-size: 14px;
        font-weight: bold;
        margin-bottom: 18px;
    }

    .btn-tambah {
        display: block;
        width: fit-content;
        margin: 0 auto 18px;
        background: #367f83;
        color: white;
        padding: 11px 20px;
        border-radius: 7px;
        text-decoration: none;
        font-size: 12px;
        font-weight: bold;
    }

    .success-message {
        max-width: 850px;
        margin: 0 auto 15px;
        padding: 12px 15px;
        background: #d1f0d5;
        color: #246b35;
        border-radius: 7px;
        font-size: 12px;
    }

    .guru-table-card {
        background: #5ba5a8;
        border-radius: 22px;
        padding: 25px;
        max-width: 950px;
        margin: auto;
    }

    .guru-table-wrapper {
        background: white;
        overflow-x: auto;
        border-radius: 12px;
    }

    .guru-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 11px;
        background: #f8ffff;
    }

    .guru-table th {
        background: #367f83;
        color: white;
        font-weight: bold;
        padding: 13px 9px;
    }

    .guru-table td {
        background: #f0fafa;
        color: #263b3c;
        padding: 12px 9px;
    }

    .guru-table tbody tr:nth-child(even) td {
        background: #dceeee;
    }

    .guru-table tbody tr:hover td {
        background: #c4e2e3;
    }

    .btn-edit {
        display: inline-block;
        background: #a5c6c8;
        color: #263b3c;
        padding: 7px 12px;
        border-radius: 5px;
        text-decoration: none;
        font-size: 10px;
        font-weight: bold;
    }

    .diagram-title {
        background: #5ba5a8;
        color: white;
        border-radius: 25px;
        padding: 12px 28px;
        width: fit-content;
        margin: 20px auto;
        font-weight: bold;
        font-size: 13px;
    }

    .chart-card {
        background-color: #a5c6c8;
        background-image: repeating-linear-gradient(
            to top,
            transparent 0,
            transparent 34px,
            rgba(255, 255, 255, 0.8) 34px,
            rgba(255, 255, 255, 0.8) 35px
        );
        border-radius: 12px;
        max-width: 650px;
        margin: auto;
        padding: 20px;
        display: flex;
        align-items: end;
        justify-content: space-around;
        gap: 15px;
        min-height: 190px;
        position: relative;
    }

    .chart-item {
        flex: 1;
        text-align: center;
        font-size: 10px;
    }

    .chart-value {
        font-weight: bold;
        margin-bottom: 5px;
    }

    .chart-bar {
        background: linear-gradient(#75baff, #1765dc);
        border-radius: 8px 8px 0 0;
        width: 100%;
        max-width: 55px;
        margin: auto;
    }

    .chart-name {
        margin-top: 7px;
        font-size: 9px;
        overflow-wrap: anywhere;
    }

    .guru-next {
        display: block;
        width: fit-content;
        margin: 15px auto 0;
        background: #a5c6c8;
        color: #111;
        border-radius: 5px;
        padding: 9px 25px;
        font-weight: bold;
        text-decoration: none;
    }
</style>

<div class="guru-page">

    <h5 class="guru-title">DATA GURU</h5>

    @if (session('success'))
        <div class="success-message">
            {{ session('success') }}
        </div>
    @endif

    <a href="{{ route('guru.create') }}" class="btn-tambah">
        + TAMBAH DATA GURU
    </a>

    <div class="guru-table-card">
        <div class="guru-table-wrapper">

            <table class="guru-table">
                <thead>
                    <tr>
                        <th>ID Guru</th>
                        <th>NIP</th>
                        <th>Nama Guru</th>
                        <th>Mata Pelajaran</th>
                        <th>Jenis Kelamin</th>
                        <th>Alamat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($guru as $item)
                        <tr>
                            <td>{{ $item->id_guru }}</td>
                            <td>{{ $item->nip }}</td>
                            <td>{{ $item->nama_guru }}</td>
                            <td>{{ $item->mapel->nama_mapel ?? $item->id_mapel }}</td>
                            <td>{{ $item->jenis_kelamin }}</td>
                            <td>{{ $item->alamat }}</td>
                            <td>
                                <a href="{{ route('guru.edit', $item->id_guru) }}"
                                   class="btn-edit">
                                    EDIT
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">Belum ada data guru.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>
    </div>

    <div class="diagram-title">DIAGRAM KEHADIRAN</div>

    <div class="chart-card">

        @php
            $nilai = [23, 21, 22, 20, 22];
        @endphp

        @forelse ($guru->take(5) as $index => $item)
            <div class="chart-item">
                <div class="chart-value">{{ $nilai[$index] }}</div>

                <div class="chart-bar"
                     style="height: {{ $nilai[$index] * 4 }}px;">
                </div>

                <div class="chart-name">{{ $item->nama_guru }}</div>
            </div>
        @empty
            <p>Belum ada data kehadiran.</p>
        @endforelse

    </div>

    <a href="{{ route('profil') }}" class="guru-next">
        LANJUT
    </a>

</div>

@endsection
