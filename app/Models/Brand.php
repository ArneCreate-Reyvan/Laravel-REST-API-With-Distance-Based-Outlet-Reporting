<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Brand extends Model
{
    use HasFactory;

    protected $primaryKey = 'brandId';

    protected $fillable = [
        'brandName',
        'logo',
        'banner',
    ];

    public function outlets()
    {
        // foreign key on outlets table, local key on brands table
        return $this->hasMany(Outlet::class, 'brandId', 'brandId');
    }

    public function products()
    {
        return $this->hasMany(Product::class, 'brandId', 'brandId');
    }
}
