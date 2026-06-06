<?php

namespace App\Controllers;

use App\Models\OutletModel;
use App\Models\MejaModel;
use App\Models\MenuModel;
use App\Models\PenggunaModel;
use App\Models\TransaksiModel;
use App\Models\TransaksiDetailItemModel;
use App\Models\TransaksiDetailPaketModel;
use App\Models\PromoVoucherModel;

class Order extends BaseController
{
    protected $outletModel;
    protected $mejaModel;
    protected $menuModel;
    protected $penggunaModel;
    protected $transaksiModel;
    protected $transaksiDetailItemModel;
    protected $transaksiDetailPaketModel;
    protected $promoVoucherModel;
    protected $session;

    public function __construct()
    {
        $this->outletModel = new OutletModel();
        $this->mejaModel = new MejaModel();
        $this->menuModel = new MenuModel();
        $this->penggunaModel = new PenggunaModel();
        $this->transaksiModel = new TransaksiModel();
        $this->transaksiDetailItemModel = new TransaksiDetailItemModel();
        $this->transaksiDetailPaketModel = new TransaksiDetailPaketModel();
        $this->promoVoucherModel = new PromoVoucherModel();
        $this->session = \Config\Services::session();
    }

    /**
     * Halaman Landing Page setelah scan QR
     */
    public function landing()
    {
        $idOutlet = $this->request->getGet('scrt');

        // Fallback default jika tidak ada parameter scrt agar tidak error
        if (empty($idOutlet)) {
            $idOutlet = 1; 
        }

        $outlet = $this->outletModel->find($idOutlet);

        if (!$outlet) {
            return $this->showError('Outlet tidak ditemukan. Silakan scan QR Code yang valid.');
        }

        return view('order/landing', [
            'title'  => 'Orion Self Order - ' . $outlet['nama_outlet'],
            'outlet' => $outlet
        ]);
    }

    /**
     * Memproses pilihan tipe pesanan (Dine In / Take Away)
     */
    public function setTipe()
    {
        $tipePesanan = $this->request->getPost('tipe_pesanan');
        $idOutlet = $this->request->getPost('id_outlet');

        if (empty($idOutlet)) {
            $idOutlet = 1;
        }

        $outlet = $this->outletModel->find($idOutlet);
        if (!$outlet) {
            return $this->showError('Outlet tidak valid.');
        }

        if ($tipePesanan === 'dine_in') {
            $nomorMeja = trim($this->request->getPost('nomor_meja') ?? '');

            if (empty($nomorMeja)) {
                return redirect()->to('/?scrt=' . $idOutlet)->with('error', 'Nomor meja harus diisi untuk Dine In.');
            }

            // Validasi nomor meja
            $meja = $this->mejaModel->getMejaByOutletAndNomor($idOutlet, $nomorMeja);

            if (!$meja) {
                return redirect()->to('/?scrt=' . $idOutlet)->with('error', 'Nomor meja tidak terdaftar di outlet ini.');
            }

            $this->session->set([
                'tipe_pesanan' => 'dine_in',
                'id_meja'      => $meja['id_meja'],
                'nomor_meja'   => $meja['nomor_meja'],
                'id_outlet'    => $idOutlet,
                'nama_outlet'  => $outlet['nama_outlet']
            ]);

        } elseif ($tipePesanan === 'take_away') {
            $this->session->set([
                'tipe_pesanan' => 'take_away',
                'id_meja'      => null,
                'nomor_meja'   => null,
                'id_outlet'    => $idOutlet,
                'nama_outlet'  => $outlet['nama_outlet']
            ]);
        } else {
            return redirect()->to('/?scrt=' . $idOutlet)->with('error', 'Tipe pesanan tidak valid.');
        }

        return redirect()->to('menu');
    }

    /**
     * Halaman menu utama
     */
    public function menu()
    {
        if (!$this->session->has('tipe_pesanan') || !$this->session->has('id_outlet')) {
            return redirect()->to('/')->with('error', 'Silakan tentukan tipe pesanan terlebih dahulu.');
        }

        $idOutlet = $this->session->get('id_outlet');
        $outlet = $this->outletModel->find($idOutlet);

        if (!$outlet) {
            return $this->showError('Outlet tidak ditemukan.');
        }

        // Ambil data menu
        $kategori = $this->menuModel->getKategori();
        $menuData = [];

        foreach ($kategori as $kat) {
            $idKat = (int)$kat['id_kategori'];
            if ($idKat === 9) {
                $menuData[$idKat] = $this->menuModel->getPaket();
            } else {
                $menuData[$idKat] = $this->menuModel->getItemsByKategoriId($idKat);
            }
        }

        // Keranjang belanja
        $cart = $this->session->get('cart') ?? [];
        $cartCount = 0;
        $cartSubtotal = 0;
        foreach ($cart as $item) {
            $cartCount += $item['qty'];
            $cartSubtotal += $item['subtotal'];
        }

        // Bahasa aktif
        $lang = $this->session->get('lang') ?? 'id';

        return view('order/menu', [
            'title'        => 'Menu - ' . $outlet['nama_outlet'],
            'outlet'       => $outlet,
            'kategori'     => $kategori,
            'menuData'     => $menuData,
            'cartCount'    => $cartCount,
            'cartSubtotal' => $cartSubtotal,
            'cart'         => $cart,
            'lang'         => $lang
        ]);
    }

    /**
     * Halaman Detail Kustomisasi (Halaman 3 & 3.1)
     */
    public function detail(int $id)
    {
        $tipe = $this->request->getGet('tipe') ?? 'item';

        if ($tipe === 'paket') {
            $db = \Config\Database::connect();
            $menu = $db->table('paket_menu')->where('id_paket', $id)->get()->getRowArray();
        } else {
            $db = \Config\Database::connect();
            $menu = $db->table('item_menu')->where('id_item', $id)->get()->getRowArray();
        }

        if (!$menu) {
            return $this->showError('Menu tidak ditemukan.');
        }

        // Opsi kustomisasi
        $options = [];
        if ($tipe === 'paket') {
            // Load items under 01_NOODLE, 02A_DIMSUM, 03_BEVERAGES
            // Untuk visual 100% mirip screenshot, kita kueri pilihan dari grup kustomisasi
            $db = \Config\Database::connect();
            $grupList = $db->table('grup_kustomisasi')->get()->getResultArray();
            foreach ($grupList as $grup) {
                $pilihan = $db->table('pilihan_kustomisasi')
                    ->where('id_grup', $grup['id_grup'])
                    ->get()
                    ->getResultArray();
                $options[] = [
                    'grup' => $grup,
                    'pilihan' => $pilihan
                ];
            }
        } else {
            // Untuk menu biasa, tampilkan grup PACKAGING (grup_id = 1)
            $db = \Config\Database::connect();
            $grup = $db->table('grup_kustomisasi')->where('id_grup', 1)->get()->getRowArray();
            $pilihan = $db->table('pilihan_kustomisasi')->where('id_grup', 1)->get()->getResultArray();
            $options[] = [
                'grup' => $grup,
                'pilihan' => $pilihan
            ];
        }

        return view('order/detail', [
            'title'   => 'Kustomisasi - ' . ($tipe === 'paket' ? $menu['nama_paket'] : $menu['nama_item']),
            'menu'    => $menu,
            'tipe'    => $tipe,
            'options' => $options
        ]);
    }

    /**
     * Tambah item dengan kustomisasi ke keranjang
     */
    public function addToCart()
    {
        $id = (int)$this->request->getPost('id');
        $tipe = $this->request->getPost('tipe'); // 'item' atau 'paket'
        $qty = (int)($this->request->getPost('qty') ?? 1);
        $customizationIds = $this->request->getPost('customization') ?? []; // Array id_pilihan
        $catatan = trim($this->request->getPost('catatan') ?? '');

        if (empty($id) || !in_array($tipe, ['item', 'paket'])) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Parameter tidak valid.'
            ])->setStatusCode(400);
        }

        $name = '';
        $price = 0.00;
        $gambar = '';

        $db = \Config\Database::connect();

        if ($tipe === 'item') {
            $item = $db->table('item_menu')->where('id_item', $id)->get()->getRowArray();
            if (!$item) {
                return $this->response->setJSON(['status' => 'error', 'message' => 'Item menu tidak ditemukan.'])->setStatusCode(404);
            }
            $name = $item['nama_item'];
            $price = (float)$item['harga'];
            $gambar = $item['gambar_url'];
        } else {
            $paket = $db->table('paket_menu')->where('id_paket', $id)->get()->getRowArray();
            if (!$paket) {
                return $this->response->setJSON(['status' => 'error', 'message' => 'Paket menu tidak ditemukan.'])->setStatusCode(404);
            }
            $name = $paket['nama_paket'];
            $price = (float)$paket['harga'];
            $gambar = $paket['gambar_url'];
        }

        // Ambil nama kustomisasi pilihan dari DB
        $customizationNames = [];
        $pilihanIds = [];
        if (!empty($customizationIds)) {
            $choices = $db->table('pilihan_kustomisasi')
                ->whereIn('id_pilihan', $customizationIds)
                ->get()
                ->getResultArray();
            foreach ($choices as $c) {
                $customizationNames[] = $c['nama_pilihan'];
                $pilihanIds[] = (int)$c['id_pilihan'];
            }
        }

        // Buat key unik untuk baris keranjang berdasarkan ID, tipe, pilihan kustomisasi, dan catatan
        sort($pilihanIds);
        $cartKey = md5($tipe . '_' . $id . '_' . implode(',', $pilihanIds) . '_' . $catatan);

        // Ambil keranjang dari session
        $cart = $this->session->get('cart') ?? [];

        if (isset($cart[$cartKey])) {
            $cart[$cartKey]['qty'] += $qty;
            $cart[$cartKey]['subtotal'] = $cart[$cartKey]['qty'] * $cart[$cartKey]['harga'];
        } else {
            $cart[$cartKey] = [
                'key'            => $cartKey,
                'tipe'           => $tipe,
                'id'             => $id,
                'nama'           => $name,
                'harga'          => $price,
                'qty'            => $qty,
                'gambar_url'     => $gambar,
                'pilihan_ids'    => $pilihanIds,
                'kustomisasi'    => implode(', ', $customizationNames),
                'catatan'        => $catatan,
                'subtotal'       => $price * $qty
            ];
        }

        $this->session->set('cart', $cart);

        $cartCount = 0;
        $cartSubtotal = 0;
        foreach ($cart as $c) {
            $cartCount += $c['qty'];
            $cartSubtotal += $c['subtotal'];
        }

        return $this->response->setJSON([
            'status'       => 'success',
            'message'      => esc($name) . ' berhasil ditambahkan!',
            'cartCount'    => $cartCount,
            'cartSubtotal' => $cartSubtotal
        ]);
    }

    /**
     * Halaman Review Cart / Ulasan Pesanan (Halaman 4 & 4.1)
     */
    public function cart()
    {
        $cart = $this->session->get('cart') ?? [];

        if (empty($cart)) {
            return redirect()->to('menu');
        }

        $subtotal = 0;
        $cartCount = 0;
        foreach ($cart as $item) {
            $subtotal += $item['subtotal'];
            $cartCount += $item['qty'];
        }

        // Perhitungan Pajak PB1 10% dan Pembulatan khas Gacoan
        $pajak = $subtotal * 0.10;
        $totalSementara = $subtotal + $pajak;

        // Logika Pembulatan agar genap kelipatan 500 atau 100
        $totalBulat = ceil($totalSementara / 100) * 100; 
        $pembulatan = $totalBulat - $totalSementara;

        // Menu Terkait (Rekomendasi pendukung: UDANG KEJU & MIE GACOAN LV 1)
        $db = \Config\Database::connect();
        $rekomendasi = $db->table('item_menu')->whereIn('id_item', [3, 17])->get()->getResultArray();

        return view('order/cart', [
            'title'        => 'Keranjang Belanja',
            'cart'         => $cart,
            'cartCount'    => $cartCount,
            'subtotal'     => $subtotal,
            'pajak'        => $pajak,
            'pembulatan'   => $pembulatan,
            'total'        => $totalBulat,
            'rekomendasi'  => $rekomendasi,
            'catatanGlobal' => $this->session->get('catatan_global') ?? ''
        ]);
    }

    /**
     * AJAX Update kuantitas item di keranjang
     */
    public function updateCart()
    {
        $key = $this->request->getPost('key');
        $action = $this->request->getPost('action'); // 'plus' atau 'minus'

        $cart = $this->session->get('cart') ?? [];

        if (isset($cart[$key])) {
            if ($action === 'plus') {
                $cart[$key]['qty'] += 1;
            } else {
                $cart[$key]['qty'] -= 1;
            }

            if ($cart[$key]['qty'] <= 0) {
                unset($cart[$key]);
            } else {
                $cart[$key]['subtotal'] = $cart[$key]['qty'] * $cart[$key]['harga'];
            }

            $this->session->set('cart', $cart);
        }

        $subtotal = 0;
        $cartCount = 0;
        foreach ($cart as $item) {
            $subtotal += $item['subtotal'];
            $cartCount += $item['qty'];
        }

        $pajak = $subtotal * 0.10;
        $totalSementara = $subtotal + $pajak;
        $totalBulat = ceil($totalSementara / 100) * 100;
        $pembulatan = $totalBulat - $totalSementara;

        return $this->response->setJSON([
            'status'       => 'success',
            'cartCount'    => $cartCount,
            'subtotal'     => $subtotal,
            'pajak'        => $pajak,
            'pembulatan'   => $pembulatan,
            'total'        => $totalBulat,
            'itemQty'      => isset($cart[$key]) ? $cart[$key]['qty'] : 0,
            'itemSubtotal' => isset($cart[$key]) ? $cart[$key]['subtotal'] : 0
        ]);
    }

    /**
     * AJAX Hapus item dari keranjang
     */
    public function removeCart()
    {
        $key = $this->request->getPost('key');
        $cart = $this->session->get('cart') ?? [];

        if (isset($cart[$key])) {
            unset($cart[$key]);
            $this->session->set('cart', $cart);
        }

        return $this->response->setJSON(['status' => 'success']);
    }

    /**
     * Menyimpan Catatan Transaksi Global
     */
    public function saveCatatan()
    {
        $catatan = trim($this->request->getPost('catatan') ?? '');
        $this->session->set('catatan_global', $catatan);

        return $this->response->setJSON([
            'status'  => 'success',
            'catatan' => $catatan
        ]);
    }

    /**
     * Halaman Pembayaran (Halaman 5 s.d 5.5)
     */
    public function payment(int $idTransaksi = 0)
    {
        // Jika tidak ada ID Transaksi dari parameter, kita ambil subtotal dan total sementara dari session cart
        $cart = $this->session->get('cart') ?? [];
        if (empty($cart) && $idTransaksi === 0) {
            return redirect()->to('menu');
        }

        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += $item['subtotal'];
        }
        $pajak = $subtotal * 0.10;
        $total = ceil(($subtotal + $pajak) / 100) * 100;

        // Ambil info profile aktif
        $profil = $this->session->get('profil') ?? [
            'nama' => '',
            'telepon' => '',
            'email' => ''
        ];

        return view('order/payment', [
            'title'       => 'Pilih Pembayaran',
            'subtotal'    => $subtotal,
            'total'       => $total,
            'profil'      => $profil,
            'nomorMeja'   => $this->session->get('nomor_meja') ?? '7',
            'idTransaksi' => $idTransaksi
        ]);
    }

    /**
     * Memproses Pengajuan Transaksi / Checkout Utama
     */
    public function submitPayment()
    {
        $nama = trim($this->request->getPost('nama') ?? '');
        $telepon = trim($this->request->getPost('telepon') ?? '');
        $email = trim($this->request->getPost('email') ?? '');
        $metodeBayar = $this->request->getPost('metode_bayar'); // 'online' atau 'kasir'
        $voucherCode = trim($this->request->getPost('voucher') ?? '');

        if (empty($nama)) {
            return redirect()->back()->with('error', 'Nama Lengkap wajib diisi.');
        }

        // Simpan data profil ke session
        $this->session->set('profil', [
            'nama' => $nama,
            'telepon' => $telepon,
            'email' => $email
        ]);

        $db = \Config\Database::connect();

        // 1. Simpan atau Dapatkan PENGGUNA
        $pengguna = $db->table('PENGGUNA')
            ->where('no_telepon', $telepon)
            ->get()
            ->getRowArray();

        if (!$pengguna) {
            $db->table('PENGGUNA')->insert([
                'nama_lengkap' => $nama,
                'no_telepon'   => $telepon,
                'email'        => $email,
                'id_bahasa'    => 1 // Default Indonesia
            ]);
            $idPengguna = $db->insertID();
        } else {
            $idPengguna = $pengguna['id_pengguna'];
            $db->table('PENGGUNA')->where('id_pengguna', $idPengguna)->update([
                'nama_lengkap' => $nama,
                'email'        => $email
            ]);
        }

        // Hitung total dari keranjang belanja
        $cart = $this->session->get('cart') ?? [];
        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += $item['subtotal'];
        }

        // Diskon voucher
        $idPromo = null;
        $diskon = 0;
        if (!empty($voucherCode)) {
            $voucher = $db->table('promo_voucher')
                ->where('kode_promo', strtoupper($voucherCode))
                ->where('status_aktif', 1)
                ->get()
                ->getRowArray();
            if ($voucher) {
                $idPromo = $voucher['id_promo'];
                $diskon = 5000.00; // Flat diskon promo
            }
        }

        $pajak = $subtotal * 0.10;
        $totalSementara = ($subtotal + $pajak) - $diskon;
        $totalAkhir = ceil($totalSementara / 100) * 100;
        $pembulatan = $totalAkhir - $totalSementara;

        // Buat Transaksi
        $idOutlet = $this->session->get('id_outlet') ?? 1;
        $idMeja = $this->session->get('id_meja') ?? 7; // Default meja ID 7
        $nomorInvoice = 'MBSS' . date('YmdHis') . rand(10, 99);

        $db->table('TRANSAKSI')->insert([
            'id_pengguna'    => $idPengguna,
            'id_outlet'      => $idOutlet,
            'id_meja'        => $idMeja,
            'id_promo'       => $idPromo,
            'id_status'      => 1, // Pending
            'nomor_invoice'  => $nomorInvoice,
            'tipe_pesanan'   => $this->session->get('tipe_pesanan') ?? 'dine_in',
            'catatan_global' => $this->session->get('catatan_global') ?? '',
            'total_akhir'    => $totalAkhir
        ]);
        $idTransaksi = $db->insertID();

        // Simpan Detail Transaksi
        foreach ($cart as $item) {
            if ($item['tipe'] === 'item') {
                $idPilihan = !empty($item['pilihan_ids']) ? $item['pilihan_ids'][0] : 2; // Default "Original"
                $db->table('TRANSAKSI_DETAIL_ITEM')->insert([
                    'id_item'      => $item['id'],
                    'id_transaksi' => $idTransaksi,
                    'id_pilihan'   => $idPilihan,
                    'catatan'      => $item['catatan'],
                    'kuantitas'    => $item['qty'],
                    'harga_satuan' => $item['harga']
                ]);
            } else {
                $db->table('TRANSAKSI_DETAIL_PAKET')->insert([
                    'id_transaksi' => $idTransaksi,
                    'id_paket'     => $item['id'],
                    'catatan'      => $item['catatan'],
                    'kuantitas'    => $item['qty'],
                    'harga_satuan' => $item['harga']
                ]);
            }
        }

        // Tambah biaya lainnya (PB1 Pajak) & Pembulatan ke tabel KOMPONEN_BIAYA
        $db->table('KOMPONEN_BIAYA')->insert([
            'id_transaksi' => $idTransaksi,
            'jenis_biaya'  => 'PB1 10%',
            'nominal'      => $pajak
        ]);
        if ($pembulatan > 0) {
            $db->table('KOMPONEN_BIAYA')->insert([
                'id_transaksi' => $idTransaksi,
                'jenis_biaya'  => 'Pembulatan',
                'nominal'      => $pembulatan
            ]);
        }

        // Catat cara bayar di tabel PEMBAYARAN
        $db->table('PEMBAYARAN')->insert([
            'id_transaksi' => $idTransaksi,
            'metode_bayar' => $metodeBayar,
            'channel'      => $metodeBayar === 'online' ? 'QRIS' : 'Cashier',
            'nominal'      => $totalAkhir
        ]);

        // Bersihkan Keranjang
        $this->session->remove('cart');
        $this->session->remove('catatan_global');

        // Redirect berdasarkan metode
        if ($metodeBayar === 'online') {
            return redirect()->to('payment/qris/' . $idTransaksi);
        } else {
            return redirect()->to('order/summary/' . $idTransaksi);
        }
    }

    /**
     * Halaman Pembayaran QRIS (Halaman 6)
     */
    public function qris(int $idTransaksi)
    {
        $db = \Config\Database::connect();
        $transaksi = $db->table('TRANSAKSI')->where('id_transaksi', $idTransaksi)->get()->getRowArray();

        if (!$transaksi) {
            return $this->showError('Transaksi tidak ditemukan.');
        }

        return view('order/qris', [
            'title'     => 'Bayar QRIS Gacoan',
            'transaksi' => $transaksi
        ]);
    }

    /**
     * Simulasi Pembayaran Sukses
     */
    public function simulatePay()
    {
        $idTransaksi = (int)$this->request->getPost('id_transaksi');

        $db = \Config\Database::connect();
        $db->table('TRANSAKSI')
            ->where('id_transaksi', $idTransaksi)
            ->update(['id_status' => 2]); // Paid / Lunas

        return $this->response->setJSON([
            'status'  => 'success',
            'message' => 'Simulasi Pembayaran Berhasil!'
        ]);
    }

    /**
     * Halaman Ringkasan QR Code Kasir (Halaman 6.1)
     */
    public function summary(int $idTransaksi)
    {
        $db = \Config\Database::connect();
        $transaksi = $db->table('TRANSAKSI t')
            ->select('t.*, m.nomor_meja, o.nama_outlet')
            ->join('MEJA m', 'm.id_meja = t.id_meja', 'left')
            ->join('OUTLET o', 'o.id_outlet = t.id_outlet', 'left')
            ->where('t.id_transaksi', $idTransaksi)
            ->get()
            ->getRowArray();

        if (!$transaksi) {
            return $this->showError('Transaksi tidak ditemukan.');
        }

        // Ambil item belanja
        $items = $this->transaksiDetailItemModel->getDetailsByTransaksi($idTransaksi);
        $pakets = $this->transaksiDetailPaketModel->getDetailsByTransaksi($idTransaksi);

        // Biaya lainnya
        $biaya = $db->table('KOMPONEN_BIAYA')->where('id_transaksi', $idTransaksi)->get()->getResultArray();
        $pajak = 0;
        foreach ($biaya as $b) {
            if (str_contains($b['jenis_biaya'], 'PB1')) {
                $pajak = $b['nominal'];
            }
        }

        return view('order/summary', [
            'title'     => 'Ringkasan Pesanan',
            'transaksi' => $transaksi,
            'items'     => $items,
            'pakets'    => $pakets,
            'pajak'     => $pajak
        ]);
    }

    /**
     * Halaman Profil Tamu & Pengaturan (Halaman 7 & 7.4)
     */
    public function profile()
    {
        $profil = $this->session->get('profil');
        return view('order/profile', [
            'title'  => 'Profil',
            'profil' => $profil
        ]);
    }

    /**
     * Edit Profile Page (Halaman 7.5)
     */
    public function editProfile()
    {
        $profil = $this->session->get('profil') ?? [
            'nama' => '',
            'telepon' => '',
            'email' => ''
        ];
        return view('order/edit_profile', [
            'title'  => 'Edit Profile',
            'profil' => $profil
        ]);
    }

    /**
     * Simpan Profile dari Form
     */
    public function saveProfile()
    {
        $nama = trim($this->request->getPost('name') ?? '');
        $telepon = trim($this->request->getPost('whatsapp') ?? '');
        $email = trim($this->request->getPost('email') ?? '');

        $this->session->set('profil', [
            'nama' => $nama,
            'telepon' => $telepon,
            'email' => $email
        ]);

        return redirect()->to('profile');
    }

    /**
     * Riwayat Transaksi (Halaman 7.1)
     */
    public function history()
    {
        $profil = $this->session->get('profil');

        $transaksiList = [];
        if ($profil && isset($profil['telepon'])) {
            $db = \Config\Database::connect();
            // Cari ID pengguna
            $pengguna = $db->table('PENGGUNA')->where('no_telepon', $profil['telepon'])->get()->getRowArray();
            if ($pengguna) {
                $transaksiList = $db->table('TRANSAKSI t')
                    ->select('t.*, o.nama_outlet, st.nama_status')
                    ->join('OUTLET o', 'o.id_outlet = t.id_outlet', 'left')
                    ->join('STATUS_TRANSAKSI st', 'st.id_status = t.id_status', 'left')
                    ->where('t.id_pengguna', $pengguna['id_pengguna'])
                    ->orderBy('t.id_transaksi', 'DESC')
                    ->get()
                    ->getResultArray();
            }
        }

        return view('order/history', [
            'title'     => 'Riwayat Pesanan',
            'transaksi' => $transaksiList
        ]);
    }

    /**
     * Simpan Bahasa Pilihan
     */
    public function setLanguage()
    {
        $lang = $this->request->getPost('lang') ?? 'id';
        $this->session->set('lang', $lang);

        return $this->response->setJSON(['status' => 'success']);
    }

    /**
     * Logout
     */
    public function logout()
    {
        $this->session->remove('profil');
        return redirect()->to('profile');
    }

    /**
     * Helper untuk menampilkan halaman error
     */
    private function showError(string $message)
    {
        return view('errors/html/error_custom', [
            'title'   => 'Error Orion Self Order',
            'message' => $message
        ]);
    }
}
