
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Data Siswa
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <form action="{{ route('siswa.update', $siswa->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <x-input-label for="nama" value="Nama Siswa" />
                            <x-text-input
                                id="nama"
                                name="nama"
                                type="text"
                                class="mt-1 block w-full"
                                :value="old('nama', $siswa->nama)"
                                required
                            />
                            <x-input-error :messages="$errors->get('nama')" class="mt-2" />
                        </div>

                        <div class="mb-4">
                            <x-input-label for="kelas" value="Kelas" />
                            <x-text-input
                                id="kelas"
                                name="kelas"
                                type="text"
                                class="mt-1 block w-full"
                                :value="old('kelas', $siswa->kelas)"
                                required
                            />
                            <x-input-error :messages="$errors->get('kelas')" class="mt-2" />
                        </div>

                        <div class="mb-4">
                            <x-input-label for="jurusan" value="Jurusan" />
                            <x-text-input
                                id="jurusan"
                                name="jurusan"
                                type="text"
                                class="mt-1 block w-full"
                                :value="old('jurusan', $siswa->jurusan)"
                                required
                            />
                            <x-input-error :messages="$errors->get('jurusan')" class="mt-2" />
                        </div>

                        <div class="mb-4">
                            <x-input-label for="jenis_kelamin" value="Jenis Kelamin" />

                            <select
                                id="jenis_kelamin"
                                name="jenis_kelamin"
                                class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                                required
                            >
                                <option value="Laki-laki" {{ old('jenis_kelamin', $siswa->jenis_kelamin) == 'Laki-laki' ? 'selected' : '' }}>
                                    Laki-laki
                                </option>
                                <option value="Perempuan" {{ old('jenis_kelamin', $siswa->jenis_kelamin) == 'Perempuan' ? 'selected' : '' }}>
                                    Perempuan
                                </option>
                            </select>

                            <x-input-error :messages="$errors->get('jenis_kelamin')" class="mt-2" />
                        </div>

                        <div class="mb-6">
                            <x-input-label for="no_hp" value="Nomor HP" />
                            <x-text-input
                                id="no_hp"
                                name="no_hp"
                                type="text"
                                class="mt-1 block w-full"
                                :value="old('no_hp', $siswa->no_hp)"
                            />
                            <x-input-error :messages="$errors->get('no_hp')" class="mt-2" />
                        </div>

                        <div class="flex items-center gap-3">
                            <x-primary-button>
                                Simpan Perubahan
                            </x-primary-button>

                            <a href="{{ route('siswa.index') }}"
                               class="px-4 py-2 bg-white border border-gray-300 rounded-md text-sm text-gray-700 hover:bg-gray-50">
                                Batal
                            </a>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>
