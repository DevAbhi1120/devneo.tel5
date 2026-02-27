<?php
namespace App\Http\Traits;
use DB;

use Illuminate\Support\Facades\Storage;
trait NewFormTrait {
    public static function getsignatureUrl($file){
      $url                 = '';
      $fileName            = 'signature/'.$file;
      if(!Storage::exists($fileName)) {
         $url = Storage::url($fileName); 
      }
     return $url;
   }

   public static function getHrsignatureUrl($file){
      $url                 = '';
      $fileName            = 'hr_sign/'.$file;
      if(!Storage::exists($fileName)) {
         $url = Storage::url($fileName); 
      }
     return $url;
   }

   public static function getEmployeesignatureUrl($file){
      $url                 = '';
      $fileName            = 'employee_sign/'.$file;
      if(!Storage::exists($fileName)) {
         $url = Storage::url($fileName); 
      }
     return $url;
   }

   public static function getInductorsignatureUrl($file){
      $url                 = '';
      $fileName            = 'inductor_sign/'.$file;
      if(!Storage::exists($fileName)) {
         $url = Storage::url($fileName); 
      }
     return $url;
   }
   
}