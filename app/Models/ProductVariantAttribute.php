<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Traits\QueryScopes;

class ProductVariantAttribute extends Model
{
    use HasFactory, QueryScopes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'product_variant_id',
        'attribute_id',
    ];
    protected $table = 'product_variants_attribute';
    
    // Định nghĩa quan hệ nhiều-một
    public function M_attributes()
    {
        return $this->belongsTo(Attribute::class, 'attribute_id', 'id');
    }
}