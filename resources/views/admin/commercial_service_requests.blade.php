@extends('layouts.admin')

@section('title', 'Proxel - Commercial Service Requests')

@section('page-heading', 'Commercial Service Requests')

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
                            <th>ID</th>
                            <th>Merchant</th>
                            <th class="d-none d-sm-table-cell">Email</th>
                            <th class="d-none d-sm-table-cell">Phone</th>
                            <th class="d-none d-sm-table-cell">Device</th>
                            <th>Created</th>
                            <th>Details</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($requests as $r)
                            @php
                                $merchantName = $r->merchant_name ?: ($r->merchant_contact ?: 'Unknown');
                                $createdDate = null;
                                if ($r->created_at instanceof \Illuminate\Support\Carbon) {
                                    $createdDate = $r->created_at->toDateString();
                                    $createdAtFull = $r->created_at->toDateTimeString();
                                } else {
                                    try {
                                        $createdDate = \Illuminate\Support\Carbon::parse($r->created_at)->toDateString();
                                        $createdAtFull = \Illuminate\Support\Carbon::parse(
                                            $r->created_at,
                                        )->toDateTimeString();
                                    } catch (\Throwable $e) {
                                        $createdDate = (string) $r->created_at;
                                        $createdAtFull = (string) $r->created_at;
                                    }
                                }
                            @endphp

                            <tr>
                                <td>{{ $r->id }}</td>
                                <td>{{ $merchantName }}</td>
                                <td class="d-none d-sm-table-cell">{{ $r->merchant_email }}</td>
                                <td class="d-none d-sm-table-cell">{{ $r->merchant_phone }}</td>
                                <td class="d-none d-sm-table-cell">{{ $r->device_type }}</td>
                                <td>{{ $createdDate }}</td>
                                <td>
                                    <a href="{{ route('admin.commercial_service_request.show', ['id' => $r->id]) }}"
                                        class="btn btn-sm btn-primary">Details</a>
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
@endsection
