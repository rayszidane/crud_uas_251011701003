@extends('layouts.app')

@section('title', 'Profil - RS Harapan Sehat')

@section('content')
<div class="row g-4">
    <div class="col-md-6">
        <div class="card h-100 border-0 shadow-sm">
            <div class="card-body p-4">
                <span class="badge text-bg-primary mb-2">Profil Singkat</span>
                <h4 class="fw-bold mb-3">RS Harapan Sehat</h4>
                <p class="text-muted mb-0">
                    Fasilitas pelayanan kesehatan umum yang berfokus pada pemeriksaan rawat jalan, konsultasi dokter umum, serta pengelolaan rekam medis pasien secara terstruktur dan akurat.
                </p>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card h-100 border-0 shadow-sm">
            <div class="card-body p-4">
                <span class="badge text-bg-success mb-2">Hubungi Kami</span>
                <h4 class="fw-bold mb-3">Kontak & Layanan</h4>
                <p class="mb-2"><strong>Alamat:</strong> Jl. Sehat Sentosa No. 12, Tangerang Selatan</p>
                <p class="mb-2"><strong>Telepon:</strong> (021) 555-0193</p>
                <p class="mb-2"><strong>Email:</strong> info@rsharapansehat.local</p>
                <p class="mb-0 text-muted small">Jam Pelayanan: Senin - Sabtu (08.00 - 20.00 WIB)</p>
            </div>
        </div>
    </div>
</div>
@endsection