<?php

namespace Database\Seeders;
use App\Models\EmailTemplate;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;



class EmailTemplates extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
       
        $create_array = [
            [
                'label' => 'Welcome Email',
                'subject' => 'Welcome Email',
                'tags' => '{first_name},{last_name},{email},{title},{password}',
                'content' => view('admin.email_template.email.mailtemplate.welcome')->render()
            ],
        ];
        EmailTemplate::truncate();
        foreach ($create_array as $key => $array) {
            $slug   = Str::slug($array['label'], "-");
            $count  = EmailTemplate::where('slug',$slug)->count();
            if($count == 0){
                EmailTemplate::create(['label' => $array['label'], 'slug' => Str::slug($array['label'], "-"),'content' => $array['content'], 'subject' => $array['subject'], 'tags' => $array['tags']]);
            }
        }

    }
}
