<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class District extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
    ];

    protected $table = 'district';
    protected $primaryKey = 'id';
    public $incrementing = false;

    public function provinces()
    {
        return $this->belongsTo(Province::class,  'province_id', 'id');
    }
    public function wards()
    {
        return $this->hasMany(Ward::class, 'district_id', 'id');
    }
}
