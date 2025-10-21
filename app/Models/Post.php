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

class Post extends Model
{
    use HasFactory, SoftDeletes, QueryScopes, HasTranslationFallback;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'post_category_id',

        'canonical',
        'view',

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
    protected $table = 'posts';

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
    // Một bản ghi trong bảng posts có thể liên kết với nhiều bản ghi trong bảng posts_translations.
    public function M_translations(): HasMany
    {
        return $this->hasMany(PostTranslation::class);
    }

    //============= ✅ ✅✅✅ ✅ =============//
    
    public function M_posts_category_post()
    {
        return $this->belongsToMany(PostCategory::class, 'posts_category_post', 'post_id', 'post_category_id');
    }
    
    public function M_users()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}