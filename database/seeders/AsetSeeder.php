<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class AsetSeeder extends Seeder
{
    public function run(): void
    {
        $userId = DB::table('users')->value('id');

        if (!$userId) {
            throw new RuntimeException('Belum ada pengguna terdaftar.');
        }

        // Daftar kategori aset
        $kategoriList = [
            'Laptop',
            'PC Desktop',
            'Monitor',
            'Keyboard',
            'Mouse',
            'Printer & Scanner',
            'Mesin Fotokopi',
            'Switch Hub',
            'Proyektor',
            'Router',
            'CCTV',
            'External Storage',
            'Access Point (AP)',
            'MikroTik',
        ];

        // Mengambil ID kategori berdasarkan user
        $kategori = [];

        foreach ($kategoriList as $nama) {
            $id = DB::table('kategori_aset')
                ->where('user_id', $userId)
                ->where('nama_kategori', $nama)
                ->value('id');

            if (!$id) {
                throw new RuntimeException(
                    "Kategori {$nama} belum tersedia."
                );
            }

            $kategori[$nama] = $id;
        }

        // Merk dan model setiap kategori
        $spesifikasi = [
            'Laptop' => [
                'merk' => 'Lenovo',
                'model' => 'ThinkPad E14 Gen 5',
            ],
            'PC Desktop' => [
                'merk' => 'HP',
                'model' => 'ProDesk 400 G9',
            ],
            'Monitor' => [
                'merk' => 'LG',
                'model' => '24MK600',
            ],
            'Keyboard' => [
                'merk' => 'Logitech',
                'model' => 'K120',
            ],
            'Mouse' => [
                'merk' => 'Logitech',
                'model' => 'B100',
            ],
            'Printer & Scanner' => [
                'merk' => 'Epson',
                'model' => 'L3210',
            ],
            'Mesin Fotokopi' => [
                'merk' => 'Canon',
                'model' => 'imageRUNNER 2425',
            ],
            'Switch Hub' => [
                'merk' => 'TP-Link',
                'model' => 'TL-SG1024',
            ],
            'Proyektor' => [
                'merk' => 'Epson',
                'model' => 'EB-E01',
            ],
            'Router' => [
                'merk' => 'TP-Link',
                'model' => 'Archer C6',
            ],
            'CCTV' => [
                'merk' => 'Hikvision',
                'model' => 'DS-2CE',
            ],
            'External Storage' => [
                'merk' => 'Seagate',
                'model' => 'Expansion 1TB',
            ],
            'Access Point (AP)' => [
                'merk' => 'TP-Link',
                'model' => 'EAP225',
            ],
            'MikroTik' => [
                'merk' => 'MikroTik',
                'model' => 'RB750Gr3',
            ],
        ];

        // Lokasi ruangan kantor
        $lokasiKantor = [
            'Kantor Ciomas I / Ruang Departemen F&A',
            'Kantor Ciomas I / Ruang Departemen PGA',
            'Kantor Ciomas I / Ruang Departemen HO',
            'Kantor Ciomas I / Ruang Administrasi',
            'Kantor Ciomas II / Ruang Head',
            'Kantor Ciomas II / Ruang Staf',
            'Kantor Ciomas III / Ruang Administrasi FP',
            'Kantor Ciomas III / Ruang Promosi',
        ];

        // Lokasi Ruang Server
        $ruangServer = [
            'Kantor Ciomas I / Ruang Server',
            'Kantor Ciomas II / Ruang Server',
            'Kantor Ciomas III / Ruang Server',
        ];

        $nomor = 1;
        $dataAset = [];

        // Fungsi untuk membuat data aset
        $tambahAset = function (
            string $nama,
            string $kategoriNama,
            ?string $pengguna,
            string $lokasi,
            string $status = 'Aktif'
        ) use (
            &$dataAset,
            &$nomor,
            $kategori,
            $spesifikasi,
            $userId
        ) {
            $kode = 'AST-' . str_pad(
                $nomor,
                3,
                '0',
                STR_PAD_LEFT
            );

            $dataAset[] = [
                'user_id' => $userId,
                'kode_aset' => $kode,
                'nama_aset' => $nama,
                'kategori_id' => $kategori[$kategoriNama],
                'merk' => $spesifikasi[$kategoriNama]['merk'],
                'model' => $spesifikasi[$kategoriNama]['model'],
                'nomor_seri' => 'SN-DUMMY-' . str_pad(
                    $nomor,
                    3,
                    '0',
                    STR_PAD_LEFT
                ),
                'pengguna' => $pengguna,
                'lokasi' => $lokasi,
                'tanggal_perolehan' => null,
                'kondisi' => 'Baik',
                'status' => $status,
                'keterangan' => null,
                'foto' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ];

            $nomor++;
        };

        // 1. Laptop yang digunakan
        $tambahAset(
            'Laptop Manajer',
            'Laptop',
            'Manajer',
            'Kantor Ciomas I / Ruang Manajer'
        );

        $tambahAset(
            'Laptop Administrasi',
            'Laptop',
            'Karyawan 001',
            'Kantor Ciomas I / Ruang Administrasi'
        );

        $tambahAset(
            'Laptop Promosi',
            'Laptop',
            'Karyawan 002',
            'Kantor Ciomas III / Ruang Promosi'
        );

        // 2. Laptop stok Ruang IT (5 unit)
        for ($i = 1; $i <= 5; $i++) {
            $tambahAset(
                'Laptop Stok ' . str_pad($i, 3, '0', STR_PAD_LEFT),
                'Laptop',
                null,
                'Ruang IT',
                'Tidak Aktif'
            );
        }

        // 3. PC Desktop, Keyboard, dan Mouse (78 unit masing-masing)
        $perangkatUtama = [
            'PC Desktop',
            'Keyboard',
            'Mouse',
        ];

        foreach ($perangkatUtama as $jenis) {
            for ($i = 1; $i <= 78; $i++) {
                $pengguna = 'Karyawan ' . str_pad(
                    $i,
                    3,
                    '0',
                    STR_PAD_LEFT
                );

                $lokasi = $lokasiKantor[
                    ($i - 1) % count($lokasiKantor)
                ];

                $tambahAset(
                    $jenis . ' ' . str_pad(
                        $i,
                        3,
                        '0',
                        STR_PAD_LEFT
                    ),
                    $jenis,
                    $pengguna,
                    $lokasi
                );
            }
        }

        // 4. Printer & Scanner (50 unit)
        for ($i = 1; $i <= 50; $i++) {
            $pengguna = 'Karyawan ' . str_pad(
                $i,
                3,
                '0',
                STR_PAD_LEFT
            );

            $lokasi = $lokasiKantor[
                ($i - 1) % count($lokasiKantor)
            ];

            $tambahAset(
                'Printer & Scanner ' . str_pad(
                    $i,
                    3,
                    '0',
                    STR_PAD_LEFT
                ),
                'Printer & Scanner',
                $pengguna,
                $lokasi
            );
        }

        // 5. Perangkat jaringan aktif di setiap Ruang Server
        $perangkatServer = [
            'Switch Hub',
            'Router',
            'MikroTik',
            'Access Point (AP)',
        ];

        foreach ($ruangServer as $lokasi) {
            foreach ($perangkatServer as $jenis) {
                $tambahAset(
                    $jenis . ' ' . str_replace(
                        ['Kantor ', ' / Ruang Server'],
                        '',
                        $lokasi
                    ),
                    $jenis,
                    null,
                    $lokasi,
                    'Aktif'
                );
            }
        }

        // 6. Stok Ruang IT (4 unit setiap kategori selain Laptop)
        foreach ($kategoriList as $jenis) {
            if ($jenis === 'Laptop') {
                continue;
            }

            for ($i = 1; $i <= 4; $i++) {
                $tambahAset(
                    $jenis . ' Stok ' . str_pad(
                        $i,
                        3,
                        '0',
                        STR_PAD_LEFT
                    ),
                    $jenis,
                    null,
                    'Ruang IT',
                    'Tidak Aktif'
                );
            }
        }

        // 7. Simpan data dan hindari kode aset ganda
        $berhasil = 0;

        foreach ($dataAset as $item) {
            $sudahAda = DB::table('aset')
                ->where('user_id', $userId)
                ->where('kode_aset', $item['kode_aset'])
                ->exists();

            if (!$sudahAda) {
                DB::table('aset')->insert($item);
                $berhasil++;
            }
        }

        $this->command->info(
            "Seeder selesai. {$berhasil} data aset baru berhasil dimasukkan."
        );

        $this->command->info(
            'Total data aset yang disiapkan: ' . count($dataAset)
        );
    }
}