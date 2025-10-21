<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

//sử dụng thư viện xóa mền
use Illuminate\Database\Eloquent\SoftDeletes;

use App\Traits\QueryScopes;

//Trait tái sử dụng cho tất cả các model đa ngôn ngữ.
use App\Models\Traits\HasTranslationFallback;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProductCategory extends Model
{
    use HasFactory, SoftDeletes, QueryScopes, HasTranslationFallback;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'parent_id',
        'lft',
        'rgt',
        'level',

        'canonical',
        'image',
        'icon',
        'album',
        'meta_title',
        'meta_description',
        'meta_keyword',
        'user_id',
        'order',
        'publish',
        'deleted_at',
    ];
    protected $table = 'product_categorys';

    //============= ✅ NGÔN NGỮ ✅ =============//
    
    // override danh sách field dịch
    protected $translationFields = ['name','description','content','created_at','updated_at'];

    // Id ngôn ngữ
    public int $languageCur;
    public int $languageDef;
    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);

        $locale = app()->getLocale();
        $this->languageCur = Language::where('code', $locale)->value('id');

        $this->languageDef  = Language::where('code', env('APP_LOCALE'))->value('id');
    }

    //hasMany: 
    // Quan hệ "một - nhiều" (one-to-many). 
    public function M_translations(): HasMany
    {
        return $this->hasMany(ProductCategoryTranslation::class);
    }

    //============= ✅ ✅✅✅ ✅ =============//

    ////

    public function M_products()
    {
        return $this->belongsToMany(Product::class, 'products_category_product', 'product_category_id', 'product_id');
    }

}