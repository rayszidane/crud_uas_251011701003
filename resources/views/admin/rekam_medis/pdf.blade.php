<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Rekam Medis Pasien</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #222; }
        h2 { margin-bottom: 4px; }
        p { margin-top: 0; color: #555; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #444; padding: 6px 8px; text-align: left; }
        th { background-color: #efefef; }
    </style>
</head>
<body>
    <h2>Laporan Data Rekam Medis Pasien</h2>
    <p>Dicetak pada: {{ now()->format('d-m-Y H:i') }}</p>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>ID Pasien</th>
                <th>Nama Pasien</th>
                <th>Diagnosa</th>
                <th>Dokter</th>
                <th>Tanggal Kunjungan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($rekamMedis as $i => $row)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $row->id_pasien }}</td>
                    <td>{{ $row->nama_pasien }}</td>
                    <td>{{ $row->diagnosa }}</td>
                    <td>{{ $row->dokter }}</td>
                    <td>{{ $row->tanggal_kunjungan }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align:center;">Tidak ada data</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>