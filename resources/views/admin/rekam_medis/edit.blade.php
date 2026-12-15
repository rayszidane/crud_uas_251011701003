@extends('layouts.admin')

@section('title', 'Edit Data Rekam Medis')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <h4 class="fw-bold mb-3">Edit Data Rekam Medis Pasien</h4>

                <form action="{{ route('rekam-medis.update', $item->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">ID Pasien <span class="text-danger">*</span></label>
                            <input type="text" name="id_pasien" value="{{ old('id_pasien', $item->id_pasien) }}" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Tanggal Kunjungan <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal_kunjungan" value="{{ old('tanggal_kunjungan', $item->tanggal_kunjungan) }}" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Nama Pasien <span class="text-danger">*</span></label>
                            <input type="text" name="nama_pasien" value="{{ old('nama_pasien', $item->nama_pasien) }}" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Dokter <span class="text-danger">*</span></label>
                            <input type="text" name="dokter" value="{{ old('dokter', $item->dokter) }}" class="form-control" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Diagnosa <span class="text-danger">*</span></label>
                            <input type="text" name="diagnosa" value="{{ old('diagnosa', $item->diagnosa) }}" class="form-control" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Ganti Gambar (Opsional)</label>
                            <input type="file" name="gambar" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                            @if($item->gambar)
                                <div class="mt-2">
                                    <img src="{{ asset('storage/' . $item->gambar) }}" alt="{{ $item->nama_pasien }}" class="thumb-img">
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="mt-4 d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Update Data</button>
                        <a href="{{ route('rekam-medis.index') }}" class="btn btn-secondary">Kembali</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection