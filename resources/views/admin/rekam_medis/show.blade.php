@extends('layouts.admin')

@section('title', 'Detail Rekam Medis')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <h4 class="fw-bold mb-3">Detail Rekam Medis Pasien</h4>
                @if($item->gambar)
                    <img src="{{ asset('storage/' . $item->gambar) }}" alt="{{ $item->nama_pasien }}" class="img-thumbnail mb-3" style="max-height: 220px;">
                @endif
                <table class="table table-bordered mb-4">
                    <tr><th width="200">ID Pasien</th><td>{{ $item->id_pasien }}</td></tr>
                    <tr><th>Nama Pasien</th><td>{{ $item->nama_pasien }}</td></tr>
                    <tr><th>Diagnosa</th><td>{{ $item->diagnosa }}</td></tr>
                    <tr><th>Dokter</th><td>{{ $item->dokter }}</td></tr>
                    <tr><th>Tanggal Kunjungan</th><td>{{ $item->tanggal_kunjungan }}</td></tr>
                </table>
                <div class="d-flex gap-2">
                    <a href="{{ route('rekam-medis.edit', $item->id) }}" class="btn btn-warning">Edit</a>
                    <a href="{{ route('rekam-medis.index') }}" class="btn btn-secondary">Kembali</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection