<?php

namespace App\Models;

use CodeIgniter\Model;

class KaryawanModel extends Model
{
    protected $table            = 'karyawan';
    protected $primaryKey       = 'id_karyawan';
    protected $useAutoIncrement = true; 

    protected $allowedFields = [
        'nama_perusahaan',
        'nama_pic',
        'email_perusahaan', 
        'support_ticket',   
        'avg_weekly_usage_hours', 
        'last_login_days_ago'     
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}