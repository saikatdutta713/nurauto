@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg border-0 rounded-lg" style="padding: 0 !important;">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">{{ $user->hasRole('rto-agent') ? 'RTO Agent' : 'Insurance Agent' }} Account Details</h5>
                </div>
                <div class="card-body p-4">
                    <div class="text-center mb-4">
                        {{-- <div class="avatar-lg rounded-circle bg-light text-primary mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 80px; height: 80px; font-size: 2rem;">
                            {{ substr($user->name, 0, 1) }}
                        </div> --}}
                        <div class="display-6 fw-bold text-dark">{{ $user->name }}</div>
                        <p class="text-muted">{{ $user->email }} | {{ $user->getMeta('phone') }}</p>
                    </div>

                    <div class="row g-3 text-center mb-4">
                        <div class="col-md-4">
                            <div class="p-3 border rounded bg-light">
                                <small class="text-uppercase text-muted fw-bold">Credit Limit</small>
                                <h4 class="mb-0 mt-2 text-primary">₹{{ number_format($user->credit_limit, 2) }}</h4>
                                @hasanyrole('admin|backoffice') 
                                <button class="btn btn-sm btn-link text-decoration-none mt-1 p-0" data-bs-toggle="modal" data-bs-target="#editLimitModal">
                                    <i class="fas fa-edit"></i> Edit
                                </button>
                                @endhasanyrole
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-3 border rounded bg-light">
                                <small class="text-uppercase text-muted fw-bold">Used Balance</small>
                                <h4 class="mb-0 mt-2 text-danger">₹{{ number_format($user->wallet_balance, 2) }}</h4>
                            </div>
                        </div>
                        <div class="col-md-4">
                             @php $avail = $user->credit_limit - $user->wallet_balance; @endphp
                            <div class="p-3 border rounded bg-light">
                                <small class="text-uppercase text-muted fw-bold">Limit Left</small>
                                <h4 class="mb-0 mt-2 {{ $avail < 0 ? 'text-danger' : 'text-success' }}">₹{{ number_format($avail, 2) }}</h4>
                            </div>
                        </div>
                    </div>

                    <div class="d-grid gap-2">
                        <button class="btn btn-dark btn-lg" type="button">
                            <i class="fas fa-credit-card me-2"></i> Pay Now
                        </button>
                        <a href="{{ $user->hasRole('rto-agent') ? route('user.rto-agent') : route('user.insurance-agent') }}" class="btn btn-outline-secondary">Back to List</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Limit Modal -->
    <div class="modal fade" id="editLimitModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form action="{{ route('user.update.limit') }}" method="POST">
                    @csrf
                    <input type="hidden" name="user_id" value="{{ $user->id }}">
                    <div class="modal-header">
                        <h5 class="modal-title">Update Credit Limit</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">New Credit Limit</label>
                            <input type="number" name="credit_limit" class="form-control" value="{{ $user->credit_limit }}" required min="0">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Update Limit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
