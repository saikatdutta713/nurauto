@extends('layouts.app')

@section('content')
<div class="container px-2">
    <div class="card p-0 rounded-2 mb-4">
        <div class="p-2 d-flex justify-content-between align-items-center flex-wrap border-bottom">
            <span>
                Commission Ledger: <strong>{{ $broker->name }}</strong>
            </span>
            <a href="{{ route('broker.index') }}" class="btn btn-sm btn-secondary">
                <i class="fas fa-arrow-left me-1"></i> Back to List
            </a>
        </div>
        
        <div class="card-body">
            {{-- Add Commission Form --}}
            @can('add-broker-commission')
            <div class="card mb-4 border-info">
                <div class="card-header bg-info text-white">
                    <i class="fas fa-plus-circle me-1"></i> Add New Commission
                </div>
                <div class="card-body">
                    <form action="{{ route('broker.commission.store', $broker->uid) }}" method="POST" class="row g-3" enctype="multipart/form-data">
                        @csrf
                        {{-- Row 1 --}}
                        <div class="col-12 col-md-4">
                            <label class="form-label">Customer <span class="text-danger">*</span></label>
                            <select name="customer_id" class="form-select select2" required>
                                <option value="">Select Customer</option>
                                @foreach($customers as $customer)
                                    <option value="{{ $customer['id'] }}">{{ $customer['name_with_chassis'] }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-6 col-md-4">
                            <label class="form-label">Date <span class="text-danger">*</span></label>
                            <input type="date" name="date" class="form-control" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="col-6 col-md-4">
                            <label class="form-label">Amount (₹) <span class="text-danger">*</span></label>
                            <input type="number" name="amount" class="form-control" step="0.01" min="0" placeholder="0.00" required>
                        </div>

                        {{-- Row 2 --}}
                        <div class="col-6 col-md-3">
                            <label class="form-label">Payment Mode <span class="text-danger">*</span></label>
                            <select name="payment_mode" id="paymentMode" class="form-select" required onchange="toggleReceiptUpload()">
                                <option value="cash">Cash</option>
                                <option value="online">Online</option>
                            </select>
                        </div>
                        <div class="col-6 col-md-3 d-none" id="receiptUploadDiv">
                            <label class="form-label">Payment Receipt <span class="text-danger">*</span></label>
                            <input type="file" name="receipt_file" id="receiptFile" class="form-control" accept=".jpg,.jpeg,.png,.pdf">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label">Description / Note</label>
                            <input type="text" name="description" class="form-control" placeholder="e.g. Commission for Lead #1234">
                        </div>

                        <div class="col-12 text-end">
                            <button type="submit" class="btn btn-primary text-white">
                                <i class="fas fa-save me-1"></i> Add Transaction
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            @endcan



            {{-- Ledger Table --}}
            <div class="table-responsive">
                <table id="commissionTable" class="table table-bordered table-hover align-middle dt-responsive nowrap w-100">
                    <thead class="table-light">
                        <tr>
                            <th>Date</th>
                            <th>Customer</th>
                            <th>Payment Info</th>
                            <th>Description</th>
                            <th class="text-end">Amount</th>
                            <th class="text-center">Status</th>
                            <th>Info</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($commissions as $commission)
                        <tr>
                            <td>{{ $commission->date->format('d M, Y') }}</td>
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
            placeholder: "Select Customer",
            allowClear: true,
            width: '100%'
        });

        // DataTable
        $('#commissionTable').DataTable({
            responsive: true,
            info: false,
            ordering: false, // Disable initial sorting modulation by DT, respect PHP order
            pageLength: 25,
            language: {
                lengthMenu: "_MENU_",
                emptyTable: "No commission records found.",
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

    function toggleReceiptUpload() {
        var mode = document.getElementById('paymentMode').value;
        var div = document.getElementById('receiptUploadDiv');
        var input = document.getElementById('receiptFile');
        
        if(mode === 'online') {
            div.classList.remove('d-none');
            input.required = true;
        } else {
            div.classList.add('d-none');
            input.required = false;
            input.value = '';
        }
    }
</script>
@endpush
