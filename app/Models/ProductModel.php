<?php
namespace App\Models;
use CodeIgniter\Model;
class ProductModel extends Model
{
    protected $table='products'; protected $primaryKey='id'; protected $returnType='array';
    protected $allowedFields=['category_id','name','slug','short_description','description','image','food_type','spice_level','is_featured','is_bestseller','is_customizable','is_active','sort_order'];
    protected $useTimestamps=true; protected $createdField='created_at'; protected $updatedField='updated_at';
}
