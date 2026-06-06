<?php

namespace App\Models;

use CodeIgniter\Model;

class PromoVoucherModel extends Model
{
    protected $table            = 'PROMO_VOUCHER';
    protected $primaryKey       = 'id_promo';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['kode_promo', 'status_aktif'];

    /**
     * Memvalidasi kode voucher promo
     */
    public function getActiveVoucher(string $code)
    {
        return $this->where('kode_promo', strtoupper(trim($code)))
            ->where('status_aktif', 1)
            ->first();
    }
}
