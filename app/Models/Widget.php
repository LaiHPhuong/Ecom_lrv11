<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Widget extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'region',
        'widget_class',
        'config',
        'position',
        'publish',
    ];

    protected $table = 'widgets';
    
    protected $casts = [
        'config' => 'json',  // tự động convert json string <-> array
    ];
}
