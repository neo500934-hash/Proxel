@extends('layouts.admin')

@section('title', 'Proxel - Service Requests')

@section('page-heading', 'Service Requests')

@section('extra_styles')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/responsive.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <style>
        .swal2-left-text .swal2-html-container {
            text-align: left;
        }
    </style>
@endsection

@section('content')
    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="table-responsive">
                <table id="requestsTable" class="table table-striped table-bordered table-hover table-sm" style="width:100%">
                    <thead>
                        <tr>
                            <th>Short ID</th>
                            <th>Name</th>
                            <th class="d-none d-sm-table-cell">Email</th>
                            <th class="d-none d-sm-table-cell">Phone</th>
                            <th class="d-none d-sm-table-cell">Type</th>
                            <th>Created</th>
                            <th>Details</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($requests as $r)
                            @php
                                $displayName = $r->name;
                                $parts = preg_split('/\s+/', trim((string) $r->name));
                                if (count($parts) === 2) {
                                    $displayName = strtoupper(substr($parts[0], 0, 1)) . '. ' . $parts[1];
                                }

                                $createdDate = null;
                                if ($r->created_at instanceof \Illuminate\Support\Carbon) {
                                    $createdDate = $r->created_at->toDateString();
                                    $createdAtFull = $r->created_at->toDateTimeString();
                                } else {
                                    try {
                                        $createdDate = \Illuminate\Support\Carbon::parse($r->created_at)->toDateString();
                                        $createdAtFull = \Illuminate\Support\Carbon::parse($r->created_at)->toDateTimeString();
                                    } catch (\Throwable $e) {
                                        $createdDate = (string) $r->created_at;
                                        $createdAtFull = (string) $r->created_at;
                                    }
                                }

                                $mediaUrls = [];
                                try {
                                    $decodedMedia = json_decode($r->media ?? '[]', true);
                                    if (is_array($decodedMedia)) {
                                        $mediaUrls = array_values(
                                            array_map(function ($m) {
                                                return asset('storage/' . ltrim((string) $m, '/'));
                                            }, $decodedMedia),
                                        );
                                    }
                                } catch (\Throwable $e) {
                                    $mediaUrls = [];
                                }
                            @endphp

                            <tr>
                                <td>{{ $r->short_id ?? '-' }}</td>
                                <td>{{ $displayName }}</td>
                                <td class="d-none d-sm-table-cell">{{ $r->email }}</td>
                                <td class="d-none d-sm-table-cell">{{ $r->phone }}</td>
                                <td class="d-none d-sm-table-cell">{{ $r->type }}</td>
                                <td>{{ $createdDate }}</td>
                                <td>
                                    <a href="{{ url('/admin/service-requests/' . $r->id) }}" data-id="{{ $r->id }}"
                                        data-json='{!! json_encode([
                                            'short_id' => $r->short_id ?? '',
                                            'sent_at' => $r->sent_at ?? '',
                                            'brand' => $r->brand ?? '',
                                            'type' => $r->type ?? '',
                                            'model_number' => $r->model_number ?? ($r->model ?? ''),
                                            'serial_number' => $r->serial_number ?? '',
                                            'problem_desc' => $r->problem ?? '',
                                            'name' => $r->name ?? '',
                                            'address' => $r->address ?? '',
                                            'apartment' => $r->apartment ?? '',
                                            'city' => $r->city ?? '',
                                            'postal_code' => $r->postal_code ?? '',
                                            'phone' => $r->phone ?? '',
                                            'email' => $r->email ?? '',
                                            'created_at' => $createdAtFull ?? ($createdDate ?? ''),
                                            'media' => $mediaUrls,
                                        ]) !!}'
                                        class="btn btn-sm btn-primary details-btn">Details</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@section('extra_scripts')
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        $(document).ready(function() {
            $('#requestsTable').DataTable({
                pageLength: 25,
                order: [
                    [5, 'desc']
                ],
                responsive: {
                    details: {
                        type: 'inline'
                    }
                }
            });
        });
    </script>

    <script>
        window.modal = {
            alert: function(title, html, icon = 'info') {
                return Swal.fire({
                    title: title || '',
                    html: html || '',
                    icon: icon,
                    confirmButtonText: 'OK'
                });
            },
            confirm: function(title, text, confirmButtonText = 'Yes', cancelButtonText = 'Cancel') {
                return Swal.fire({
                    title: title || '',
                    text: text || '',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: confirmButtonText,
                    cancelButtonText: cancelButtonText,
                    reverseButtons: true
                });
            }
        };

        $(document).on('click', '.details-btn', function(e) {
            e.preventDefault();
            var $el = $(this);
            var jsonRaw = $el.attr('data-json') || '{}';
            var parsed = {};
            try {
                parsed = JSON.parse(jsonRaw);
            } catch (e) {
                parsed = {};
            }

            var shortId = parsed.short_id || '';
            var sentAt = parsed.sent_at || '';
            var brand = parsed.brand || '';
            var type = parsed.type || '';
            var modelNumber = parsed.model_number || '';
            var serialNumber = parsed.serial_number || '';
            var problemDesc = parsed.problem_desc || '';
            var name = parsed.name || '';
            var address = parsed.address || '';
            var city = parsed.city || '';
            var postalCode = parsed.postal_code || '';
            var phone = parsed.phone || '';
            var email = parsed.email || '';
            var createdAt = parsed.created_at || '';
            var mediaArr = parsed.media || [];

            function esc(s) {
                return $('<div>').text(s).html();
            }

            var left = '';
            left += '<p><strong>Name:</strong> ' + esc(name) + '</p>';
            if (address) left += '<p><strong>Address:</strong> ' + esc(address) + '</p>';
            if (city) left += '<p><strong>City:</strong> ' + esc(city) + '</p>';
            if (postalCode) left += '<p><strong>Postal code:</strong> ' + esc(postalCode) + '</p>';
            if (phone) left += '<p><strong>Phone:</strong> ' + esc(phone) + '</p>';
            if (email) left += '<p><strong>Email:</strong> ' + esc(email) + '</p>';
            if (createdAt) left += '<p><strong>Created at:</strong> ' + esc(createdAt) + '</p>';

            var right = '';
            if (shortId) right += '<p><strong>Short ID:</strong> ' + esc(shortId) + '</p>';
            if (sentAt) right += '<p><strong>Sent at:</strong> ' + esc(sentAt) + '</p>';
            if (brand) right += '<p><strong>Brand:</strong> ' + esc(brand) + '</p>';
            if (type) right += '<p><strong>Type:</strong> ' + esc(type) + '</p>';
            if (modelNumber) right += '<p><strong>Model number:</strong> ' + esc(modelNumber) + '</p>';
            if (serialNumber) right += '<p><strong>Serial number:</strong> ' + esc(serialNumber) + '</p>';

            var html = '<div style="display:flex;gap:28px;flex-wrap:wrap">' +
                '<div style="flex:1;min-width:260px;text-align:left">' + left + '</div>' +
                '<div style="flex:1;min-width:260px;text-align:left">' + right + '</div>' +
                '</div>';

            if (problemDesc) {
                var probEsc = esc(problemDesc).replace(/\n/g, '<br>');
                html += '<hr><div style="text-align:left"><h6>Problem description</h6><p>' + probEsc + '</p></div>';
            }

            if (Array.isArray(mediaArr) && mediaArr.length) {
                html += '<hr><p><strong>Attachments:</strong> ' + mediaArr.length + ' file(s)</p>';
            }

            Swal.fire({
                title: 'Request Details',
                html: html,
                width: '900px',
                customClass: {
                    popup: 'swal2-left-text'
                },
                showDenyButton: mediaArr.length > 0,
                denyButtonText: 'Show media',
                denyButtonColor: '#0d6efd',
                confirmButtonText: 'Close',
                confirmButtonColor: '#d33'
            }).then(function(result) {
                if (result.isDenied) {
                    var galleryHtml = '';
                    if (!mediaArr.length) {
                        galleryHtml = '<p>No attachments found.</p>';
                    } else {
                        galleryHtml = '<div class="d-flex flex-wrap">';
                        mediaArr.forEach(function(m) {
                            var url = String(m || '');
                            var thumb = esc(url);
                            galleryHtml += '<a href="' + thumb +
                                '" target="_blank" class="d-inline-block m-1">' +
                                '<img src="' + thumb +
                                '" style="max-width:160px;max-height:120px;object-fit:cover;border:1px solid #ddd;padding:2px"/>' +
                                '</a>';
                        });
                        galleryHtml += '</div>';
                    }

                    Swal.fire({
                        title: 'Attachments',
                        html: galleryHtml,
                        width: '900px',
                        customClass: {
                            popup: 'swal2-left-text'
                        },
                        confirmButtonText: 'Close',
                        confirmButtonColor: '#d33'
                    });
                }
            });
        });
    </script>
@endsection
