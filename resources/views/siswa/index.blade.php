<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Data Siswa
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 p-4 bg-white border-l-4 border-green-500 shadow-sm sm:rounded-lg text-sm text-gray-700">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-4 p-4 bg-white border-l-4 border-red-500 shadow-sm sm:rounded-lg text-sm text-gray-700">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    {{-- Header Card: Kiri Judul, Kanan Tombol --}}
                    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
                        <div class="text-left">
                            <h3 class="text-lg font-semibold text-gray-900">
                                Daftar Siswa
                            </h3>
                            <p class="mt-1 text-sm text-gray-600">
                                Total data: {{ $siswaList->total() }} siswa
                            </p>
                        </div>

                        <div class="flex items-center gap-2">
                            <a href="{{ route('siswa.pdf') }}"
                               class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition">
                                Export PDF
                            </a>

                            <a href="{{ route('siswa.create') }}"
                               class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition">
                                Tambah Siswa
                            </a>
                        </div>
                    </div>

                    {{-- Tabel Full Width --}}
                    <div class="w-full overflow-x-auto border border-gray-200 rounded-lg">
                        <table class="w-full table-auto border-collapse text-sm">
                            <thead class="bg-gray-50 border-b border-gray-200">
                                <tr>
                                    <th class="px-4 py-3 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                        No
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                        Nama
                                    </th>
                                    <th class="px-4 py-3 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                        Kelas
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                        Jurusan
                                    </th>
                                    <th class="px-4 py-3 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                        Jenis Kelamin
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                        No. HP
                                    </th>
                                    <th class="px-4 py-3 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                        Kunjungan
                                    </th>
                                    <th class="px-6 py-3 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                        Aksi
                                    </th>
                                </tr>
                            </thead>

                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse ($siswaList as $siswa)
                                    <tr class="hover:bg-gray-50 transition">
                                        <td class="px-4 py-4 whitespace-nowrap text-center text-gray-700">
                                            {{ $siswaList->firstItem() + $loop->index }}
                                        </td>

                                        <td class="px-6 py-4 whitespace-nowrap text-left font-medium text-gray-900">
                                            {{ $siswa->nama }}
                                        </td>

                                        <td class="px-4 py-4 whitespace-nowrap text-center text-gray-700">
                                            {{ $siswa->kelas }}
                                        </td>

                                        <td class="px-6 py-4 whitespace-nowrap text-left text-gray-700">
                                            {{ $siswa->jurusan }}
                                        </td>

                                        <td class="px-4 py-4 whitespace-nowrap text-center text-gray-700">
                                            {{ $siswa->jenis_kelamin }}
                                        </td>

                                        <td class="px-6 py-4 whitespace-nowrap text-left text-gray-700">
                                            {{ $siswa->no_hp ?? '-' }}
                                        </td>

                                        <td class="px-4 py-4 whitespace-nowrap text-center text-gray-700">
                                            {{ $siswa->kunjungan_count }} kali
                                        </td>

                                        <td class="px-6 py-4 whitespace-nowrap text-center">
                                            <div class="flex items-center justify-center gap-3">
                                                <a href="{{ route('siswa.edit', $siswa->id) }}"
                                                   class="text-indigo-600 hover:text-indigo-900 font-medium">
                                                    Edit
                                                </a>

                                                <form action="{{ route('siswa.destroy', $siswa->id) }}"
                                                      method="POST"
                                                      class="inline"
                                                      onsubmit="return confirm('Yakin ingin menghapus siswa ini?')">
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
                                        <td colspan="8" class="px-6 py-8 text-center text-gray-500">
                                            Belum ada data siswa.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-6">
                        {{ $siswaList->links() }}
                    </div>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>