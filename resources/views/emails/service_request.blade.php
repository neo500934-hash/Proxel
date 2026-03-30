<div style="font-family: Arial, Helvetica, sans-serif; font-size: 14px; color: #333;">
    @php
        $safe = fn($v) => is_array($v) ? implode(', ', $v) : $v;
    @endphp
    <h2>Proxel Service - New service request - #PSRE-{{ e($safe($request->short_id)) }}</h2>

    <h3>Customer information:</h3>
    <p>
        <strong>Name:</strong> {{ e($safe($request->name)) }}<br>
        <strong>Address:</strong> {!! nl2br(e($safe($request->address))) !!}<br>
        <strong>E-mail:</strong> {{ e($safe($request->email)) }}<br>
        <strong>Phone:</strong> {{ e($safe($request->phone)) }}
    </p>

    <h3>Device information:</h3>
    <p>
        <strong>Device brand:</strong> {{ e($safe($request->brand)) }}<br>
        <strong>Appliance kind:</strong> {{ e($safe($request->type)) }}<br>
        <strong>Model number:</strong> {{ e($safe($request->model_number)) }}<br>
        <strong>Serial number (if known):</strong> {{ e($safe($request->serial_number)) }}
    </p>

    <h3>Description of the problem:</h3>
    <p>{!! nl2br(e($safe($request->problem_desc))) !!}</p>

    @if ($request->media_path)
        <h3>Attached media</h3>
        @php
            $ext = strtolower(pathinfo($request->media_path, PATHINFO_EXTENSION));
            $url = asset('storage/' . $request->media_path);
        @endphp

        @if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif']))
            <p><img src="{{ $url }}" alt="Attached image"
                    style="max-width:100%;height:auto;border:1px solid #ddd;padding:4px;border-radius:4px;"></p>
        @elseif(in_array($ext, ['mp4', 'webm', 'avi', 'mov']))
            <p>
                <video controls style="max-width:100%">
                    <source src="{{ $url }}" type="video/{{ $ext }}">
                    Your browser does not support the video tag.
                </video>
            </p>
        @else
            <p>Media attached: <a href="{{ $url }}">Download</a></p>
        @endif
    @endif

    <div style="text-align:center;margin-top:30px;">
        <img src="{{ asset('assets/images/logo.png') }}" alt="Proxel Service" style="max-width:160px;height:auto;">
    </div>
</div>
