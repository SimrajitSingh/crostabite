<?php
namespace App\Models;
use CodeIgniter\Model;
class BannerModel extends Model
{
    protected $table='banners'; protected $primaryKey='id'; protected $returnType='array';
    protected $allowedFields=['title','subtitle','image','button_text','button_url','position','sort_order','is_active','start_at','end_at'];
    protected $useTimestamps=true; protected $createdField='created_at'; protected $updatedField='updated_at';
}
