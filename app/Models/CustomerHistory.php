<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

//sử dụng thư viện xóa mền
use Illuminate\Database\Eloquent\SoftDeletes;

use App\Traits\QueryScopes;

class CustomerHistory extends Model
{
    use HasFactory, QueryScopes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'customer_id',
        'login_at',
        'ip_address',
        'user_agent',
        'device',
        'os',
        'browser',
        'location',
        'created_at',
    ];
    protected $table = 'customers_login_history';
    protected $primaryKey = 'id';

    public function M_customer()
    {
        return $this->belongsTo(Ward::class,  'ward_id', 'id');
    }
}