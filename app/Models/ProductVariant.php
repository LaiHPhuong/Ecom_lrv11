<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Traits\QueryScopes;

class ProductVariant extends Model
{
    use HasFactory, QueryScopes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'product_id',

        'name',
        'code',

        'price',
        'sale_price',

        'album',

        'quantity',

        'sku',

        'barcode',
        'file',
        'urlfile',

        'uuid',
    ];
    protected $table = 'product_variants';

    public $timestamps = false;

    public function M_products()
    {
        return $this->belongsTo(Product::class, 'product_id'); // nhớ chỉ định khóa ngoại nếu cần
    }

    // Định nghĩa quan hệ nhiều-nhiều
    public function M_attributes()
    {
        return $this->belongsToMany(
            Attribute::class,
            'product_variants_attribute',
            'product_variant_id',
            'attribute_id'
        )->orderBy('product_variants_attribute.id'); // sắp theo pivot id để đồng nhất thứ tự
    }
}