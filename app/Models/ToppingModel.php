<?php
namespace App\Models;
use CodeIgniter\Model;
class ToppingModel extends Model
{
    protected $table='toppings'; protected $primaryKey='id'; protected $returnType='array';
    protected $allowedFields=['name','type','price','image','is_active','sort_order'];
    protected $useTimestamps=true; protected $createdField='created_at'; protected $updatedField='updated_at';
}
