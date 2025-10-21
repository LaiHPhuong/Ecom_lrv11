<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

//sử dụng thư viện xóa mền
use Illuminate\Database\Eloquent\SoftDeletes;

use App\Traits\QueryScopes;

class Review extends Model
{
    use HasFactory, SoftDeletes, QueryScopes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'product_id',
        'parent_id',
        'fullname',
        'phone',
        'email',
        'description',
        'gender',
        'score',
        'album',
        'publish',
        'deleted_at',
    ];
    protected $table = 'reviews';
    protected $primaryKey = 'id';

    public function M_products()
    {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }
    
    // Quan hệ đệ quy - lấy các comment con
    public function parent()
    {
        return $this->hasMany(Review::class, 'parent_id')->with('parent');
    }

    public function replies()
    {
        return $this->hasMany(Review::class, 'parent_id')->where('publish', '=', '1')->with('replies');
    }

}