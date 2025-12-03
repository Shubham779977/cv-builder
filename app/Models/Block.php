<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Block extends Model
{
    use HasFactory;

    protected $fillable = ['cv_id', 'block_type', 'block_order', 'block_data', 'block_title'];

    public function cv(){
        return $this->belongsTo(Cv::class);
    }

    protected $casts = [
    'block_data' => 'array',
];

}
