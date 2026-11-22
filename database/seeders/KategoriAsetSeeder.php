<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class KategoriAsetSeeder extends Seeder
{
    public function run(): void
    {
        $userId = DB::table('users')->value('id');

        if (!$userId) {
            throw new RuntimeException('Belum ada pengguna terdaftar.');
        }

        $kategori = [
            [
                'nama_kategori' => 'Laptop',
                'keterangan' => 'Komputer portabel untuk mendukung pekerjaan dan pengolahan data.',
            ],
            [
                'nama_kategori' => 'PC Desktop',
                'keterangan' => 'Komputer untuk menjalankan aplikasi dan pekerjaan administrasi.',
            ],
            [
                'nama_kategori' => 'Monitor',
                'keterangan' => 'Perangkat layar untuk menampilkan informasi dari komputer.',
            ],
            [
                'nama_kategori' => 'Keyboard',
                'keterangan' => 'Perangkat input untuk memasukkan huruf, angka, dan perintah.',
            ],
            [
                'nama_kategori' => 'Mouse',
                'keterangan' => 'Perangkat input untuk menggerakkan kursor komputer.',
            ],
            [
                'nama_kategori' => 'Printer & Scanner',
                'keterangan' => 'Perangkat untuk mencetak dan memindai dokumen.',
            ],
            [
                'nama_kategori' => 'Mesin Fotokopi',
                'keterangan' => 'Perangkat untuk menggandakan dokumen dalam bentuk cetak.',
            ],
            [
                'nama_kategori' => 'Switch Hub',
                'keterangan' => 'Perangkat untuk menghubungkan beberapa perangkat dalam jaringan lokal.',
            ],
            [
                'nama_kategori' => 'Proyektor',
                'keterangan' => 'Perangkat untuk menampilkan gambar atau presentasi ke layar besar.',
            ],
            [
                'nama_kategori' => 'Router',
                'keterangan' => 'Perangkat untuk menghubungkan jaringan dan mengatur lalu lintas data.',
            ],
            [
                'nama_kategori' => 'CCTV',
                'keterangan' => 'Kamera untuk memantau dan merekam kondisi area perusahaan.',
            ],
            [
                'nama_kategori' => 'External Storage',
                'keterangan' => 'Media penyimpanan eksternal untuk menyimpan dan mencadangkan data.',
            ],
            [
                'nama_kategori' => 'Access Point (AP)',
                'keterangan' => 'Perangkat untuk menyediakan koneksi Wi-Fi bagi perangkat di sekitarnya.',
            ],
            [
                'nama_kategori' => 'MikroTik',
                'keterangan' => 'Perangkat jaringan untuk mengatur koneksi internet, routing, dan manajemen jaringan.',
            ],
        ];

        foreach ($kategori as $item) {
            $sudahAda = DB::table('kategori_aset')
                ->where('user_id', $userId)
                ->where('nama_kategori', $item['nama_kategori'])
                ->exists();

            if (!$sudahAda) {
                DB::table('kategori_aset')->insert([
                    'user_id' => $userId,
                    'nama_kategori' => $item['nama_kategori'],
                    'keterangan' => $item['keterangan'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}
