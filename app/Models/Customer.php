<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;

use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

//sử dụng thư viện xóa mền
use Illuminate\Database\Eloquent\SoftDeletes;

use App\Traits\QueryScopes;

use Illuminate\Support\Facades\DB;

class Customer extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes, QueryScopes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'code',
        'name',

        'email',
        'password',

        'phone',
        'image',
        'brithday',

        'address',
        'province_id',
        'district_id',
        'ward_id',
        
        'description',

        'delete_at',
        'publish'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    protected $table = 'customers';
    protected $primaryKey = 'id';
    public $incrementing = false;


    public function M_Province()
    {
        return $this->belongsTo(Province::class,  'province_id', 'id');
    }

    public function M_District()
    {
        return $this->belongsTo(District::class,  'district_id', 'id');
    }

    public function M_Ward()
    {
        return $this->belongsTo(Ward::class,  'ward_id', 'id');
    }
    
    public function M_CustomerHistory()
    {
        return $this->hasMany(CustomerHistory::class, 'customer_id');
    }

    public function recentLoginHistories($limit = 10)
    {
        return $this->M_CustomerHistory()
                ->orderBy('login_at', 'desc')
                ->take($limit)
                ->get();
    }

    public function M_orders()
    {
        return $this->hasMany(Order::class, 'customer_id', 'id');
    }
}