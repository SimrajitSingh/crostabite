<?php
namespace App\Models;
use CodeIgniter\Model;
class AdminUserModel extends Model
{
    protected $table='admin_users'; protected $primaryKey='id'; protected $returnType='array';
    protected $allowedFields=['name','email','password_hash','role','is_active','last_login_at'];
    protected $useTimestamps=true; protected $createdField='created_at'; protected $updatedField='updated_at';
}
