<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['name'];

    public function manuals()
    {
        return $this->hasMany(Manual::class);
    }
}
