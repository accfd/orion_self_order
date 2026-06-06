<?php

namespace App\Models;

use CodeIgniter\Model;

class OutletModel extends Model
{
    protected $table            = 'outlet';
    protected $primaryKey       = 'id_outlet';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'nama_outlet',
        'alamat_outlet',
        'jam_operasional',
        'rating_outlet',
        'no_telepon_outlet'
    ];

    // Dates
    protected $useTimestamps = false;
}
