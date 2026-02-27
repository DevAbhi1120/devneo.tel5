<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DiaryProducts extends Model{
    protected $fillable = [
        'name',
        'category_id',
    ];

    public function category() {
        return $this->belongsTo(DiaryProductCategories::class, 'category_id');
    }
    


}
