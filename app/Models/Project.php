<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
#[Fillable(['title', 'slug', 'description', 'image', 'location', 'completion_date', 'is_published'])]
class Project extends Model
{
    use HasFactory;

    public function files()
    {
        return $this->hasMany(File::class, 'parent_id')->where('category', 'project');
    }
}
