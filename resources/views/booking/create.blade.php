@extends('layouts.app')

@section('content')
<div class="container pt-1">
    <div class="card p-0 shadow-sm rounded-2">
        <div class="px-4 py-2 border-bottom text-black">
            <h6 class="m-0">Create New Booking</h6>
        </div>

        <div class="card-body p-4">
            <form action="{{ route('booking.store') }}" method="POST">
                @csrf
                
                <div class="row mb-4">
                    <div class="{{ $lead ? 'col-12' : 'col-md-4' }} mb-3">
                        @if($lead)
                            <input type="hidden" name="lead_id" value="{{ $lead->id }}">
                            <div class="alert alert-info">
                                <strong>Customer:</strong> {{ $lead->name }} | <strong>Phone:</strong> {{ $lead->phone }}
                            </div>
                        @else
                            <div class="mb-3">
                                <label class="form-label fw-bold d-block">Customer Type</label>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="customer_type" id="type_existing" value="existing" checked onchange="toggleCustomerFields()">
                                    <label class="form-check-label" for="type_existing">Existing Customer/Lead</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="customer_type" id="type_new" value="new" onchange="toggleCustomerFields()">
                                    <label class="form-check-label" for="type_new">New Customer</label>
                                </div>
                            </div>

                            <div id="existing_customer_section">
                                <label for="lead_id" class="form-label fw-bold">Select Customer/Lead*</label>
                                <select name="lead_id" id="lead_id" class="form-select select2">
                                    <option value="">-- Select Customer --</option>
                                    @foreach($leads as $l)
                                        <option value="{{ $l->id }}">{{ $l->name }} ({{ $l->phone }})</option>
                                    @endforeach
                                </select>
                                @error('lead_id')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            </div>

                            <div id="new_customer_section" style="display: none;">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="new_customer_name" class="form-label fw-bold">Customer Name*</label>
                                        <input type="text" name="new_customer_name" id="new_customer_name" class="form-control" placeholder="Enter name">
                                        @error('new_customer_name')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="new_customer_phone" class="form-label fw-bold">Phone Number*</label>
                                        <input type="text" name="new_customer_phone" id="new_customer_phone" class="form-control" placeholder="Enter phone number">
                                        @error('new_customer_phone')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="booking_date" class="form-label fw-bold">Booking Date*</label>
                        <input type="date" id="booking_date" name="booking_date" value="{{ date('Y-m-d') }}" class="form-control @error('booking_date') is-invalid @enderror" required>
                        @error('booking_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="amount" class="form-label fw-bold">Booking Amount*</label>
                        <input type="number" step="0.01" id="amount" name="amount" class="form-control @error('amount') is-invalid @enderror" placeholder="Enter amount" required>
                        @error('amount')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="payment_mode" class="form-label fw-bold">Payment Mode</label>
                        <select name="payment_mode" id="payment_mode" class="form-select">
                            <option value="Cash">Cash</option>
                            <option value="Online">Online</option>
                        </select>
                        
                        <div class="mt-2 p-2 rounded border border-warning bg-warning-subtle" id="cash_confirmation_section" style="display: none; box-shadow: 0 4px 12px rgba(255, 193, 7, 0.4);">
                            <div class="form-check">
                                <input class="form-check-input border-warning warning-checkbox" type="checkbox" name="cash_collected" id="cash_collected" style="transform: scale(1.2);">
                                <label class="form-check-label text-dark ms-1" for="cash_collected">
                                    I confirm that I have collected the cash.
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="receipt_no" class="form-label fw-bold">Receipt No</label>
                        <input type="text" id="receipt_no" name="receipt_no" class="form-control" placeholder="Enter receipt no">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="commitment_date" class="form-label fw-bold">Commitment Date</label>
                        <input type="date" id="commitment_date" name="commitment_date" class="form-control">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="vehicle_model" class="form-label fw-bold">Vehicle Model</label>
                        <input type="text" id="vehicle_model" name="vehicle_model" class="form-control" placeholder="e.g. Honda Shine">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="email" class="form-label fw-bold">Customer Email</label>
                        <input type="email" id="email" name="email" value="{{ $lead->email ?? '' }}" class="form-control" placeholder="e.g. customer@example.com">
                    </div>

                    <div class="col-12 mb-3">
                        <label for="remarks" class="form-label fw-bold">Remarks</label>
                        <textarea name="remarks" id="remarks" rows="3" class="form-control" placeholder="Optional booking remarks..."></textarea>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12 d-flex justify-content-end">
                        <a href="{{ url()->previous() }}" class="btn btn-sm btn-secondary me-2">Cancel</a>
                        <button type="submit" class="btn btn-sm btn-success">
                            <i class="fas fa-check me-1"></i> Confirm Booking
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    </div>
</div>

<style>
    /* Custom Scrollbar for Select2 */
    .select2-results__options {
        max-height: 200px !important;
        overflow-y: auto !important;
    }

    /* Match Select2 to Bootstrap form-control */
    .select2-container .select2-selection--single {
        height: 38px !important;
        border: 1px solid #dee2e6 !important; /* Bootstrap 5 border color */
        border-radius: 0.375rem !important;
        display: flex !important;
        align-items: center !important;
    }

    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 36px !important;
    }

    .warning-checkbox:checked {
        background-color: #ffc107 !important;
        border-color: #ffc107 !important;
    }
    .warning-checkbox:focus {
        box-shadow: 0 0 0 0.2rem rgba(255, 193, 7, 0.25) !important;
        border-color: #ffc107 !important;
    }
</style>
@endsection

@push('script')
<script>
    function toggleCustomerFields() {
        if ($('#type_new').is(':checked')) {
            $('#new_customer_section').show();
            $('#existing_customer_section').hide();
            $('#lead_id').prop('required', false);
            $('#new_customer_name').prop('required', true);
            $('#new_customer_phone').prop('required', true);
        } else {
            $('#new_customer_section').hide();
            $('#existing_customer_section').show();
            $('#lead_id').prop('required', true);
            $('#new_customer_name').prop('required', false);
            $('#new_customer_phone').prop('required', false);
        }
    }

    function toggleCashConfirmation() {
        if ($('#payment_mode').val() === 'Cash') {
            $('#cash_confirmation_section').show();
            $('#cash_collected').prop('required', true);
        } else {
            $('#cash_confirmation_section').hide();
            $('#cash_collected').prop('required', false);
        }
    }

    $(document).ready(function() {
        if ($('.select2').length > 0) {
            $('.select2').select2({
                theme: 'bootstrap-5',
                width: '100%'
            });
        }
        
        // Initialize state
        toggleCustomerFields();
        toggleCashConfirmation();

        $('#payment_mode').on('change', function() {
            toggleCashConfirmation();
        });
    });
</script>
@endpush
