@extends('layouts.admin')

@section('title', __('service.admin.commercial_detail.page_title'))

@section('page-heading', __('service.admin.commercial_detail.page_heading'))

@section('content')
    <div class="container-fluid px-0">
        <div class="mb-3">
            <a href="{{ route('admin.commercial_service_requests') }}"
                class="btn btn-sm btn-secondary">&larr; {{ __('service.admin.commercial_detail.back_to_list') }}</a>
        </div>

        <div class="card shadow">
            <div class="card-header">
                <h5 class="mb-0">{{ __('service.admin.commercial_detail.request_title', ['id' => $request->id]) }}</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>{{ __('service.admin.commercial_detail.labels.merchant_name') }}:</strong>
                            {{ $request->merchant_name }}</p>
                        <p><strong>{{ __('service.admin.commercial_detail.labels.merchant_contact') }}:</strong>
                            {{ $request->merchant_contact }}</p>
                        <p><strong>{{ __('service.admin.commercial_detail.labels.merchant_phone') }}:</strong>
                            {{ $request->merchant_phone }}</p>
                        <p><strong>{{ __('service.admin.commercial_detail.labels.merchant_email') }}:</strong>
                            {{ $request->merchant_email }}</p>
                        <p><strong>{{ __('service.admin.commercial_detail.labels.project_phase') }}:</strong>
                            {{ $request->project_phase }}</p>
                        <p><strong>{{ __('service.admin.commercial_detail.labels.contract_number') }}:</strong>
                            {{ $request->contract_number }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>{{ __('service.admin.commercial_detail.labels.address') }}:</strong>
                            {{ $request->address }}</p>
                        <p><strong>{{ __('service.admin.commercial_detail.labels.unit_number') }}:</strong>
                            {{ $request->unit_number }}</p>
                        <p><strong>{{ __('service.admin.commercial_detail.labels.request_date') }}:</strong>
                            {{ $request->request_date }}</p>
                        <p><strong>{{ __('service.admin.commercial_detail.labels.created') }}:</strong>
                            {{ optional($request->created_at)->toDateTimeString() }}</p>
                        <p><strong>{{ __('service.admin.commercial_detail.labels.updated') }}:</strong>
                            {{ optional($request->updated_at)->toDateTimeString() }}</p>
                    </div>
                </div>

                <hr>
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>{{ __('service.admin.commercial_detail.labels.brand') }}:</strong>
                            {{ $request->brand }}</p>
                        <p><strong>{{ __('service.admin.commercial_detail.labels.device_type') }}:</strong>
                            {{ $request->device_type }}</p>
                        <p><strong>{{ __('service.admin.commercial_detail.labels.model') }}:</strong>
                            {{ $request->model }}</p>
                        <p><strong>{{ __('service.admin.commercial_detail.labels.serial_number') }}:</strong>
                            {{ $request->serial_number }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>{{ __('service.admin.commercial_detail.labels.onsite_contact_name') }}:</strong>
                            {{ $request->onsite_contact_name }}</p>
                        <p><strong>{{ __('service.admin.commercial_detail.labels.onsite_contact_phone') }}:</strong>
                            {{ $request->onsite_contact_phone }}</p>
                        <p><strong>{{ __('service.admin.commercial_detail.labels.onsite_contact_email') }}:</strong>
                            {{ $request->onsite_contact_email }}</p>
                    </div>
                </div>

                @if (!empty($request->problem_description))
                    <hr>
                    <h6>{{ __('service.admin.commercial_detail.problem_description') }}</h6>
                    <p>{!! nl2br(e($request->problem_description)) !!}</p>
                @endif

                @if (!empty($request->media_path))
                    <hr>
                    <h6>{{ __('service.admin.commercial_detail.attachment') }}</h6>
                    <a class="btn btn-sm btn-outline-primary"
                        href="{{ asset('storage/' . ltrim($request->media_path, '/')) }}"
                        target="_blank">{{ __('service.admin.commercial_detail.view_file') }}</a>
                @endif
            </div>
        </div>
    </div>
@endsection
