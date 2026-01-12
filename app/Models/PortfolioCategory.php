<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PortfolioCategory extends Model
{
    protected $table = 'portfolio_categories';
    protected $guarded = [];

    public function projects()
    {
        return $this->belongsToMany(
            Project::class,
            'category_project',
            'category_id',
            'project_id'
        );
    }
}