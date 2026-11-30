
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Data Kunjungan
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    {{-- Notifikasi --}}
                    @if (session('success'))
                        <div class="mb-4 text-sm text-green-600">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="mb-4 text-sm text-red-600">
                            {{ session('error') }}
                        </div>
                    @endif

                    {{-- Judul dan Tombol --}}
                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <h3 class="text-lg font-semibold">Daftar Kunjungan</h3>
                            <p class="text-sm text-gray-600">
                                Total: {{ $ringkasan['total_kunjungan'] }} kunjungan
                            </p>
                        </div>

                        <div class="flex gap-2">
                            <a href="{{ route('kunjungan.pdf') }}"
                                class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50">
                                Export PDF
                            </a>

                            <a href="{{ route('kunjungan.create') }}"
                                class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                                Tambah Kunjungan
                            </a>
                        </div>
                    </div>





                    {{-- Ringkasan --}}
                    <div class="flex flex-row gap-4 mb-6">

                        {{-- Total Kunjungan --}}
                        <div class="flex-1 min-w-0 border border-gray-200 rounded-lg p-5">
                            <p class="text-sm text-gray-600">Total Kunjungan</p>
                            <p class="text-2xl font-semibold text-gray-800 mt-2">
                                {{ $ringkasan['total_kunjungan'] }}
                            </p>
                        </div>

                        {{-- Total Siswa --}}
                        <div class="flex-1 min-w-0 border border-gray-200 rounded-lg p-5">
                            <p class="text-sm text-gray-600">Total Siswa</p>
                            <p class="text-2xl font-semibold text-gray-800 mt-2">
                                {{ $ringkasan['total_siswa'] }}
                            </p>
                        </div>

                        {{-- Obat Menipis --}}
                        <div class="flex-1 min-w-0 border border-gray-200 rounded-lg p-5">
                            <p class="text-sm text-gray-600">Obat Menipis</p>
                            <p class="text-2xl font-semibold text-gray-800 mt-2">
                                {{ $ringkasan['obat_menipis'] }}
                            </p>
                        </div>

                    </div>






{{-- Tabel Kunjungan --}}
<div class="w-full overflow-x-auto border border-gray-200 rounded-lg">
    <table class="w-full table-auto border-collapse text-sm">
        <thead class="bg-gray-50 border-b border-gray-200">
            <tr>
                <th class="px-4 py-3 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">
                    No
                </th>
                <th class="px-6 py-3 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">
                    Tanggal
                </th>
                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                    Nama Siswa
                </th>
                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                    Keluhan
                </th>
                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                    Obat
                </th>
                <th class="px-4 py-3 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider whitespace-nowrap">
                    Jumlah Obat
                </th>
                <th class="px-6 py-3 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">
                    Aksi
                </th>
            </tr>
        </thead>

        <tbody class="bg-white divide-y divide-gray-200">
            @forelse ($kunjunganList as $index => $kunjungan)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-4 py-4 whitespace-nowrap text-center text-gray-700">
                        {{ $kunjunganList->firstItem() + $index }}
                    </td>

                    <td class="px-6 py-4 whitespace-nowrap text-center text-gray-700">
                        {{ \Carbon\Carbon::parse($kunjungan->tanggal_kunjungan)->format('d-m-Y') }}
                    </td>

                    <td class="px-6 py-4 whitespace-nowrap text-left font-medium text-gray-900">
                        {{ $kunjungan->siswa->nama ?? '-' }}
                    </td>

                    <td class="px-6 py-4 text-left text-gray-700">
                        {{ $kunjungan->keluhan }}
                    </td>

                    <td class="px-6 py-4 whitespace-nowrap text-left text-gray-700">
                        {{ $kunjungan->obat->nama_obat ?? '-' }}
                    </td>

                    <td class="px-4 py-4 whitespace-nowrap text-center text-gray-700">
                        {{ $kunjungan->jumlah_obat }}
                    </td>

                    <td class="px-6 py-4 whitespace-nowrap text-center">
                        <div class="flex items-center justify-center gap-3">
                            <a href="{{ route('kunjungan.edit', $kunjungan->id) }}"
                               class="text-indigo-600 hover:text-indigo-900 font-medium">
                                Edit
                            </a>

                            <form action="{{ route('kunjungan.destroy', $kunjungan->id) }}"
                                  method="POST"
                                  class="inline"
                                  onsubmit="return confirm('Yakin ingin menghapus kunjungan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="text-red-600 hover:text-red-900 font-medium">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="px-6 py-8 text-center text-gray-500">
                        Belum ada data kunjungan.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
