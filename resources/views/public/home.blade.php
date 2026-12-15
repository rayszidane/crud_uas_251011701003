@extends('layouts.app')

@section('title', 'Home - RS Harapan Sehat')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body p-4 p-md-5">
        <span class="badge text-bg-primary mb-2">RS Harapan Sehat</span>
        <h1 class="h3 fw-bold mb-3">Sistem Informasi Kunjungan & Rekam Medis</h1>
        <p class="text-muted mb-4">
            RS Harapan Sehat melayani pemeriksaan keluhan umum rawat jalan serta pencatatan data kunjungan pasien yang rapi untuk mendukung informasi layanan dan administrasi medis.
        </p>
        <a href="{{ route('public.rekam-medis') }}" class="btn btn-primary">Lihat Data Rekam Medis</a>
    </div>
</div>
@endsection