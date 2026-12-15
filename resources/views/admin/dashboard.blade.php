@extends('layouts.admin')

@section('title', 'Dashboard Admin - RS Harapan Sehat')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body p-4 p-md-5">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
            <span class="badge text-bg-primary px-3 py-2">Panel Administrasi</span>
            <small class="text-muted">RS Harapan Sehat · Sistem Informasi Rekam Medis</small>
        </div>

        <h1 class="h3 fw-bold mb-2">Dashboard</h1>
        <p class="fw-semibold text-primary mb-3">welcome to page admin</p>

        <p class="text-muted mb-4">
            Halaman ini merupakan pusat kendali administrasi untuk memantau dan mengelola data kunjungan serta rekam medis pasien secara tertib, akurat, dan terstruktur.
        </p>

        <hr class="my-4 text-secondary-subtle">

        <div class="row g-3 small text-muted">
            <div class="col-md-6">
                <div class="p-3 bg-light rounded-3 border">
                    <div class="fw-semibold text-dark mb-1">Pengelolaan Data Pasien</div>
                    <span>Gunakan menu <strong>Kelola Data Pasien</strong> pada sidebar untuk menambah, memperbarui, melihat detail, menghapus, atau mengunduh laporan data rekam medis.</span>
                </div>
            </div>
            <div class="col-md-6">
                <div class="p-3 bg-light rounded-3 border">
                    <div class="fw-semibold text-dark mb-1">Keamanan Sesi Admin</div>
                    <span>Pastikan Anda menekan tombol <strong>Logout</strong> di bagian kanan atas setelah selesai menggunakan panel administrasi.</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection