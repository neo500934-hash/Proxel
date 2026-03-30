<?php

return [
    'header' => 'Service Request',
    'subtext' => 'Fill all form fields to go next step',

    'commercial_alert' => 'Commercial flow selected — please fill merchant details.',

    'commercial' => [
        'step1' => '1. Merchant',
        'step2' => '2. Device',
        'step3' => '3. On-site',
        'merchant_info' => 'Commercial — Merchant / Project Info',
        'device_info' => 'Commercial — Device Information',
        'onsite_media' => 'Commercial — On-site Contact & Media',
    ],

    'select_request_type' => 'Select Request Type:',
    'note_label' => 'Note',
    'note_text' => 'Fields marked with * are mandatory.',

    'appliance_info' => 'Appliance Information:',
    'personal_info' => 'Personal Information:',
    'upload_media' => 'Upload Media:',

    'prev' => 'Previous',
    'next' => 'Next',
    'next_step' => 'Next Step',
    'submit_request' => 'Submit Request',
    'submit_commercial' => 'Submit Commercial Request',

    'residential_label' => 'Residential',
    'commercial_label' => 'Commercial',

    'steps' => [
        'request_type' => 'Request Type',
        'appliance' => 'Appliance',
        'information' => 'Information',
        'media' => 'Media',
    ],
    'placeholders' => [
        'brand' => 'Appliance Brand *',
        'type' => 'Appliance Type *',
        'model_number' => 'Model Number *',
        'serial_number' => 'Serial Number',
        'model' => 'Model',
        'problem_desc' => 'Description of the Problem *',
        'project_phase' => 'Project Phase',
        'contract_number' => 'Contract Number',
        'unit' => 'Unit / Suite',
        'request_date' => 'Request Date',
        'merchant_name' => 'Merchant Name',
        'merchant_contact' => 'Merchant Contact',
        'merchant_phone' => 'Merchant Phone',
        'merchant_email' => 'Merchant Email',
        'onsite_contact_name' => 'On-site Contact Name',
        'onsite_contact_phone' => 'On-site Contact Phone',
        'onsite_contact_email' => 'On-site Contact Email',

        'name' => 'Name *',
        'address' => 'Address *',
        'apartment' => 'Apartment',
        'city' => 'City *',
        'postal_code' => 'Postal Code *',
        'phone' => 'Phone *',
        'email' => 'Email *',

        'upload_media' => 'Upload Photo / Video (Optional)',
        'supported_formats' => 'Supported formats: JPG, PNG, MP4',
    ],

    'brands' => [
        'Asko',
        'Aviva',
        'Bertazzoni',
        'Blomberg',
        'Fulgor Milano',
        'Huebsch',
        'Forno',
        'Fhiaba',
        'Faber',
        'Falmec',
        'Merrychef',
        'TurboChef',
        'Duke',
        'Nu-Vu'
    ],

    'types' => [
        'Refrigerator',
        'Range',
        'Built-in Oven',
        'Dishwasher',
        'Dryer',
        'Washer',
        'Cooktop',
        'Hood',
        'Microwave Hood',
        'Wine Cooler',
        'Speed Oven',
        'Oven and Proofer'
    ],

    'labels' => [
        'brand' => 'Appliance Brand',
        'type' => 'Appliance Type',
    ],

    'admin' => [
        'commercial_detail' => [
            'page_title' => 'Commercial Service Request Details',
            'page_heading' => 'Commercial Service Request Details',
            'back_to_list' => 'Back to list',
            'request_title' => 'Commercial Service Request #:id',
            'problem_description' => 'Problem Description',
            'attachment' => 'Attachment',
            'view_file' => 'View file',
            'labels' => [
                'merchant_name' => 'Merchant name',
                'merchant_contact' => 'Merchant contact',
                'merchant_phone' => 'Merchant phone',
                'merchant_email' => 'Merchant email',
                'project_phase' => 'Project phase',
                'contract_number' => 'Contract number',
                'address' => 'Address',
                'unit_number' => 'Unit number',
                'request_date' => 'Request date',
                'created' => 'Created',
                'updated' => 'Updated',
                'brand' => 'Brand',
                'device_type' => 'Device type',
                'model' => 'Model',
                'serial_number' => 'Serial number',
                'onsite_contact_name' => 'On-site contact name',
                'onsite_contact_phone' => 'On-site contact phone',
                'onsite_contact_email' => 'On-site contact email',
            ],
        ],
    ],

    'validation' => [
        'select_brand' => 'Please select a brand.',
        'select_type' => 'Please select a type.',
        'model_required' => 'Model number is required.',
        'problem_required' => 'Please describe the problem.',
        'name_required' => 'Name is required.',
        'address_required' => 'Address is required.',
        'city_required' => 'City is required.',
        'postal_required' => 'Postal code is required.',
        'phone_required' => 'Phone is required.',
        'email_required' => 'Valid email is required.',
    ],
];
