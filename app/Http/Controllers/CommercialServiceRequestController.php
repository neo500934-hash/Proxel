<?php

namespace App\Http\Controllers;

use App\Mail\CommercialServiceRequestMail;
use App\Models\CommercialServiceRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class CommercialServiceRequestController extends Controller
{
    /**
     * Store commercial service request from commercial wizard.
     */
    public function store(Request $request)
    {
        $rules = [
            'project_phase' => 'nullable|string|max:191',
            'contract_number' => 'nullable|string|max:191',
            'request_date' => 'nullable|date',

            'merchant_name' => 'nullable|string|max:191',
            'merchant_contact' => 'nullable|string|max:191',
            'merchant_phone' => 'nullable|string|max:50',
            'merchant_email' => 'nullable|email|max:191',

            'problem_description' => 'nullable|string',
            'brand' => 'nullable|string|max:191',
            'device_type' => 'nullable|string|max:191',
            'model' => 'nullable|string|max:191',
            'serial_number' => 'nullable|string|max:191',

            'onsite_contact_name' => 'nullable|string|max:191',
            'onsite_contact_phone' => 'nullable|string|max:50',
            'onsite_contact_email' => 'nullable|email|max:191',

            'media' => 'nullable|file|mimes:jpg,jpeg,png,gif,pdf|max:10240',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $data = $validator->validated();

        $mediaPath = null;
        if ($request->hasFile('media')) {
            $file = $request->file('media');
            $filename = 'creq_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
            $mediaPath = $file->storeAs('commercial_requests', $filename, 'public');
        }

        $commercial = CommercialServiceRequest::create([
            'project_phase' => $data['project_phase'] ?? null,
            'address' => $data['address'] ?? null,
            'unit_number' => $data['unit_number'] ?? null,
            'contract_number' => $data['contract_number'] ?? null,
            'request_date' => $data['request_date'] ?? null,

            'merchant_name' => $data['merchant_name'] ?? null,
            'merchant_contact' => $data['merchant_contact'] ?? null,
            'merchant_phone' => $data['merchant_phone'] ?? null,
            'merchant_email' => $data['merchant_email'] ?? null,

            'problem_description' => $data['problem_description'] ?? null,
            'brand' => $data['brand'] ?? null,
            'device_type' => $data['device_type'] ?? null,
            'model' => $data['model'] ?? null,
            'serial_number' => $data['serial_number'] ?? null,

            'onsite_contact_name' => $data['onsite_contact_name'] ?? null,
            'onsite_contact_phone' => $data['onsite_contact_phone'] ?? null,
            'onsite_contact_email' => $data['onsite_contact_email'] ?? null,

            'media_path' => $mediaPath,
        ]);

        // Send mail with fallback like other controller
        try {
            Mail::to(config('mail.from.address', 'imerdjaouicad@gmail.com'))
                ->send(new CommercialServiceRequestMail($commercial));
        } catch (\Throwable $e) {
            Log::warning('Primary commercial mail send failed; attempting fallback. Error: ' . $e->getMessage());
            try {
                config([
                    'mail.mailers.smtp.encryption' => 'tls',
                    'mail.mailers.smtp.port' => 587,
                ]);

                Mail::to(config('mail.from.address', 'imerdjaouicad@gmail.com'))
                    ->send(new CommercialServiceRequestMail($commercial));
            } catch (\Throwable $e2) {
                Log::error('Failed to send commercial request email (fallback): ' . $e2->getMessage());
            }
        }

        $message = "We have received your commercial service request.\nOur team will contact you to schedule an appointment.\nThank you.";

        return redirect()->back()->with('status', $message);
    }
}
