<?php

namespace App\Models;

use CodeIgniter\Model;

class EmployeeModel extends Model
{
    protected $table = 'employees';
    protected $primaryKey = 'id';
    protected $allowedFields = ['employee_code', 'full_name', 'email', 'department', 'position', 'employment_status', 'marital_status', 'base_salary', 'bank_name', 'bank_account_masked'];
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
}
