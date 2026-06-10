<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Attendance - CRM Portal</title>
    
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

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show">
                        <svg viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="me-2"><polygon points="7.86 2 16.14 2 22 7.86 22 16.14 16.14 22 7.86 22 2 16.14 2 7.86 7.86 2"></polygon><line x1="15" y1="9" x2="9" y2="15"></line><line x1="9" y1="9" x2="15" y2="15"></line></svg>
                        <strong>Error!</strong> {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Attendance Management</h4>
                                <div>
                                    <a href="{{ route('attendances.create') }}" class="btn btn-primary">Manual Entry</a>
                                </div>
                            </div>
                            <div class="card-body">
                                <!-- Quick Check In/Out -->
                                <div class="row mb-4">
                                    <div class="col-md-6">
                                        <div class="card bg-light">
                                            <div class="card-body">
                                                <h5 class="card-title">Quick Check In</h5>
                                                <form action="{{ route('attendances.checkin') }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <input type="hidden" name="user_id" value="{{ Auth::id() }}">
                                                    <button type="submit" class="btn btn-success btn-lg">
                                                        <i class="fa fa-sign-in-alt me-2"></i>Check In Now
                                                    </button>
                                                </form>
                                                <p class="mt-2 mb-0 text-muted">Current Time: <strong>{{ now()->format('h:i A') }}</strong></p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="card bg-light">
                                            <div class="card-body">
                                                <h5 class="card-title">Quick Check Out</h5>
                                                <form action="{{ route('attendances.checkout') }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <input type="hidden" name="user_id" value="{{ Auth::id() }}">
                                                    <button type="submit" class="btn btn-danger btn-lg">
                                                        <i class="fa fa-sign-out-alt me-2"></i>Check Out Now
                                                    </button>
                                                </form>
                                                <p class="mt-2 mb-0 text-muted">Current Time: <strong>{{ now()->format('h:i A') }}</strong></p>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <hr>

                                <h5 class="mb-3">Attendance Records</h5>
                                <div class="table-responsive">
                                    <table class="table table-responsive-md">
                                        <thead>
                                            <tr>
                                                <th style="width:80px;"><strong>#</strong></th>
                                                <th><strong>EMPLOYEE</strong></th>
                                                <th><strong>DATE</strong></th>
                                                <th><strong>CHECK IN</strong></th>
                                                <th><strong>CHECK OUT</strong></th>
                                                <th><strong>WORKING HOURS</strong></th>
                                                <th><strong>STATUS</strong></th>
                                                <th><strong>ACTION</strong></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($attendances as $index => $attendance)
                                            <tr>
                                                <td><strong>{{ $index + 1 }}</strong></td>
                                                <td>{{ $attendance->user->name }}</td>
                                                <td><span class="badge badge-rounded badge-outline-primary">{{ $attendance->date->format('d M Y') }}</span></td>
                                                <td>{{ $attendance->check_in ?? '-' }}</td>
                                                <td>{{ $attendance->check_out ?? '-' }}</td>
                                                <td>
                                                    @if($attendance->working_hours > 0)
                                                        <strong>{{ number_format($attendance->working_hours, 2) }} hrs</strong>
                                                    @else
                                                        -
                                                    @endif
                                                </td>
                                                <td>
                                                    @php
                                                        $statusConfig = [
                                                            'present' => 'success',
                                                            'absent' => 'danger',
                                                            'half_day' => 'warning',
                                                            'leave' => 'info'
                                                        ];
                                                        $statusClass = $statusConfig[$attendance->status] ?? 'secondary';
                                                    @endphp
                                                    <span class="badge light badge-{{ $statusClass }}">{{ ucfirst(str_replace('_', ' ', $attendance->status)) }}</span>
                                                </td>
                                                <td>
                                                    <div class="d-flex">
                                                        <a href="{{ route('attendances.edit', $attendance) }}" class="btn btn-primary shadow btn-xs sharp me-1">
                                                            <i class="fas fa-pencil-alt"></i>
                                                        </a>
                                                        <form action="{{ route('attendances.destroy', $attendance) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this attendance record?')" class="d-inline">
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
