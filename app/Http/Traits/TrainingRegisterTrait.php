<?php
namespace App\Http\Traits;
use Illuminate\Support\Facades\Storage;

trait TrainingRegisterTrait {
    public static function getTrainingFileUrl($file){
      $url                 = '';
      $fileName            = 'training_file/'.$file;
      if(!Storage::exists($fileName)) {
         $url = Storage::url($fileName); 
      }
      return $url;
   }
   
}