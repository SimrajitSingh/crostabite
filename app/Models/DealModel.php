<?php
namespace App\Models;

use CodeIgniter\Model;

class DealModel extends Model
{
    protected $table = 'deals';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = [
        'deal_section_id', 'title', 'slug', 'description', 'image', 'badge_text',
        'terms_text', 'currency_symbol', 'fulfillment_type', 'card_background_color',
        'card_text_color', 'card_border_color', 'badge_background_color',
        'badge_text_color', 'display_style', 'show_on_website', 'deal_type',
        'discount_value', 'fixed_price', 'min_order_amount', 'coupon_code',
        'auto_apply', 'start_at', 'end_at', 'usage_limit', 'usage_per_customer',
        'is_featured', 'is_active', 'sort_order',
    ];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
}
