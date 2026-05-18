@extends('layouts.app')

@section('content')
<div class="container px-2">
    <div class="card p-0 rounded-2">
        <div class="p-2 d-flex justify-content-between align-items-center border-bottom">
            <span class="fw-bold">Registration Fee Payments (Admin)</span>
        </div>
        <div class="card-body px-0">
            <div class="table-responsive">
                <table class="table table-hover w-100" id="adminRegTable">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Customer</th>
                            <th>Vehicle</th>
                            <th>Fee Amount</th>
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
                                <span class="fw-bold text-success">
                                    ₹{{ number_format((float)$customer->getMeta('registration_fee'), 2) }}
                                </span>
                            </td>
                            <td>
                                <form action="{{ route('lead.pay-registration-fee') }}" method="POST" onsubmit="return confirm('Confirm payment of Registration Fee?');">
                                    @csrf
                                    <input type="hidden" name="customer_id" value="{{ $customer->id }}">
                                    <button type="submit" class="btn btn-sm btn-success">
                                        <i class="fas fa-check-circle"></i> Confirm & Pay
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                
                @if($customers->isEmpty())
                    <div class="text-center p-4 text-muted">
                        No pending registration payments found.
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
