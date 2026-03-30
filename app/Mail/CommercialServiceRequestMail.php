<?php

namespace App\Mail;

use App\Models\CommercialServiceRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class CommercialServiceRequestMail extends Mailable
{
    use Queueable, SerializesModels;

    public CommercialServiceRequest $requestModel;

    public function __construct(CommercialServiceRequest $requestModel)
    {
        $this->requestModel = $requestModel;
    }

    public function build(): self
    {
        return $this->from(config('mail.from.address', 'forms@proxel.ca'), config('mail.from.name', 'Proxel Service'))
            ->subject('Proxel Service - New commercial service request')
            ->view('emails.commercial_service_request')
            ->with(['request' => $this->requestModel]);
    }
}
