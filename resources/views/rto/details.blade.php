@extends('layouts.app')

@section('content')
<div class="container px-2">
    <div class="card shadow-sm">
        <div class="card-header py-3 d-flex justify-content-between align-items-center" style="background: transparent;">
            <h5 class="mb-0 fw-bold" style="color: #333;">RTO Application Details</h5>
            <a href="{{ route('rto.dashboard') }}" class="btn btn-sm btn-outline-secondary"><i class="fas fa-arrow-left"></i> Back</a>
        </div>
        <div class="card-body">
            <!-- Info Section -->
            <div class="row mb-4">
                <div class="col-md-6 border-end">
                    <h6 class="text-uppercase text-muted fw-bold mb-3 small">Customer Info</h6>
                    <div class="d-flex align-items-center mb-3">
                        <div class="avatar avatar-md bg-light text-primary rounded-circle me-3 d-flex align-items-center justify-content-center fw-bold fs-5" style="width:40px; height:40px;">
                            {{ substr($customer->name, 0, 1) }}
                        </div>
                        <div>
                            <p class="mb-0 fw-bold">{{ $customer->name }}</p>
                            <small class="text-muted">{{ $customer->phone }} | {{ $customer->email }}</small>
                        </div>
                    </div>
                    <p class="mb-0 small text-muted">
                        <i class="fas fa-map-marker-alt me-1"></i> {{ $customer->getMeta('address') }}, {{ $customer->getMeta('district') }} - {{ $customer->getMeta('pincode') }}
                    </p>
                </div>
                <div class="col-md-6 ps-md-4">
                    <h6 class="text-uppercase text-muted fw-bold mb-3 small">Vehicle Info</h6>
                    <table class="table table-sm table-borderless mb-0 small">
                        <tr><td class="text-muted w-25">Model:</td><td class="fw-bold">{{ $customer->getMeta('bike_model') }}</td></tr>
                        <tr><td class="text-muted">Chassis:</td><td class="fw-bold">{{ $customer->getMeta('chassis_no') }}</td></tr>
                        <tr><td class="text-muted">Engine:</td><td>{{ $customer->getMeta('engine_no') }}</td></tr>
                    </table>
                </div>
            </div>

            <hr>

            <!-- Common Customer Documents (Read Only) -->
            <h6 class="fw-bold mb-3">Customer Documents</h6>
            <div class="row g-2 mb-4">
                @php
                    $commonDocs = ['aadhar_card', 'pan_card', 'Voters_Birth_Certificate', 'challan', 'invoice', 'insurance_document'];
                @endphp
                @foreach($commonDocs as $key)
                    @if($path = $customer->getMeta($key))
                        <div class="col-md-2 col-4">
                            <a href="{{ asset('public/storage/' . $path) }}" target="_blank" class="card text-decoration-none h-100 border-0 bg-light p-2 text-center hover-shadow">
                                <div class="text-secondary mb-1"><i class="fas fa-file-alt fa-2x"></i></div>
                                <small class="text-dark d-block text-truncate">{{ ucfirst(str_replace('_', ' ', $key)) }}</small>
                            </a>
                        </div>
                    @endif
                @endforeach
            </div>

            <hr>

            <!-- RTO Processing Form -->
            <div class="card bg-light border-0">
                <div class="card-body">
                    <h5 class="fw-bold mb-3"><i class="fas fa-tasks me-2"></i>RTO Processing</h5>
                    
                    @if(session('status'))
                        <div class="alert alert-{{ session('status')['type'] }} alert-dismissible fade show" role="alert">
                            {{ session('status')['message'] }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <form action="{{ route('rto.upload') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="customer_id" value="{{ $customer->id }}">
                        
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small">RTO Charges (₹)</label>
                                <input type="number" name="rto_charges" class="form-control" 
                                    value="{{ $customer->getMeta('rto_charges') }}" 
                                    required min="0" step="0.01">
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small">Upload RTO Documents</label>
                                <input type="file" name="files[]" class="form-control" multiple accept=".pdf,.jpg,.jpeg,.png">
                                <div class="form-text">Upload generated RC, Receipts, etc. (Can select multiple)</div>
                            </div>
                        </div>

                        <div class="mt-3 text-end">
                            <button type="submit" class="btn btn-dark px-4">
                                <i class="fas fa-check-circle me-1"></i> Submit Processing
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- RTO Specific Documents Display -->
            @php
                $existingDocs = json_decode($customer->getMeta('rto_documents', '[]'), true);
            @endphp
            @if(count($existingDocs) > 0)
                <div class="mt-4">
                    <h6 class="fw-bold mb-3">RTO Files</h6>
                    <div class="list-group">
                        @foreach($existingDocs as $doc)
                            <a href="{{ asset('storage/' . $doc) }}" target="_blank" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                                <div>
                                    <i class="fas fa-file-pdf text-danger me-2"></i> Document {{ $loop->iteration }}
                                </div>
                                <span class="badge bg-light text-dark">View</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

        </div>
    </div>
</div>
@endsection
