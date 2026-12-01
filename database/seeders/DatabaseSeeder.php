<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Pelanggan;
use App\Models\Layanan;
use App\Models\Transaksi;
use App\Models\Pengeluaran;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin / Kasir
        $admin = User::create([
            'username'     => 'admin',
            'password'     => Hash::make('admin'),
            'nama_lengkap' => 'Admin Laundry',
        ]);

        // 2. Data Pelanggan Awal (sesuai dokumen F4 & F5)
        $p1 = Pelanggan::create([
            'nama'   => 'Andi Saputra',
            'no_hp'  => '081234567890',
            'alamat' => 'Cimahi',
        ]);

        $p2 = Pelanggan::create([
            'nama'   => 'Sari Aminah',
            'no_hp'  => '085712345678',
            'alamat' => 'Bandung',
        ]);

        $p3 = Pelanggan::create([
            'nama'   => 'Rina Marlina',
            'no_hp'  => '085677889900',
            'alamat' => 'Cicaheum, Bandung',
        ]);

        // 3. Data Layanan Awal (sesuai dokumen F1)
        $l1 = Layanan::create([
            'nama_layanan' => 'Cuci Kiloan',
            'harga'        => 6000,
            'satuan'       => 'kg',
        ]);

        $l2 = Layanan::create([
            'nama_layanan' => 'Cuci Setrika',
            'harga'        => 8000,
            'satuan'       => 'kg',
        ]);

        $l3 = Layanan::create([
            'nama_layanan' => 'Cuci Sofa',
            'harga'        => 35000,
            'satuan'       => 'unit',
        ]);

        $l4 = Layanan::create([
            'nama_layanan' => 'Cuci Spring Bed',
            'harga'        => 50000,
            'satuan'       => 'unit',
        ]);

        // 4. Data Transaksi Awal (seperti di Mockup F4)
        Transaksi::create([
            'no_nota'       => 'LDR-' . date('ymd') . '-101',
            'id_pelanggan'  => $p1->id_pelanggan,
            'id_layanan'    => $l1->id_layanan,
            'id_user'       => $admin->id_user,
            'tgl_masuk'     => date('Y-m-d'),
            'jumlah'        => 3.5,
            'total_harga'   => 21000,
            'antar_jemput'  => 'Tidak',
            'status_cucian' => 'Proses',
            'status_bayar'  => 'Belum',
            'catatan'       => 'Pisahkan baju luntur',
        ]);

        Transaksi::create([
            'no_nota'       => 'LDR-' . date('ymd') . '-102',
            'id_pelanggan'  => $p2->id_pelanggan,
            'id_layanan'    => $l2->id_layanan,
            'id_user'       => $admin->id_user,
            'tgl_masuk'     => date('Y-m-d'),
            'jumlah'        => 4.0,
            'total_harga'   => 32000,
            'antar_jemput'  => 'Ya',
            'status_cucian' => 'Selesai',
            'status_bayar'  => 'Lunas',
            'catatan'       => 'Pewangi ekstra lavender',
        ]);

        Transaksi::create([
            'no_nota'       => 'LDR-' . date('ymd') . '-103',
            'id_pelanggan'  => $p3->id_pelanggan,
            'id_layanan'    => $l1->id_layanan,
            'id_user'       => $admin->id_user,
            'tgl_masuk'     => date('Y-m-d'),
            'jumlah'        => 2.5,
            'total_harga'   => 15000,
            'antar_jemput'  => 'Tidak',
            'status_cucian' => 'Diambil',
            'status_bayar'  => 'Lunas',
            'catatan'       => 'Reguler',
        ]);

        // 5. Data Pengeluaran Awal
        Pengeluaran::create([
            'tanggal'    => date('Y-m-d'),
            'keterangan' => 'Beli deterjen bubuk 5 kg',
            'nominal'    => 65000,
            'id_user'    => $admin->id_user,
        ]);

        Pengeluaran::create([
            'tanggal'    => date('Y-m-d'),
            'keterangan' => 'Beli pewangi laundry lavender 2 liter',
            'nominal'    => 40000,
            'id_user'    => $admin->id_user,
        ]);
    }
}
