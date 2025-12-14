<?php

namespace Modules\Asynchronous\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Modules\Asynchronous\Database\Factories\AsyncFactory;

class Async extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'nama',
        'nim',
        'prodi',
        'fakultas',
        'universitas',
    ];

    // protected static function newFactory(): AsyncFactory
    // {
    //     // return AsyncFactory::new();
    // }
}
