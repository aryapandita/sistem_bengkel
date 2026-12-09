<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Mechanic;
use App\Models\Payment;
use App\Models\Service;
use App\Models\ServiceOrder;
use App\Models\ServiceOrderItem;
use App\Models\SparePart;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Akun Login untuk Setiap Role
        $admin = User::create([
            'name' => 'Administrator Bengkel',
            'email' => 'admin@bengkel.test',
            'role' => User::ROLE_ADMIN,
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);

        $kasir = User::create([
            'name' => 'Siti Kasir',
            'email' => 'kasir@bengkel.test',
            'role' => User::ROLE_KASIR,
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);

        $userMekanik1 = User::create([
            'name' => 'Budi Mekanik',
            'email' => 'mekanik@bengkel.test',
            'role' => User::ROLE_MEKANIK,
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);

        $userMekanik2 = User::create([
            'name' => 'Andi Wijaya',
            'email' => 'andi.mekanik@bengkel.test',
            'role' => User::ROLE_MEKANIK,
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);

        $userPelanggan = User::create([
            'name' => 'Ahmad Pelanggan',
            'email' => 'pelanggan@bengkel.test',
            'role' => User::ROLE_PELANGGAN,
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);

        // 2. Data Mekanik
        $mekanik1 = Mechanic::create([
            'user_id' => $userMekanik1->id,
            'nama' => 'Budi Santoso',
            'telepon' => '081234567801',
            'spesialisasi' => 'Mesin & Tune Up',
            'status_aktif' => true,
        ]);

        $mekanik2 = Mechanic::create([
            'user_id' => $userMekanik2->id,
            'nama' => 'Andi Wijaya',
            'telepon' => '081234567802',
            'spesialisasi' => 'Kelistrikan & Injeksi',
            'status_aktif' => true,
        ]);

        Mechanic::create([
            'user_id' => null,
            'nama' => 'Rudi Hartono',
            'telepon' => '081234567803',
            'spesialisasi' => 'Kaki-kaki & Rem',
            'status_aktif' => true,
        ]);

        // 3. Data Pelanggan
        $customer1 = Customer::create([
            'user_id' => $userPelanggan->id,
            'nama' => 'Ahmad Fauzi',
            'telepon' => '081311223344',
            'alamat' => 'Jl. Cihampelas No. 12, Bandung',
            'email' => 'pelanggan@bengkel.test',
        ]);

        $customer2 = Customer::create([
            'user_id' => null,
            'nama' => 'Dewi Lestari',
            'telepon' => '081322334455',
            'alamat' => 'Jl. Dago No. 88, Bandung',
            'email' => 'dewi@example.com',
        ]);

        $customer3 = Customer::create([
            'user_id' => null,
            'nama' => 'Hendra Gunawan',
            'telepon' => '081333445566',
            'alamat' => 'Jl. Buah Batu No. 21, Bandung',
            'email' => null,
        ]);

        // 4. Data Kendaraan
        $vehicle1 = Vehicle::create([
            'customer_id' => $customer1->id,
            'plat_nomor' => 'D 1234 ABC',
            'merek' => 'Honda',
            'tipe' => 'Vario 160',
            'tahun' => 2023,
            'nomor_rangka' => 'MH1KF4110PK001234',
            'warna' => 'Hitam Matte',
        ]);

        $vehicle2 = Vehicle::create([
            'customer_id' => $customer1->id,
            'plat_nomor' => 'D 5678 DEF',
            'merek' => 'Toyota',
            'tipe' => 'Avanza 1.5 G',
            'tahun' => 2021,
            'nomor_rangka' => 'MHFBA3FS8M0056789',
            'warna' => 'Silver',
        ]);

        $vehicle3 = Vehicle::create([
            'customer_id' => $customer2->id,
            'plat_nomor' => 'D 9012 GHI',
            'merek' => 'Yamaha',
            'tipe' => 'NMAX 155',
            'tahun' => 2022,
            'nomor_rangka' => 'MH3SG5610NK009012',
            'warna' => 'Biru',
        ]);

        $vehicle4 = Vehicle::create([
            'customer_id' => $customer3->id,
            'plat_nomor' => 'B 3456 JKL',
            'merek' => 'Honda',
            'tipe' => 'Brio Satya E',
            'tahun' => 2020,
            'nomor_rangka' => 'MHRDD1750LJ003456',
            'warna' => 'Putih',
        ]);

        // 5. Data Jasa Servis
        $jasaGantiOli = Service::create([
            'kode' => 'JSA-001',
            'nama' => 'Ganti Oli Mesin',
            'kategori' => 'Ganti Oli',
            'harga_standar' => 35000,
            'deskripsi' => 'Jasa kuras dan penggantian oli mesin standar.',
        ]);

        $jasaTuneUp = Service::create([
            'kode' => 'JSA-002',
            'nama' => 'Tune Up & Servis Ringan',
            'kategori' => 'Servis Ringan',
            'harga_standar' => 75000,
            'deskripsi' => 'Pembersihan filter udara, busi, dan penyetelan mesin.',
        ]);

        $jasaRem = Service::create([
            'kode' => 'JSA-003',
            'nama' => 'Servis Rem Depan & Belakang',
            'kategori' => 'Ban & Kaki-kaki',
            'harga_standar' => 50000,
            'deskripsi' => 'Pengecekan kampas rem, minyak rem, dan penyetelan.',
        ]);

        $jasaInjeksi = Service::create([
            'kode' => 'JSA-004',
            'nama' => 'Pembersihan Throttle Body & Injeksi',
            'kategori' => 'Kelistrikan',
            'harga_standar' => 95000,
            'deskripsi' => 'Pembersihan sistem injeksi menggunakan cairan injector cleaner.',
        ]);

        $jasaTurunMesin = Service::create([
            'kode' => 'JSA-005',
            'nama' => 'Overhaul Mesin Ringan',
            'kategori' => 'Servis Berat',
            'harga_standar' => 350000,
            'deskripsi' => 'Pembongkaran dan pembersihan komponen silinder head.',
        ]);

        // 6. Data Sparepart
        $partOliMpx = SparePart::create([
            'kode' => 'SPR-001',
            'nama' => 'Oli AHM MPX 2 0.8L',
            'satuan' => 'botol',
            'harga_beli' => 42000,
            'harga_jual' => 55000,
            'stok' => 24,
            'stok_minimum' => 5,
        ]);

        $partOliShell = SparePart::create([
            'kode' => 'SPR-002',
            'nama' => 'Oli Shell Helix HX7 4L',
            'satuan' => 'galon',
            'harga_beli' => 280000,
            'harga_jual' => 340000,
            'stok' => 4, // Di bawah stok minimum (5) sebagai contoh laporan stok menipis
            'stok_minimum' => 5,
        ]);

        $partKampasRem = SparePart::create([
            'kode' => 'SPR-003',
            'nama' => 'Kampas Rem Depan Honda',
            'satuan' => 'set',
            'harga_beli' => 45000,
            'harga_jual' => 65000,
            'stok' => 15,
            'stok_minimum' => 4,
        ]);

        $partBusi = SparePart::create([
            'kode' => 'SPR-004',
            'nama' => 'Busi NGK Iridium',
            'satuan' => 'pcs',
            'harga_beli' => 65000,
            'harga_jual' => 90000,
            'stok' => 2, // Di bawah stok minimum (5)
            'stok_minimum' => 5,
        ]);

        $partFilterUdara = SparePart::create([
            'kode' => 'SPR-005',
            'nama' => 'Filter Udara Vario 160',
            'satuan' => 'pcs',
            'harga_beli' => 40000,
            'harga_jual' => 58000,
            'stok' => 10,
            'stok_minimum' => 3,
        ]);

        // 7. Contoh Order 1: Sudah Selesai, Diambil, & Lunas (untuk demo Struk & Riwayat Ganti Oli)
        $order1 = ServiceOrder::create([
            'nomor_order' => 'ORD-' . now()->subDays(2)->format('Ymd') . '-0001',
            'customer_id' => $customer1->id,
            'vehicle_id' => $vehicle1->id,
            'mechanic_id' => $mekanik1->id,
            'user_id' => $kasir->id,
            'keluhan' => 'Tarikan terasa berat dan sudah waktunya ganti oli rutin.',
            'catatan_mekanik' => 'Oli lama sudah hitam, busi diganti baru.',
            'status' => ServiceOrder::STATUS_DIAMBIL,
            'tanggal_masuk' => now()->subDays(2)->setTime(9, 15),
            'tanggal_selesai' => now()->subDays(2)->setTime(11, 0),
            'diskon' => 5000,
        ]);

        ServiceOrderItem::create([
            'service_order_id' => $order1->id,
            'item_type' => ServiceOrderItem::TYPE_SERVICE,
            'service_id' => $jasaGantiOli->id,
            'nama_item' => $jasaGantiOli->nama,
            'qty' => 1,
            'harga_satuan' => $jasaGantiOli->harga_standar,
            'subtotal' => $jasaGantiOli->harga_standar,
        ]);

        ServiceOrderItem::create([
            'service_order_id' => $order1->id,
            'item_type' => ServiceOrderItem::TYPE_SERVICE,
            'service_id' => $jasaTuneUp->id,
            'nama_item' => $jasaTuneUp->nama,
            'qty' => 1,
            'harga_satuan' => $jasaTuneUp->harga_standar,
            'subtotal' => $jasaTuneUp->harga_standar,
        ]);

        ServiceOrderItem::create([
            'service_order_id' => $order1->id,
            'item_type' => ServiceOrderItem::TYPE_SPARE_PART,
            'spare_part_id' => $partOliMpx->id,
            'nama_item' => $partOliMpx->nama,
            'qty' => 1,
            'harga_satuan' => $partOliMpx->harga_jual,
            'subtotal' => $partOliMpx->harga_jual,
        ]);

        $order1->recalculateTotals();

        Payment::create([
            'service_order_id' => $order1->id,
            'user_id' => $kasir->id,
            'metode_bayar' => Payment::METODE_TUNAI,
            'status' => Payment::STATUS_LUNAS,
            'total_tagihan' => $order1->total_bayar,
            'diskon' => $order1->diskon,
            'jumlah_bayar' => 200000,
            'kembalian' => 200000 - $order1->total_bayar,
            'tanggal_bayar' => now()->subDays(2)->setTime(11, 10),
        ]);

        // 8. Contoh Order 2: Status Dikerjakan (Aktif, Belum Lunas)
        $order2 = ServiceOrder::create([
            'nomor_order' => 'ORD-' . now()->format('Ymd') . '-0001',
            'customer_id' => $customer2->id,
            'vehicle_id' => $vehicle3->id,
            'mechanic_id' => $mekanik2->id,
            'user_id' => $kasir->id,
            'keluhan' => 'Rem depan berdecit saat mengerem mendadak.',
            'catatan_mekanik' => 'Sedang penggantian kampas rem depan.',
            'status' => ServiceOrder::STATUS_DIKERJAKAN,
            'tanggal_masuk' => now()->subHours(2),
            'diskon' => 0,
        ]);

        ServiceOrderItem::create([
            'service_order_id' => $order2->id,
            'item_type' => ServiceOrderItem::TYPE_SERVICE,
            'service_id' => $jasaRem->id,
            'nama_item' => $jasaRem->nama,
            'qty' => 1,
            'harga_satuan' => $jasaRem->harga_standar,
            'subtotal' => $jasaRem->harga_standar,
        ]);

        ServiceOrderItem::create([
            'service_order_id' => $order2->id,
            'item_type' => ServiceOrderItem::TYPE_SPARE_PART,
            'spare_part_id' => $partKampasRem->id,
            'nama_item' => $partKampasRem->nama,
            'qty' => 1,
            'harga_satuan' => $partKampasRem->harga_jual,
            'subtotal' => $partKampasRem->harga_jual,
        ]);

        $order2->recalculateTotals();

        Payment::create([
            'service_order_id' => $order2->id,
            'user_id' => null,
            'metode_bayar' => Payment::METODE_TUNAI,
            'status' => Payment::STATUS_BELUM_LUNAS,
            'total_tagihan' => $order2->total_bayar,
            'diskon' => 0,
            'jumlah_bayar' => 0,
            'kembalian' => 0,
        ]);

        // 9. Contoh Order 3: Status Antre (Belum Lunas)
        $order3 = ServiceOrder::create([
            'nomor_order' => 'ORD-' . now()->format('Ymd') . '-0002',
            'customer_id' => $customer3->id,
            'vehicle_id' => $vehicle4->id,
            'mechanic_id' => $mekanik1->id,
            'user_id' => $kasir->id,
            'keluhan' => 'Mesin brebet di putaran rendah dan minta cek injeksi.',
            'status' => ServiceOrder::STATUS_ANTRE,
            'tanggal_masuk' => now()->subMinutes(30),
            'diskon' => 0,
        ]);

        Payment::create([
            'service_order_id' => $order3->id,
            'user_id' => null,
            'metode_bayar' => Payment::METODE_TUNAI,
            'status' => Payment::STATUS_BELUM_LUNAS,
            'total_tagihan' => 0,
            'diskon' => 0,
            'jumlah_bayar' => 0,
            'kembalian' => 0,
        ]);
    }
}
