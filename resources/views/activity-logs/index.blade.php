@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <h4 class="fw-bold mb-1 text-dark">Activity Logs</h4>
            <p class="text-muted mb-0 small">Track system usage and user activities.</p>
        </div>
    </div>

    {{-- Filters --}}
    <div class="card shadow-sm border-0 rounded-4 mb-4">
        <div class="card-body p-4">
            <form id="filter-form" method="GET" action="{{ route('activity-logs.index') }}" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label fw-bold small text-muted">User</label>
                    <select name="user_id" class="form-select select2">
                        <option value="">All Users</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>
                                {{ $user->name }} ({{ $user->email }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold small text-muted">Role</label>
                    <select name="role" class="form-select select2">
                        <option value="">All Roles</option>
                        @foreach($roles as $role)
                            <option value="{{ $role->name }}" {{ request('role') == $role->name ? 'selected' : '' }}>
                                {{ ucfirst($role->name) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-bold small text-muted">Action</label>
                    <select name="action" class="form-select select2">
                        <option value="">All Actions</option>
                        @foreach($actions as $actionOpt)
                            <option value="{{ $actionOpt }}" {{ request('action') == $actionOpt ? 'selected' : '' }}>
                                {{ ucfirst($actionOpt) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-bold small text-muted">From Date</label>
                    <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
                </div>
                 <div class="col-md-2">
                    <label class="form-label fw-bold small text-muted">To Date</label>
                    <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
                </div>
                <div class="col-12 text-end">
                    <a href="{{ route('activity-logs.index') }}" class="btn btn-outline-secondary me-2">Reset</a>
                </div>
            </form>
        </div>
    </div>

    {{-- Logs Table --}}
    <div class="card shadow-sm border-0 rounded-4">
        <div id="logs-container">
            @include('activity-logs.partials.table')
        </div>
    </div>
</div>
@endsection

@push('script')
<script>
    $(document).ready(function() {
        $('.select2').select2({
            theme: 'bootstrap-5',
            width: '100%',
            allowClear: true,
            placeholder: "Select an option" 
        });

        // AJAX Filtering
        function fetchLogs(url) {
            $('#logs-container').css('opacity', '0.5');
            $.ajax({
                url: url,
                type: 'GET',
                success: function(data) {
                    $('#logs-container').html(data).css('opacity', '1');
                    window.history.pushState(null, '', url);
                },
                error: function(xhr) {
                    console.error('Error fetching logs:', xhr);
                    $('#logs-container').css('opacity', '1');
                }
            });
        }

        $('#filter-form').on('submit', function(e) {
            e.preventDefault();
            let url = $(this).attr('action') + '?' + $(this).serialize();
            fetchLogs(url);
        });

        // Auto-filter on change
        $('#filter-form select, #filter-form input').on('change', function() {
            $('#filter-form').submit();
        });

        $(document).on('click', '.pagination a', function(e) {
            e.preventDefault();
            fetchLogs($(this).attr('href'));
        });
    });
</script>
@endpush
