<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

//sử dụng thư viện xóa mền
use Illuminate\Database\Eloquent\SoftDeletes;

use App\Traits\QueryScopes;

class SlideTranslation extends Model
{
    use HasFactory, QueryScopes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'album',
        'slide_id',
        'language_id',
    ];
    protected $table = 'slides_translations';

    // lưu dưới dạng json và xuât ra dạng mảng bình thường cho 2 name(cột) được chỉ định
    protected $casts = [
        'album' => 'json',
    ];

    //belongsTo
    //Quan hệ "nhiều - một" (many-to-one).
    public function M_slides()
    {
        return $this->belongsTo(Slide::class);
    }
}