<?php

namespace App\Http\Controllers;

use App\Models\ServiceRequest;
use App\Mail\ServiceRequestMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class ServiceRequestController extends Controller
{
    /**
     * Store a new service request from the wizard.
     */
    public function store(Request $request)
    {
        $rules = [
            'brand' => 'required|string|max:191',
            'type' => 'required|string|max:191',
            'model_number' => 'required|string|max:191',
            'serial_number' => 'nullable|string|max:191',
            'problem_desc' => 'required|string',

            'name' => 'required|string|max:191',
            'address' => 'required|string',
            'apartment' => 'nullable|string|max:50',
            'city' => 'required|string|max:100',
            'postal_code' => 'required|string|max:20',
            'phone' => 'required|string|max:50',
            'email' => 'required|email|max:191',

            'media' => 'nullable|file|mimes:jpg,jpeg,png,gif,mp4,webm,avi,mov|max:10240',
        ];

        $messages = [
            'media.mimes' => 'Allowed file types: jpg, jpeg, png, gif, mp4, webm, avi, mov.',
            'media.max' => 'Uploaded file is too large. Maximum size is 10MB.',
        ];

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors()
                ], 422);
            }

            return redirect()->back()->withErrors($validator)->withInput();
        }

        $data = $validator->validated();

        // Handle uploaded media
        $mediaPath = null;
        if ($request->hasFile('media')) {
            $file = $request->file('media');
            $filename = 'req_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
            $mediaPath = $file->storeAs('requests', $filename, 'public');
        }

        $serviceRequest = ServiceRequest::create([
            'brand' => $data['brand'],
            'type' => $data['type'],
            'model_number' => $data['model_number'],
            'serial_number' => $data['serial_number'] ?? null,
            'problem_desc' => $data['problem_desc'],

            'name' => $data['name'],
            'address' => $data['address'],
            'apartment' => $data['apartment'] ?? null,
            'city' => $data['city'],
            'postal_code' => $data['postal_code'],
            'phone' => $data['phone'],
            'email' => $data['email'],

            'media_path' => $mediaPath,
        ]);

        // Send email with fallback
        try {
            Mail::to('imerdjaouicad@gmail.com')
                ->send(new ServiceRequestMail($serviceRequest));
        } catch (\Throwable $e) {
            Log::warning('Primary mail send failed; attempting TLS/587 fallback. Error: ' . $e->getMessage());

            try {
                config([
                    'mail.mailers.smtp.encryption' => 'tls',
                    'mail.mailers.smtp.port' => 587,
                ]);

                Mail::to('imerdjaouicad@gmail.com')
                    ->send(new ServiceRequestMail($serviceRequest));

                Log::info('Service request email sent using fallback TLS/587.');
            } catch (\Throwable $e2) {
                Log::error('Failed to send service request email (fallback): ' . $e2->getMessage());
            }
        }

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'request' => $serviceRequest
            ], 201);
        }

        // ✅ FIXED MESSAGE (HTML-ready)
        $message = "We have received your service request for your appliance.\n" .
            "We will contact you within 3 days to schedule an appointment.\n" .
            "Thanks :)";

        return redirect()->back()->with('status', $message);
    }
}
