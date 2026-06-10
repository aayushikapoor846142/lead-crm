<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard - CRM Portal</title>
    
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
                <div class="row">
                    <div class="col-xl-12">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Welcome to CRM Portal</h4>
                            </div>
                            <div class="card-body">
                                <p>You are logged in as <strong>{{ Auth::user()->name }}</strong> ({{ ucfirst(Auth::user()->role) }})</p>
                                
                                <div class="row mt-4">
                                    <div class="col-xl-4 col-lg-6 col-sm-6">
                                        <div class="widget-stat card">
                                            <div class="card-body p-4">
                                                <h4 class="card-title">Categories</h4>
                                                <p>Manage lead categories</p>
                                                <div class="progress mb-2" style="height: 5px">
                                                    <div class="progress-bar bg-primary" style="width: 80%;"></div>
                                                </div>
                                                <a href="{{ url('/categories') }}" class="btn btn-primary btn-sm mt-2">View Categories</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-4 col-lg-6 col-sm-6">
                                        <div class="widget-stat card">
                                            <div class="card-body p-4">
                                                <h4 class="card-title">Leads</h4>
                                                <p>Track and manage leads</p>
                                                <div class="progress mb-2" style="height: 5px">
                                                    <div class="progress-bar bg-success" style="width: 60%;"></div>
                                                </div>
                                                <a href="{{ url('/leads') }}" class="btn btn-success btn-sm mt-2">View Leads</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-4 col-lg-6 col-sm-6">
                                        <div class="widget-stat card">
                                            <div class="card-body p-4">
                                                <h4 class="card-title">Users</h4>
                                                <p>Manage team members</p>
                                                <div class="progress mb-2" style="height: 5px">
                                                    <div class="progress-bar bg-warning" style="width: 70%;"></div>
                                                </div>
                                                <a href="{{ url('/users') }}" class="btn btn-warning btn-sm mt-2">View Users</a>
                                            </div>
                                        </div>
                                    </div>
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
