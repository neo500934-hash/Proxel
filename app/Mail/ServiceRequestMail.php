<?php

namespace App\Mail;

use App\Models\ServiceRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ServiceRequestMail extends Mailable
{
    use Queueable, SerializesModels;

    public ServiceRequest $requestModel;

    /**
     * Create a new message instance.
     */
    public function __construct(ServiceRequest $requestModel)
    {
        $this->requestModel = $requestModel;
    }

    /**
     * Build the message.
     */
    public function build(): self
    {
        return $this->from(config('mail.from.address', 'forms@proxel.ca'), config('mail.from.name', 'Proxel Service'))
            ->replyTo($this->requestModel->email, $this->requestModel->name)
            ->subject('Proxel Service - New service request - #PSRE-' . $this->requestModel->short_id)
            ->view('emails.service_request')
            ->with(['request' => $this->requestModel]);
    }
}
