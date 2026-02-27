<?php



namespace App\Models;

 

use Illuminate\Database\Eloquent\Model;



class UserCertificates extends Model

{

    /**

     * The attributes that are mass assignable.

     *

     * @var array<int, string>

     */

    protected $fillable = [

        'user_id',

        'title',
        
        'other_title',

        'expiry_option',
        
        'expiry_date',

        'status',

    ];



    protected $appends = array('attachments');

    public function getAttachmentsAttribute(){

        return UserCertificatesAttachments::where('cid',$this->id)->get();

    }



    public function getTitleAttribute($value)

    {

        $title = UserCertificateTitles::find($value);

        if($title){

            $result = $title->title;

        }else{

            $result = '';

        }

        return $result;

    }

    

   

}

