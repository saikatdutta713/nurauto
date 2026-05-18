@extends('layouts.app')

@section('content')
<div class="container px-2">
    <div class="card p-0 rounded-2 shadow-sm">
        <!-- Header -->
        <div class="p-2 d-flex justify-content-between align-items-center flex-wrap border-bottom">
            <h6 class="m-0">New Followup</h6>
            <div>
                <a href="{{ route('lead.followups.index', $lead->uid) }}" class="btn btn-sm btn-secondary me-2">
                    <i class="fas fa-arrow-left me-1"></i> Back
                </a>
            </div>
        </div>

        <!-- Body -->
        <div class="card-body p-3">
            <form action="{{ route('lead.followups.store', $lead->uid) }}" method="POST">
                @csrf

                <div class="row mb-4">
                    <div class="col-12">
                        <h6 class="text-primary border-bottom pb-2 mb-3">Followup Info</h6>
                    </div>

                    <!-- Rating -->
                    <div class="col-md-6 mb-3">
                        <label for="rating" class="form-label fw-semibold">Rating*</label>
                        <select name="rating" id="rating" 
                            class="form-select @error('rating') is-invalid @enderror" required>
                            <option value="">-- Select Rating --</option>
                            @foreach($ratings as $option)
                                <option value="{{ $option }}" {{ old('rating') == $option ? 'selected' : '' }}>
                                    {{ $option }}
                                </option>
                            @endforeach
                        </select>
                        @error('rating')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Status -->
                    <div class="col-md-6 mb-3">
                        <label for="status" class="form-label fw-semibold">Status</label>
                        <select name="status" id="status" 
                            class="form-select @error('status') is-invalid @enderror">
                            @foreach($statuses as $value => $label)
                                <option value="{{ $value }}" {{ old('status') == $value ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Followup Date -->
                    <div class="col-md-6 mb-3" id="followup-date-group">
                        <label for="followup_date" class="form-label fw-semibold">Followup Date</label>
                        <input type="date" name="followup_date" id="followup_date"
                            value="{{ old('followup_date') }}"
                            class="form-control @error('followup_date') is-invalid @enderror">
                        @error('followup_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Notes -->
                    <div class="col-md-12 mb-3">
                        <label for="notes" class="form-label fw-semibold">Notes</label>
                        <textarea name="notes" id="notes" rows="3"
                            class="form-control @error('notes') is-invalid @enderror"
                            placeholder="Enter notes">{{ old('notes') }}</textarea>
                        @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="row mt-4">
                    <div class="col-12 d-flex justify-content-end">
                        <a href="{{ route('lead.followups.index', $lead->uid) }}" class="btn btn-sm btn-secondary me-2">Cancel</a>
                        <button type="submit" class="btn btn-sm btn-primary @cannot('create-followup') disabled @endcannot" @cannot('create-followup') disabled @endcannot>
                            Create Followup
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
    document.addEventListener("DOMContentLoaded", function () {
        function toggleFollowupDate() {
            const status = document.getElementById('status').value;
            const dateGroup = document.getElementById('followup-date-group');

            if (status === 'deal_final' || status === 'deal_cancel') {
                dateGroup.style.display = 'none';
                document.getElementById('followup_date').value = '';
            } else {
                dateGroup.style.display = 'block';
            }
        }

        document.getElementById('status').addEventListener('change', toggleFollowupDate);
        toggleFollowupDate(); // run once on page load
    });
</script>
@endpush