
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Kunjungan
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <h3 class="text-lg font-semibold mb-6">
                        Form Edit Kunjungan
                    </h3>

                    <form action="{{ route('kunjungan.update', $kunjungan->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        {{-- Pilih Siswa --}}
                        <div class="mb-4">
                            <label for="siswa_id" class="block font-medium text-sm text-gray-700 mb-1">
                                Nama Siswa
                            </label>

                            <select name="siswa_id" id="siswa_id"
                                class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">-- Pilih Siswa --</option>

                                @foreach ($siswaList as $siswa)
                                    <option value="{{ $siswa->id }}"
                                        {{ old('siswa_id', $kunjungan->siswa_id) == $siswa->id ? 'selected' : '' }}>
                                        {{ $siswa->nama }} - {{ $siswa->kelas }}
                                    </option>
                                @endforeach
                            </select>

                            @error('siswa_id')
                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Pilih Obat --}}
                        <div class="mb-4">
                            <label for="obat_id" class="block font-medium text-sm text-gray-700 mb-1">
                                Obat
                            </label>

                            <select name="obat_id" id="obat_id"
                                class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">-- Pilih Obat --</option>

                                @foreach ($obatList as $obat)
                                    <option value="{{ $obat->id }}"
                                        {{ old('obat_id', $kunjungan->obat_id) == $obat->id ? 'selected' : '' }}>
                                        {{ $obat->nama_obat }} (Stok: {{ $obat->jumlah_stok }})
                                    </option>
                                @endforeach
                            </select>

                            @error('obat_id')
                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Tanggal Kunjungan --}}
                        <div class="mb-4">
                            <label for="tanggal_kunjungan" class="block font-medium text-sm text-gray-700 mb-1">
                                Tanggal Kunjungan
                            </label>

                            <input type="date" name="tanggal_kunjungan" id="tanggal_kunjungan"
                                value="{{ old('tanggal_kunjungan', \Carbon\Carbon::parse($kunjungan->tanggal_kunjungan)->format('Y-m-d')) }}"
                                class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">

                            @error('tanggal_kunjungan')
                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Keluhan --}}
                        <div class="mb-4">
                            <label for="keluhan" class="block font-medium text-sm text-gray-700 mb-1">
                                Keluhan
                            </label>

                            <textarea name="keluhan" id="keluhan" rows="3"
                                class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                placeholder="Masukkan keluhan siswa">{{ old('keluhan', $kunjungan->keluhan) }}</textarea>

                            @error('keluhan')
                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Jumlah Obat --}}
                        <div class="mb-6">
                            <label for="jumlah_obat" class="block font-medium text-sm text-gray-700 mb-1">
                                Jumlah Obat
                            </label>

                            <input type="number" name="jumlah_obat" id="jumlah_obat"
                                value="{{ old('jumlah_obat', $kunjungan->jumlah_obat) }}"
                                min="1"
                                class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                placeholder="Masukkan jumlah obat">

                            @error('jumlah_obat')
                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Tombol --}}
                        <div class="flex items-center gap-2">
                            <a href="{{ route('kunjungan.index') }}"
                                class="px-4 py-2 bg-white border border-gray-300 rounded-md text-sm font-semibold text-gray-700 hover:bg-gray-50">
                                Kembali
                            </a>

                            <button type="submit"
                                class="px-4 py-2 bg-gray-800 rounded-md text-sm font-semibold text-white hover:bg-gray-700">
                                Update
                            </button>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>
