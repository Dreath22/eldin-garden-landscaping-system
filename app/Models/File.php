<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class File extends Model
{
    use HasFactory;
    //

    protected $fillable = [
        'path',
        'filename',
        'mime_type',
        'parent_id',
        'category',
    ];


    /**
     * Get the project that owns this file (if the category is 'project').
     */
    public function project()
    {
        return $this->belongsTo(Project::class, 'parent_id');
    }

    /**
     * Get the service that owns this file (if the category is 'service').
     */
    public function service()
    {
        return $this->belongsTo(Service::class, 'parent_id');
    }
}
