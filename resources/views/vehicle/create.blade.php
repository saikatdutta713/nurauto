@extends('layouts.app')

@section('content')
<div class="container mt-3">
    <h3 class="fw-bold mb-3">Add Vehicle</h3>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>There were some errors:</strong>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('vehicle.store') }}" method="POST">
                @csrf
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Make *</label>
                        <select name="make" id="makeSelect" class="form-select select2" required data-placeholder="-- Select Make --">
                            <option value="">-- Select Make --</option>
                            @foreach($brands as $brand)
                            <option value="{{ $brand->name }}" data-id="{{ $brand->id }}">{{ $brand->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Model *</label>
                        <select name="model" id="modelSelect" class="form-select select2" required data-placeholder="-- Select Make First --">
                            <option value="">-- Select Make First --</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Colour</label>
                        <input type="text" name="colour" class="form-control">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Chassis No *</label>
                        <input type="text" name="chassis_no" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Engine No *</label>
                        <input type="text" name="engine_no" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">In Date</label>
                        <input type="date" name="in_date" class="form-control" value="{{ date('Y-m-d') }}">
                    </div>
                    
                    <div class="col-md-4">
                        <label class="form-label">Key No</label>
                        <input type="text" name="key_no" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Service Book No</label>
                        <input type="text" name="service_book_no" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Battery Make</label>
                        <input type="text" name="battery_make" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Battery No</label>
                        <input type="text" name="battery_no" class="form-control">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Ex-Showroom Price (₹)</label>
                        <input type="number" name="exshowroom" step="0.01" class="form-control">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Dealer</label>
                        <select name="dealer_id" class="form-select select2" data-placeholder="-- Select Dealer --">
                            <option value="">-- Select Dealer --</option>
                            @foreach($dealers as $dealer)
                            <option value="{{ $dealer->id }}">{{ $dealer->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Payment Type</label>
                        <select name="payment_type" class="form-select">
                            <option value="">-- Select Type --</option>
                            <option value="Credit">Credit</option>
                            <option value="Cash">Cash</option>
                        </select>
                    </div>
                </div>

                <div class="mt-4 text-end">
                    <a href="{{ route('vehicle.index') }}" class="btn btn-secondary">Back</a>
                    <button type="submit" class="btn btn-success">Save Vehicle</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('script')
<script>
    $(document).ready(function() {
        // Initialize Select2 if not already initialized by app chassi
        // $('.select2').select2(); // Assuming app.js or layout handles this, IF NOT, uncomment.

        $('#makeSelect').on('change', function() {
            let brandId = $(this).find(':selected').data('id');
            let modelSelect = $('#modelSelect');
            
            // Clear current options
            modelSelect.empty().append('<option value="">Loading...</option>');

            if (brandId) {
                // Fetch models
                $.ajax({
                    url: '/vehicle-stock/models-by-brand/' + brandId,
                    type: 'GET',
                    success: function(response) {
                        modelSelect.empty().append('<option value="">-- Select Model --</option>');
                        if (response.length > 0) {
                            $.each(response, function(key, model) {
                                modelSelect.append('<option value="' + model.name + '">' + model.name + '</option>');
                            });
                        } else {
                            modelSelect.append('<option value="">No models found</option>');
                        }
                    },
                    error: function() {
                        modelSelect.empty().append('<option value="">Error fetching models</option>');
                    }
                });
            } else {
                modelSelect.empty().append('<option value="">-- Select Make First --</option>');
            }
        });
    });
</script>
@endpush
