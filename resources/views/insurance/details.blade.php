@extends('layouts.app')

@section('content')
<div class="container px-2">
    <div class="card p-0 rounded-2">
        <div class="p-2 d-flex justify-content-between align-items-center flex-wrap border-bottom">
            <span class="fw-bold">Customer Insurance Details</span>
            <a href="{{ route('insurance.dashboard') }}" class="btn btn-sm btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i> Back
            </a>
        </div>
        <div class="card-body p-4">
            {{-- Customer & Vehicle Info --}}
            <div class="row mb-4">
                <div class="col-md-6 mb-3">
                    <h6 class="fw-bold text-muted text-uppercase mb-3">Customer Information</h6>
                    <div class="d-flex align-items-center mb-2">
                        <div class="me-3">
                            <span class="avatar avatar-lg rounded-circle bg-light text-dark d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; font-size: 1.25rem;">
                                {{ substr($customer->name, 0, 1) }}
                            </span>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-0">{{ $customer->name }}</h5>
                            <p class="text-muted mb-0 small">{{ $customer->email }}</p>
                            <p class="text-muted mb-0 small">{{ $customer->phone }}</p>
                        </div>
                    </div>
                    <div class="mt-3">
                         <p class="mb-1"><span class="fw-semibold">Address:</span> {{ $customer->getMeta('address') ?? 'N/A' }}</p>
                         <p class="mb-1"><span class="fw-semibold">District:</span> {{ $customer->getMeta('district') ?? 'N/A' }}</p>
                         <p class="mb-1"><span class="fw-semibold">Pincode:</span> {{ $customer->getMeta('pincode') ?? 'N/A' }}</p>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                     <h6 class="fw-bold text-muted text-uppercase mb-3">Vehicle Details</h6>
                     <table class="table table-sm table-borderless">
                         <tbody>
                             <tr>
                                 <td class="text-muted w-25">Bike Model:</td>
                                 <td class="fw-semibold">{{ $customer->getMeta('bike_model') ?? 'N/A' }}</td>
                             </tr>
                             <tr>
                                 <td class="text-muted">Chassis No:</td>
                                 <td class="fw-semibold">{{ $customer->getMeta('chassis_no') ?? 'N/A' }}</td>
                             </tr>
                             <tr>
                                 <td class="text-muted">Engine No:</td>
                                 <td class="fw-semibold">{{ $customer->getMeta('engine_no') ?? 'N/A' }}</td>
                             </tr>
                             <tr>
                                 <td class="text-muted">Registration:</td>
                                 <td class="fw-semibold">{{ $customer->getMeta('rto') ?? 'Pending' }}</td>
                             </tr>
                             <tr>
                                 <td class="text-muted">Purchase Date:</td>
                                 <td class="fw-semibold">{{ $customer->created_at->format('d M, Y') }}</td>
                             </tr>
                         </tbody>
                     </table>
                </div>
            </div>

            <hr class="my-4">

            {{-- Documents Section --}}
            <h5 class="fw-bold fs-5 mb-3">Customer Documents</h5>
            <div class="row g-3">
                @php
                    $canUpload = Auth::id() == $customer->getMeta('insurance_agent_id') || Auth::user()->hasRole('admin');
                    $documents = [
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

                @foreach($documents as $key => $label)
                    <div class="col-md-4 col-sm-6">
                        <div class="card h-100 border rounded-3 shadow-sm">
                            <div class="card-body d-flex flex-column">
                                <h6 class="card-title fw-bold text-dark mb-3">
                                    <i class="fas fa-file-alt me-2 text-secondary"></i> {{ $label }}
                                </h6>
                                
                                <div class="mt-auto">
                                    @if($path = $customer->getMeta($key))
                                        <div class="mb-2">
                                            <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3 py-1">
                                                <i class="fas fa-check-circle me-1"></i> Uploaded
                                            </span>
                                        </div>
                                        <div class="d-grid gap-2">
                                            <a href="{{ asset('public/storage/' . $path) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-eye me-1"></i> View Document
                                            </a>
                                            <a href="{{ asset('public/storage/' . $path) }}" download class="btn btn-sm btn-outline-secondary">
                                                <i class="fas fa-download me-1"></i> Download
                                            </a>
                                        </div>
                                        
                                        @if($canUpload && $key === 'insurance_document')
                                            <div class="mt-2 text-center">
                                                <small class="text-muted d-block mb-1">Update Policy?</small>
                                                <button class="btn btn-sm btn-outline-dark w-100" data-bs-toggle="modal" data-bs-target="#uploadDocModal-{{ $key }}">
                                                    <i class="fas fa-upload me-1"></i> Re-upload Policy
                                                </button>
                                            </div>

                                            <!-- Re-upload Modal -->
                                            <div class="modal fade" id="uploadDocModal-{{ $key }}" tabindex="-1" aria-hidden="true">
                                                <div class="modal-dialog modal-dialog-centered">
                                                    <div class="modal-content">
                                                        <form action="{{ route('insurance.upload.single') }}" method="POST" enctype="multipart/form-data">
                                                            @csrf
                                                            <input type="hidden" name="customer_id" value="{{ $customer->id }}">
                                                            <input type="hidden" name="document_type" value="{{ $key }}">
                                                            <div class="modal-header">
                                                                <h6 class="modal-title fw-bold">Update {{ $label }}</h6>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <div class="mb-3">
                                                                    <label class="form-label small text-muted">Select New File (PDF, JPG, PNG)</label>
                                                                    <input type="file" name="document" class="form-control" required accept=".pdf,.jpg,.jpeg,.png">
                                                                </div>
                                                                @if($key === 'insurance_document') <!-- Only for insurance doc -->
                                                                <div class="mb-3">
                                                                     <label class="form-label small text-muted">Insurance Amount</label>
                                                                     <input type="number" name="insurance_amount" value="{{ $customer->getMeta('insurance_amount') }}" class="form-control" placeholder="Enter Amount" required min="0">
                                                                </div>
                                                                @endif
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                                <button type="submit" class="btn btn-sm btn-dark">Update</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    @else
                                        <div class="mb-2">
                                            <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle rounded-pill px-3 py-1">
                                                <i class="fas fa-times-circle me-1"></i> Not Uploaded
                                            </span>
                                        </div>
                                        @if($canUpload && $key === 'insurance_document')
                                            <button class="btn btn-sm btn-dark w-100" data-bs-toggle="modal" data-bs-target="#uploadDocModal-{{ $key }}">
                                                <i class="fas fa-upload me-1"></i> Upload Policy
                                            </button>

                                            <!-- Individual Upload Modal -->
                                            <div class="modal fade" id="uploadDocModal-{{ $key }}" tabindex="-1" aria-hidden="true">
                                                <div class="modal-dialog modal-dialog-centered">
                                                    <div class="modal-content">
                                                        <form action="{{ route('insurance.upload.single') }}" method="POST" enctype="multipart/form-data">
                                                            @csrf
                                                            <input type="hidden" name="customer_id" value="{{ $customer->id }}">
                                                            <input type="hidden" name="document_type" value="{{ $key }}">
                                                            <div class="modal-header">
                                                                <h6 class="modal-title fw-bold">Upload {{ $label }}</h6>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <div class="mb-3">
                                                                    <label class="form-label small text-muted">Select File (PDF, JPG, PNG)</label>
                                                                    <input type="file" name="document" class="form-control" required accept=".pdf,.jpg,.jpeg,.png">
                                                                </div>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                                <button type="submit" class="btn btn-sm btn-dark">Upload</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        @else
                                            <button class="btn btn-sm btn-light w-100 disabled" disabled>
                                                @if($key === 'insurance_document')
                                                    Pending Upload
                                                @else
                                                    Not Available
                                                @endif
                                            </button>
                                        @endif
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
