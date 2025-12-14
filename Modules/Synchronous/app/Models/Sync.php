<?php

namespace Modules\Synchronous\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Modules\Synchronous\Database\Factories\SyncFactory;

class Sync extends Model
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

    // protected static function newFactory(): SyncFactory
    // {
    //     // return SyncFactory::new();
    // }
}
