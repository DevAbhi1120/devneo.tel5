<?php

namespace App\Http\Traits;
use App\Models\Clients;
use Illuminate\Support\Facades\Storage;

trait ClientTrait {
   public static function getLogoUrl($file){
      $url                 = '';
      $fileName            = 'client_logo/'.$file;
      if(!Storage::exists($fileName)) {
         $url = Storage::url($fileName); 
      }
      return $url;
   }

   public function getClientById($id){
      return Clients::find($id);
   }
}