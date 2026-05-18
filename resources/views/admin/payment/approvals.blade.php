@extends('layouts.app')

@section('content')
<div class="container px-2">
    <h3 class="mb-4 fw-bold">Payment Approvals</h3>

    <ul class="nav nav-tabs mb-3" id="paymentTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="registration-tab" data-bs-toggle="tab" data-bs-target="#registration" type="button" role="tab" aria-controls="registration" aria-selected="true">
                Registration Fees 
                @if($registrationPayments->count() > 0)
                <span class="badge bg-danger rounded-pill">{{ count($registrationPayments) }}</span>
                @endif
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="dealer-tab" data-bs-toggle="tab" data-bs-target="#dealer" type="button" role="tab" aria-controls="dealer" aria-selected="false">
                Dealer Payments
                @if($dealerPayments->count() > 0)
                <span class="badge bg-secondary rounded-pill">{{ count($dealerPayments) }}</span>
                @endif
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="finance-tab" data-bs-toggle="tab" data-bs-target="#finance" type="button" role="tab" aria-controls="finance" aria-selected="false">
                Finance Disbursements
                @if($financeDisbursements->count() > 0)
                <span class="badge bg-secondary rounded-pill">{{ count($financeDisbursements) }}</span>
                @endif
            </button>
        </li>
    </ul>

    <div class="tab-content" id="paymentTabsContent">
        <!-- Registration Payments Tab -->
        <div class="tab-pane fade show active" id="registration" role="tabpanel" aria-labelledby="registration-tab">
            <div class="card p-0 rounded-2 shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Pending Registration Check Approvals</h5>
                </div>
                <div class="card-body px-0">
                    <div class="table-responsive">
                        <table class="table table-hover w-100 mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Customer</th>
                                    <th>Vehicle</th>
                                    <th>Amount</th>
                                    <th>Notes</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($registrationPayments as $customer)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        <div class="fw-bold">{{ $customer->name }}</div>
                                        <small class="text-muted">{{ $customer->phone }}</small>
                                    </td>
                                    <td>
                                        {{ $customer->getMeta('bike_model') }} <br>
                                        <small class="text-muted">{{ $customer->getMeta('chassis_no') }}</small>
                                    </td>
                                    <td>
                                        <span class="fw-bold text-success">
                                            ₹{{ number_format((float)$customer->getMeta('registration_fee'), 2) }}
                                        </span>
                                    </td>
                                    <td>{{ $customer->getMeta('registration_notes') ?? '-' }}</td>
                                    <td>
                                        <form action="{{ route('admin.payment.approve-registration') }}" method="POST" onsubmit="return confirm('Confirm payment of Registration Fee?');">
                                            @csrf
                                            <input type="hidden" name="customer_id" value="{{ $customer->id }}">
                                            <button type="submit" class="btn btn-sm btn-success text-white">
                                                <i class="fas fa-check-circle me-1"></i> Approve
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">No pending registration approvals.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Dealer Payments Tab -->
        <div class="tab-pane fade" id="dealer" role="tabpanel" aria-labelledby="dealer-tab">
           <div class="alert alert-info">
                These payments are currently handled by the Accountant. This view is for monitoring purposes.
           </div>
           
           <div class="card p-0 rounded-2 shadow-sm">
                <div class="card-body px-0">
                    <div class="table-responsive">
                        <table class="table table-hover w-100 mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Customer</th>
                                    <th>Vehicle</th>
                                    <th>Status</th>
                                    <th>Note</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($dealerPayments as $customer)
                                <tr>
                                    <td>
                                        <div class="fw-bold">{{ $customer->name }}</div>
                                        <small class="text-muted">{{ $customer->phone }}</small>
                                    </td>
                                    <td>
                                        {{ $customer->getMeta('bike_model') }} <br>
                                        <small class="text-muted">{{ $customer->getMeta('chassis_no') }}</small>
                                    </td>
                                    <td>
                                        <span class="badge bg-warning text-dark">{{ ucfirst($customer->getMeta('dealer_payment_status')) }}</span>
                                    </td>
                                    <td>
                                        Locked (Accountant Role)
                                    </td>
                                </tr>
                                @empty
                                <tr><td colspan="4" class="text-center py-4 text-muted">No pending dealer payments.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
           </div>
        </div>

        <!-- Finance Disbursements Tab -->
        <div class="tab-pane fade" id="finance" role="tabpanel" aria-labelledby="finance-tab">
            <div class="alert alert-info">
                These disbursements are currently handled by the Accountant. This view is for monitoring purposes.
           </div>
           <div class="card p-0 rounded-2 shadow-sm">
                <div class="card-body px-0">
                    <div class="table-responsive">
                         <table class="table table-hover w-100 mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Customer</th>
                                    <th>Vehicle</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($financeDisbursements as $customer)
                                <tr>
                                    <td>
                                        <div class="fw-bold">{{ $customer->name }}</div>
                                        <small class="text-muted">{{ $customer->phone }}</small>
                                    </td>
                                    <td>
                                        {{ $customer->getMeta('bike_model') }} <br>
                                        <small class="text-muted">{{ $customer->getMeta('chassis_no') }}</small>
                                    </td>
                                    <td>
                                        <span class="badge bg-info text-dark">Pending Disbursement</span>
                                    </td>
                                </tr>
                                @empty
                                <tr><td colspan="3" class="text-center py-4 text-muted">No pending finance disbursements.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
           </div>
        </div>
    </div>
</div>
@endsection
