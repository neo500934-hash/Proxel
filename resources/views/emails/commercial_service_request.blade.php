<!doctype html>
<html>

<head>
    <meta charset="utf-8">
</head>

<body>
    <h2>New Commercial Service Request</h2>

    <p><strong>Project / Request Info</strong></p>
    <p>Project Phase: {{ $request->project_phase }}</p>
    <p>Contract #: {{ $request->contract_number }}</p>
    <p>Request Date: {{ $request->request_date }}</p>
    <p>Address: {!! nl2br(e($request->address)) !!}</p>

    <hr />
    <p><strong>Merchant</strong></p>
    <p>Name: {{ $request->merchant_name }}</p>
    <p>Contact: {{ $request->merchant_contact }}</p>
    <p>Phone: {{ $request->merchant_phone }}</p>
    <p>Email: {{ $request->merchant_email }}</p>

    <hr />
    <p><strong>Device</strong></p>
    <p>Brand: {{ $request->brand }}</p>
    <p>Type: {{ $request->device_type }}</p>
    <p>Model: {{ $request->model }}</p>
    <p>Serial: {{ $request->serial_number }}</p>
    <p>Problem description:</p>
    <p>{!! nl2br(e($request->problem_description)) !!}</p>

    <hr />
    <p><strong>On-site Contact</strong></p>
    <p>Name: {{ $request->onsite_contact_name }}</p>
    <p>Phone: {{ $request->onsite_contact_phone }}</p>
    <p>Email: {{ $request->onsite_contact_email }}</p>

    @if ($request->media_path)
        <hr />
        <p>Uploaded file: {{ $request->media_path }}</p>
    @endif

</body>

</html>
