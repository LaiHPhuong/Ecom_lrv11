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

class Slide extends Model
{
    use HasFactory, SoftDeletes, QueryScopes, HasTranslationFallback;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'keyword',
        'description',
        'setting',
        'publish',
        'meta_keyword',
        'user_id',
        'deleted_at',
    ];
    protected $table = 'slides';
    protected $primaryKey = 'id';
    
    // lưu dưới dạng json và xuât ra dạng mảng bình thường cho 2 name(cột) được chỉ định
    protected $casts = [
        'setting' => 'json',
    ];
    
    
    //============= ✅ NGÔN NGỮ ✅ =============//
    
    // override danh sách field dịch
    protected $translationFields = ['album','created_at','updated_at'];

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
        return $this->hasMany(SlideTranslation::class);
    }

    //============= ✅ ✅✅✅ ✅ =============//

}