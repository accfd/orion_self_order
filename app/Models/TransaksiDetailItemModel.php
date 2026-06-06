<?php

namespace App\Models;

use CodeIgniter\Model;

class TransaksiDetailItemModel extends Model
{
    protected $table            = 'TRANSAKSI_DETAIL_ITEM';
    protected $primaryKey       = 'id_detail_item';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'id_item',
        'id_transaksi',
        'id_pilihan',
        'catatan',
        'kuantitas',
        'harga_satuan'
    ];

    /**
     * Mendapatkan detail item untuk suatu transaksi
     */
    public function getDetailsByTransaksi(int $idTransaksi)
    {
        return $this->db->table('TRANSAKSI_DETAIL_ITEM tdi')
            ->select('tdi.*, im.nama_item, pk.nama_pilihan')
            ->join('ITEM_MENU im', 'im.id_item = tdi.id_item', 'left')
            ->join('PILIHAN_KUSTOMISASI pk', 'pk.id_pilihan = tdi.id_pilihan', 'left')
            ->where('tdi.id_transaksi', $idTransaksi)
            ->get()
            ->getResultArray();
    }
}
