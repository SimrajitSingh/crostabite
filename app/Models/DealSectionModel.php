<?php
namespace App\Models;

use CodeIgniter\Model;

class DealSectionModel extends Model
{
    protected $table = 'deal_sections';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = [
        'name', 'slug', 'subtitle', 'description', 'fulfillment_type',
        'is_active', 'sort_order',
    ];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
}
