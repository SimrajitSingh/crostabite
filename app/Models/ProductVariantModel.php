<?php
namespace App\Models;
use CodeIgniter\Model;
class ProductVariantModel extends Model
{
    protected $table='product_variants'; protected $primaryKey='id'; protected $returnType='array';
    protected $allowedFields=['product_id','variant_name','size_name','crust_name','sku','price','compare_price','is_default','is_active','sort_order'];
    protected $useTimestamps=true; protected $createdField='created_at'; protected $updatedField='updated_at';
}
