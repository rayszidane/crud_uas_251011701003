@extends('layouts.app')

@section('title', 'Data Rekam Medis Pasien')

@section('content')
<div class="p-4 p-md-5 mb-4 bg-white rounded-3 border">
    <div class="row align-items-center g-3">
        <div class="col-lg-8">
            <span class="badge text-bg-primary mb-2">Informasi Rekam Medis</span>
            <h1 class="h3 fw-bold mb-2">Data Kunjungan & Rekam Medis Pasien</h1>
            <p class="text-muted mb-0">
                Daftar data kunjungan pasien, diagnosa keluhan umum, dokter pemeriksa, serta tanggal kunjungan. Total data tercatat: <strong>{{ $totalPasien }}</strong>.
            </p>
        </div>
        <div class="col-lg-4">
            <form action="{{ route('public.rekam-medis') }}" method="GET" class="d-flex gap-2">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari ID, nama, diagnosa, dokter...">
                <button type="submit" class="btn btn-primary">Cari</button>
            </form>
        </div>
    </div>
</div>

<div class="row g-4">
    @forelse($items as $item)
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 border-0 shadow-sm">
                @if($item->gambar)
                    <img src="{{ asset('storage/' . $item->gambar) }}" class="card-img-top" alt="{{ $item->nama_pasien }}" style="height: 180px; object-fit: cover;">
                @else
                    <div class="bg-light d-flex align-items-center justify-content-center text-muted border-bottom" style="height: 180px;">
                        <span>ID Pasien: {{ $item->id_pasien }}</span>
                    </div>
                @endif
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <span class="badge text-bg-secondary">{{ $item->id_pasien }}</span>
                        <small class="text-muted">{{ \Carbon\Carbon::parse($item->tanggal_kunjungan)->translatedFormat('d M Y') }}</small>
                    </div>
                    <h5 class="card-title fw-bold mb-1">{{ $item->nama_pasien }}</h5>
                    <p class="card-text text-dark mb-2"><strong>Diagnosa:</strong> {{ $item->diagnosa }}</p>
                    <p class="card-text small text-muted mb-0"><strong>Dokter:</strong> {{ $item->dokter }}</p>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-light border text-center">Belum ada data rekam medis yang sesuai.</div>
        </div>
    @endforelse
</div>

<div class="mt-4">
    {{ $items->links() }}
</div>
@endsection