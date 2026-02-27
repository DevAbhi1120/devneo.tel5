<?php

namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;

class Plants extends Model{
    protected $fillable = [
        'project_id',
        'belong_to',
        'plant_id',
        'plant_name',
        'plant_make',
        'plant_model',
        'date_commenced',
        'rate_inc_gst',
        'rate_exc_gst',
        'photo',
        'notes',
        'created_by',
        'updated_by',
        'plant_type',
        'plant_capacity',
        'status',
    ];
    
    /**
     * Get all of the attachments for the Plants
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function attachments()
    {
        return $this->hasMany(PlantAttachments::class, 'pid', 'id');
    }
    
}