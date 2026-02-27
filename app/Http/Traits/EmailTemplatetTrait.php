<?php

namespace App\Http\Traits;
use App\Models\EmailTemplate;

trait EmailTemplatetTrait {
   public function EmailTemplateContent($slug,$tags=array()){
      $email_template = EmailTemplate::where('slug', $slug)->first();
      $email_tags     = $email_template->tags;
      $email_content  = $email_template->content;
      if( strpos($email_tags, ',') !== false ) {
         $email_tags     = explode(",",$email_tags);
         $search = array();
         $replace = array();
         foreach($tags as $key=>$row){
            $tag = '{'.$key.'}';
            if(in_array($tag,$email_tags)){
               $special_character  = ["{" => "","}" => "" ];
               $tag_key            = strtr($tag,$special_character);
               $tag_val            = $tags[$tag_key];
               $search[]           = $tag;
               $replace[]          = $tag_val;
            }
         }
         $email_content = str_replace($search, $replace, $email_content);
      } else {
         $email_tags     =[$email_tags];
         $search = array();
         $replace = array();
         foreach($tags as $key=>$row){
            $tag = '{'.$key.'}';
            if(in_array($tag,$email_tags)){
               $special_character  = ["{" => "","}" => "" ];
               $tag_key            = strtr($tag,$special_character);
               $tag_val            = $tags[$tag_key];
               $search[]           = $tag;
               $replace[]          = $tag_val;
            }
         }
         $email_content = str_replace($search, $replace, $email_content);
      }
      return ['email_content'=>$email_content,'subject'=>$email_template->subject];
   }
}