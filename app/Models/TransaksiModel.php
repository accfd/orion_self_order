<?php

namespace App\Models;

use CodeIgniter\Model;

class TransaksiModel extends Model
{
    protected $table            = 'TRANSAKSI';
    protected $primaryKey       = 'id_transaksi';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'id_pengguna',
        'id_outlet',
        'id_meja',
        'id_promo',
        'id_status',
        'nomor_invoice',
        'tipe_pesanan',
        'catatan_global',
        'total_akhir',
        'waktu_transaksi'
    ];

    /**
     * Mendapatkan detail lengkap transaksi beserta relasinya
     */
    public function getFullDetails(int $idTransaksi)
    {
        return $this->db->table('TRANSAKSI t')
            ->select('t.*, p.nama_lengkap, p.no_telepon, p.email, o.nama_outlet, o.alamat_outlet, m.nomor_meja, st.nama_status, pv.kode_promo')
            ->join('PENGGUNA p', 'p.id_pengguna = t.id_pengguna', 'left')
            ->join('OUTLET o', 'o.id_outlet = t.id_outlet', 'left')
            ->join('MEJA m', 'm.id_meja = t.id_meja', 'left')
            ->join('STATUS_TRANSAKSI st', 'st.id_status = t.id_status', 'left')
            ->join('PROMO_VOUCHER pv', 'pv.id_promo = t.id_promo', 'left')
            ->where('t.id_transaksi', $idTransaksi)
            ->get()
            ->getRowArray();
    }
}
