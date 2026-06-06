<?php

namespace App\Models;

use CodeIgniter\Model;

class MejaModel extends Model
{
    protected $table            = 'meja';
    protected $primaryKey       = 'id_meja';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_outlet',
        'nomor_meja',
        'tipe_meja'
    ];

    // Dates
    protected $useTimestamps = false;

    /**
     * Memvalidasi apakah nomor meja ada di outlet tertentu
     * 
     * @param int $id_outlet
     * @param string $nomor_meja
     * @return array|null
     */
    public function getMejaByOutletAndNomor(int $id_outlet, string $nomor_meja)
    {
        return $this->where('id_outlet', $id_outlet)
                    ->where('nomor_meja', $nomor_meja)
                    ->first();
    }
}
