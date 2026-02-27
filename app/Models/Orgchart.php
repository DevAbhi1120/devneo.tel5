<?php 
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Orgchart extends Model
{
    protected $table="orgchart";
    protected $fillable = ['parent_id', 'name','title'];

    public function children()
    {
        return $this->hasMany(Orgchart::class, 'parent_id');
    }
}