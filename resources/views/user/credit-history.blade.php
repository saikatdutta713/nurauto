@extends('layouts.app')

@section('content')
<div class="container px-2">
    <div class="card p-0 rounded-2">
        <div class="p-2 d-flex justify-content-between align-items-center flex-wrap border-bottom">
            <div class="d-flex align-items-center gap-2">
                <span class="fw-bold fs-5">Credit History</span>
                <span class="text-muted">|</span> 
                <span class="fw-medium">{{ $user->name }}</span>
            </div>
            <div>
                <a href="{{ $user->hasRole('rto-agent') ? route('user.rto-agent') : route('user.insurance-agent') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Back
                </a>
            </div>
        </div>
        
        <div class="card-body px-0">
            {{-- Summary Section --}}
            <div class="row px-3 py-2 g-3 mb-2 bg-light border-bottom mx-0">
                <div class="col-auto">
                    <small class="text-uppercase text-muted fw-bold d-block" style="font-size: 0.7rem;">Credit Limit</small>
                    <span class="fw-bold text-primary fs-5">₹{{ number_format($user->credit_limit, 2) }}</span>
                </div>
                <div class="col-auto border-start ps-3">
                    <small class="text-uppercase text-muted fw-bold d-block" style="font-size: 0.7rem;">Used Balance</small>
                    <span class="fw-bold text-danger fs-5">₹{{ number_format($user->wallet_balance, 2) }}</span>
                </div>
                <div class="col-auto border-start ps-3">
                    <small class="text-uppercase text-muted fw-bold d-block" style="font-size: 0.7rem;">Available Limit</small>
                    <span class="fw-bold text-success fs-5">₹{{ number_format($user->credit_limit - $user->wallet_balance, 2) }}</span>
                </div>
            </div>

            <div class="table-responsive overflow-visible px-2">
                <table id="creditHistoryTable" class="table table-hover w-100" style="width:100%">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center" style="width: 5%">#</th>
                            <th style="width: 15%">Date</th>
                            <th style="width: 40%">Description</th>
                            <th style="width: 10%">Type</th>
                            <th class="text-end" style="width: 15%">Amount</th>
                            {{-- <th class="text-end" style="width: 15%">Balance</th> --}}
                        </tr>
                    </thead>
                    <tbody>
                        {{-- Placeholder for actual history data loop --}}
                        {{-- 
                        @foreach($history as $item)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td>{{ $item->date }}</td>
                            <td>{{ $item->description }}</td>
                            <td><span class="badge bg-{{ $item->type == 'credit' ? 'success' : 'danger' }}">{{ ucfirst($item->type) }}</span></td>
                            <td class="text-end">₹{{ number_format($item->amount, 2) }}</td>
                        </tr>
                        @endforeach
                        --}}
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
        $('#creditHistoryTable').DataTable({
            responsive: true,
            dom: '<"dt-top px-2 d-flex flex-wrap justify-content-between align-items-center"<"dt-length"l><"dt-search"f>>t<"dt-bottom pt-2 pe-2 "p>',
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Search history...",
                emptyTable: "No transaction history available",
                zeroRecords: "No matching records found"
            },
            order: [[1, 'desc']], // Sort by Date desc
            columnDefs: [
                { orderable: false, targets: 0 }
            ]
        });
    });
</script>
@endpush
