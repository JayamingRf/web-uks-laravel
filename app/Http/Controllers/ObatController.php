<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ObatController extends Controller
{
    public function index(): View
    {
        $obatList = Obat::withCount('kunjungan')
            ->orderBy('nama_obat')
            ->paginate(10);

        return view('obat.index', compact('obatList'));
    }

    //
    public function create(): View
    {
        return view('obat.create');
    }

    //
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_obat' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'string', 'max:100'],
            'jumlah_stok' => ['required', 'integer', 'min:0'],
            'satuan' => ['required', 'string', 'max:50'],
            'tanggal_kadaluarsa' => ['nullable', 'date'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'nama_obat.required' => 'Nama obat atau perlengkapan wajib diisi.',
            'kategori.required' => 'Kategori obat wajib diisi.',
            'jumlah_stok.required' => 'Jumlah stok wajib diisi.',
            'jumlah_stok.integer' => 'Jumlah stok harus berupa angka bulat.',
            'jumlah_stok.min' => 'Jumlah stok tidak boleh kurang dari 0.',
            'satuan.required' => 'Satuan obat wajib diisi.',
            'tanggal_kadaluarsa.date' => 'Format tanggal kadaluarsa tidak valid.',
            'foto.image' => 'Berkas foto obat harus berupa gambar.',
            'foto.mimes' => 'Format foto obat harus JPG, JPEG, PNG, atau WEBP.',
            'foto.max' => 'Ukuran foto obat maksimal 2 MB.',
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('obat', 'public');
        }

        Obat::create($validated);

        return redirect()->route('obat.index')
            ->with('success', 'Data obat ' . $validated['nama_obat'] . ' berhasil ditambahkan.');
    }

    //
    public function show(Obat $obat): View
    {
        $obat->load(['kunjungan' => function ($query) {
            $query->with('siswa')->orderByDesc('tanggal_kunjungan')->orderByDesc('id');
        }]);

        return view('obat.show', compact('obat'));
    }

    //
    public function edit(Obat $obat): View
    {
        return view('obat.edit', compact('obat'));
    }

    //
    public function update(Request $request, Obat $obat): RedirectResponse
    {
        $validated = $request->validate([
            'nama_obat' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'string', 'max:100'],
            'jumlah_stok' => ['required', 'integer', 'min:0'],
            'satuan' => ['required', 'string', 'max:50'],
            'tanggal_kadaluarsa' => ['nullable', 'date'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'hapus_foto' => ['nullable', 'boolean'],
        ], [
            'nama_obat.required' => 'Nama obat atau perlengkapan wajib diisi.',
            'kategori.required' => 'Kategori obat wajib diisi.',
            'jumlah_stok.required' => 'Jumlah stok wajib diisi.',
            'jumlah_stok.integer' => 'Jumlah stok harus berupa angka bulat.',
            'jumlah_stok.min' => 'Jumlah stok tidak boleh kurang dari 0.',
            'satuan.required' => 'Satuan obat wajib diisi.',
            'tanggal_kadaluarsa.date' => 'Format tanggal kadaluarsa tidak valid.',
            'foto.image' => 'Berkas foto obat harus berupa gambar.',
            'foto.mimes' => 'Format foto obat harus JPG, JPEG, PNG, atau WEBP.',
            'foto.max' => 'Ukuran foto obat maksimal 2 MB.',
        ]);

        unset($validated['hapus_foto']);

        if ($request->boolean('hapus_foto') && $obat->foto) {
            Storage::disk('public')->delete($obat->foto);
            $validated['foto'] = null;
        }

        if ($request->hasFile('foto')) {
            if ($obat->foto) {
                Storage::disk('public')->delete($obat->foto);
            }
            $validated['foto'] = $request->file('foto')->store('obat', 'public');
        }

        $obat->update($validated);

        return redirect()->route('obat.index')
            ->with('success', 'Data obat ' . $obat->nama_obat . ' berhasil diperbarui.');
    }

    //
    public function destroy(Obat $obat): RedirectResponse
    {
        if ($obat->kunjungan()->exists()) {
            return redirect()->route('obat.index')
                ->with('error', 'Obat ' . $obat->nama_obat . ' tidak dapat dihapus karena masih tercatat pada riwayat kunjungan UKS.');
        }

        $nama = $obat->nama_obat;

        if ($obat->foto) {
            Storage::disk('public')->delete($obat->foto);
        }

        $obat->delete();

        return redirect()->route('obat.index')
            ->with('success', 'Data obat ' . $nama . ' berhasil dihapus.');
    }

    //
    public function exportPdf(): Response
    {
        $obatList = Obat::orderBy('nama_obat')->get();

        $pdf = Pdf::loadView('pdf.obat', [
            'obatList' => $obatList,
            'dicetakOleh' => auth()->user()?->name ?? 'Petugas UKS',
            'tanggalCetak' => now(),
        ])->setPaper('a4', 'portrait');

        return $pdf->download('laporan-stok-obat-uks-' . now()->format('Y-m-d') . '.pdf');
    }
}
