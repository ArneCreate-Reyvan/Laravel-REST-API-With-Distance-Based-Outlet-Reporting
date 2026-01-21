<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Outlet extends Model
{
    use HasFactory;

    protected $primaryKey = 'outletId';

    protected $fillable = [
        'brandId',
        'outletName',
        'picture',
        'address',
        'latitude',
        'longitude',
    ];

    public function brand()
    {
        return $this->belongsTo(Brand::class, 'brandId', 'brandId');
    }
}
