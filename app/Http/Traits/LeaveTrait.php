<?php

namespace App\Http\Traits;
use App\Models\User;
trait LeaveTrait {
    public static function getMangerName($id){
		$user = User::find($id);
		$name = '';
		if($user){
			$name = $user->name;
		}
		return $name;
   }
}