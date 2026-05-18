@extends('layouts.app')

@section('content')
<div class="container px-2">
    <div class="card p-0 rounded-2">
        <div class="p-2 d-flex justify-content-between align-items-center border-bottom">
            <span class="fw-bold">Registration Fee Payments (Accountant)</span>
        </div>
        <div class="card-body px-0">
            <div class="table-responsive">
                <table class="table table-hover w-100" id="acctRegTable">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Customer</th>
                            <th>Vehicle</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($customers as $customer)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                {{ $customer->name }} <br>
                                <small class="text-muted">{{ $customer->phone }}</small>
                            </td>
                            <td>
                                {{ $customer->getMeta('bike_model') }} <br>
                                <small>{{ $customer->getMeta('chassis_no') }}</small>
                            </td>
                            <td>
                                <span class="badge bg-warning text-dark">Pending Payment Info</span>
                            </td>
                            <td>
                                <button type="button" class="btn btn-sm btn-info text-white me-1" data-bs-toggle="modal" data-bs-target="#viewDocsModal{{ $customer->id }}">
                                    <i class="fas fa-eye"></i> View Docs
                                </button>
                                <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#paymentModal{{ $customer->id }}">
                                    Enter Amount & Submit
                                </button>

                                <!-- Documents Modal -->
                                <div class="modal fade" id="viewDocsModal{{ $customer->id }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Documents for {{ $customer->name }}</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="row g-3">
                                                    @php
                                                        $docTypes = [
                                                            'aadhar_card' => 'Aadhar Card',
                                                            'pan_card' => 'PAN Card',
                                                            'Voters_Birth_Certificate' => 'Voter ID / Birth Cert',
                                                            'challan' => 'Challan',
                                                            'bank_details' => 'Bank Details',
                                                            'invoice' => 'Invoice',
                                                            'nominee_document' => 'Nominee Document',
                                                            'insurance_document' => 'Insurance Policy'
                                                        ];
                                                    @endphp
                                                    @foreach($docTypes as $key => $label)
                                                        <div class="col-md-6">
                                                            <div class="p-3 border rounded bg-light h-100 d-flex justify-content-between align-items-center">
                                                                <span class="fw-medium">{{ $label }}</span>
                                                                @if($path = $customer->getMeta($key))
                                                                    <div>
                                                                        <a href="{{ asset('storage/' . $path) }}" target="_blank" class="btn btn-sm btn-outline-primary" title="View">
                                                                            <i class="fas fa-eye"></i>
                                                                        </a>
                                                                        <a href="{{ asset('storage/' . $path) }}" download class="btn btn-sm btn-outline-secondary" title="Download">
                                                                            <i class="fas fa-download"></i>
                                                                        </a>
                                                                    </div>
                                                                @else
                                                                    <span class="text-muted small">Not Uploaded</span>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Payment Modal -->
                                <div class="modal fade" id="paymentModal{{ $customer->id }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <form action="{{ route('accountant.submit-registration-payment') }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="customer_id" value="{{ $customer->id }}">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Enter Registration Fee</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <label class="form-label">Fee Amount (₹)</label>
                                                        <input type="number" step="0.01" class="form-control" name="amount" required placeholder="0.00">
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Notes (Optional)</label>
                                                        <textarea class="form-control" name="notes" rows="2"></textarea>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                    <button type="submit" class="btn btn-primary">Submit to Admin</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                 @if($customers->isEmpty())
                    <div class="text-center p-4 text-muted">
                        No pending registration tasks.
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
