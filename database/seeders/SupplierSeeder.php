<?php

namespace Database\Seeders;

use App\Models\Supplier;
use Illuminate\Database\Seeder;

class SupplierSeeder extends Seeder
{
    public function run(): void
    {
        $suppliers = [
            ['code'=>'SUP-001','name'=>'PT Karton Utama Indonesia',      'contact_person'=>'Budi Santoso',    'phone'=>'021-5551001','email'=>'budi@kartonutama.co.id',    'address'=>'Jl. Industri Raya No. 1, Bekasi'],
            ['code'=>'SUP-002','name'=>'CV Mitra Kemasan Sejahtera',     'contact_person'=>'Siti Rahayu',     'phone'=>'021-5551002','email'=>'siti@mitrakemasan.com',     'address'=>'Jl. Pasar Baru No. 12, Jakarta'],
            ['code'=>'SUP-003','name'=>'PT Plastindo Makmur',            'contact_person'=>'Ahmad Fauzi',     'phone'=>'022-5551003','email'=>'ahmad@plastindo.co.id',      'address'=>'Jl. Raya Bandung No. 5, Bandung'],
            ['code'=>'SUP-004','name'=>'UD Kertas Abadi',                'contact_person'=>'Dewi Lestari',    'phone'=>'024-5551004','email'=>'dewi@kertasabadi.com',       'address'=>'Jl. Pemuda No. 8, Semarang'],
            ['code'=>'SUP-005','name'=>'PT Label Nusantara',             'contact_person'=>'Rizki Pratama',   'phone'=>'031-5551005','email'=>'rizki@labelnusantara.co.id', 'address'=>'Jl. Raya Waru No. 3, Surabaya'],
            ['code'=>'SUP-006','name'=>'CV Stiker Murah Meriah',         'contact_person'=>'Yuni Astuti',     'phone'=>'0274-555100','email'=>'yuni@stikermurah.com',       'address'=>'Jl. Gejayan No. 15, Yogyakarta'],
            ['code'=>'SUP-007','name'=>'PT Teknindo Solusi',             'contact_person'=>'Hendra Wijaya',   'phone'=>'021-5551007','email'=>'hendra@teknindo.co.id',      'address'=>'Jl. Gatot Subroto No. 77, Jakarta'],
            ['code'=>'SUP-008','name'=>'CV Barcode Solutions',           'contact_person'=>'Farhan Maulana',  'phone'=>'022-5551008','email'=>'farhan@barcodesol.com',      'address'=>'Jl. Cibiru No. 22, Bandung'],
            ['code'=>'SUP-009','name'=>'PT Printer Utama',               'contact_person'=>'Mega Sari',       'phone'=>'021-5551009','email'=>'mega@printerutama.co.id',    'address'=>'Jl. Kelapa Gading No. 9, Jakarta'],
            ['code'=>'SUP-010','name'=>'UD Komputer Jaya',               'contact_person'=>'Toni Hartono',    'phone'=>'031-5551010','email'=>'toni@komputerjaya.com',      'address'=>'Jl. Darmo No. 50, Surabaya'],
            ['code'=>'SUP-011','name'=>'PT Seragam Express',             'contact_person'=>'Lina Kusuma',     'phone'=>'021-5551011','email'=>'lina@seragamexpress.co.id',  'address'=>'Jl. Tanah Abang No. 4, Jakarta'],
            ['code'=>'SUP-012','name'=>'CV Konveksi Mandiri',            'contact_person'=>'Wahyu Purnomo',   'phone'=>'022-5551012','email'=>'wahyu@konveksimandiri.com',  'address'=>'Jl. Cihampelas No. 88, Bandung'],
            ['code'=>'SUP-013','name'=>'PT Gudang Alat Indonesia',       'contact_person'=>'Rudi Setiawan',   'phone'=>'021-5551013','email'=>'rudi@gudangalat.co.id',      'address'=>'Jl. Pulo Gadung No. 6, Jakarta'],
            ['code'=>'SUP-014','name'=>'CV Timbangan Presisi',           'contact_person'=>'Eka Putri',       'phone'=>'024-5551014','email'=>'eka@timbanganpresisi.com',   'address'=>'Jl. Mataram No. 14, Semarang'],
            ['code'=>'SUP-015','name'=>'PT Helm Safety Indonesia',       'contact_person'=>'Andi Pratama',    'phone'=>'0411-555101','email'=>'andi@helmsafety.co.id',      'address'=>'Jl. Penghibur No. 2, Makassar'],
            ['code'=>'SUP-016','name'=>'CV Sepatu Safety Nusantara',     'contact_person'=>'Dini Wahyuni',    'phone'=>'061-5551016','email'=>'dini@sepatusafety.com',      'address'=>'Jl. SM Raja No. 45, Medan'],
            ['code'=>'SUP-017','name'=>'PT Jaringan Data Teknologi',     'contact_person'=>'Bayu Nugroho',    'phone'=>'021-5551017','email'=>'bayu@jaringandata.co.id',    'address'=>'Jl. TB Simatupang No. 18, Jakarta'],
            ['code'=>'SUP-018','name'=>'CV UPS Power Solution',          'contact_person'=>'Fitri Handayani', 'phone'=>'022-5551018','email'=>'fitri@upssolution.com',      'address'=>'Jl. Rancaekek No. 7, Bandung'],
            ['code'=>'SUP-019','name'=>'PT Aksesoris Kendaraan Maju',   'contact_person'=>'Gilang Ramadhan', 'phone'=>'031-5551019','email'=>'gilang@aksesorisku.co.id',   'address'=>'Jl. Kenjeran No. 33, Surabaya'],
            ['code'=>'SUP-020','name'=>'CV Tas Pengiriman Bandung',      'contact_person'=>'Hani Susanti',    'phone'=>'022-5551020','email'=>'hani@taspengiriman.com',     'address'=>'Jl. Buah Batu No. 55, Bandung'],
            ['code'=>'SUP-021','name'=>'PT Rak Gudang Solid',            'contact_person'=>'Irfan Hakim',     'phone'=>'021-5551021','email'=>'irfan@rakgudang.co.id',      'address'=>'Jl. Kaliabang No. 20, Bekasi'],
            ['code'=>'SUP-022','name'=>'CV Rompi Safety Abadi',          'contact_person'=>'Joko Sumarno',    'phone'=>'024-5551022','email'=>'joko@rompisafety.com',       'address'=>'Jl. Siliwangi No. 66, Semarang'],
            ['code'=>'SUP-023','name'=>'PT Foam Packaging Indonesia',    'contact_person'=>'Kartika Sari',    'phone'=>'021-5551023','email'=>'kartika@foampack.co.id',      'address'=>'Jl. Cakung No. 11, Jakarta'],
            ['code'=>'SUP-024','name'=>'CV Amplop Kantor Murah',         'contact_person'=>'Leo Firmansyah',  'phone'=>'0274-555102','email'=>'leo@amplopmurah.com',        'address'=>'Jl. Kaliurang No. 30, Yogyakarta'],
            ['code'=>'SUP-025','name'=>'PT Selotip & Lakban Indonesia',  'contact_person'=>'Maya Indah',      'phone'=>'031-5551025','email'=>'maya@selotipindo.co.id',     'address'=>'Jl. Rungkut No. 17, Surabaya'],
            ['code'=>'SUP-026','name'=>'CV Flash Drive Murah',           'contact_person'=>'Nanda Arief',     'phone'=>'021-5551026','email'=>'nanda@flashdrivemurah.com',  'address'=>'Jl. Mangga Dua No. 23, Jakarta'],
            ['code'=>'SUP-027','name'=>'PT Kertas Thermal Sejahtera',    'contact_person'=>'Oktavia Wulan',   'phone'=>'0561-555102','email'=>'okta@kertasthermal.co.id',   'address'=>'Jl. Gajah Mada No. 40, Pontianak'],
            ['code'=>'SUP-028','name'=>'CV Gelang Karet Jaya',           'contact_person'=>'Prima Dewi',      'phone'=>'022-5551028','email'=>'prima@gelangkaret.com',      'address'=>'Jl. Setiabudhi No. 99, Bandung'],
            ['code'=>'SUP-029','name'=>'PT Troli Gudang Makmur',         'contact_person'=>'Qori Anisa',      'phone'=>'021-5551029','email'=>'qori@troligudang.co.id',     'address'=>'Jl. Narogong No. 5, Bekasi'],
            ['code'=>'SUP-030','name'=>'CV Perlengkapan Logistik Prima', 'contact_person'=>'Rizal Hidayat',   'phone'=>'031-5551030','email'=>'rizal@perlengkapanlogistik.com','address'=>'Jl. Ahmad Yani No. 77, Surabaya'],
        ];

        foreach ($suppliers as $supplier) {
            Supplier::create($supplier);
        }
    }
}
