@extends('layouts.app')

@section('content')
<div class="container px-2">
    <div class="card p-0 rounded-2">
        <div class="p-2 d-flex justify-content-between align-items-center flex-wrap border-bottom">
            <span>Pending Commission Approvals</span>
            <span class="badge bg-secondary">{{ $commissions->count() }} Pending</span>
        </div>
        
        <div class="card-body px-0">
            <div class="table-responsive">
                <table id="pendingTable" class="table table-hover w-100 mb-0 dt-responsive nowrap">
                    <thead class="table-light">
                        <tr>
                            <th>Date</th>
                            <th>Broker Details</th>
                            <th>Customer</th>
                            <th>Payment Info</th>
                            <th>Created By</th>
                            <th>Description</th>
                            <th class="text-end">Amount</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($commissions as $commission)
                        <tr>
                            <td>{{ $commission->date->format('d M, Y') }}</td>
                            <td>
                                <div class="d-flex flex-column">
                                    <a href="{{ route('broker.commission.index', $commission->broker->uid) }}" class="text-dark fw-bold text-decoration-none">
                                        {{ $commission->broker->name }}
                                    </a>
                                    <span class="text-muted small">
                                        {{ $commission->broker->phone }}
                                    </span>
                                </div>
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
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="lh-sm">
                                        <div>{{ $commission->creator->name ?? 'Unknown' }}</div>
                                        <small class="text-muted">{{ $commission->created_at->diffForHumans() }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="d-inline-block" title="{{ $commission->description }}">
                                    {{ $commission->description ?? '-' }}
                                </span>
                            </td>
                            <td class="text-end text-success fw-bold">
                                ₹{{ number_format($commission->amount, 2) }}
                            </td>
                            <td class="text-center">
                                <div class="d-inline-flex justify-content-start justify-content-md-center gap-2">
                                    @can('approve-broker-commission')
                                    <button type="button" 
                                            class="btn btn-sm btn-outline-success btn-icon trigger-modal" 
                                            data-action="{{ route('broker.commission.approve', $commission->id) }}" 
                                            data-title="Approve Commission"
                                            data-message="Are you sure you want to approve this commission of <strong>₹{{ number_format($commission->amount, 2) }}</strong> for <strong>{{ $commission->broker->name }}</strong>?"
                                            data-btn-class="btn-success"
                                            data-btn-text="Approve"
                                            data-bs-toggle="tooltip" 
                                            title="Approve">
                                        <i class="fas fa-check"></i>
                                    </button>
                                    
                                    <button type="button" 
                                            class="btn btn-sm btn-outline-danger btn-icon trigger-modal" 
                                            data-action="{{ route('broker.commission.reject', $commission->id) }}" 
                                            data-title="Reject Commission"
                                            data-message="Are you sure you want to REJECT this commission?"
                                            data-btn-class="btn-danger"
                                            data-btn-text="Reject"
                                            data-bs-toggle="tooltip" 
                                            title="Reject">
                                        <i class="fas fa-times"></i>
                                    </button>
                                    @else
                                    <span class="text-muted small"><i class="fas fa-lock"></i></span>
                                    @endcan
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

<!-- Enhanced Confirmation Modal -->
<div class="modal fade" id="confirmationModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 400px;">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-body text-center p-4">
                <div class="mb-4">
                    <div id="modalIconContainer" class="mx-auto rounded-circle d-flex align-items-center justify-content-center" style="width: 80px; height: 80px; transition: all 0.3s;">
                        <i id="modalIcon" class="fas fa-2x"></i>
                    </div>
                </div>
                
                <h4 class="fw-bold mb-2" id="modalTitle">Confirm Action</h4>
                <p id="modalMessage" class="text-secondary mb-4 px-2">Are you sure you want to proceed?</p>
                
                <div class="row g-2">
                    <div class="col-6">
                        <button type="button" class="btn btn-light w-100 py-2 fw-semibold rounded-3 text-dark" data-bs-dismiss="modal">
                            Cancel
                        </button>
                    </div>
                    <div class="col-6">
                        <form id="modalForm" method="POST" action="">
                            @csrf
                            <button type="submit" id="modalConfirmBtn" class="btn w-100 py-2 fw-semibold rounded-3 text-white shadow-sm">
                                Confirm
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .fs-7 { font-size: 0.85rem; }
    .btn-icon { width: 32px; height: 32px; padding: 0; display: flex; align-items: center; justify-content: center; border-radius: 50%; transition: all 0.2s; }
    .btn-icon:hover { transform: translateY(-2px); }
    .avatar-sm { font-size: 12px; }
    
    /* Modal animations */
    .modal.fade .modal-dialog {
        transform: scale(0.95);
        transition: transform 0.2s ease-out;
    }
    .modal.show .modal-dialog {
        transform: scale(1);
    }
</style>
@endsection

@push('script')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // DataTable
        $('#pendingTable').DataTable({
            responsive: true,
            info: false,
            ordering: false, // Respect PHP order (likely desc date)
            pageLength: 25,
            language: {
                lengthMenu: "_MENU_",
                emptyTable: "No pending commissions requiring approval.",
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

        // Modal Logic
        var confirmationModal = document.getElementById('confirmationModal');
        
        // Use delegated event listener for DT responsiveness (actions might be in child rows)
        $(document).on('click', '.trigger-modal', function() {
                var button = this;
                // Get data attributes
                var action = button.getAttribute('data-action');
                var title = button.getAttribute('data-title');
                var message = button.getAttribute('data-message');
                var btnClass = button.getAttribute('data-btn-class'); 
                var btnText = button.getAttribute('data-btn-text');
                
                var isDanger = btnClass.includes('danger');
                var iconClass = isDanger ? 'fa-exclamation-triangle' : 'fa-check';
                var containerClass = isDanger ? 'bg-danger-subtle text-danger' : 'bg-success-subtle text-success';
                
                document.getElementById('modalTitle').textContent = title;
                document.getElementById('modalMessage').innerHTML = message;
                document.getElementById('modalForm').action = action;
                
                var confirmBtn = document.getElementById('modalConfirmBtn');
                confirmBtn.className = 'btn w-100 py-2 fw-semibold rounded-3 text-white shadow-sm ' + btnClass;
                confirmBtn.textContent = btnText;

                var iconContainer = document.getElementById('modalIconContainer');
                iconContainer.className = 'mx-auto rounded-circle d-flex align-items-center justify-content-center ' + containerClass;
                
                var icon = document.getElementById('modalIcon');
                icon.className = 'fas fa-2x ' + iconClass;
                
                var modal = new bootstrap.Modal(confirmationModal);
                modal.show();
        });
    });
</script>
@endpush
