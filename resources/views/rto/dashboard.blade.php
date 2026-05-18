@extends('layouts.app')

@section('content')
<div class="container px-2">
    <div class="card p-0 rounded-2">
        <div class="p-2 d-flex justify-content-between align-items-center flex-wrap border-bottom">
            <span class="fw-bold">RTO Dashboard</span>
        </div>
        <div class="card-body px-0">
            <div class="table-responsive">
                <table class="table table-hover w-100" id="rtoTable">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Customer Name</th>
                            <th>Vehicle Info</th>
                            <th>Status</th>
                            <th>Fees Paid</th>
                            <th>Documents</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($customers as $customer)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $customer->name }} <br><small class="text-muted">{{ $customer->phone }}</small></td>
                            <td>
                                {{ $customer->getMeta('bike_model') ?? '-' }} <br>
                                <small class="text-muted">{{ $customer->getMeta('chassis_no') ?? '-' }}</small>
                            </td>
                            <td>
                                @php $status = $customer->getMeta('rto_status'); @endphp
                                @if($status === 'submitted')
                                    <span class="badge bg-success">Submitted</span>
                                @else 
                                    <span class="badge bg-warning text-dark">{{ ucfirst($status) }}</span>
                                @endif
                            </td>
                            <td>
                                @if($amt = $customer->getMeta('rto_total_amount'))
                                    <div class="small">
                                        Total: ₹{{ number_format($amt, 2) }} <br>
                                        <span class="text-muted">Reg: ₹{{ $customer->getMeta('rto_registration_fee') }}</span>
                                    </div>
                                @else
                                    <span class="text-muted small">-</span>
                                @endif
                            </td>
                            <td>
                                @php
                                    $docs = json_decode($customer->getMeta('rto_documents', '[]'), true);
                                    $count = is_array($docs) ? count($docs) : 0;
                                @endphp
                                @if($count > 0)
                                    <span class="badge bg-info text-dark rounded-pill">
                                        <i class="fas fa-file-alt me-1"></i> {{ $count }} Files
                                    </span>
                                @else
                                    <span class="text-muted small">
                                        <i class="fas fa-times-circle me-1"></i> None
                                    </span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('rto.details', $customer->id) }}" class="btn btn-sm btn-dark text-white">
                                    <i class="fas fa-eye me-1"></i> Process
                                </a>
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
        $("#rtoTable").DataTable({
            responsive: true,
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Search...",
            }
        });
    });
</script>
@endpush
