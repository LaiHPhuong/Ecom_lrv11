<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

//sử dụng thư viện xóa mền
use Illuminate\Database\Eloquent\SoftDeletes;

use App\Traits\QueryScopes;

class AttributeCategoryTranslation extends Model
{
    use HasFactory, QueryScopes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'attribute_category_id',
        'language_id',
        
        'name',
        'created_at',
        'updated_at',
        'deleted_at',
    ];
    protected $table = 'attribute_categorys_translations';

    //belongsTo
    //Quan hệ "nhiều - một" (many-to-one).
    public function M_attribute_categorys()
    {
        return $this->belongsTo(AttributeCategory::class);
    }

    

}