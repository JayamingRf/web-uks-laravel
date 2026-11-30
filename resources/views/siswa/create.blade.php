
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Tambah Data Siswa
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <h3 class="text-lg font-medium text-gray-900">
                        Formulir Siswa
                    </h3>

                    <p class="text-sm text-gray-600 mt-1 mb-6">
                        Masukkan informasi siswa UKS.
                    </p>

                    <form action="{{ route('siswa.store') }}" method="POST">
                        @csrf

                        <!-- Nama -->
                        <div class="mb-4">
                            <x-input-label for="nama" value="Nama Lengkap" />

                            <x-text-input
                                id="nama"
                                name="nama"
                                type="text"
                                class="mt-1 block w-full"
                                :value="old('nama')"
                                placeholder="Masukkan nama siswa"
                                required
                            />

                            <x-input-error :messages="$errors->get('nama')" class="mt-2" />
                        </div>

                        <!-- Kelas -->
                        <div class="mb-4">
                            <x-input-label for="kelas" value="Kelas" />

                            <x-text-input
                                id="kelas"
                                name="kelas"
                                type="text"
                                class="mt-1 block w-full"
                                :value="old('kelas')"
                                placeholder="Contoh: XI PPLG 1"
                                required
                            />

                            <x-input-error :messages="$errors->get('kelas')" class="mt-2" />
                        </div>

                        <!-- Jurusan -->
                        <div class="mb-4">
                            <x-input-label for="jurusan" value="Jurusan" />

                            <x-text-input
                                id="jurusan"
                                name="jurusan"
                                type="text"
                                class="mt-1 block w-full"
                                :value="old('jurusan')"
                                placeholder="Contoh: PPLG"
                                required
                            />

                            <x-input-error :messages="$errors->get('jurusan')" class="mt-2" />
                        </div>

                        <!-- Jenis Kelamin -->
                        <div class="mb-4">
                            <x-input-label for="jenis_kelamin" value="Jenis Kelamin" />

                            <select
                                id="jenis_kelamin"
                                name="jenis_kelamin"
                                class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                                required
                            >
                                <option value="">-- Pilih Jenis Kelamin --</option>

                                <option value="Laki-laki"
                                    {{ old('jenis_kelamin') == 'Laki-laki' ? 'selected' : '' }}>
                                    Laki-laki
                                </option>

                                <option value="Perempuan"
                                    {{ old('jenis_kelamin') == 'Perempuan' ? 'selected' : '' }}>
                                    Perempuan
                                </option>
                            </select>

                            <x-input-error :messages="$errors->get('jenis_kelamin')" class="mt-2" />
                        </div>

                        <!-- Nomor HP -->
                        <div class="mb-6">
                            <x-input-label for="no_hp" value="Nomor HP (Opsional)" />

                            <x-text-input
                                id="no_hp"
                                name="no_hp"
                                type="text"
                                class="mt-1 block w-full"
                                :value="old('no_hp')"
                                placeholder="Masukkan nomor HP"
                            />

                            <x-input-error :messages="$errors->get('no_hp')" class="mt-2" />
                        </div>

                        <!-- Tombol -->
                        <div class="flex items-center gap-3">
                            <x-primary-button>
                                Simpan Siswa
                            </x-primary-button>

                            <a href="{{ route('siswa.index') }}"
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
