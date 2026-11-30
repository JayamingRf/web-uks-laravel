<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Siswa;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class KunjunganController extends Controller
{
    public function index(): View
    {
        $kunjunganList = Kunjungan::with(['siswa', 'obat'])
            ->orderByDesc('tanggal_kunjungan')
            ->orderByDesc('id')
            ->paginate(10);

        $ringkasan = [
            'total_kunjungan' => Kunjungan::count(),
            'kunjungan_hari_ini' => Kunjungan::whereDate('tanggal_kunjungan', today())->count(),
            'total_siswa' => Siswa::count(),
            'obat_menipis' => Obat::where('jumlah_stok', '<=', 10)->count(),
        ];

        return view('kunjungan.index', compact('kunjunganList', 'ringkasan'));
    }

    //
    public function create(): View
    {
        $siswaList = Siswa::orderBy('nama')->get();
        $obatList = Obat::orderBy('nama_obat')->get();

        return view('kunjungan.create', compact('siswaList', 'obatList'));
    }

    //
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'siswa_id' => ['required', 'exists:siswa,id'],
            'obat_id' => ['required', 'exists:obat,id'],
            'tanggal_kunjungan' => ['required', 'date'],
            'keluhan' => ['required', 'string', 'max:1000'],
            'jumlah_obat' => ['required', 'integer', 'min:1'],
        ], [
            'siswa_id.required' => 'Siswa yang berkunjung wajib dipilih.',
            'siswa_id.exists' => 'Data siswa yang dipilih tidak ditemukan.',
            'obat_id.required' => 'Obat yang diberikan wajib dipilih.',
            'obat_id.exists' => 'Data obat yang dipilih tidak ditemukan.',
            'tanggal_kunjungan.required' => 'Tanggal kunjungan wajib diisi.',
            'tanggal_kunjungan.date' => 'Format tanggal kunjungan tidak valid.',
            'keluhan.required' => 'Keluhan siswa wajib diisi.',
            'jumlah_obat.required' => 'Jumlah obat yang diberikan wajib diisi.',
            'jumlah_obat.integer' => 'Jumlah obat harus berupa angka bulat.',
            'jumlah_obat.min' => 'Jumlah obat minimal 1.',
        ]);

        DB::transaction(function () use ($validated) {
            $obat = Obat::lockForUpdate()->findOrFail($validated['obat_id']);

            if ($obat->jumlah_stok < $validated['jumlah_obat']) {
                throw ValidationException::withMessages([
                    'jumlah_obat' => "Stok {$obat->nama_obat} tidak mencukupi. Stok tersedia: {$obat->jumlah_stok} {$obat->satuan}.",
                ]);
            }

            Kunjungan::create($validated);
            $obat->decrement('jumlah_stok', $validated['jumlah_obat']);
        });

        return redirect()->route('kunjungan.index')
            ->with('success', 'Data kunjungan UKS berhasil dicatat dan stok obat telah diperbarui.');
    }

    //
    public function show(Kunjungan $kunjungan): View
    {
        $kunjungan->load(['siswa', 'obat']);

        return view('kunjungan.show', compact('kunjungan'));
    }

    public function edit(Kunjungan $kunjungan): View
    {
        $siswaList = Siswa::orderBy('nama')->get();
        $obatList = Obat::orderBy('nama_obat')->get();

        return view('kunjungan.edit', compact('kunjungan', 'siswaList', 'obatList'));
    }

    //
    public function update(Request $request, Kunjungan $kunjungan): RedirectResponse
    {
        $validated = $request->validate([
            'siswa_id' => ['required', 'exists:siswa,id'],
            'obat_id' => ['required', 'exists:obat,id'],
            'tanggal_kunjungan' => ['required', 'date'],
            'keluhan' => ['required', 'string', 'max:1000'],
            'jumlah_obat' => ['required', 'integer', 'min:1'],
        ], [
            'siswa_id.required' => 'Siswa yang berkunjung wajib dipilih.',
            'siswa_id.exists' => 'Data siswa yang dipilih tidak ditemukan.',
            'obat_id.required' => 'Obat yang diberikan wajib dipilih.',
            'obat_id.exists' => 'Data obat yang dipilih tidak ditemukan.',
            'tanggal_kunjungan.required' => 'Tanggal kunjungan wajib diisi.',
            'tanggal_kunjungan.date' => 'Format tanggal kunjungan tidak valid.',
            'keluhan.required' => 'Keluhan siswa wajib diisi.',
            'jumlah_obat.required' => 'Jumlah obat yang diberikan wajib diisi.',
            'jumlah_obat.integer' => 'Jumlah obat harus berupa angka bulat.',
            'jumlah_obat.min' => 'Jumlah obat minimal 1.',
        ]);

        DB::transaction(function () use ($validated, $kunjungan) {
            $obatLama = Obat::lockForUpdate()->findOrFail($kunjungan->obat_id);
            $obatLama->increment('jumlah_stok', $kunjungan->jumlah_obat);

            $obatBaru = ((int) $validated['obat_id'] === (int) $kunjungan->obat_id)
                ? $obatLama
                : Obat::lockForUpdate()->findOrFail($validated['obat_id']);

            $obatBaru->refresh();

            if ($obatBaru->jumlah_stok < $validated['jumlah_obat']) {
                throw ValidationException::withMessages([
                    'jumlah_obat' => "Stok {$obatBaru->nama_obat} tidak mencukupi. Stok tersedia: {$obatBaru->jumlah_stok} {$obatBaru->satuan}.",
                ]);
            }

            $kunjungan->update($validated);
            $obatBaru->decrement('jumlah_stok', $validated['jumlah_obat']);
        });

        return redirect()->route('kunjungan.index')
            ->with('success', 'Data kunjungan UKS berhasil diperbarui dan stok obat telah disesuaikan.');
    }

    //
    public function destroy(Kunjungan $kunjungan): RedirectResponse
    {
        DB::transaction(function () use ($kunjungan) {
            $obat = Obat::lockForUpdate()->find($kunjungan->obat_id);
            if ($obat) {
                $obat->increment('jumlah_stok', $kunjungan->jumlah_obat);
            }
            $kunjungan->delete();
        });

        return redirect()->route('kunjungan.index')
            ->with('success', 'Data kunjungan berhasil dihapus dan stok obat dikembalikan.');
    }

    //
    public function exportPdf(): Response
    {
        $kunjunganList = Kunjungan::with(['siswa', 'obat'])
            ->orderByDesc('tanggal_kunjungan')
            ->orderByDesc('id')
            ->get();

        $pdf = Pdf::loadView('pdf.kunjungan', [
            'kunjunganList' => $kunjunganList,
            'totalObatKeluar' => $kunjunganList->sum('jumlah_obat'),
            'dicetakOleh' => auth()->user()?->name ?? 'Petugas UKS',
            'tanggalCetak' => now(),
        ])->setPaper('a4', 'landscape');

        return $pdf->download('laporan-kunjungan-uks-' . now()->format('Y-m-d') . '.pdf');
    }
}
