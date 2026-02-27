<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use Log;
class SendEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    protected $data;
    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($data)
    {
        $this->data = $data;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        /* Sent subject of mail */
        $subject        = $this->data['subject'];
        /* Set mail body */
        $htmlContent    = $this->data['body'];
        $data           = $this->data;
        try {
            Mail::send([], [], function($message) use ($data) {
                $message->from(env('MAIL_FROM_ADDRESS'));
                $message->to($data['users'][0]->email);
                $message->subject($data['subject']);
                $message->html($data['body']);
            });
            //Log::info('Mail Body'.$data['body']);
            Log::info('Mail Send');
            //Log::info('to:'.$data['users'][0]->email);
        } catch(\Exception $e) {
            Log::info(response($e->getMessage(), 422));
        }
    }
}
