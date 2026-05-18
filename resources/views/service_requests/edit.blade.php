@extends('layouts.app')

@section('content')
<div class="container py-5">

    {{-- ✅ Success / Error Messages --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card shadow-sm mb-5">
        <div class="card-body">
            <h3 class="mb-4 text-center fw-bold">Edit Service Time Slot</h3>

            {{-- ✅ FIXED: Ensure correct route name and method --}}
            <form action="{{ route('service-requests.update', $booking->id) }}" method="POST" id="editServiceForm">
                @csrf
                @method('PUT') {{-- make sure your route in web.php uses Route::put() --}}

                {{-- ✅ Select Date --}}
                <div class="mb-3">
                    <label for="service_date" class="form-label fw-semibold">Select Date</label>
                    <input 
                        type="date" 
                        name="service_date" 
                        id="service_date" 
                        class="form-control"
                        value="{{ old('service_date', $booking->service_date) }}"
                        min="{{ \Carbon\Carbon::now()->format('Y-m-d') }}"
                        required
                    >
                    @error('service_date') 
                        <small class="text-danger">{{ $message }}</small> 
                    @enderror
                </div>

                {{-- ✅ Select Time Slot --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Select Time Slot</label>
                    <div id="slotsContainer" class="d-flex flex-wrap gap-2"></div>
                    @error('time_slot') 
                        <small class="text-danger">{{ $message }}</small> 
                    @enderror
                </div>

                {{-- ✅ Hidden Input for Selected Slot --}}
                <input type="hidden" name="time_slot" id="time_slot_hidden" value="{{ old('time_slot', $booking->time_slot) }}">

                <div class="d-flex justify-content-between mt-4">
                    <a href="{{ route('service.requests') }}" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">Update Time Slot</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ✅ AJAX to fetch and show available slots --}}
<script>
document.addEventListener('DOMContentLoaded', () => {
    const serviceDateInput = document.getElementById('service_date');
    const slotsContainer = document.getElementById('slotsContainer');
    const hiddenInput = document.getElementById('time_slot_hidden');
    const selectedSlot = hiddenInput.value;

    serviceDateInput.addEventListener('change', fetchSlots);

    async function fetchSlots() {
        const date = serviceDateInput.value;
        if (!date) return;

        try {
            const res = await fetch(`{{ route('customer.getSlots') }}?date=${date}`);
            const data = await res.json();

            slotsContainer.innerHTML = '';

            if (!data.slots || data.slots.length === 0) {
                slotsContainer.innerHTML = `<p class="text-muted">No available slots for this date.</p>`;
                return;
            }

            data.slots.forEach(slot => {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.textContent = slot.time;
                btn.classList.add('btn', 'me-2', 'mb-2');
                btn.style.minWidth = '120px';

                if (slot.full || slot.booked) {
                    btn.classList.add('btn-danger');
                    btn.disabled = true;
                } else {
                    btn.classList.add('btn-outline-success');

                    // ✅ Highlight already-selected slot
                    if (slot.time === selectedSlot) {
                        btn.classList.remove('btn-outline-success');
                        btn.classList.add('btn-success');
                    }

                    btn.addEventListener('click', () => {
                        slotsContainer.querySelectorAll('button').forEach(b => {
                            if (!b.disabled) {
                                b.classList.remove('btn-success');
                                b.classList.add('btn-outline-success');
                            }
                        });

                        btn.classList.remove('btn-outline-success');
                        btn.classList.add('btn-success');
                        hiddenInput.value = slot.time;
                    });
                }

                slotsContainer.appendChild(btn);
            });

        } catch (error) {
            console.error("Error fetching slots:", error);
            slotsContainer.innerHTML = `<p class="text-danger">Failed to load time slots.</p>`;
        }
    }

    // Load slots if date already selected
    if (serviceDateInput.value) fetchSlots();
});
</script>
@endsection
