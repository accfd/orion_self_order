<?php

namespace App\Models;

use CodeIgniter\Model;

class TransaksiDetailPaketModel extends Model
{
    protected $table            = 'TRANSAKSI_DETAIL_PAKET';
    protected $primaryKey       = 'id_detail_paket';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'id_transaksi',
        'id_paket',
        'catatan',
        'kuantitas',
        'harga_satuan'
    ];

    /**
     * Mendapatkan detail paket untuk suatu transaksi
     */
    public function getDetailsByTransaksi(int $idTransaksi)
    {
        return $this->db->table('TRANSAKSI_DETAIL_PAKET tdp')
            ->select('tdp.*, pm.nama_paket')
            ->join('PAKET_MENU pm', 'pm.id_paket = tdp.id_paket', 'left')
            ->where('tdp.id_transaksi', $idTransaksi)
            ->get()
            ->getResultArray();
    }
}
