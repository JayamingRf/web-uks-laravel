<?php

namespace Database\Seeders;

use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'petugas@uks.sch.id'],
            [
                'name' => 'Petugas UKS',
                'password' => Hash::make('password'),
            ]
        );

        $ahmad = Siswa::create([
            'nama' => 'Ahmad Fauzan',
            'kelas' => 'XI PPLG 1',
            'jurusan' => 'PPLG',
            'jenis_kelamin' => 'Laki-laki',
            'no_hp' => null,
        ]);

        $rizky = Siswa::create([
            'nama' => 'Rizky Pratama',
            'kelas' => 'XI PPLG 2',
            'jurusan' => 'PPLG',
            'jenis_kelamin' => 'Laki-laki',
            'no_hp' => null,
        ]);

        $dinda = Siswa::create([
            'nama' => 'Dinda Putri',
            'kelas' => 'XI PPLG 1',
            'jurusan' => 'PPLG',
            'jenis_kelamin' => 'Perempuan',
            'no_hp' => null,
        ]);

        $paracetamol = Obat::create([
            'nama_obat' => 'Paracetamol',
            'kategori' => 'Obat Demam',
            'jumlah_stok' => 50,
            'satuan' => 'tablet',
            'tanggal_kadaluarsa' => '2027-12-31',
        ]);

        $antasida = Obat::create([
            'nama_obat' => 'Antasida',
            'kategori' => 'Obat Maag',
            'jumlah_stok' => 30,
            'satuan' => 'tablet',
            'tanggal_kadaluarsa' => '2027-08-31',
        ]);

        $plester = Obat::create([
            'nama_obat' => 'Plester Luka',
            'kategori' => 'Perlengkapan P3K',
            'jumlah_stok' => 100,
            'satuan' => 'pcs',
            'tanggal_kadaluarsa' => '2028-06-30',
        ]);

        Kunjungan::create([
            'siswa_id' => $ahmad->id,
            'obat_id' => $paracetamol->id,
            'tanggal_kunjungan' => now()->subDays(2)->toDateString(),
            'keluhan' => 'Demam ringan dan pusing setelah upacara bendera',
            'jumlah_obat' => 2,
        ]);

        Kunjungan::create([
            'siswa_id' => $dinda->id,
            'obat_id' => $antasida->id,
            'tanggal_kunjungan' => now()->subDay()->toDateString(),
            'keluhan' => 'Nyeri ulu hati karena belum sarapan',
            'jumlah_obat' => 1,
        ]);

        Kunjungan::create([
            'siswa_id' => $rizky->id,
            'obat_id' => $plester->id,
            'tanggal_kunjungan' => now()->toDateString(),
            'keluhan' => 'Luka gores ringan di jari saat praktik lapangan',
            'jumlah_obat' => 2,
        ]);
    }
}
