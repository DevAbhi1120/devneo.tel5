<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ProjectEmail extends Mailable
{
    use Queueable, SerializesModels;

    public $project;
    public $supervisorDetail;

    public function __construct($supervisorDetail,$project)
    {
        $this->supervisorDetail = $supervisorDetail;
        $this->project = $project;
    }
    

    public function build()
    {
        return $this->view('emails.project_template')
                    ->with([
                        'supervisorDetail' => $this->supervisorDetail,
                        'project' => $this->project
                    ]);
    }

    public function envelope()
    {
        return new Envelope(
            subject: 'Project Created',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array
     */
    public function attachments()
    {
        return [];
    }
}
