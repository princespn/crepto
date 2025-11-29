<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use SoftDeletes;

    protected $fillable = [
        "shop_id", "ddsin", "hsncode_id", "prod_sku", "selling_price",
        "added_by", "name", "slug", "brand_id", "unit_id", "thumbnail_image",
        "gallery_images", "videos_link_second", "videos_link_first",
        "product_tags", "short_description", "description",
        "min_price", "max_price", "discount_value", "discount_type",
        "discount_start_date", "discount_end_date", "sell_target",
        "taxes_cgst", "taxes_sgst", "taxes_igst", "stock_qty",
        "is_published", "is_daily_deals", "is_featured",
        "min_purchase_qty", "max_purchase_qty",
        "has_variation", "has_warranty", "total_sale_count",
        "standard_delivery_hours", "express_delivery_hours",
        "size_guide", "meta_title", "meta_description", "meta_img"
    ];

    // RELATION: product belongs to many categories
    public function categories()
    {
        return $this->belongsToMany(Category::class, 'product_categories', 'product_id', 'category_id');
    }
}
