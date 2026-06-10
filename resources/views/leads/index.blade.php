<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Leads - CRM Portal</title>
    
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('images/favicon.png') }}">
    <link href="{{ asset('vendor/bootstrap-select/dist/css/bootstrap-select.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
</head>
<body>
    <div id="main-wrapper">
        @include('partials.nav-header')
        @include('partials.header')
        @include('partials.sidebar')

        <div class="content-body">
            <div class="container-fluid">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show">
                        <svg viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="me-2"><polyline points="9 11 12 14 22 4"></polyline><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path></svg>
                        <strong>Success!</strong> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Leads Management</h4>
                                <a href="{{ route('leads.create') }}" class="btn btn-primary">Add New Lead</a>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-responsive-md">
                                        <thead>
                                            <tr>
                                                <th style="width:80px;"><strong>#</strong></th>
                                                <th><strong>NAME</strong></th>
                                                <th><strong>PHONE</strong></th>
                                                <th><strong>COMPANY</strong></th>
                                                <th><strong>CATEGORY</strong></th>
                                                <th><strong>ASSIGNED TO</strong></th>
                                                <th><strong>STATUS</strong></th>
                                                <th><strong>PRIORITY</strong></th>
                                                <th><strong>ACTION</strong></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($leads as $index => $lead)
                                            <tr>
                                                <td><strong>{{ $index + 1 }}</strong></td>
                                                <td>{{ $lead->name }}</td>
                                                <td>{{ $lead->phone }}</td>
                                                <td>{{ $lead->company ?? '-' }}</td>
                                                <td>
                                                    @if($lead->category)
                                                        <span class="badge badge-rounded badge-outline-info">{{ $lead->category->name }}</span>
                                                    @else
                                                        -
                                                    @endif
                                                </td>
                                                <td>{{ $lead->assignedUser->name ?? '-' }}</td>
                                                <td>
                                                    @php
                                                        $statusConfig = [
                                                            'new' => 'primary',
                                                            'contacted' => 'info',
                                                            'qualified' => 'warning',
                                                            'converted' => 'success',
                                                            'lost' => 'danger'
                                                        ];
                                                        $statusClass = $statusConfig[$lead->status] ?? 'secondary';
                                                    @endphp
                                                    <span class="badge light badge-{{ $statusClass }}">{{ ucfirst($lead->status) }}</span>
                                                </td>
                                                <td>
                                                    @php
                                                        $priorityConfig = ['low' => 'success', 'medium' => 'warning', 'high' => 'danger'];
                                                        $priorityClass = $priorityConfig[$lead->priority] ?? 'secondary';
                                                    @endphp
                                                    <span class="badge light badge-{{ $priorityClass }}">{{ ucfirst($lead->priority) }}</span>
                                                </td>
                                                <td>
                                                    <div class="d-flex">
                                                        <a href="{{ route('leads.edit', $lead) }}" class="btn btn-primary shadow btn-xs sharp me-1">
                                                            <i class="fas fa-pencil-alt"></i>
                                                        </a>
                                                        <form action="{{ route('leads.destroy', $lead) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this lead?')" class="d-inline">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-danger shadow btn-xs sharp">
                                                                <i class="fa fa-trash"></i>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('vendor/global/global.min.js') }}"></script>
    <script src="{{ asset('vendor/bootstrap-select/dist/js/bootstrap-select.min.js') }}"></script>
    <script src="{{ asset('vendor/metismenu/js/metisMenu.min.js') }}"></script>
    <script src="{{ asset('js/custom.min.js') }}"></script>
    <script src="{{ asset('js/deznav-init.js') }}"></script>
    <script>
        (function($) {
            "use strict"
            $("#menu").metisMenu();
        })(jQuery);
    </script>
</body>
</html>
