@extends('layouts.admin')

@section('title', 'Kelola Data Rekam Medis Pasien')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h3 class="fw-bold mb-0">Data Rekam Medis Pasien</h3>
        <small class="text-muted">Manajemen data CRUD & laporan PDF</small>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('rekam-medis.pdf') }}" class="btn btn-outline-danger">Export PDF</a>
        <a href="{{ route('rekam-medis.create') }}" class="btn btn-primary">+ Tambah Data</a>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table id="tabelRekamMedis" class="table table-striped table-hover align-middle w-100">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>ID Pasien</th>
                        <th>Gambar</th>
                        <th>Nama Pasien</th>
                        <th>Diagnosa</th>
                        <th>Dokter</th>
                        <th>Tanggal Kunjungan</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($rekamMedis as $i => $row)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td><strong>{{ $row->id_pasien }}</strong></td>
                            <td>
                                @if($row->gambar)
                                    <img src="{{ asset('storage/' . $row->gambar) }}" alt="{{ $row->nama_pasien }}" class="thumb-img">
                                @else
                                    <span class="badge text-bg-light border text-muted">Tidak ada</span>
                                @endif
                            </td>
                            <td>{{ $row->nama_pasien }}</td>
                            <td>{{ $row->diagnosa }}</td>
                            <td>{{ $row->dokter }}</td>
                            <td>{{ $row->tanggal_kunjungan }}</td>
                            <td class="text-center">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('rekam-medis.show', $row->id) }}" class="btn btn-sm btn-info text-white">Detail</a>
                                    <a href="{{ route('rekam-medis.edit', $row->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                    <form action="{{ route('rekam-medis.destroy', $row->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(function () {
        $('#tabelRekamMedis').DataTable({
            pageLength: 10,
            language: {
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                paginate: {
                    previous: "Sebelumnya",
                    next: "Berikutnya"
                },
                emptyTable: "Belum ada data rekam medis"
            }
        });
    });
</script>
@endpush