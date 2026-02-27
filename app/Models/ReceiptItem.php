<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReceiptItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'receipt_id',
        'category',
        'item',
        'value',
        'coded_to',
        'cost_code',
        'is_plant',
        'is_labour',
        'is_fuel',
    ];

    // Relationship to Category (assuming ProjectCodeCategories table/model)
    public function categoryRelation()
    {
        return $this->belongsTo(ProjectCodeCategories::class, 'category', 'id');
    }

    // Relationship to Item (adjust model/column based on your actual item storage)
    // Most common: ProjectMaterials or a custom Item model
    public function itemRelation()
    {
        // CHANGE THIS MODEL & COLUMN if your items are stored elsewhere
        return $this->belongsTo(ProjectMaterials::class, 'item', 'id');
        // If item name column is 'item_name' instead of 'item', use:
        // return $this->belongsTo(ProjectMaterials::class, 'item', 'id')->select('id', 'item_name');
    }

    // Relationship to Coded To (assuming ProjectAssignCodes)
    public function codedToRelation()
    {
        return $this->belongsTo(ProjectAssignCodes::class, 'coded_to', 'id');
    }

    // Relationship to Cost Code (assuming JobTimesheets or similar)
    public function costCodeRelation()
    {
        return $this->belongsTo(JobTimesheets::class, 'cost_code', 'job_id');
        // If cost_code uses 'id' instead of 'job_id', change to:
        // return $this->belongsTo(JobTimesheets::class, 'cost_code', 'id');
    }

    // Optional: Inverse relationship back to Receipt
    public function receipt()
    {
        return $this->belongsTo(Receipts::class);
    }
}