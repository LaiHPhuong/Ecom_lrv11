<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

//sử dụng thư viện xóa mền
use Illuminate\Database\Eloquent\SoftDeletes;

use App\Traits\QueryScopes;

//Trait tái sử dụng cho tất cả các model đa ngôn ngữ.
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Traits\HasTranslationFallback;

class Attribute extends Model
{
    use HasFactory, SoftDeletes, QueryScopes, HasTranslationFallback;
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'attribute_category_id',

        'canonical',
        'image',
        'user_id',
        'publish',
        'deleted_at',
    ];
    protected $table = 'attributes';

    //============= ✅ NGÔN NGỮ ✅ =============//
    
    // override danh sách field dịch
    protected $translationFields = ['name','description','created_at','updated_at'];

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
        return $this->hasMany(AttributeTranslation::class);
    }

    //============= ✅ ✅✅✅ ✅ =============//


    // Định nghĩa quan hệ nhiều-một
    public function M_attribute_categorys()
    {
        return $this->belongsTo(AttributeCategory::class, 'attribute_category_id', 'id');
    }
}