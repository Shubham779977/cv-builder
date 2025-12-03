<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Template extends Model
{
    use HasFactory;

    protected $fillable = ['template_name', 'country_id', 'template_html', 'preview_image'];

    public function country(){
        return $this->belongsTo(Country::class);
    }

    public function cv(){
        return $this->hasMany(Cv::class);
    }

    protected $casts = [
    'template_blocks' => 'array', // Laravel will decode JSON to array
];

}
