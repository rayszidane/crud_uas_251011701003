<?php

namespace App\Http\Controllers;

use App\Models\RekamMedis;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class RekamMedisController extends Controller
{
    public function publicIndex(Request $request)
    {
        $query = RekamMedis::query();

        if ($request->filled('search')) {
            $keyword = $request->search;
            $query->where(function ($q) use ($keyword) {
                $q->where('id_pasien', 'like', "%{$keyword}%")
                  ->orWhere('nama_pasien', 'like', "%{$keyword}%")
                  ->orWhere('diagnosa', 'like', "%{$keyword}%")
                  ->orWhere('dokter', 'like', "%{$keyword}%");
            });
        }

        $items = $query->orderByDesc('tanggal_kunjungan')->paginate(6)->withQueryString();
        $totalPasien = RekamMedis::count();

        return view('public.index', compact('items', 'totalPasien'));
    }

    public function index()
    {
        $rekamMedis = RekamMedis::orderByDesc('tanggal_kunjungan')->get();
        return view('admin.rekam_medis.index', compact('rekamMedis'));
    }

    public function create()
    {
        return view('admin.rekam_medis.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_pasien'         => ['required', 'string', 'max:50', 'unique:rekam_medis,id_pasien'],
            'gambar'            => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'nama_pasien'       => ['required', 'string', 'max:120'],
            'diagnosa'          => ['required', 'string', 'max:255'],
            'dokter'            => ['required', 'string', 'max:120'],
            'tanggal_kunjungan' => ['required', 'date'],
        ]);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('rekam-medis', 'public');
        }

        RekamMedis::create($validated);

        return redirect()->route('rekam-medis.index')
            ->with('success', 'Data rekam medis pasien berhasil ditambahkan.');
    }

    public function show(RekamMedis $rekam_medi)
    {
        return view('admin.rekam_medis.show', ['item' => $rekam_medi]);
    }

    public function edit(RekamMedis $rekam_medi)
    {
        return view('admin.rekam_medis.edit', ['item' => $rekam_medi]);
    }

    public function update(Request $request, RekamMedis $rekam_medi)
    {
        $validated = $request->validate([
            'id_pasien'         => ['required', 'string', 'max:50', 'unique:rekam_medis,id_pasien,' . $rekam_medi->id],
            'gambar'            => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'nama_pasien'       => ['required', 'string', 'max:120'],
            'diagnosa'          => ['required', 'string', 'max:255'],
            'dokter'            => ['required', 'string', 'max:120'],
            'tanggal_kunjungan' => ['required', 'date'],
        ]);

        if ($request->hasFile('gambar')) {
            if ($rekam_medi->gambar && Storage::disk('public')->exists($rekam_medi->gambar)) {
                Storage::disk('public')->delete($rekam_medi->gambar);
            }
            $validated['gambar'] = $request->file('gambar')->store('rekam-medis', 'public');
        }

        $rekam_medi->update($validated);

        return redirect()->route('rekam-medis.index')
            ->with('success', 'Data rekam medis pasien berhasil diperbarui.');
    }

    public function destroy(RekamMedis $rekam_medi)
    {
        if ($rekam_medi->gambar && Storage::disk('public')->exists($rekam_medi->gambar)) {
            Storage::disk('public')->delete($rekam_medi->gambar);
        }

        $rekam_medi->delete();

        return redirect()->route('rekam-medis.index')
            ->with('success', 'Data rekam medis pasien berhasil dihapus.');
    }

    public function exportPdf()
    {
        $rekamMedis = RekamMedis::orderByDesc('tanggal_kunjungan')->get();
        $pdf = Pdf::loadView('admin.rekam_medis.pdf', compact('rekamMedis'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('laporan-rekam-medis-pasien.pdf');
    }
}