@extends('layouts.app')

@section('content')
<div class="container mt-3">
    <div class="card p-4 shadow-sm rounded-3">
        <h4 class="fw-bold mb-3">Edit Vehicle</h4>

        <form action="{{ route('vehicle.update', $vehicle->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Make</label>
                    <select name="make" id="makeSelect" class="form-select select2" required data-placeholder="-- Select Make --">
                        <option value="">-- Select Make --</option>
                        @foreach($brands as $brand)
                            <option value="{{ $brand->name }}" data-id="{{ $brand->id }}" 
                                {{ old('make', $vehicle->make) == $brand->name ? 'selected' : '' }}>
                                {{ $brand->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Model</label>
                    <select name="model" id="modelSelect" class="form-select select2" required data-placeholder="-- Select Model --">
                        <option value="{{ old('model', $vehicle->model) }}" selected>{{ old('model', $vehicle->model) }}</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Colour</label>
                    <input type="text" name="colour" class="form-control" value="{{ old('colour', $vehicle->colour) }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Chassis No</label>
                    <input type="text" name="chassis_no" class="form-control" value="{{ old('chassis_no', $vehicle->chassis_no) }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Engine No</label>
                    <input type="text" name="engine_no" class="form-control" value="{{ old('engine_no', $vehicle->engine_no) }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Key No</label>
                    <input type="text" name="key_no" class="form-control" value="{{ old('key_no', $vehicle->key_no) }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Service Book No</label>
                    <input type="text" name="service_book_no" class="form-control" value="{{ old('service_book_no', $vehicle->service_book_no) }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Battery Make</label>
                    <input type="text" name="battery_make" class="form-control" value="{{ old('battery_make', $vehicle->battery_make) }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Battery No</label>
                    <input type="text" name="battery_no" class="form-control" value="{{ old('battery_no', $vehicle->battery_no) }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">In Date</label>
                    <input type="date" name="in_date" class="form-control" 
                        value="{{ old('in_date', $vehicle->in_date ? date('Y-m-d', strtotime($vehicle->in_date)) : '') }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Ex-Showroom (₹)</label>
                    <input type="number" step="0.01" name="exshowroom" class="form-control" value="{{ old('exshowroom', $vehicle->exshowroom) }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Dealer</label>
                    <select name="dealer_id" class="form-select select2">
                        <option value="">-- Select Dealer --</option>
                        @foreach($dealers as $dealer)
                            <option value="{{ $dealer->id }}" {{ $vehicle->dealer_id == $dealer->id ? 'selected' : '' }}>
                                {{ $dealer->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Payment Type</label>
                    <select name="payment_type" class="form-select">
                        <option value="">-- Select Type --</option>
                        <option value="Credit" {{ $vehicle->payment_type == 'Credit' ? 'selected' : '' }}>Credit</option>
                        <option value="Cash" {{ $vehicle->payment_type == 'Cash' ? 'selected' : '' }}>Cash</option>
                    </select>
                </div>
            </div>

            <div class="mt-4 text-end">
                <a href="{{ route('vehicle.index') }}" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary">Update Vehicle</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('script')
<script>
    $(document).ready(function() {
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
        
        // Trigger change on load if brand is selected to populate models properly 
        // (Optional: currently we pre-fill the selected model, but if user changes brand, this is needed)
        // But for Edit, we usually just want to keep the single option unless they change brand.
        // The pre-filled option covers the initial load. Change event covers updates.
    });
</script>
@endpush
