@extends('layouts.app')

@section('content')
<div class="container px-2">
    <div class="card p-0 rounded-2 shadow-sm">
        <!-- Header -->
        <div class="p-2 d-flex justify-content-between align-items-center flex-wrap border-bottom">
            <h6 class="m-0">{{ isset($lead) ? 'Edit Lead' : 'Lead Creation' }}</h6>
            <div>
                <a href="{{ route('lead.index') }}" class="btn btn-sm btn-secondary me-2">
                    <i class="fas fa-arrow-left me-1"></i> Back
                </a>
            </div>
        </div>

        <!-- Body -->
        <div class="card-body p-3">
            <form action="{{ isset($lead) ? route('lead.update', $lead->uid) : route('lead.store') }}"
                method="POST">
                @csrf
                @if(isset($lead))
                @method('PUT')
                @endif

                <input type="hidden" name="latitude" id="latitude" required>
                <input type="hidden" name="longitude" id="longitude" required>

                <!-- Lead Info -->
                <div class="row mb-4">
                    <div class="col-12">
                        <h6 class="text-primary border-bottom pb-2 mb-3">Lead Info</h6>
                    </div>

                    <!-- Name -->
                    <div class="col-md-6 mb-3">
                        <label for="name" class="form-label fw-semibold">Name*</label>
                        <input type="text" name="name" id="name" 
                            value="{{ old('name', $lead->name ?? '') }}"
                            class="form-control @error('name') is-invalid @enderror" 
                            placeholder="Enter lead name">
                        @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Phone -->
                    <div class="col-md-6 mb-3">
                        <label for="phone" class="form-label fw-semibold">Phone*</label>
                        <input type="text" name="phone" id="phone" 
                            value="{{ old('phone', $lead->phone ?? '') }}"
                            class="form-control @error('phone') is-invalid @enderror" 
                            placeholder="Enter phone number">
                        @error('phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row mb-4">
                        <!-- Bike of Interest -->
                        <div class="col-md-6 mb-3">
                            <label for="bike_of_interest" class="form-label fw-semibold">Bike of Interest*</label>
                            <input type="text" name="bike_of_interest" id="bike_of_interest" value="{{ old('bike_of_interest', isset($lead) ? $lead->getMeta('bike_of_interest') : '') }}" class="form-control @error('bike_of_interest') is-invalid @enderror" placeholder="Enter bike of interest">
                            @error('bike_of_interest')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Broker --}}
                        <div class="mb-3 col-md-6">
                            <label class="form-label fw-semibold">Select Broker</label>
                            <select name="broker" class="form-select select2">
                                <option value="">-- Select Broker --</option>
                                @foreach($brokers as $broker)
                                <option value="{{ $broker->uid }}" {{ old('broker', isset($lead) ? $lead->getMeta('broker') : '') == $broker->uid ? 'selected' : '' }}>

                                    {{ $broker->name }} ({{ $broker->phone }})
                                </option>
                                @endforeach
                            </select>
                            @error('broker') <div class="text-danger small">{{ $message }}</div> @enderror
                        </div>

                    </div>

                    <!-- Notes -->
                    <div class="col-md-12 mb-3">
                        <label for="notes" class="form-label fw-semibold">Notes</label>
                        <textarea name="notes" id="notes" rows="3"
                            class="form-control @error('notes') is-invalid @enderror"
                            placeholder="Enter notes">{{ old('notes', isset($lead) ? $lead->getMeta('notes') : '') }}</textarea>
                        @error('notes')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="row mt-4">
                    <div class="col-12 d-flex justify-content-end">
                        <a href="{{ route('lead.index') }}" class="btn btn-sm btn-secondary me-2">Cancel</a>
                        <button id="submit" type="submit"
                            class="btn btn-sm btn-primary @cannot(isset($lead) ? 'edit-lead' : 'create-lead') disabled @endcannot"
                            @cannot(isset($lead) ? 'edit-lead' : 'create-lead') disabled @endcannot>
                            {{ isset($lead) ? 'Update Lead' : 'Create Lead' }}
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('script')
<script>
document.addEventListener("DOMContentLoaded", function() {
    const form = document.querySelector("form");
    const submitBtn = document.getElementById("submit");
    const latInput = document.getElementById("latitude");
    const lngInput = document.getElementById("longitude");

    // Disable submit initially
    submitBtn.disabled = true;

    function enableIfLocationFilled() {
        if (latInput.value && lngInput.value) {
            submitBtn.disabled = false;
        } else {
            submitBtn.disabled = true;
        }
    }

    if (navigator.geolocation) {
        // Use watchPosition for continuous updates
        navigator.geolocation.watchPosition(
            function(position) {
                latInput.value = position.coords.latitude;
                lngInput.value = position.coords.longitude;
                enableIfLocationFilled();
            },
            function(error) {
                alert("⚠️ Location access is required to create or update a lead.");
                submitBtn.disabled = true;
            },
            { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 }
        );
    } else {
        alert("⚠️ Geolocation is not supported by your browser.");
        submitBtn.disabled = true;
    }

    // Final check before submit
    form.addEventListener("submit", function(e) {
        if (!latInput.value || !lngInput.value) {
            e.preventDefault();
            alert("❌ Cannot submit without location. Please enable location services.");
            submitBtn.disabled = true;
        }
    });
});
</script>
@endpush

