<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NURAUTO - Transaction System</title>
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- FontAwesome CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- DataTables CSS -->
    <link href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/responsive/2.4.1/css/responsive.bootstrap5.min.css" rel="stylesheet">

    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />

    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <style>
        div.dataTables_wrapper div.dataTables_length select {
            width: auto;
            display: inline-block;
        }
        div.dataTables_wrapper div.dataTables_length,
        div.dataTables_wrapper div.dataTables_filter {
            padding: 10px 5px;
        }
        div.dataTables_wrapper div.dataTables_info, 
        div.dataTables_wrapper div.dataTables_paginate {
            padding: 10px 5px;
        }
        @media (max-width: 767px) {
            /* Force columns to be side-by-side */
            div.dataTables_wrapper .row:first-child > div {
                width: 50% !important;
                flex: 0 0 50% !important;
                max-width: 50% !important;
            }
            
            /* Alignments */
            div.dataTables_wrapper div.dataTables_length {
                text-align: left !important;
            }
            div.dataTables_wrapper div.dataTables_filter {
                text-align: right !important;
            }
            
            /* Compact Search */
            div.dataTables_wrapper div.dataTables_filter label {
                white-space: nowrap;
                font-size: 0; /* Hide 'Search:' text visually to save space */
            }
            div.dataTables_wrapper div.dataTables_filter label input {
                font-size: 14px; /* Restore font size for input */
                width: 100px !important; /* Fixed manageable width */
                display: inline-block;
                margin-left: 0;
            }
            /* Add placeholder since label text is hidden */
            div.dataTables_wrapper div.dataTables_filter input::placeholder {
                content: "Search..."; /* CSS pseudo-elements don't work on inputs like this, rely on padding/clean look */
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    @if(session('status'))
    <x-status-message :type="session('status.type')" :message="session('status.message')" />
    @endif

    <!-- Sidebar -->
    @include('layouts.partials.sidebar')
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- Main Content Wrapper -->
    <div class="main-wrapper" id="mainWrapper">
        <!-- Header -->
        @include('layouts.partials.header')

        <!-- Content Area -->
        <div class="content-area">
            <!-- Main Content -->
            <main class="main-content container-fluid" id="mainContent">
                @yield('content')
            </main>
        </div>
        
        <!-- Footer -->


    </div>

    <!-- Bottom Navigation for Mobile -->
    @include('layouts.partials.mobile-navbar')

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.4.1/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.4.1/js/responsive.bootstrap5.min.js"></script>

    <!-- Select2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script src="{{ asset('script/app.js') }}"></script>
    <script src="{{ asset('script/broker-status-check.js') }}"></script>
    @stack('script')
</body>
</html>
