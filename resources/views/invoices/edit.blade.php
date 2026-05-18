@extends('layouts.app')

@section('content')
<div class="container">

    <h4>Edit Invoice</h4>

    <form action="{{ route('invoice.update', $booking->id) }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Amount</label>
            <input type="number" name="amount" class="form-control"
                value="{{ $booking->total_amount }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Details / Description</label>
            <textarea name="details" class="form-control" rows="4" required>
{{ $booking->details ?? '' }}
            </textarea>
        </div>

        <button class="btn btn-primary">Save Invoice</button>
    </form>

</div>
@endsection
