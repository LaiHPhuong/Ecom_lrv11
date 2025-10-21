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

use App\Services\ProductService;

class Product extends Model
{
    use HasFactory, SoftDeletes, QueryScopes, HasTranslationFallback;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'product_category_id',

        'name',
        'description',
        'content',
        'canonical',
        'view',

        'image',
        'icon',
        'album',
        'meta_title',
        'meta_description',
        'meta_keyword',

        'code',
        'made_in',
        'price',
        'sale_price',

        'user_id',
        'order',
        'publish',
        'avtColor',
        'deleted_at',
    ];
    protected $table = 'products';

    protected $casts = [
        'avtColor' => 'json',
    ];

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
    // Một bản ghi trong bảng products có thể liên kết với nhiều bản ghi trong bảng products_translations.
    public function M_translations(): HasMany
    {
        return $this->hasMany(ProductTranslation::class);
    }

    //============= ✅ ✅✅✅ ✅ =============//

    ///
    public function M_users()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function M_products_category_product()
    {
        return $this->belongsToMany(ProductCategory::class, 'products_category_product', 'product_id', 'product_category_id');
    }
    
    // Định nghĩa quan hệ một-nhiều
    public function M_product_variants()
    {
        return $this->hasMany(ProductVariant::class);
    }

    // Tạo thuộc tính ảo attributeCategory
    public function getAttributeCategoryAttribute()
    {
        $attr_categoryIds = collect();

        foreach ($this->M_product_variants as $variant) {
            foreach ($variant->M_attributes as $attribute) {
                if ($attribute->M_attribute_categorys) {
                    $attr_categoryIds->push($attribute->M_attribute_categorys->id);
                }
            }
        }

        return $attributeCategory = $attr_categoryIds->unique()->values();
    }

    // Tạo thuộc tính ảo groupedAttribute (dạng: [category_id => [attr_id, ...]])
    public function getGroupedIdAttributeAttribute()
    {
        $groupedAttributes = [];

        foreach ($this->M_product_variants as $variant) {
            foreach ($variant->M_attributes as $attribute) {
                $categoryId = $attribute->attribute_category_id;
                $attributeId = $attribute->id;

                // Tránh trùng lặp ID
                if (!in_array($attributeId, $groupedAttributes[$categoryId] ?? [])) {
                    $groupedAttributes[$categoryId][] = $attributeId;
                }
            }
        }

        return $groupedAttributes;
    }

    // Tạo thuộc tính ảo attribute (dạng: [1, 2, 3, ...])
    public function getAttributeAttribute()
    {
        $attributeIds = [];

        foreach ($this->M_product_variants as $variant) {
            foreach ($variant->M_attributes as $attribute) {
                $attributeIds[] = $attribute->id;
            }
        }

        return array_values(array_unique($attributeIds));
    }

    // Tạo thuộc tính ảo Variant
    public function getVariantAttribute()
    {
        $variants = [];

        foreach ($this->M_product_variants as $variant) {
            $variants[] = [
                'price'      => $variant->price,
                'saleprice'  => $variant->sale_price,
                'quantity'   => $variant->quantity,
                'sku'        => $variant->sku,
                'file'       => $variant->image,
                'urlfile'    => $variant->image,
                'barcode'    => $variant->barcode,
                'album'      => $variant->album,
            ];
        }

        //Chuyển thành mảng kiểu cột (column-based array):
        $variantFormData = [];

        foreach ($variants as $variant) {
            foreach ($variant as $key => $value) {
                $variantFormData[$key][] = $value;
            }
        }

        return $variantFormData;
    }

    // build dữ liệu thông qua service , dựa vào các thuộc tính ảo
    protected $appends = ['option_attributes', 'const_attribute_map'];

    public function getOptionAttributesAttribute()
    {
        $service = app(ProductService::class);
        $result = $service->builOption($this, $this->languageCur, $this->languageDef);
        return $result['optionAttributes'];
    }

    public function getConstAttributeMapAttribute()
    {
        $service = app(ProductService::class);
        $result = $service->builOption($this, $this->languageCur, $this->languageDef);
        return $result['const_attributeMap'];
    }

    // ĐÁNH GIÁ

    public function M_reviews()
    {
        return $this->hasMany(Review::class, 'product_id');
    }

    public function getReviewCount()
    {
        // Đếm số lượng đánh giá có `product_id` tương ứng với `id` của sản phẩm này
        $review = $this->hasMany(Review::class, 'product_id')
                ->where('product_id', $this->id)
                ->where('publish', 1)
                ->where('parent_id', 0)
                ->get();
        $totalReview = $review->count();
        $totalScore = $totalReview > 0 ? number_format($review->sum('score') / $totalReview, 1) : 0;
        return [
            'totalReview' => $totalReview,
            'totalScore' => $totalScore
        ];
    }

}