<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Jabatan;
use App\Models\Karyawan;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin Cafe',
            'email' => 'admin@mycafe.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'phone' => '08123456789',
        ]);

        User::create([
            'name' => 'Kasir Cafe',
            'email' => 'kasir@mycafe.com',
            'password' => bcrypt('password'),
            'role' => 'kasir',
            'phone' => '08123456780',
        ]);

        // ----- Categories -----
        $categories = [
            ['name' => 'Minuman', 'description' => 'Kopi, teh, jus, dan minuman lainnya'],
            ['name' => 'Makanan', 'description' => 'Pastry, sandwich, nasi, dan makanan lainnya'],
            ['name' => 'Snack', 'description' => 'Kentang goreng, pisang goreng, dan camilan'],
            ['name' => 'Non-Food', 'description' => 'Merchandise, biji kopi, dan lainnya'],
        ];

        foreach ($categories as $cat) {
            Category::create($cat);
        }

        // ----- Products -----
        $products = [
            ['category_id' => 1, 'name' => 'Kopi Arabika', 'price' => 25000, 'stock' => 50, 'barcode' => '8991001001001'],
            ['category_id' => 1, 'name' => 'Kopi Robusta', 'price' => 18000, 'stock' => 60, 'barcode' => '8991001001002'],
            ['category_id' => 1, 'name' => 'Cappuccino', 'price' => 28000, 'stock' => 40, 'barcode' => '8991001001003'],
            ['category_id' => 1, 'name' => 'Teh Hijau', 'price' => 15000, 'stock' => 45, 'barcode' => '8991001001004'],
            ['category_id' => 1, 'name' => 'Es Jeruk', 'price' => 12000, 'stock' => 30, 'barcode' => '8991001001005'],
            ['category_id' => 2, 'name' => 'Croissant', 'price' => 15000, 'stock' => 25, 'barcode' => '8991001001006'],
            ['category_id' => 2, 'name' => 'Muffin Coklat', 'price' => 12000, 'stock' => 30, 'barcode' => '8991001001007'],
            ['category_id' => 2, 'name' => 'Sandwich', 'price' => 20000, 'stock' => 20, 'barcode' => '8991001001008'],
            ['category_id' => 2, 'name' => 'Nasi Goreng', 'price' => 25000, 'stock' => 15, 'barcode' => '8991001001009'],
            ['category_id' => 2, 'name' => 'Cheesecake', 'price' => 22000, 'stock' => 15, 'barcode' => '8991001001010'],
            ['category_id' => 2, 'name' => 'Brownies', 'price' => 16000, 'stock' => 25, 'barcode' => '8991001001011'],
            ['category_id' => 3, 'name' => 'Kentang Goreng', 'price' => 18000, 'stock' => 35, 'barcode' => '8991001001012'],
            ['category_id' => 3, 'name' => 'Pisang Goreng', 'price' => 10000, 'stock' => 40, 'barcode' => '8991001001013'],
            ['category_id' => 1, 'name' => 'Air Mineral', 'price' => 5000, 'stock' => 100, 'barcode' => '8991001001014'],
            ['category_id' => 1, 'name' => 'Soda Gembira', 'price' => 15000, 'stock' => 20, 'barcode' => '8991001001015'],
        ];

        foreach ($products as $prod) {
            Product::create($prod);
        }

        // ----- Jabatan -----
        $jabatans = [
            ['nama_jabatan' => 'Manajer Cafe',  'gaji_pokok_default' => 8_500_000, 'tunjangan_default' => 1_500_000],
            ['nama_jabatan' => 'Kepala Dapur',  'gaji_pokok_default' => 7_500_000, 'tunjangan_default' => 1_000_000],
            ['nama_jabatan' => 'Koki',          'gaji_pokok_default' => 5_000_000, 'tunjangan_default' => 500_000],
            ['nama_jabatan' => 'Barista',       'gaji_pokok_default' => 4_000_000, 'tunjangan_default' => 400_000],
            ['nama_jabatan' => 'Kasir',         'gaji_pokok_default' => 4_500_000, 'tunjangan_default' => 350_000],
            ['nama_jabatan' => 'Pelayan',       'gaji_pokok_default' => 3_500_000, 'tunjangan_default' => 300_000],
            ['nama_jabatan' => 'Marketing',     'gaji_pokok_default' => 6_000_000, 'tunjangan_default' => 750_000],
        ];

        foreach ($jabatans as $j) {
            Jabatan::create($j);
        }

        // ----- Karyawan -----
        $mgr   = Jabatan::where('nama_jabatan', 'Manajer Cafe')->first();
        $kp    = Jabatan::where('nama_jabatan', 'Kepala Dapur')->first();
        $koki  = Jabatan::where('nama_jabatan', 'Koki')->first();
        $bar   = Jabatan::where('nama_jabatan', 'Barista')->first();
        $kasir = Jabatan::where('nama_jabatan', 'Kasir')->first();
        $pln   = Jabatan::where('nama_jabatan', 'Pelayan')->first();
        $mkt   = Jabatan::where('nama_jabatan', 'Marketing')->first();

        $karyawans = [
            ['nip' => 'NIP-00001', 'nama' => 'Andi Pratama',     'jabatan_id' => $mgr->id,   'jabatan' => $mgr->nama_jabatan,   'gaji_pokok' => 9_000_000, 'tunjangan' => 1_500_000, 'jam_lembur' => 0,  'tarif_lembur_per_jam' => 0,       'ikut_bpjs' => true],
            ['nip' => 'NIP-00002', 'nama' => 'Budi Santoso',     'jabatan_id' => $kp->id,    'jabatan' => $kp->nama_jabatan,    'gaji_pokok' => 8_000_000, 'tunjangan' => 1_000_000, 'jam_lembur' => 4,  'tarif_lembur_per_jam' => 75_000,  'ikut_bpjs' => true],
            ['nip' => 'NIP-00003', 'nama' => 'Citra Dewi',       'jabatan_id' => $koki->id,  'jabatan' => $koki->nama_jabatan,  'gaji_pokok' => 5_500_000, 'tunjangan' => 500_000,  'jam_lembur' => 8,  'tarif_lembur_per_jam' => 50_000,  'ikut_bpjs' => true],
            ['nip' => 'NIP-00004', 'nama' => 'Diana Putri',      'jabatan_id' => $bar->id,   'jabatan' => $bar->nama_jabatan,   'gaji_pokok' => 4_500_000, 'tunjangan' => 400_000,  'jam_lembur' => 10, 'tarif_lembur_per_jam' => 40_000,  'ikut_bpjs' => true],
            ['nip' => 'NIP-00005', 'nama' => 'Eko Firmansyah',   'jabatan_id' => $kasir->id, 'jabatan' => $kasir->nama_jabatan, 'gaji_pokok' => 5_000_000, 'tunjangan' => 350_000,  'jam_lembur' => 0,  'tarif_lembur_per_jam' => 0,       'ikut_bpjs' => true],
            ['nip' => 'NIP-00006', 'nama' => 'Fajar Nugroho',    'jabatan_id' => $pln->id,   'jabatan' => $pln->nama_jabatan,   'gaji_pokok' => 3_800_000, 'tunjangan' => 300_000,  'jam_lembur' => 15, 'tarif_lembur_per_jam' => 35_000,  'ikut_bpjs' => false],
            ['nip' => 'NIP-00007', 'nama' => 'Gita Sari',        'jabatan_id' => $mkt->id,   'jabatan' => $mkt->nama_jabatan,   'gaji_pokok' => 6_500_000, 'tunjangan' => 750_000,  'jam_lembur' => 5,  'tarif_lembur_per_jam' => 60_000,  'ikut_bpjs' => true],
            ['nip' => 'NIP-00008', 'nama' => 'Hendra Wijaya',    'jabatan_id' => $koki->id,  'jabatan' => $koki->nama_jabatan,  'gaji_pokok' => 5_200_000, 'tunjangan' => 500_000,  'jam_lembur' => 6,  'tarif_lembur_per_jam' => 50_000,  'ikut_bpjs' => true],
            ['nip' => 'NIP-00009', 'nama' => 'Indah Permata',    'jabatan_id' => $bar->id,   'jabatan' => $bar->nama_jabatan,   'gaji_pokok' => 4_000_000, 'tunjangan' => 350_000,  'jam_lembur' => 0,  'tarif_lembur_per_jam' => 0,       'ikut_bpjs' => false],
            ['nip' => 'NIP-00010', 'nama' => 'Joko Susilo',      'jabatan_id' => $pln->id,   'jabatan' => $pln->nama_jabatan,   'gaji_pokok' => 3_500_000, 'tunjangan' => 300_000,  'jam_lembur' => 12, 'tarif_lembur_per_jam' => 35_000,  'ikut_bpjs' => true],
        ];

        foreach ($karyawans as $k) {
            Karyawan::create($k);
        }
    }
}
