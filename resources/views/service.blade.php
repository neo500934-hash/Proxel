@extends('layouts.app')

@section('title', __('messages.page_title_home'))

@section('content')
    <div class="wizard-bg">
        <div class="container">

            <div class="row justify-content-center">

                <div class="col-lg-10">
                    <div class="wizard-card">

                        <!-- Header -->
                        <div class="wizard-header">
                            <h2 data-i18n="service.header">{{ __('service.header') }}</h2>
                            <p data-i18n="service.subtext">{{ __('service.subtext') }}</p>
                        </div>

                        <!-- Commercial alert (hidden by default) -->
                        <div id="commercialAlert" class="alert alert-success mt-3 d-none" role="alert"
                            data-i18n="service.commercial_alert">
                            {{ __('service.commercial_alert') }}
                        </div>

                        <!-- Commercial multi-step form (hidden until selected) -->
                        <form id="commercialForm" class="d-none"
                            action="{{ route('commercial.request.store', ['locale' => app()->getLocale()]) }}"
                            method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="commercial-wizard-card">
                                <div class="commercial-steps mb-3 text-center">
                                    <span class="badge bg-secondary me-2" id="cStepLabel1"
                                        data-i18n="service.commercial.step1">{{ __('service.commercial.step1') }}</span>
                                    <span class="badge bg-light text-dark me-2" id="cStepLabel2"
                                        data-i18n="service.commercial.step2">{{ __('service.commercial.step2') }}</span>
                                    <span class="badge bg-light text-dark" id="cStepLabel3"
                                        data-i18n="service.commercial.step3">{{ __('service.commercial.step3') }}</span>
                                </div>

                                <!-- C Step 1: Merchant / Project Info -->
                                <div class="form-section commercial-section active" id="cstep1">
                                    <h4 class="custom-header" data-i18n="service.commercial.merchant_info">
                                        {{ __('service.commercial.merchant_info') }}</h4>

                                    <div class="row g-3 mb-3">
                                        <div class="col-md-6">
                                            <input type="text" class="form-control" id="project_phase"
                                                name="project_phase"
                                                placeholder="{{ __('service.placeholders.project_phase') }}"
                                                data-i18n="service.placeholders.project_phase">
                                        </div>
                                        <div class="col-md-6">
                                            <input type="text" class="form-control" id="contract_number"
                                                name="contract_number"
                                                placeholder="{{ __('service.placeholders.contract_number') }}"
                                                data-i18n="service.placeholders.contract_number">
                                        </div>
                                    </div>

                                    <div class="row g-3 mb-3">
                                        <div class="col-md-8">
                                            <input type="text" class="form-control" id="c_address" name="address"
                                                placeholder="{{ __('service.placeholders.address') }}"
                                                data-i18n="service.placeholders.address">
                                        </div>
                                        <div class="col-md-4">
                                            <input type="text" class="form-control" id="unit_number" name="unit_number"
                                                placeholder="{{ __('service.placeholders.unit') }}"
                                                data-i18n="service.placeholders.unit">
                                        </div>
                                    </div>

                                    <div class="row g-3 mb-3">
                                        <div class="col-md-6">
                                            <input type="date" class="form-control" id="request_date" name="request_date"
                                                placeholder="{{ __('service.placeholders.request_date') }}"
                                                data-i18n="service.placeholders.request_date">
                                        </div>
                                    </div>

                                    <hr />

                                    <div class="row g-3 mb-3">
                                        <div class="col-md-6">
                                            <input type="text" class="form-control" id="merchant_name"
                                                name="merchant_name"
                                                placeholder="{{ __('service.placeholders.merchant_name') }}"
                                                data-i18n="service.placeholders.merchant_name">
                                        </div>
                                        <div class="col-md-6">
                                            <input type="text" class="form-control" id="merchant_contact"
                                                name="merchant_contact"
                                                placeholder="{{ __('service.placeholders.merchant_contact') }}"
                                                data-i18n="service.placeholders.merchant_contact">
                                        </div>
                                    </div>

                                    <div class="row g-3 mb-3">
                                        <div class="col-md-6">
                                            <input type="tel" class="form-control" id="merchant_phone"
                                                name="merchant_phone"
                                                placeholder="{{ __('service.placeholders.merchant_phone') }}"
                                                data-i18n="service.placeholders.merchant_phone">
                                        </div>
                                        <div class="col-md-6">
                                            <input type="email" class="form-control" id="merchant_email"
                                                name="merchant_email"
                                                placeholder="{{ __('service.placeholders.merchant_email') }}"
                                                data-i18n="service.placeholders.merchant_email">
                                        </div>
                                    </div>

                                    <div class="d-flex justify-content-end">
                                        <button type="button" class="btn btn-navigation btn-next"
                                            onclick="nextCommercial(1)"
                                            data-i18n="service.next_step">{{ __('service.next_step') }}</button>
                                    </div>
                                </div>

                                <!-- C Step 2: Device Info -->
                                <div class="form-section commercial-section" id="cstep2">
                                    <h4 class="custom-header" data-i18n="service.commercial.device_info">
                                        {{ __('service.commercial.device_info') }}</h4>

                                    <div class="row g-3 mb-3">
                                        <div class="col-12">
                                            <textarea class="form-control" id="c_problem_description" name="problem_description"
                                                placeholder="{{ __('service.placeholders.problem_desc') }}" data-i18n="service.placeholders.problem_desc"></textarea>
                                        </div>
                                    </div>

                                    <div class="row g-3 mb-3">
                                        <div class="col-md-6">
                                            <input type="text" class="form-control" id="c_brand" name="brand"
                                                placeholder="{{ __('service.placeholders.brand') }}"
                                                data-i18n="service.placeholders.brand">
                                        </div>
                                        <div class="col-md-6">
                                            <input type="text" class="form-control" id="c_device_type"
                                                name="device_type" placeholder="{{ __('service.placeholders.type') }}"
                                                data-i18n="service.placeholders.type">
                                        </div>
                                    </div>

                                    <div class="row g-3 mb-3">
                                        <div class="col-md-6">
                                            <input type="text" class="form-control" id="c_model" name="model"
                                                placeholder="{{ __('service.placeholders.model') }}"
                                                data-i18n="service.placeholders.model">
                                        </div>
                                        <div class="col-md-6">
                                            <input type="text" class="form-control" id="c_serial_number"
                                                name="serial_number"
                                                placeholder="{{ __('service.placeholders.serial_number') }}"
                                                data-i18n="service.placeholders.serial_number">
                                        </div>
                                    </div>

                                    <div class="d-flex justify-content-between">
                                        <button type="button" class="btn btn-navigation btn-prev"
                                            onclick="prevCommercial(2)"
                                            data-i18n="service.prev">{{ __('service.prev') }}</button>
                                        <button type="button" class="btn btn-navigation btn-next"
                                            onclick="nextCommercial(2)"
                                            data-i18n="service.next_step">{{ __('service.next_step') }}</button>
                                    </div>
                                </div>

                                <!-- C Step 3: On-site Contact & Media -->
                                <div class="form-section commercial-section" id="cstep3">
                                    <h4 class="custom-header" data-i18n="service.commercial.onsite_media">
                                        {{ __('service.commercial.onsite_media') }}</h4>

                                    <div class="row g-3 mb-3">
                                        <div class="col-md-12">
                                            <input type="text" class="form-control" id="onsite_contact_name"
                                                name="onsite_contact_name"
                                                placeholder="{{ __('service.placeholders.onsite_contact_name') }}"
                                                data-i18n="service.placeholders.onsite_contact_name">
                                        </div>
                                    </div>

                                    <div class="row g-3 mb-3">
                                        <div class="col-md-6">
                                            <input type="tel" class="form-control" id="onsite_contact_phone"
                                                name="onsite_contact_phone"
                                                placeholder="{{ __('service.placeholders.onsite_contact_phone') }}"
                                                data-i18n="service.placeholders.onsite_contact_phone">
                                        </div>
                                        <div class="col-md-6">
                                            <input type="email" class="form-control" id="onsite_contact_email"
                                                name="onsite_contact_email"
                                                placeholder="{{ __('service.placeholders.onsite_contact_email') }}"
                                                data-i18n="service.placeholders.onsite_contact_email">
                                        </div>
                                    </div>

                                    <div class="row g-3 mb-3">
                                        <div class="col-12">
                                            <label class="file-upload-label"
                                                data-i18n="service.placeholders.upload_media">{{ __('service.placeholders.upload_media') }}</label>
                                            <input type="file" class="form-control" id="c_mediaUpload" name="media"
                                                accept="image/*,application/pdf">
                                        </div>
                                    </div>

                                    <div class="d-flex justify-content-between mt-3">
                                        <button type="button" class="btn btn-navigation btn-prev"
                                            onclick="prevCommercial(3)"
                                            data-i18n="service.prev">{{ __('service.prev') }}</button>
                                        <button type="submit" class="btn btn-navigation btn-next"
                                            data-i18n="service.submit_commercial">{{ __('service.submit_commercial') }}</button>
                                    </div>
                                </div>
                            </div>
                        </form>

                        {{-- Submission feedback messages --}}

                        @if (session('status'))
                            <div class="alert alert-success" style="white-space: pre-line;" role="alert">
                                @php $__status = session('status'); @endphp
                                @if (is_array($__status))
                                    @foreach ($__status as $__line)
                                        {{ $__line }}@if (!$loop->last)
                                            <br>
                                        @endif
                                    @endforeach
                                @else
                                    {{ $__status }}
                                @endif
                            </div>
                        @endif

                        @if (session('error'))
                            <div class="alert alert-danger mt-3" role="alert">
                                @php $__error = session('error'); @endphp
                                @if (is_array($__error))
                                    @foreach ($__error as $__e)
                                        {{ $__e }}@if (!$loop->last)
                                            <br>
                                        @endif
                                    @endforeach
                                @else
                                    {{ $__error }}
                                @endif
                            </div>
                        @endif

                        @if ($errors->any())
                            <div class="alert alert-danger mt-3" role="alert">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <!-- Step Indicators -->
                        <div class="step-progress-bar">
                            <div class="progress-line-active" id="progressLine"></div>

                            <!-- Step 1: Request Type -->
                            <div class="step-item active" data-step="1">
                                <div class="step-circle">
                                    <i class="bi bi-layout-text-sidebar-reverse"></i>
                                </div>
                                <div class="step-label" data-i18n="service.steps.request_type">
                                    {{ __('service.steps.request_type') }}</div>
                            </div>

                            <!-- Step 2: Appliance -->
                            <div class="step-item" data-step="2">
                                <div class="step-circle">
                                    <i class="bi bi-gear-fill"></i>
                                </div>
                                <div class="step-label" data-i18n="service.steps.appliance">
                                    {{ __('service.steps.appliance') }}</div>
                            </div>

                            <!-- Step 3: Information -->
                            <div class="step-item" data-step="3">
                                <div class="step-circle">
                                    <i class="bi bi-person-fill"></i>
                                </div>
                                <div class="step-label" data-i18n="service.steps.information">
                                    {{ __('service.steps.information') }}</div>
                            </div>

                            <!-- Step 4: Media -->
                            <div class="step-item" data-step="4">
                                <div class="step-circle">
                                    <i class="bi bi-camera-fill"></i>
                                </div>
                                <div class="step-label" data-i18n="service.steps.media">{{ __('service.steps.media') }}
                                </div>
                            </div>
                        </div>

                        <!-- Form -->
                        <form id="wizardForm"
                            action="{{ route('service.request.store', ['locale' => app()->getLocale()]) }}"
                            method="POST" enctype="multipart/form-data" novalidate>
                            @csrf

                            <!-- Initial Choice: Request Type (Residential or Commercial) -->
                            <div class="form-section text-center active" id="step1">
                                <h4 class="custom-header" data-i18n="service.select_request_type">
                                    {{ __('service.select_request_type') }}</h4>

                                <div class="row g-4 mb-4 text-center">
                                    <div class="col-12 d-flex gap-3 text-center justify-content-center">
                                        <button type="button" class="btn btn-navigation btn-next"
                                            onclick="selectResidential()">
                                            <i class="bi bi-house-door-fill me-2" aria-hidden="true"></i>
                                            <span
                                                data-i18n="service.residential_label">{{ __('service.residential_label') }}</span>
                                        </button>
                                        <button type="button" class="btn btn-navigation btn-prev"
                                            onclick="selectCommercial()">
                                            <i class="bi bi-building me-2" aria-hidden="true"></i>
                                            <span
                                                data-i18n="service.commercial_label">{{ __('service.commercial_label') }}</span>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="row g-4 mb-4">
                                <sub style="color: #f14f23"><b>{{ __('service.note_label') }}:</b>
                                    {{ __('service.note_text') }}</sub>
                                {{-- <span class="sub">test</span> --}}
                            </div>
                            <!-- Step 2 Content: Your Appliance -->
                            <div class="form-section" id="step2">
                                <h4 class="custom-header" data-i18n="service.appliance_info">
                                    {{ __('service.appliance_info') }}</h4>

                                <div class="row g-4 mb-3">
                                    <div class="col-md-12">
                                        <label class="form-label"
                                            data-i18n="service.labels.brand">{{ __('service.labels.brand') }}</label>
                                        <select class="form-select" id="brand" name="brand" required>
                                            <option value="" selected disabled
                                                data-i18n="service.placeholders.brand">
                                                {{ __('service.placeholders.brand') }}</option>
                                            @foreach (trans('service.brands') as $brand)
                                                <option value="{{ $brand }}">{{ $brand }}</option>
                                            @endforeach
                                        </select>
                                        <div class="invalid-feedback" data-i18n="service.validation.select_brand">
                                            {{ __('service.validation.select_brand') }}</div>
                                    </div>
                                    <div class="col-md-12">
                                        <label class="form-label"
                                            data-i18n="service.labels.type">{{ __('service.labels.type') }}</label>
                                        <select class="form-select" id="type" name="type" required>
                                            <option value="" selected disabled
                                                data-i18n="service.placeholders.type">
                                                {{ __('service.placeholders.type') }}</option>
                                            @foreach (trans('service.types') as $type)
                                                <option value="{{ $type }}">{{ $type }}</option>
                                            @endforeach
                                        </select>
                                        <div class="invalid-feedback" data-i18n="service.validation.select_type">
                                            {{ __('service.validation.select_type') }}</div>
                                    </div>
                                </div>

                                <div class="row g-4 mb-3">
                                    <div class="col-md-6">
                                        <input type="text" class="form-control" id="modelNumber" name="model_number"
                                            placeholder="{{ __('service.placeholders.model_number') }}" required>
                                        <div class="invalid-feedback" data-i18n="service.validation.model_required">
                                            {{ __('service.validation.model_required') }}</div>
                                    </div>
                                    <div class="col-md-6">
                                        <input type="text" class="form-control" id="serialNumber"
                                            name="serial_number"
                                            placeholder="{{ __('service.placeholders.serial_number') }}">
                                    </div>
                                </div>


                                <div class="row g-4 mb-4">
                                    <div class="col-12">
                                        <textarea class="form-control" id="problemDesc" name="problem_desc"
                                            placeholder="{{ __('service.placeholders.problem_desc') }}" required></textarea>
                                        <div class="invalid-feedback" data-i18n="service.validation.problem_required">
                                            {{ __('service.validation.problem_required') }}
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-between mt-4">
                                    <button type="button" class="btn btn-navigation btn-prev" onclick="prevStep(2)"
                                        data-i18n="service.prev">{{ __('service.prev') }}</button>
                                    <button type="button" class="btn btn-navigation btn-next" onclick="nextStep(2)"
                                        data-i18n="service.next">{{ __('service.next') }}</button>
                                </div>
                            </div>

                            <!-- Step 3 Content: Your Information -->
                            <div class="form-section" id="step3">
                                <h4 class="custom-header" data-i18n="service.personal_info">
                                    {{ __('service.personal_info') }}</h4>

                                <div class="row g-4 mb-3">
                                    <div class="col-md-12">
                                        <input type="text" class="form-control" id="name" name="name"
                                            placeholder="{{ __('service.placeholders.name') }}" required>
                                        <div class="invalid-feedback" data-i18n="service.validation.name_required">
                                            {{ __('service.validation.name_required') }}</div>
                                    </div>
                                </div>

                                <div class="row g-4 mb-3">
                                    <div class="col-md-8">
                                        <input type="text" class="form-control" id="address" name="address"
                                            placeholder="{{ __('service.placeholders.address') }}" required>
                                        <div class="invalid-feedback" data-i18n="service.validation.address_required">
                                            {{ __('service.validation.address_required') }}
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <input type="text" class="form-control" id="apartment" name="apartment"
                                            placeholder="{{ __('service.placeholders.apartment') }}">
                                    </div>
                                </div>

                                <div class="row g-4 mb-3">
                                    <div class="col-md-6">
                                        <input type="text" class="form-control" id="city" name="city"
                                            placeholder="{{ __('service.placeholders.city') }}" required>
                                        <div class="invalid-feedback" data-i18n="service.validation.city_required">
                                            {{ __('service.validation.city_required') }}</div>
                                    </div>
                                    <div class="col-md-6">
                                        <input type="text" class="form-control" id="postalCode" name="postal_code"
                                            placeholder="{{ __('service.placeholders.postal_code') }}" required>
                                        <div class="invalid-feedback" data-i18n="service.validation.postal_required">
                                            {{ __('service.validation.postal_required') }}</div>
                                    </div>
                                </div>

                                <div class="row g-4 mb-4">
                                    <div class="col-md-6">
                                        <input type="tel" class="form-control" id="phone" name="phone"
                                            placeholder="{{ __('service.placeholders.phone') }}" required>
                                        <div class="invalid-feedback" data-i18n="service.validation.phone_required">
                                            {{ __('service.validation.phone_required') }}</div>
                                    </div>
                                    <div class="col-md-6">
                                        <input type="email" class="form-control" id="email" name="email"
                                            placeholder="{{ __('service.placeholders.email') }}" required>
                                        <div class="invalid-feedback" data-i18n="service.validation.email_required">
                                            {{ __('service.validation.email_required') }}</div>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-between mt-4">
                                    <button type="button" class="btn btn-navigation btn-prev" onclick="prevStep(3)"
                                        data-i18n="service.prev">{{ __('service.prev') }}</button>
                                    <button type="button" class="btn btn-navigation btn-next" onclick="nextStep(3)"
                                        data-i18n="service.next">{{ __('service.next') }}</button>
                                </div>
                            </div>

                            <!-- Step 4 Content: Upload Media -->
                            <div class="form-section" id="step4">
                                <h4 class="custom-header" data-i18n="service.upload_media">
                                    {{ __('service.upload_media') }}</h4>

                                <div class="row g-4 mb-5">
                                    <div class="col-12">
                                        <label class="file-upload-label"
                                            data-i18n="service.placeholders.upload_media">{{ __('service.placeholders.upload_media') }}</label>
                                        <input type="file" class="form-control" id="mediaUpload" name="media"
                                            accept="image/*,video/*">
                                        <small class="text-muted mt-2 d-block"
                                            data-i18n="service.placeholders.supported_formats">{{ __('service.placeholders.supported_formats') }}</small>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-between mt-4">
                                    <button type="button" class="btn btn-navigation btn-prev" onclick="prevStep(4)"
                                        data-i18n="service.prev">{{ __('service.prev') }}</button>
                                    <button type="submit" class="btn btn-navigation btn-next"
                                        data-i18n="service.submit_request">{{ __('service.submit_request') }}</button>
                                </div>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('extra_styles')
    {{-- Styles moved to public/assets/css/style.css --}}
@endsection

@section('extra_scripts')
    <script>
        const totalSteps = 4; // steps 1..4 (1=Request Type)
        let currentStep = 1; // start at request type

        function updateProgressBar(step) {
            document.querySelectorAll('.step-item').forEach(item => {
                const itemStep = parseInt(item.getAttribute('data-step'));
                if (step <= 0) {
                    item.classList.remove('active', 'completed');
                } else if (itemStep < step) {
                    item.classList.add('completed');
                    item.classList.remove('active');
                } else if (itemStep === step) {
                    item.classList.add('active');
                    item.classList.remove('completed');
                } else {
                    item.classList.remove('active', 'completed');
                }
            });

            const pl = document.getElementById('progressLine');
            if (!pl) return;
            let percentage = 0;
            if (step > 0) {
                percentage = ((step - 1) / (totalSteps - 1)) * 100;
            }
            pl.style.width = percentage + '%';
        }

        function validateStep(step) {
            const currentSection = document.getElementById('step' + step);
            if (!currentSection) return true;
            const inputs = currentSection.querySelectorAll('input[required], select[required], textarea[required]');
            let isValid = true;

            inputs.forEach(input => {
                if (!input.value.trim()) {
                    input.classList.add('is-invalid');
                    isValid = false;
                } else {
                    input.classList.remove('is-invalid');
                    if (input.type === 'email') {
                        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                        if (!emailRegex.test(input.value)) {
                            input.classList.add('is-invalid');
                            isValid = false;
                        }
                    }
                }
            });

            return isValid;
        }

        function nextStep(step) {
            if (validateStep(step)) {
                const from = document.getElementById('step' + step);
                const to = document.getElementById('step' + (step + 1));
                if (from) from.classList.remove('active');
                if (to) to.classList.add('active');
                currentStep = step + 1;
                updateProgressBar(currentStep);
            }
        }

        function prevStep(step) {
            const from = document.getElementById('step' + step);
            const to = document.getElementById('step' + (step - 1));
            if (from) from.classList.remove('active');
            if (to) to.classList.add('active');
            currentStep = step - 1;
            updateProgressBar(currentStep);
        }

        function selectResidential() {
            // hide initial choice (step1) and show appliance (step2)
            const choice = document.getElementById('step1');
            if (choice) choice.classList.remove('active');
            // ensure form and progress are visible
            const wf = document.getElementById('wizardForm');
            if (wf) wf.classList.remove('d-none');
            const pp = document.querySelector('.step-progress-bar');
            if (pp) pp.classList.remove('d-none');
            // show appliance section (step2)
            const s2 = document.getElementById('step2');
            if (s2) s2.classList.add('active');
            document.getElementById('commercialAlert')?.classList.add('d-none');
            currentStep = 2;
            updateProgressBar(currentStep);
        }

        function selectCommercial() {
            // hide the form and progress and show commercial alert
            document.getElementById('wizardForm')?.classList.add('d-none');
            document.querySelector('.step-progress-bar')?.classList.add('d-none');
            // show commercial form
            document.getElementById('commercialAlert')?.classList.add('d-none');
            document.getElementById('commercialForm')?.classList.remove('d-none');
            // activate commercial step 1 and deactivate others
            document.querySelectorAll('.commercial-section').forEach(el => el.classList.remove('active'));
            document.getElementById('cstep1')?.classList.add('active');
            updateCommercialProgress(1);
            commercialCurrentStep = 1;
        }

        document.addEventListener('input', function(e) {
            if (e.target.classList.contains('form-control') || e.target.classList.contains('form-select')) {
                if (e.target.value.trim()) {
                    e.target.classList.remove('is-invalid');
                }
            }
        });

        // Commercial wizard state and helpers
        let commercialCurrentStep = 1;

        function updateCommercialProgress(step) {
            // update badges
            document.getElementById('cStepLabel1').classList.toggle('bg-secondary', step === 1);
            document.getElementById('cStepLabel1').classList.toggle('bg-light', step !== 1);
            document.getElementById('cStepLabel2').classList.toggle('bg-secondary', step === 2);
            document.getElementById('cStepLabel2').classList.toggle('bg-light', step !== 2);
            document.getElementById('cStepLabel3').classList.toggle('bg-secondary', step === 3);
            document.getElementById('cStepLabel3').classList.toggle('bg-light', step !== 3);
        }

        function validateCommercialStep(step) {
            const currentSection = document.getElementById('cstep' + step);
            if (!currentSection) return true;
            const inputs = currentSection.querySelectorAll('input[required], select[required], textarea[required]');
            let isValid = true;
            inputs.forEach(input => {
                if (!input.value.trim()) {
                    input.classList.add('is-invalid');
                    isValid = false;
                } else {
                    input.classList.remove('is-invalid');
                }
            });
            return isValid;
        }

        function nextCommercial(step) {
            if (validateCommercialStep(step)) {
                const from = document.getElementById('cstep' + step);
                const to = document.getElementById('cstep' + (step + 1));
                if (from) from.classList.remove('active');
                if (to) to.classList.add('active');
                commercialCurrentStep = step + 1;
                updateCommercialProgress(commercialCurrentStep);
            }
        }

        function prevCommercial(step) {
            const from = document.getElementById('cstep' + step);
            const to = document.getElementById('cstep' + (step - 1));
            if (from) from.classList.remove('active');
            if (to) to.classList.add('active');
            commercialCurrentStep = step - 1;
            updateCommercialProgress(commercialCurrentStep);
        }

        const wizardForm = document.getElementById('wizardForm');
        if (wizardForm) {
            wizardForm.addEventListener('submit', function(e) {
                // If not on last step, prevent submit
                if (currentStep < totalSteps) {
                    e.preventDefault();
                    // try to advance if current section valid
                    if (validateStep(currentStep)) {
                        nextStep(currentStep);
                    }
                    return;
                }

                // On final step, validate final fields. If invalid, prevent submit.
                if (!validateStep(currentStep)) {
                    e.preventDefault();
                    return;
                }

                // Allow normal form submission to server
            });
        }

        // Initialize progress line width
        document.addEventListener('DOMContentLoaded', function() {
            updateProgressBar(currentStep);
        });
    </script>
@endsection
