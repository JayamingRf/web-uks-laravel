
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard UKS
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                <div class="bg-white p-6 rounded-lg shadow">
                    <h3 class="text-gray-500">Total Kunjungan</h3>
                    <p class="text-3xl font-bold">
                        {{ $totalKunjungan }}
                    </p>
                    <a href="{{ route('kunjungan.index') }}"
                       class="text-sm">
                        Lihat Data Kunjungan →
                    </a>
                </div>

                <div class="bg-white p-6 rounded-lg shadow">
                    <h3 class="text-gray-500">Total Siswa</h3>
                    <p class="text-3xl font-bold">
                        {{ $totalSiswa }}
                    </p>
                    <a href="{{ route('siswa.index') }}"
                       class="text-sm">
                        Lihat Data Siswa →
                    </a>
                </div>

                <div class="bg-white p-6 rounded-lg shadow">
                    <h3 class="text-gray-500">Total Obat</h3>
                    <p class="text-3xl font-bold text-green-600">
                        {{ $totalObat }}
                    </p>
                    <a href="{{ route('obat.index') }}"
                       class="text-green-600 text-sm">
                        Lihat Data Obat →
                    </a>
                </div>


            </div>

        </div>
    </div>
</x-app-layout>
