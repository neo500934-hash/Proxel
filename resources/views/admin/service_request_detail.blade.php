@extends('layouts.admin')

@section('title', 'Service Request Details')

@section('page-heading', 'Service Request Details')

@section('content')
    <div class="mb-3">
        <a href="{{ route('admin.service_requests') }}" class="btn btn-sm btn-secondary">&larr; Back to list</a>
    </div>

    <div class="card shadow">
        <div class="card-header">
            <h5 class="mb-0">Service Request: {{ $request->short_id ?? '#' . $request->id }}</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <p><strong>Name:</strong> {{ $request->name }}</p>
                    <p><strong>Email:</strong> {{ $request->email }}</p>
                    <p><strong>Phone:</strong> {{ $request->phone }}</p>
                    <p><strong>Type:</strong> {{ $request->type }}</p>
                </div>
                <div class="col-md-6">
                    <p><strong>Created:</strong> {{ optional($request->created_at)->toDateTimeString() }}</p>
                    <p><strong>Updated:</strong> {{ optional($request->updated_at)->toDateTimeString() }}</p>
                    @if (isset($request->brand))
                        <p><strong>Brand:</strong> {{ $request->brand }}</p>
                    @endif
                    @if (isset($request->model))
                        <p><strong>Model:</strong> {{ $request->model }}</p>
                    @endif
                </div>
            </div>

            @if (!empty($request->problem))
                <hr>
                <h6>Problem Description</h6>
                <p>{!! nl2br(e($request->problem)) !!}</p>
            @endif

            @if (!empty($request->media))
                <hr>
                <h6>Attachments</h6>
                <div class="d-flex flex-wrap gap-2">
                    @foreach ((array) json_decode($request->media, true) ?? [] as $m)
                        <a class="btn btn-sm btn-outline-primary" href="{{ asset('storage/' . ltrim($m, '/')) }}"
                            target="_blank">View</a>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
@endsection
