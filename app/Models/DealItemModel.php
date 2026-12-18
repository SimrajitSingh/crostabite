<?php
namespace App\Models;

use CodeIgniter\Model;

class DealItemModel extends Model
{
    protected $table = 'deal_items';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = [
        'deal_id', 'category_id', 'product_id', 'variant_id', 'item_label',
        'size_label', 'selection_mode', 'is_free', 'quantity', 'item_role',
        'max_quantity', 'sort_order',
    ];
    protected $useTimestamps = false;
}
