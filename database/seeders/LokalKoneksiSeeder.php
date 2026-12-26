<?php

namespace Database\Seeders;

use App\Models\KategoriJasa;
use App\Models\PesananJasa;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;

class LokalKoneksiSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        $kategoris = [
            ['nama_kategori' => 'Servis AC Panggilan', 'deskripsi' => 'Cuci AC, isi freon, dan perbaikan unit pendingin rumah tangga.', 'tingkat_prioritas' => 'Tinggi'],
            ['nama_kategori' => 'Tukang Kunci Keliling', 'deskripsi' => 'Duplikat kunci dan pembukaan pintu/kendaraan darurat.', 'tingkat_prioritas' => 'Kritis'],
            ['nama_kategori' => 'Sol Sepatu & Tas', 'deskripsi' => 'Jahit sol sepatu, perbaikan resleting, dan reparasi tas keliling.', 'tingkat_prioritas' => 'Rendah'],
            ['nama_kategori' => 'Tukang Ledeng & Pipa', 'deskripsi' => 'Perbaikan pipa bocor, saluran mampet, dan instalasi keran air.', 'tingkat_prioritas' => 'Tinggi'],
            ['nama_kategori' => 'Servis Elektronik Rumah', 'deskripsi' => 'Perbaikan kipas angin, magic com, mesin cuci, dan kulkas.', 'tingkat_prioritas' => 'Sedang'],
            ['nama_kategori' => 'Cuci Motor Panggilan', 'deskripsi' => 'Layanan cuci steam motor praktis langsung di rumah pelanggan.', 'tingkat_prioritas' => 'Sedang'],
        ];

        $kategoriIds = [];
        foreach ($kategoris as $item) {
            $kategori = KategoriJasa::firstOrCreate(['nama_kategori' => $item['nama_kategori']], $item);
            $kategoriIds[] = $kategori->id;
        }

        $jalanBandung = [
            'Jl. Raya Bojongsoang', 'Jl. Buah Batu', 'Jl. Soekarno-Hatta',
            'Jl. Dayeuhkolot', 'Jl. Moh. Toha', 'Jl. Terusan Buah Batu',
            'Jl. Kiaracondong', 'Jl. Asia Afrika',
        ];

        for ($i = 0; $i < 15; $i++) {
            PesananJasa::create([
                'kategori_id' => $faker->randomElement($kategoriIds),
                'nama_pemesan' => $faker->name,
                'kontak_pemesan' => '08' . $faker->numerify('##########'),
                'lokasi_alamat' => $faker->randomElement($jalanBandung) . ' No. ' . $faker->numberBetween(1, 90),
                'keterangan' => $faker->sentence(8),
                'estimasi_tarif' => $faker->randomElement([35000, 50000, 75000, 100000, 150000]),
                'status' => $faker->randomElement(['Menunggu Konfirmasi', 'Mitra Menuju Lokasi', 'Selesai']),
                'tanggal_pesanan' => $faker->dateTimeBetween('-14 days', 'now')->format('Y-m-d'),
            ]);
        }
    }
}
