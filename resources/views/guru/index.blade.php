@extends('layouts.app')

@section('title', 'Data Guru')

@section('content')
<style>
    body {
        background: #d9d9d9;
    }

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

    .guru-table-card {
        background: #5ba5a8;
        border-radius: 22px;
        padding: 25px;
        max-width: 850px;
        margin: auto;
    }

    .guru-table-wrapper {
        background: white;
        overflow-x: auto;
    }

    .guru-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 11px;
        background: white;
    }

    .guru-table th,
    .guru-table td {
        border: 1px solid #ddd;
        padding: 9px 7px;
        text-align: center;
    }

    .guru-table th {
        background: #f2f2f2;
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
        background: #a5c6c8;
        border-radius: 12px;
        max-width: 650px;
        margin: auto;
        padding: 20px;
        display: flex;
        align-items: end;
        justify-content: space-around;
        gap: 15px;
        min-height: 190px;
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
        margin: 15px auto 0;
        background: #a5c6c8;
        color: #111;
        border: none;
        border-radius: 5px;
        padding: 9px 25px;
        font-weight: bold;
    }
</style>

<div class="guru-page">

    <h5 class="guru-title">DATA DATA GURU</h5>

    <div class="guru-table-card">
        <div class="guru-table-wrapper">
            <table class="guru-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NIP</th>
                        <th>Nama Guru</th>
                        <th>Mata Pelajaran</th>
                        <th>Jenis Kelamin</th>
                        <th>Alamat</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($guru as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $item->nip }}</td>
                            <td>{{ $item->nama_guru }}</td>
                            <td>{{ $item->mapel->nama_mapel ?? $item->id_mapel }}</td>
                            <td>{{ $item->jenis_kelamin }}</td>
                            <td>{{ $item->alamat }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">Belum ada data guru.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="diagram-title">
        DIAGRAM KEHADIRAN
    </div>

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

                <div class="chart-name">
                    {{ $item->nama_guru }}
                </div>
            </div>
        @empty
            <p>Belum ada data kehadiran.</p>
        @endforelse
    </div>

    <button class="guru-next" type="button">
        LANJUT
    </button>

</div>
@endsection
