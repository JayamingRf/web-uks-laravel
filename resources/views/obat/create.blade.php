
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Tambah Obat
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <form action="{{ route('obat.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-4">
                            <x-input-label for="nama_obat" value="Nama Obat" />
                            <x-text-input
                                id="nama_obat"
                                name="nama_obat"
                                type="text"
                                class="mt-1 block w-full"
                                :value="old('nama_obat')"
                                required
                            />
                            <x-input-error :messages="$errors->get('nama_obat')" class="mt-2" />
                        </div>

                        <div class="mb-4">
                            <x-input-label for="kategori" value="Kategori" />
                            <x-text-input
                                id="kategori"
                                name="kategori"
                                type="text"
                                class="mt-1 block w-full"
                                :value="old('kategori')"
                                required
                            />
                            <x-input-error :messages="$errors->get('kategori')" class="mt-2" />
                        </div>

                        <div class="mb-4">
                            <x-input-label for="jumlah_stok" value="Jumlah Stok" />
                            <x-text-input
                                id="jumlah_stok"
                                name="jumlah_stok"
                                type="number"
                                min="0"
                                class="mt-1 block w-full"
                                :value="old('jumlah_stok')"
                                required
                            />
                            <x-input-error :messages="$errors->get('jumlah_stok')" class="mt-2" />
                        </div>

                        <div class="mb-4">
                            <x-input-label for="satuan" value="Satuan" />
                            <x-text-input
                                id="satuan"
                                name="satuan"
                                type="text"
                                class="mt-1 block w-full"
                                :value="old('satuan')"
                                required
                            />
                            <x-input-error :messages="$errors->get('satuan')" class="mt-2" />
                        </div>

                        <div class="mb-4">
                            <x-input-label for="tanggal_kadaluarsa" value="Tanggal Kedaluwarsa" />
                            <x-text-input
                                id="tanggal_kadaluarsa"
                                name="tanggal_kadaluarsa"
                                type="date"
                                class="mt-1 block w-full"
                                :value="old('tanggal_kadaluarsa')"
                            />
                            <x-input-error :messages="$errors->get('tanggal_kadaluarsa')" class="mt-2" />
                        </div>

                        <div class="mb-6">
                            <x-input-label for="foto" value="Foto Obat (Opsional)" />
                            <input
                                id="foto"
                                name="foto"
                                type="file"
                                accept="image/*"
                                class="mt-1 block w-full"
                            />
                            <x-input-error :messages="$errors->get('foto')" class="mt-2" />
                        </div>

                        <div class="flex items-center gap-3">
                            <x-primary-button>
                                Simpan
                            </x-primary-button>

                            <a href="{{ route('obat.index') }}"
                               class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50">
                                Kembali
                            </a>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
