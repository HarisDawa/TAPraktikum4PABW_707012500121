<?php

namespace Database\Seeders;

use App\Models\KategoriLaluLintas;
use App\Models\LaporanLaluLintas;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;

class SmartTrafficSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        $kategoris = [
            ['nama_kategori' => 'Kemacetan Parah', 'deskripsi' => 'Antrean kendaraan panjang dengan kecepatan di bawah 10 km/jam.', 'tingkat_urgensi' => 'Tinggi'],
            ['nama_kategori' => 'Kecelakaan Lalu Lintas', 'deskripsi' => 'Insiden tabrakan kendaraan yang membutuhkan evakuasi cepat.', 'tingkat_urgensi' => 'Kritis'],
            ['nama_kategori' => 'Jalan Rusak / Berlubang', 'deskripsi' => 'Kondisi aspal berlubang membahayakan keselamatan pengendara.', 'tingkat_urgensi' => 'Sedang'],
            ['nama_kategori' => 'Genangan Air / Banjir Jalan', 'deskripsi' => 'Genangan air menutupi badan jalan dan menghambat lalu lintas.', 'tingkat_urgensi' => 'Tinggi'],
            ['nama_kategori' => 'Lampu Lalu Lintas Padam', 'deskripsi' => 'Traffic light persimpangan tidak berfungsi sehingga arus semrawut.', 'tingkat_urgensi' => 'Sedang'],
            ['nama_kategori' => 'Pekerjaan / Perbaikan Jalan', 'deskripsi' => 'Penyempitan lajur akibat proyek pemeliharaan infrastruktur.', 'tingkat_urgensi' => 'Rendah'],
        ];

        $kategoriIds = [];
        foreach ($kategoris as $item) {
            $kategori = KategoriLaluLintas::firstOrCreate(['nama_kategori' => $item['nama_kategori']], $item);
            $kategoriIds[] = $kategori->id;
        }

        $jalanBandung = [
            'Jl. Raya Bojongsoang', 'Jl. Buah Batu', 'Jl. Soekarno-Hatta',
            'Jl. Dayeuhkolot', 'Jl. Moh. Toha', 'Jl. Terusan Buah Batu',
            'Jl. Kiaracondong', 'Jl. Asia Afrika',
        ];

        for ($i = 0; $i < 15; $i++) {
            LaporanLaluLintas::create([
                'kategori_id' => $faker->randomElement($kategoriIds),
                'nama_pelapor' => $faker->name,
                'kontak_pelapor' => '08' . $faker->numerify('##########'),
                'lokasi_jalan' => $faker->randomElement($jalanBandung),
                'keterangan' => $faker->sentence(10),
                'tingkat_kepadatan' => $faker->numberBetween(30, 100),
                'status' => $faker->randomElement(['Menunggu Verifikasi', 'Sedang Ditangani', 'Selesai']),
                'tanggal_laporan' => $faker->dateTimeBetween('-14 days', 'now')->format('Y-m-d'),
            ]);
        }
    }
}
