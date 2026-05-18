@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card p-0 rounded-2 mb-4">
        <div class="p-2 d-flex justify-content-between align-items-center flex-wrap border-bottom">
            <span>
                <strong>All Broker Commissions</strong>
            </span>
            <a href="{{ route('broker.index') }}" class="btn btn-sm btn-secondary">
                <i class="fas fa-arrow-left me-1"></i> Back to Brokers
            </a>
        </div>
        
        <div class="card-body">
            {{-- Filters --}}
            <form action="{{ route('broker.commission.all') }}" method="GET" class="row g-2 mb-4 align-items-end">
                <div class="col-12 col-md-3">
                    <label class="form-label small fw-bold">Broker</label>
                    <select name="broker_id" class="form-select form-select-sm select2">
                        <option value="">All Brokers</option>
                        @foreach($brokers as $broker)
                            <option value="{{ $broker->id }}" {{ request('broker_id') == $broker->id ? 'selected' : '' }}>
                                {{ $broker->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-2">
                    <label class="form-label small fw-bold">Status</label>
                    <select name="status" class="form-select form-select-sm">
                        <option value="">All Statuses</option>
                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Approved</option>
                        <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Rejected</option>
                    </select>
                </div>
                <div class="col-6 col-md-2">
                    <label class="form-label small fw-bold">Payment</label>
                    <select name="payment_mode" class="form-select form-select-sm">
                        <option value="">All Types</option>
                        <option value="cash" {{ request('payment_mode') === 'cash' ? 'selected' : '' }}>Cash</option>
                        <option value="online" {{ request('payment_mode') === 'online' ? 'selected' : '' }}>Online</option>
                    </select>
                </div>
                <div class="col-6 col-md-2">
                    <label class="form-label small fw-bold">From Date</label>
                    <input type="date" name="date_from" class="form-control form-control-sm" value="{{ request('date_from') }}">
                </div>
                <div class="col-6 col-md-2">
                    <label class="form-label small fw-bold">To Date</label>
                    <input type="date" name="date_to" class="form-control form-control-sm" value="{{ request('date_to') }}">
                </div>
                <div class="col-12 col-md-1 d-grid">
                    <button type="submit" class="btn btn-sm btn-primary">
                        <i class="fas fa-filter"></i>
                    </button>
                    <a href="{{ route('broker.commission.all') }}" class="btn btn-sm btn-light mt-1 text-muted" title="Reset">
                        <i class="fas fa-times"></i>
                    </a>
                </div>
            </form>

            {{-- Table --}}
            <div class="table-responsive">
                <table id="allCommissionsTable" class="table table-bordered table-hover align-middle dt-responsive nowrap w-100">
                    <thead class="table-light">
                        <tr>
                            <th data-priority="1">Date</th>
                            <th>Broker</th>
                            <th>Customer</th>
                            <th>Payment Info</th>
                            <th>Description</th>
                            <th class="text-end" data-priority="1">Amount</th>
                            <th class="text-center">Status</th>
                            <th>Info</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($commissions as $commission)
                        <tr>
                            <td>{{ $commission->date->format('d M, Y') }}</td>
                            <td>
                                <a href="{{ route('broker.commission.index', $commission->broker->uid) }}" class="text-decoration-none fw-semibold">
                                    {{ $commission->broker->name }}
                                </a>
                                <div class="small text-muted">{{ $commission->broker->phone }}</div>
                            </td>
                            <td>
                                @if($commission->customer)
                                    <div class="fw-semibold">{{ $commission->customer->name }}</div>
                                    <small class="text-muted">{{ $commission->customer->getMeta('chassis_no', '') }}</small>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                <div>
                                    <span class="badge {{ $commission->payment_mode === 'online' ? 'bg-info text-dark' : 'bg-secondary' }}">
                                        {{ ucfirst($commission->payment_mode) }}
                                    </span>
                                </div>
                                @if($commission->payment_mode === 'online' && $commission->receipt_file)
                                    <a href="{{ asset('public/storage/' . $commission->receipt_file) }}" target="_blank" class="small text-decoration-none mt-1 d-inline-block">
                                        <i class="fas fa-paperclip me-1"></i> Receipt
                                    </a>
                                @endif
                            </td>
                            <td>{{ $commission->description ?? '-' }}</td>
                            <td class="text-end fw-bold text-success">
                                + ₹{{ number_format($commission->amount, 2) }}
                            </td>
                            <td class="text-center">
                                @if($commission->status === 'approved')
                                    <span class="badge bg-success">Approved</span>
                                @elseif($commission->status === 'rejected')
                                    <span class="badge bg-danger">Rejected</span>
                                @else
                                    <span class="badge bg-warning text-dark">Pending</span>
                                @endif
                            </td>
                            <td>
                                <small class="text-muted d-block">
                                    Added by: {{ $commission->creator->name ?? 'Unknown' }}
                                </small>
                                @if($commission->approved_by)
                                <small class="text-success d-block">
                                    Approved by: {{ $commission->approver->name ?? 'Unknown' }}
                                </small>
                                @endif
                                @if($commission->rejected_by)
                                <small class="text-danger d-block">
                                    Rejected by: {{ $commission->rejector->name ?? 'Unknown' }}
                                </small>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection



@push('script')
<script>
    $(document).ready(function() {
        // Select2
        $('.select2').select2({
            width: '100%',
            placeholder: 'Select a Broker',
            allowClear: true
        });

        // DataTable
        $('#allCommissionsTable').DataTable({
            responsive: true,
            info: false,
            ordering: false, // Respect PHP sorting
            pageLength: 25,
            language: {
                lengthMenu: "_MENU_",
                emptyTable: "No commission records found with current filters.",
                infoEmpty: "",
                searchPlaceholder: "Search..."
            },
            drawCallback: function(settings) {
                var api = this.api();
                var count = api.rows({search:'applied'}).count();
                var wrapper = $(this).closest('.dataTables_wrapper');
                
                if (count === 0) {
                    wrapper.find('.dataTables_paginate').hide();
                    wrapper.find('.dataTables_info').hide();
                } else {
                    wrapper.find('.dataTables_paginate').show();
                    wrapper.find('.dataTables_info').show();
                }
            }
        });
    });
</script>
@endpush
