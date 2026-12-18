<?php
namespace App\Models;
use CodeIgniter\Model;
class CategoryModel extends Model
{
    protected $table='categories'; protected $primaryKey='id'; protected $returnType='array';
    protected $allowedFields=['name','slug','description','image','sort_order','is_active'];
    protected $useTimestamps=true; protected $createdField='created_at'; protected $updatedField='updated_at';
}
