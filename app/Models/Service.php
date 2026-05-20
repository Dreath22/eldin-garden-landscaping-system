<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'slug',
        'description',
        'features',
        'base_price',
        'image',
        'is_active',
    ];

    /**
     * Relationship to the Files table
     */
    public function files()
    {
        return $this->hasMany(File::class, 'parent_id')->where('category', 'service');
    }
}
