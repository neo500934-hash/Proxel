<?php

return [
    'header' => 'Demande de service',
    'subtext' => 'Remplissez tous les champs du formulaire pour passer à l\'étape suivante',

    'commercial_alert' => 'Flux commercial sélectionné — veuillez remplir les détails du commerçant.',

    'commercial' => [
        'step1' => '1. Commerçant',
        'step2' => '2. Appareil',
        'step3' => '3. Sur site',
        'merchant_info' => 'Commercial — Informations du commerçant / projet',
        'device_info' => 'Commercial — Informations sur l\'appareil',
        'onsite_media' => 'Commercial — Contact sur site & Médias',
    ],

    'select_request_type' => 'Sélectionnez le type de demande :',
    'note_label' => 'Note',
    'note_text' => 'Les champs marqués d\'un * sont obligatoires.',

    'appliance_info' => 'Informations sur l\'appareil :',
    'personal_info' => 'Informations personnelles :',
    'upload_media' => 'Télécharger des médias :',

    'prev' => 'Précédent',
    'next' => 'Suivant',
    'next_step' => 'Étape suivante',
    'submit_request' => 'Soumettre la demande',
    'submit_commercial' => 'Soumettre la demande commerciale',

    'residential_label' => 'Résidentiel',
    'commercial_label' => 'Commercial',

    'steps' => [
        'request_type' => 'Type de demande',
        'appliance' => 'Appareil',
        'information' => 'Informations',
        'media' => 'Médias',
    ],
    'placeholders' => [
        'brand' => 'Marque de l\'appareil *',
        'type' => 'Type d\'appareil *',
        'model_number' => 'Numéro de modèle *',
        'serial_number' => 'Numéro de série',
        'model' => 'Modèle',
        'problem_desc' => 'Description du problème *',
        'project_phase' => 'Phase du projet',
        'contract_number' => 'Numéro du contrat',
        'unit' => 'Unité / Appartement',
        'request_date' => 'Date de la demande',
        'merchant_name' => 'Nom du commerçant',
        'merchant_contact' => 'Contact du commerçant',
        'merchant_phone' => 'Téléphone du commerçant',
        'merchant_email' => 'Email du commerçant',
        'onsite_contact_name' => 'Nom du contact sur site',
        'onsite_contact_phone' => 'Téléphone du contact sur site',
        'onsite_contact_email' => 'Email du contact sur site',

        'name' => 'Nom *',
        'address' => 'Adresse *',
        'apartment' => 'Appartement',
        'city' => 'Ville *',
        'postal_code' => 'Code postal *',
        'phone' => 'Téléphone *',
        'email' => 'Email *',

        'upload_media' => 'Télécharger une photo / vidéo (facultatif)',
        'supported_formats' => 'Formats pris en charge: JPG, PNG, MP4',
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
        'Réfrigérateur',
        'Cuisinière',
        'Four encastré',
        'Lave-vaisselle',
        'Sèche-linge',
        'Lave-linge',
        'Plaque de cuisson',
        'Hotte',
        'Micro-ondes hotte',
        'Cave à vin',
        'Four rapide',
        'Four et étuve'
    ],

    'labels' => [
        'brand' => 'Marque de l\'appareil',
        'type' => 'Type d\'appareil',
    ],

    'admin' => [
        'commercial_detail' => [
            'page_title' => 'Détails de la demande de service commerciale',
            'page_heading' => 'Détails de la demande de service commerciale',
            'back_to_list' => 'Retour à la liste',
            'request_title' => 'Demande de service commerciale #:id',
            'problem_description' => 'Description du problème',
            'attachment' => 'Pièce jointe',
            'view_file' => 'Voir le fichier',
            'labels' => [
                'merchant_name' => 'Nom du commerçant',
                'merchant_contact' => 'Contact du commerçant',
                'merchant_phone' => 'Téléphone du commerçant',
                'merchant_email' => 'Email du commerçant',
                'project_phase' => 'Phase du projet',
                'contract_number' => 'Numéro du contrat',
                'address' => 'Adresse',
                'unit_number' => 'Numéro d\'unité',
                'request_date' => 'Date de la demande',
                'created' => 'Créé',
                'updated' => 'Mis à jour',
                'brand' => 'Marque',
                'device_type' => 'Type d\'appareil',
                'model' => 'Modèle',
                'serial_number' => 'Numéro de série',
                'onsite_contact_name' => 'Nom du contact sur site',
                'onsite_contact_phone' => 'Téléphone du contact sur site',
                'onsite_contact_email' => 'Email du contact sur site',
            ],
        ],
    ],

    'validation' => [
        'select_brand' => 'Veuillez sélectionner une marque.',
        'select_type' => 'Veuillez sélectionner un type.',
        'model_required' => 'Le numéro de modèle est requis.',
        'problem_required' => 'Veuillez décrire le problème.',
        'name_required' => 'Le nom est requis.',
        'address_required' => 'L\'adresse est requise.',
        'city_required' => 'La ville est requise.',
        'postal_required' => 'Le code postal est requis.',
        'phone_required' => 'Le téléphone est requis.',
        'email_required' => 'Un email valide est requis.',
    ],
];
