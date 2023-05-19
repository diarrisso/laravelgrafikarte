<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;


class Property extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'description', 'surface', 'rooms', 'bedrooms' , 'floor', 'price', 'city', 'address', 'zip_code', 'sold'];


    public function options(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {

        return $this->belongsToMany(Option::class);
    }

    public function getSlug(): string {

        return Str::slug($this->title);
    }

}
