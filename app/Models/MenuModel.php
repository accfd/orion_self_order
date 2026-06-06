<?php

namespace App\Models;

use CodeIgniter\Model;

class MenuModel extends Model
{
    /**
     * Mendapatkan semua kategori menu
     */
    public function getKategori()
    {
        return $this->db->table('kategori_menu')->get()->getResultArray();
    }

    /**
     * Mendapatkan item menu berdasarkan ID Kategori
     * 
     * @param int $idKategori
     * @return array
     */
    public function getItemsByKategoriId(int $idKategori)
    {
        $builder = $this->db->table('item_menu');

        // Logika khusus untuk Kategori 1: "Favorit Banyak Orang"
        if ($idKategori === 1) {
            // Mengambil item-item populer yang representatif
            // ID: 16 (MIE GACOAN), 17 (MIE GACOAN LV 1), 3 (UDANG KEJU), 4 (PANGSIT GORENG), 6 (ES GOBAK SODOR)
            return $builder->whereIn('id_item', [16, 17, 3, 4, 6])
                           ->get()
                           ->getResultArray();
        }

        // Kategori normal lainnya
        return $builder->where('id_kategori', $idKategori)
                       ->get()
                       ->getResultArray();
    }

    /**
     * Mendapatkan semua item menu (untuk pencarian global)
     */
    public function getAllItems()
    {
        return $this->db->table('item_menu')->get()->getResultArray();
    }

    /**
     * Mendapatkan seluruh paket menu
     */
    public function getPaket()
    {
        return $this->db->table('paket_menu')->get()->getResultArray();
    }
}
