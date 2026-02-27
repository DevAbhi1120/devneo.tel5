<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DiaryMinorPlant extends Model{

	protected $table="diary_minor_plant";
    protected $fillable = [
        'submitted_by',
        'diary_date',
        'diary_id',
        'project_id',
        'created_by',
        'updated_by',
        'leg_1_rammer_supplier',
        'leg_2_rammer_supplier',
        'dpu_supplier',
        'quick_fill_supplier',
        'vibe_plate_1_supplier',
        'vibe_plate_2_supplier',
        'site_toilet',
        'site_toilet_block',
        'site_office_small',
        'site_office_large',
        'internet',
        'printer',
        'notes',
        'leg_rammer_1_checkbox',
        'leg_rammer_2_checkbox',
        'dpu_checkbox',
        'quick_fill_checkbox',
        'vibe_plate_1_checkbox',
        'vibe_plate_2_checkbox',
        'toilet_checkbox',
        'toilet_block_checkbox',
        'site_office_small_checkbox',
        'site_office_large_checkbox',
        'internet_checkbox',
        'printer_checkbox',
    ];
    
   
}
