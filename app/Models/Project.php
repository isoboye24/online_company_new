<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $guarded = [];

    public function categories()
    {
        return $this->belongsToMany(
            PortfolioCategory::class,
            'category_project',
            'project_id',
            'category_id'
        );
    }
}