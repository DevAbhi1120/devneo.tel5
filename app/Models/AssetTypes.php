<?php

namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;

class AssetTypes extends Model{
    protected $fillable = [
        'name',
        'status',
    ];
       
    protected $appends = ['asset_count'];
    public function getAssetCountAttribute()
    {
        return Assets::where('id',$this->id)->count();
    }
}