@extends('layouts.app')

@section('content')
<div class="container py-5">


    {{-- ✅ Success Dialog --}}
    @if(session('success'))
        <div class="modal fade show" id="successModal" tabindex="-1" aria-labelledby="successModalLabel" style="display: block; background: #0d1b61;" aria-modal="true" role="dialog">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg rounded-3">
                    <div class="modal-header bg-success text-white">
                        <h5 class="modal-title fw-bold" id="successModalLabel">Success</h5>
                    </div>
                    <div class="modal-body text-center py-4">
                        <p class="fs-5 text-dark mb-4">{{ session('success') }}</p>
                        <button type="button" class="btn btn-success px-4" id="okBtn">OK</button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <div class="card shadow-sm mb-5">
        <div class="card-body">
            <h3 class="mb-4 text-center fw-bold">Book a Service</h3>

            <form action="{{ route('customer.storeService') }}" method="POST" id="serviceForm">
                @csrf

                {{-- ✅ Select Bike --}}
                <div class="mb-3">
                    <label for="bike_id" class="form-label fw-semibold">Select Your Bike</label>
                    <select name="bike_id" id="bike_id" class="form-select">
                        <option value="">-- Choose Bike --</option>
                        @foreach($bikes as $bike)
                            <option value="{{ $bike->id }}">{{ $bike->bike_name }} - {{ $bike->bike_model }}</option>
                        @endforeach
                    </select>
                    @error('bike_id') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                {{-- ✅ Select Date --}}
                <div class="mb-3">
                    <label for="service_date" class="form-label fw-semibold">Select Date</label>
                    <input 
                        type="date" 
                        name="service_date" 
                        id="service_date" 
                        class="form-control"
                        value="{{ old('service_date', \Carbon\Carbon::now()->format('Y-m-d')) }}"
                        min="{{ \Carbon\Carbon::now()->format('Y-m-d') }}"
                    >
                    @error('service_date') 
                        <small class="text-danger">{{ $message }}</small> 
                    @enderror
                </div>

                {{-- ✅ Select Time Slot --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Select Time Slot</label>
                    <div id="slotsContainer" class="d-flex flex-wrap gap-2"></div>
                    @error('time_slot') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                {{-- ✅ Select Services --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold fs-5">Select Services</label>

                    <div class="row row-cols-1 row-cols-md-2 g-4">

                        {{-- 🟩 Free Service (₹0) --}}
                        <div class="col">
                            <div class="card shadow-sm h-100 border-dark">
                                <div class="card-body">
                                    <h5 class="card-title fw-bold mb-3 text-dark">Free Service (₹0)</h5>

                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="checkbox" name="services[]" value="1" id="service1">
                                        <label class="form-check-label text-dark" for="service1">
                                            1st Free Service → Shampoo wash & polish, Foam wash (₹50 extra), Brake & clutch adjust, Engine oil & filter change, Sensor checkup, O2 sensor check, Testing — ₹0
                                        </label>
                                    </div>

                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="checkbox" name="services[]" value="2" id="service2">
                                        <label class="form-check-label text-dark" for="service2">
                                            2nd Free Service → Same as above + Air filter check & change, Spark plug clean — ₹0
                                        </label>
                                    </div>

                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="services[]" value="3" id="service3">
                                        <label class="form-check-label text-dark" for="service3">
                                            3rd Free Service → Same as above + Wheel greasing, Coolant check — ₹0
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- 🟧 Paid Service --}}
                        <div class="col">
                            <div class="card shadow-sm h-100 border-dark">
                                <div class="card-body">
                                    <h5 class="card-title fw-bold mb-3 text-dark">Paid Service</h5>

                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="checkbox" name="services[]" value="4" id="service4">
                                        <label class="form-check-label text-dark" for="service4">
                                            Paid Basic → Foam wash, Wheel check & grease, Air filter check, Engine oil check & change — ₹300
                                        </label>
                                    </div>

                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="services[]" value="5" id="service5">
                                        <label class="form-check-label text-dark" for="service5">
                                            Paid Advanced → Includes ECU refresh, O2 sensor check, Brake oil top-up, etc. — ₹350
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- 🟦 Rev-up Refresh (CC based) --}}
                        <div class="col">
                            <div class="card shadow-sm h-100 border-dark">
                                <div class="card-body">
                                    <h5 class="card-title fw-bold mb-3 text-dark">Rev-up Refresh (CC based)</h5>

                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="checkbox" name="services[]" value="6" id="service6">
                                        <label class="form-check-label text-dark" for="service6">
                                            Up to 125cc — ₹249
                                        </label>
                                    </div>

                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="checkbox" name="services[]" value="7" id="service7">
                                        <label class="form-check-label text-dark" for="service7">
                                            Up to 160cc — ₹349
                                        </label>
                                    </div>

                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="checkbox" name="services[]" value="8" id="service8">
                                        <label class="form-check-label text-dark" for="service8">
                                            Up to 300cc — ₹499
                                        </label>
                                    </div>

                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="services[]" value="9" id="service9">
                                        <label class="form-check-label text-dark" for="service9">
                                            Up to 400cc — ₹699
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- 🟨 Add-ons --}}
                        <div class="col">
                            <div class="card shadow-sm h-100 border-dark">
                                <div class="card-body">
                                    <h5 class="card-title fw-bold mb-3 text-dark">Add-ons</h5>

                                    @php
                                        $addons = [
                                            [10, 'Foam Wash', 50],
                                            [11, 'Accelerator Cable Change', 150],
                                            [12, 'Brake Cable Change', 200],
                                            [13, 'Chain Sprocket Change', 399],
                                            [14, 'Ball Racer Change', 249],
                                            [15, 'Hydraulic Work', 349],
                                            [16, 'Wiring Check', 100],
                                        ];
                                    @endphp

                                    @foreach($addons as [$id, $name, $price])
                                        <div class="form-check mb-2">
                                            <input class="form-check-input" type="checkbox" name="services[]" value="{{ $id }}" id="addon{{ $id }}">
                                            <label class="form-check-label text-dark" for="addon{{ $id }}">
                                                {{ $name }} — ₹{{ $price }}
                                            </label>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>

                    @error('services')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- 🧮 Total Cost Display (Optional JS Live Calc) --}}
                <div class="mt-3">
                    <h5 class="fw-bold text-end">Total: ₹<span id="totalCost">0</span></h5>
                </div>

                <button type="submit" class="btn btn-primary mt-3 w-100">Book Service</button>
            </form>
        </div>
    </div>
</div>

{{-- ✅ AJAX to fetch available slots --}}
<script>
document.addEventListener('DOMContentLoaded', function() {

    // ✅ Success Modal Redirect
    const okBtn = document.getElementById('okBtn');
    if (okBtn) {
        okBtn.addEventListener('click', function() {
            window.location.href = "{{ route('customer.bookings') }}";
        });
    }

    // ✅ Slot fetching logic
    const serviceDateInput = document.getElementById('service_date');
    const slotsContainer = document.getElementById('slotsContainer');

    serviceDateInput.addEventListener('change', fetchSlots);

    async function fetchSlots() {
        const date = serviceDateInput.value;
        if (!date) return;

        const res = await fetch(`{{ route('customer.getSlots') }}?date=${date}`);
        const data = await res.json();
        slotsContainer.innerHTML = '';

        data.slots.forEach(slot => {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.textContent = slot.time;
            btn.style.minWidth = '120px';
            btn.classList.add('btn', 'me-2', 'mb-2');

            if (slot.full || slot.booked) {
                btn.classList.add('btn-danger', 'disabled');
                btn.disabled = true;
            } else {
                btn.classList.add('btn-outline-success');
                btn.addEventListener('click', () => {
                    slotsContainer.querySelectorAll('button').forEach(b => {
                        if (!b.disabled) {
                            b.classList.remove('btn-success');
                            b.classList.add('btn-outline-success');
                        }
                    });

                    btn.classList.remove('btn-outline-success');
                    btn.classList.add('btn-success');

                    let hidden = document.getElementById('time_slot_hidden');
                    if (!hidden) {
                        hidden = document.createElement('input');
                        hidden.type = 'hidden';
                        hidden.name = 'time_slot';
                        hidden.id = 'time_slot_hidden';
                        document.getElementById('serviceForm').appendChild(hidden);
                    }
                    hidden.value = slot.time;
                });
            }

            slotsContainer.appendChild(btn);
        });
    }

    if (serviceDateInput.value) fetchSlots();

    // ✅ Live Total Calculator
    const costMap = {
        1:0,2:0,3:0,4:300,5:350,6:249,7:349,8:499,9:699,
        10:50,11:150,12:200,13:399,14:249,15:349,16:100
    };
    const totalCostEl = document.getElementById('totalCost');
    const checkboxes = document.querySelectorAll('input[name="services[]"]');

    checkboxes.forEach(cb => cb.addEventListener('change', () => {
        let total = 0;
        checkboxes.forEach(c => {
            if (c.checked) total += costMap[c.value] || 0;
        });
        totalCostEl.textContent = total;
    }));
});
</script>
@endsection
