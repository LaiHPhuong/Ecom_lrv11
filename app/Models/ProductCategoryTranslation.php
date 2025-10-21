<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

//sử dụng thư viện xóa mền
use Illuminate\Database\Eloquent\SoftDeletes;

use App\Traits\QueryScopes;

class ProductCategoryTranslation extends Model
{
    use HasFactory, QueryScopes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'product_category_id',
        'language_id',
        
        'name',
        'description',
        'content',
    ];
    protected $table = 'product_categorys_translations';

    //belongsTo
    //Quan hệ "nhiều - một" (many-to-one).
    public function M_product_categorys()
    {
        return $this->belongsTo(ProductCategory::class);
    }

    

}