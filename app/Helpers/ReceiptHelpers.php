<?php

if (!function_exists('getCategoryName')) {
    function getCategoryName($id)
    {
        return \App\Models\Category::find($id)?->name ?? 'N/A';
    }
}

if (!function_exists('getItemName')) {
    function getItemName($id)
    {
        return \App\Models\Item::find($id)?->name ?? 'N/A';     // change model & column
    }
}

if (!function_exists('getCodeName')) {
    function getCodeName($id)
    {
        return \App\Models\CodeTo::find($id)?->code ?? 'N/A';
    }
}

if (!function_exists('getCostCodeName')) {
    function getCostCodeName($id)
    {
        return \App\Models\JobCode::find($id)?->job_code ?? 'N/A';
    }
}