<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run()
    {
        $db = \Config\Database::connect();

        // 1. Bersihkan tabel terlebih dahulu untuk menghindari duplikasi
        $db->query('SET FOREIGN_KEY_CHECKS = 0;');
        $db->table('detail_paket')->truncate();
        $db->table('paket_menu')->truncate();
        $db->table('item_menu')->truncate();
        $db->table('kategori_menu')->truncate();
        $db->table('pilihan_kustomisasi')->truncate();
        $db->table('grup_kustomisasi')->truncate();
        $db->table('promo_voucher')->truncate();
        $db->table('meja')->truncate();
        $db->table('outlet')->truncate();
        $db->table('status_transaksi')->truncate();
        $db->query('SET FOREIGN_KEY_CHECKS = 1;');

        // 2. Seed OUTLET
        $outletData = [
            [
                'id_outlet' => 1,
                'nama_outlet' => 'Mie Gacoan - Padang Khatip',
                'alamat_outlet' => 'JL. KHATIB SULAIMAN, ULAK KARANG SELATAN, KEC. PADANG UTARA, KOTA PADANG, SUMATERA BARAT 25137',
                'jam_operasional' => 'Buka 24 Jam',
                'rating_outlet' => 4.8,
                'no_telepon_outlet' => '0813-7107-7711'
            ],
            [
                'id_outlet' => 2,
                'nama_outlet' => 'Mie Gacoan - Tebet Jakarta',
                'alamat_outlet' => 'Jl. Tebet Raya No.45, Jakarta Selatan',
                'jam_operasional' => 'Buka 24 Jam',
                'rating_outlet' => 4.9,
                'no_telepon_outlet' => '021-7654321'
            ]
        ];
        $db->table('outlet')->insertBatch($outletData);

        // 3. Seed MEJA (Nomor meja angka agar mudah diinput seperti '7' atau '101')
        $mejaData = [];
        $nomorMejaList = ['1', '2', '3', '4', '5', '6', '7', '8', '9', '10', '101', '102'];
        foreach ($nomorMejaList as $no) {
            $mejaData[] = [
                'id_outlet' => 1,
                'nomor_meja' => $no,
                'tipe_meja' => 'Dine In'
            ];
            $mejaData[] = [
                'id_outlet' => 2,
                'nomor_meja' => $no,
                'tipe_meja' => 'Dine In'
            ];
        }
        $db->table('meja')->insertBatch($mejaData);

        // 4. Seed STATUS_TRANSAKSI
        $statusData = [
            ['id_status' => 1, 'nama_status' => 'Pending'],
            ['id_status' => 2, 'nama_status' => 'Paid'],
            ['id_status' => 3, 'nama_status' => 'Processing'],
            ['id_status' => 4, 'nama_status' => 'Completed'],
            ['id_status' => 5, 'nama_status' => 'Cancelled']
        ];
        $db->table('status_transaksi')->insertBatch($statusData);

        // 5. Seed PROMO_VOUCHER
        $voucherData = [
            ['id_promo' => 1, 'kode_promo' => 'GACOANHEMAT', 'status_aktif' => 1],
            ['id_promo' => 2, 'kode_promo' => 'PROMO10', 'status_aktif' => 1],
            ['id_promo' => 3, 'kode_promo' => 'DISKON50', 'status_aktif' => 1]
        ];
        $db->table('promo_voucher')->insertBatch($voucherData);

        // 6. Seed GRUP_KUSTOMISASI
        $grupKustomData = [
            ['id_grup' => 1, 'nama_grup' => 'PACKAGING', 'maks_pilihan' => 1],
            ['id_grup' => 2, 'nama_grup' => '01_NOODLE', 'maks_pilihan' => 1],
            ['id_grup' => 3, 'nama_grup' => '02A_DIMSUM', 'maks_pilihan' => 1],
            ['id_grup' => 4, 'nama_grup' => '03_BEVERAGES', 'maks_pilihan' => 1],
        ];
        $db->table('grup_kustomisasi')->insertBatch($grupKustomData);

        // 7. Seed PILIHAN_KUSTOMISASI
        $pilihanKustomData = [
            // Packaging (Group 1)
            ['id_pilihan' => 1, 'id_grup' => 1, 'nama_pilihan' => 'PAC MIE GACOAN'],
            ['id_pilihan' => 2, 'id_grup' => 1, 'nama_pilihan' => 'Original'],

            // Noodle (Group 2)
            ['id_pilihan' => 3, 'id_grup' => 2, 'nama_pilihan' => 'MIE GACOAN'],
            ['id_pilihan' => 4, 'id_grup' => 2, 'nama_pilihan' => 'MIE GACOAN LV 1'],
            ['id_pilihan' => 5, 'id_grup' => 2, 'nama_pilihan' => 'MIE GACOAN LV 2'],
            ['id_pilihan' => 6, 'id_grup' => 2, 'nama_pilihan' => 'MIE HOMPIMPA LV 1'],
            ['id_pilihan' => 7, 'id_grup' => 2, 'nama_pilihan' => 'MIE HOMPIMPA LV 2'],
            ['id_pilihan' => 8, 'id_grup' => 2, 'nama_pilihan' => 'MIE SUIT'],

            // Dimsum (Group 3)
            ['id_pilihan' => 9, 'id_grup' => 3, 'nama_pilihan' => 'UDANG KEJU'],
            ['id_pilihan' => 10, 'id_grup' => 3, 'nama_pilihan' => 'Siomay'],
            ['id_pilihan' => 11, 'id_grup' => 3, 'nama_pilihan' => 'Udang Rambutan'],

            // Beverages (Group 4)
            ['id_pilihan' => 12, 'id_grup' => 4, 'nama_pilihan' => 'ICE ORANGE'],
            ['id_pilihan' => 13, 'id_grup' => 4, 'nama_pilihan' => 'ES TEH MANIS'],
            ['id_pilihan' => 14, 'id_grup' => 4, 'nama_pilihan' => 'ES JERUK'],
        ];
        $db->table('pilihan_kustomisasi')->insertBatch($pilihanKustomData);

        // 8. Seed KATEGORI_MENU
        $kategoriData = [
            ['id_kategori' => 1, 'nama_kategori' => 'Favorit banyak orang!'],
            ['id_kategori' => 2, 'nama_kategori' => 'DIMSUM'],
            ['id_kategori' => 3, 'nama_kategori' => 'ES BUAH'],
            ['id_kategori' => 4, 'nama_kategori' => 'HOT BEVERAGES'],
            ['id_kategori' => 5, 'nama_kategori' => 'COLD BEVERAGES'],
            ['id_kategori' => 6, 'nama_kategori' => 'MIE GACOAN'],
            ['id_kategori' => 7, 'nama_kategori' => 'MIE HOMPIMPA'],
            ['id_kategori' => 8, 'nama_kategori' => 'MIE SUIT'],
            ['id_kategori' => 9, 'nama_kategori' => 'PACKAGE'],
        ];
        $db->table('kategori_menu')->insertBatch($kategoriData);

        // 9. Seed ITEM_MENU
        $itemData = [
            // DIMSUM (Kategori 2)
            [
                'id_item'     => 1,
                'id_kategori' => 2,
                'nama_item'   => 'LUMPIA UDANG',
                'harga'       => 10455.00,
                'gambar_url'  => 'https://images.unsplash.com/photo-1544025162-d76694265947?auto=format&fit=crop&q=80&w=400'
            ],
            [
                'id_item'     => 2,
                'id_kategori' => 2,
                'nama_item'   => 'UDANG RAMBUTAN',
                'harga'       => 10455.00,
                'gambar_url'  => 'https://images.unsplash.com/photo-1541696432-82c6da8ce7bf?auto=format&fit=crop&q=80&w=400'
            ],
            [
                'id_item'     => 3,
                'id_kategori' => 2,
                'nama_item'   => 'UDANG KEJU',
                'harga'       => 10455.00,
                'gambar_url'  => 'https://images.unsplash.com/photo-1607532941433-304659e8198a?auto=format&fit=crop&q=80&w=400'
            ],
            [
                'id_item'     => 4,
                'id_kategori' => 2,
                'nama_item'   => 'PANGSIT GORENG',
                'harga'       => 11364.00,
                'gambar_url'  => 'https://images.unsplash.com/photo-1563245372-f21724e3856d?auto=format&fit=crop&q=80&w=400'
            ],
            [
                'id_item'     => 5,
                'id_kategori' => 2,
                'nama_item'   => 'SIOMAY',
                'harga'       => 10455.00,
                'gambar_url'  => 'https://images.unsplash.com/photo-1563245372-f21724e3856d?auto=format&fit=crop&q=80&w=400'
            ],

            // ES BUAH (Kategori 3)
            [
                'id_item'     => 6,
                'id_kategori' => 3,
                'nama_item'   => 'ES GOBAK SODOR',
                'harga'       => 10455.00,
                'gambar_url'  => 'https://images.unsplash.com/photo-1497534446932-c925b458314e?auto=format&fit=crop&q=80&w=400'
            ],
            [
                'id_item'     => 7,
                'id_kategori' => 3,
                'nama_item'   => 'ES TEKLEK',
                'harga'       => 6500.00,
                'gambar_url'  => 'https://images.unsplash.com/photo-1513558161293-cdaf765ed2fd?auto=format&fit=crop&q=80&w=400'
            ],
            [
                'id_item'     => 8,
                'id_kategori' => 3,
                'nama_item'   => 'ES SLUKU BATHOK',
                'harga'       => 6500.00,
                'gambar_url'  => 'https://images.unsplash.com/photo-1556881286-fc6915169721?auto=format&fit=crop&q=80&w=400'
            ],

            // MINUMAN PANAS (Kategori 4)
            [
                'id_item'     => 9,
                'id_kategori' => 4,
                'nama_item'   => 'TEH MANIS PANAS',
                'harga'       => 4500.00,
                'gambar_url'  => 'https://images.unsplash.com/photo-1576092768241-dec231879fc3?auto=format&fit=crop&q=80&w=400'
            ],
            [
                'id_item'     => 10,
                'id_kategori' => 4,
                'nama_item'   => 'TEH TAWAR PANAS',
                'harga'       => 4000.00,
                'gambar_url'  => 'https://images.unsplash.com/photo-1594631252845-29fc4586b513?auto=format&fit=crop&q=80&w=400'
            ],
            [
                'id_item'     => 11,
                'id_kategori' => 4,
                'nama_item'   => 'JERUK PANAS',
                'harga'       => 5000.00,
                'gambar_url'  => 'https://images.unsplash.com/photo-1556881286-fc6915169721?auto=format&fit=crop&q=80&w=400'
            ],

            // MINUMAN DINGIN (Kategori 5)
            [
                'id_item'     => 12,
                'id_kategori' => 5,
                'nama_item'   => 'ES TEH MANIS',
                'harga'       => 5000.00,
                'gambar_url'  => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?auto=format&fit=crop&q=80&w=400'
            ],
            [
                'id_item'     => 13,
                'id_kategori' => 5,
                'nama_item'   => 'ES TEH TAWAR',
                'harga'       => 4500.00,
                'gambar_url'  => 'https://images.unsplash.com/photo-1594631252845-29fc4586b513?auto=format&fit=crop&q=80&w=400'
            ],
            [
                'id_item'     => 14,
                'id_kategori' => 5,
                'nama_item'   => 'ES JERUK',
                'harga'       => 6000.00,
                'gambar_url'  => 'https://images.unsplash.com/photo-1621506289937-a8e4df240d0b?auto=format&fit=crop&q=80&w=400'
            ],
            [
                'id_item'     => 15,
                'id_kategori' => 5,
                'nama_item'   => 'AIR MINERAL',
                'harga'       => 4500.00,
                'gambar_url'  => 'https://images.unsplash.com/photo-1608885898957-a599fb1b4670?auto=format&fit=crop&q=80&w=400'
            ],

            // MIE GACOAN (Kategori 6)
            [
                'id_item'     => 16,
                'id_kategori' => 6,
                'nama_item'   => 'MIE GACOAN',
                'harga'       => 11363.00,
                'gambar_url'  => 'https://images.unsplash.com/photo-1612927601601-6638404737ce?auto=format&fit=crop&q=80&w=400'
            ],
            [
                'id_item'     => 17,
                'id_kategori' => 6,
                'nama_item'   => 'MIE GACOAN LV 1',
                'harga'       => 11363.00,
                'gambar_url'  => 'https://images.unsplash.com/photo-1569718212165-3a8278d5f624?auto=format&fit=crop&q=80&w=400'
            ],
            [
                'id_item'     => 18,
                'id_kategori' => 6,
                'nama_item'   => 'MIE GACOAN LV 2',
                'harga'       => 11363.00,
                'gambar_url'  => 'https://images.unsplash.com/photo-1552611052-33e04de081de?auto=format&fit=crop&q=80&w=400'
            ],
            [
                'id_item'     => 19,
                'id_kategori' => 6,
                'nama_item'   => 'MIE GACOAN LV 3',
                'harga'       => 11363.00,
                'gambar_url'  => 'https://images.unsplash.com/photo-1612927601601-6638404737ce?auto=format&fit=crop&q=80&w=400'
            ],
            [
                'id_item'     => 20,
                'id_kategori' => 6,
                'nama_item'   => 'MIE GACOAN LV 4',
                'harga'       => 11363.00,
                'gambar_url'  => 'https://images.unsplash.com/photo-1569718212165-3a8278d5f624?auto=format&fit=crop&q=80&w=400'
            ],
            [
                'id_item'     => 21,
                'id_kategori' => 6,
                'nama_item'   => 'MIE GACOAN LV 6',
                'harga'       => 12500.00,
                'gambar_url'  => 'https://images.unsplash.com/photo-1552611052-33e04de081de?auto=format&fit=crop&q=80&w=400'
            ],
            [
                'id_item'     => 22,
                'id_kategori' => 6,
                'nama_item'   => 'MIE GACOAN LV 8',
                'harga'       => 12500.00,
                'gambar_url'  => 'https://images.unsplash.com/photo-1612927601601-6638404737ce?auto=format&fit=crop&q=80&w=400'
            ],

            // MIE HOMPIMPA (Kategori 7)
            [
                'id_item'     => 23,
                'id_kategori' => 7,
                'nama_item'   => 'MIE HOMPIMPA LV 1',
                'harga'       => 11363.00,
                'gambar_url'  => 'https://images.unsplash.com/photo-1585032226651-759b368d7246?auto=format&fit=crop&q=80&w=400'
            ],
            [
                'id_item'     => 24,
                'id_kategori' => 7,
                'nama_item'   => 'MIE HOMPIMPA LV 2',
                'harga'       => 11363.00,
                'gambar_url'  => 'https://images.unsplash.com/photo-1569718212165-3a8278d5f624?auto=format&fit=crop&q=80&w=400'
            ],

            // MIE SUIT (Kategori 8)
            [
                'id_item'     => 25,
                'id_kategori' => 8,
                'nama_item'   => 'MIE SUIT',
                'harga'       => 11363.00,
                'gambar_url'  => 'https://images.unsplash.com/photo-1612927601601-6638404737ce?auto=format&fit=crop&q=80&w=400'
            ],
        ];
        $db->table('item_menu')->insertBatch($itemData);

        // 10. Seed PAKET_MENU (Kategori Paket = 9)
        $paketData = [
            [
                'id_paket'    => 1,
                'id_kategori' => 9,
                'nama_paket'  => 'GASPOL 1 NEW',
                'harga'       => 27727.00,
                'gambar_url'  => 'https://images.unsplash.com/photo-1569718212165-3a8278d5f624?auto=format&fit=crop&q=80&w=400'
            ],
            [
                'id_paket'    => 2,
                'id_kategori' => 9,
                'nama_paket'  => 'GASPOL 2 NEW',
                'harga'       => 28636.00,
                'gambar_url'  => 'https://images.unsplash.com/photo-1585032226651-759b368d7246?auto=format&fit=crop&q=80&w=400'
            ],
            [
                'id_paket'    => 3,
                'id_kategori' => 9,
                'nama_paket'  => 'GASPOL 3 NEW',
                'harga'       => 26363.00,
                'gambar_url'  => 'https://images.unsplash.com/photo-1612927601601-6638404737ce?auto=format&fit=crop&q=80&w=400'
            ],
            [
                'id_paket'    => 4,
                'id_kategori' => 9,
                'nama_paket'  => 'COMBAT 2 NEW',
                'harga'       => 48181.00,
                'gambar_url'  => 'https://images.unsplash.com/photo-1569718212165-3a8278d5f624?auto=format&fit=crop&q=80&w=400'
            ],
            [
                'id_paket'    => 5,
                'id_kategori' => 9,
                'nama_paket'  => 'COMBAT 3 NEW',
                'harga'       => 69999.00,
                'gambar_url'  => 'https://images.unsplash.com/photo-1585032226651-759b368d7246?auto=format&fit=crop&q=80&w=400'
            ],
            [
                'id_paket'    => 6,
                'id_kategori' => 9,
                'nama_paket'  => 'BIRTHDAY PARTY 1',
                'harga'       => 32273.00,
                'gambar_url'  => 'https://images.unsplash.com/photo-1612927601601-6638404737ce?auto=format&fit=crop&q=80&w=400'
            ],
        ];
        $db->table('paket_menu')->insertBatch($paketData);

        // 11. Seed DETAIL_PAKET (Menghubungkan paket dengan item)
        $detailPaketData = [
            // GASPOL 1 NEW (Mie Gacoan Lvl 1 + Udang Keju + Ice Orange)
            ['id_paket' => 1, 'id_item' => 17, 'kuantitas' => 1], // Mie Gacoan Lvl 1
            ['id_paket' => 1, 'id_item' => 3,  'kuantitas' => 1], // Udang Keju
            ['id_paket' => 1, 'id_item' => 12, 'kuantitas' => 1], // Ice Orange

            // GASPOL 2 NEW (Mie Hompimpa Lvl 1 + Udang Keju + Ice Orange)
            ['id_paket' => 2, 'id_item' => 23, 'kuantitas' => 1], // Mie Hompimpa Lvl 1
            ['id_paket' => 2, 'id_item' => 3,  'kuantitas' => 1], // Udang Keju
            ['id_paket' => 2, 'id_item' => 12, 'kuantitas' => 1], // Ice Orange

            // GASPOL 3 NEW (Mie Suit + Udang Keju + Ice Orange)
            ['id_paket' => 3, 'id_item' => 25, 'kuantitas' => 1], // Mie Suit
            ['id_paket' => 3, 'id_item' => 3,  'kuantitas' => 1], // Udang Keju
            ['id_paket' => 3, 'id_item' => 12, 'kuantitas' => 1], // Ice Orange
        ];
        $db->table('detail_paket')->insertBatch($detailPaketData);
    }
}
