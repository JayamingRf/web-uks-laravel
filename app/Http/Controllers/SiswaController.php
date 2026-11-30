<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class SiswaController extends Controller
{
    public function index(): View
    {
        $siswaList = Siswa::withCount('kunjungan')
            ->orderBy('nama')
            ->paginate(10);

        return view('siswa.index', compact('siswaList'));
    }

    //
    public function create(): View
    {
        return view('siswa.create');
    }


    //
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'kelas' => ['required', 'string', 'max:100'],
            'jurusan' => ['required', 'string', 'max:100'],
            'jenis_kelamin' => ['required', 'in:Laki-laki,Perempuan'],
            'no_hp' => ['nullable', 'string', 'max:25'],
        ], [
            'nama.required' => 'Nama lengkap siswa wajib diisi.',
            'kelas.required' => 'Kelas siswa wajib diisi.',
            'jurusan.required' => 'Jurusan siswa wajib diisi.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
            'jenis_kelamin.in' => 'Jenis kelamin harus Laki-laki atau Perempuan.',
        ]);

        Siswa::create($validated);

        return redirect()->route('siswa.index')
            ->with('success', 'Data siswa ' . $validated['nama'] . ' berhasil ditambahkan.');
    }

    //
    public function show(Siswa $siswa): View
    {
        $siswa->load(['kunjungan' => function ($query) {
            $query->with('obat')->orderByDesc('tanggal_kunjungan')->orderByDesc('id');
        }]);

        return view('siswa.show', compact('siswa'));
    }

    //
    public function edit(Siswa $siswa): View
    {
        return view('siswa.edit', compact('siswa'));
    }

    //
    public function update(Request $request, Siswa $siswa): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'kelas' => ['required', 'string', 'max:100'],
            'jurusan' => ['required', 'string', 'max:100'],
            'jenis_kelamin' => ['required', 'in:Laki-laki,Perempuan'],
            'no_hp' => ['nullable', 'string', 'max:25'],
        ], [
            'nama.required' => 'Nama lengkap siswa wajib diisi.',
            'kelas.required' => 'Kelas siswa wajib diisi.',
            'jurusan.required' => 'Jurusan siswa wajib diisi.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
            'jenis_kelamin.in' => 'Jenis kelamin harus Laki-laki atau Perempuan.',
        ]);

        $siswa->update($validated);

        return redirect()->route('siswa.index')
            ->with('success', 'Data siswa ' . $siswa->nama . ' berhasil diperbarui.');
    }

    //
    public function destroy(Siswa $siswa): RedirectResponse
    {
        if ($siswa->kunjungan()->exists()) {
            return redirect()->route('siswa.index')
                ->with('error', 'Siswa ' . $siswa->nama . ' tidak dapat dihapus karena masih memiliki riwayat kunjungan UKS.');
        }

        $nama = $siswa->nama;
        $siswa->delete();

        return redirect()->route('siswa.index')
            ->with('success', 'Data siswa ' . $nama . ' berhasil dihapus.');
    }

    //
    public function exportPdf(): Response
    {
        $siswaList = Siswa::withCount('kunjungan')->orderBy('nama')->get();

        $pdf = Pdf::loadView('pdf.siswa', [
            'siswaList' => $siswaList,
            'dicetakOleh' => auth()->user()?->name ?? 'Petugas UKS',
            'tanggalCetak' => now(),
        ])->setPaper('a4', 'portrait');

        return $pdf->download('laporan-data-siswa-uks-' . now()->format('Y-m-d') . '.pdf');
    }
}
