<?php

namespace App\Models;

use CodeIgniter\Model;

class MasterRecordModel extends Model
{
    protected $table = 'hrd_master_records';
    protected $primaryKey = 'id';
    protected $allowedFields = ['module_key', 'code', 'name', 'description', 'config_json', 'is_active'];
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
}
