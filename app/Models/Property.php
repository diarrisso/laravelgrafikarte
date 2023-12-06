<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;


class Property extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = ['title', 'image_path',  'description', 'surface', 'rooms', 'bedrooms' , 'floor', 'price', 'city', 'address', 'zip_code', 'sold'];


    protected $casts = [
        'sold'=> 'boolean',
        'created_at'=> 'string',
    ];
    public function options(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {

        return $this->belongsToMany(Option::class);
    }

    public function getSlug(): string {

        return Str::slug($this->title);
    }

    public function scopeAvailable(Builder $builder, bool $availlable = true): Builder
    {
        return $builder->where('sold', !$availlable);


    }

    public function scopeRecent(Builder $builder): Builder
    {
        return $builder->orderBy('created_at', 'desc');
    }


    public function imagerUrl(): string
    {
        return Storage::disk('public')->url($this->image_path);
    }

}
