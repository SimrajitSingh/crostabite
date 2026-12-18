<?php
namespace App\Models;
use CodeIgniter\Model;
class ProductToppingModel extends Model
{
    protected $table='product_toppings';
    protected $primaryKey='product_id';
    protected $returnType='array';
    protected $allowedFields=['product_id','topping_id','is_default','is_removable'];
    protected $useTimestamps=false;
}
