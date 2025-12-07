<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'image_url', 'description'
    ];

    public function visitProducts()
    {
        return $this->hasMany(VisitProduct::class);
    }

    public function actionRequests()
    {
        return $this->hasMany(ActionRequest::class);
    }
}