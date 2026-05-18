@extends('layouts.app')

@section('content')
<div class="container px-2">
    <div class="card p-0 rounded-2">
        <div class="p-2 d-flex justify-content-between align-items-center flex-wrap border-bottom">
            <span class="fw-bold">Add New Customer</span>
        </div>
        <div class="card-body">
            <form action="{{ route('lead.addCustomer') }}" method="POST" enctype="multipart/form-data">
                @csrf

                {{-- Hidden Lead UID --}}
                @if($lead)
                <input type="hidden" name="lead_uid" value="{{ $lead->uid }}">
                @endif

                {{-- Broker --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Select Broker</label>
                    <select name="broker" class="form-select" required>
                        <option value="">-- Select Broker --</option>
                        @foreach($brokers as $broker)
                        <option value="{{ $broker->uid }}" {{ old('broker') == $broker->uid ? 'selected' : '' }}>
                            {{ $broker->name }}
                        </option>
                        @endforeach
                    </select>
                    @error('broker') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>

                {{-- Full Name --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Full Name</label>
                    <input type="text" name="full_name" value="{{ old('full_name') }}" class="form-control" required>
                    @error('full_name') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>

                {{-- Email --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="form-control" required>
                    @error('email') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>

                {{-- Password --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Password</label>
                    <input type="password" name="password" class="form-control" required>
                    @error('password') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>

                {{-- Age --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Age</label>
                    <input type="number" name="age" value="{{ old('age') }}" class="form-control" required>
                    @error('age') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>

                {{-- Phone --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Customer Phone</label>
                    <input type="text" name="phone" value="{{ old('phone') }}" class="form-control" required>
                    @error('phone') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>

                {{-- Address --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Customer Address</label>
                    <textarea name="address" class="form-control" rows="2" required>{{ old('address') }}</textarea>
                    @error('address') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <lebel class="form-label fw-semibold">Customer Pincode</label>
                    <input type="text" name="pincode" class="form-control">{{ old('pincode') }}</textarea>
                    @error('pincode') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>

                {{-- Post Office / Police Station / District --}}
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-semibold">Post Office</label>
                        <input type="text" name="post_office" value="{{ old('post_office') }}" class="form-control">
                        @error('post_office') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-semibold">Police Station</label>
                        <input type="text" name="police_station" value="{{ old('police_station') }}" class="form-control">
                        @error('police_station') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-semibold">District</label>
                        <input type="text" name="district" value="{{ old('district') }}" class="form-control">
                        @error('district') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>
                </div>

                {{-- Father & Nominee --}}
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Father's Name</label>
                        <input type="text" name="father_name" value="{{ old('father_name') }}" class="form-control">
                        @error('father_name') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Nominee Name</label>
                        <input type="text" name="nominee_name" value="{{ old('nominee_name') }}" class="form-control">
                        @error('nominee_name') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>
                </div>

                {{-- Relationship --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Relationship with Nominee</label>
                    <input type="text" name="relationship" value="{{ old('relationship') }}" class="form-control">
                    @error('relationship') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>

                {{-- Bike Details --}}
                {{-- Bike Details --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Select Vehicle from Stock</label>
                    <select name="vehicle_id" id="vehicleSelect" class="form-select select2" required>
                        <option value="">-- Select Vehicle --</option>
                        @foreach($vehicles as $v)
                        <option value="{{ $v->id }}"
                            {{ old('vehicle_id') == $v->id ? 'selected' : '' }}
                            data-price="{{ $v->exshowroom }}"
                            data-make="{{ $v->make }}"
                            data-model="{{ $v->model }}">
                            {{ $v->make }} {{ $v->model }} - {{ $v->colour }} ({{ $v->chassis_no }}) - ₹{{ number_format($v->exshowroom) }}
                        </option>
                        @endforeach
                    </select>
                    @error('vehicle_id') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>
                <!-- Hidden inputs to store details if needed by controller, though vehicle_id is sufficient -->
                <input type="hidden" name="bike_name" id="bikeName">
                <input type="hidden" name="bike_model" id="bikeModel">

                {{-- Bike Category --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Bike Category</label>
                    <select name="bike_category" class="form-select" required>
                        <option value="">-- Select Category --</option>
                        <option value="Scooter" {{ old('bike_category') == 'Scooter' ? 'selected' : '' }}>Scooter</option>
                        <option value="Cruiser" {{ old('bike_category') == 'Cruiser' ? 'selected' : '' }}>Cruiser</option>
                        <option value="Normal" {{ old('bike_category') == 'Normal' ? 'selected' : '' }}>Normal</option>
                        <option value="Sports" {{ old('bike_category') == 'Sports' ? 'selected' : '' }}>Sports</option>
                    </select>
                    @error('bike_category') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>

                {{-- Bike CC --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Bike CC</label>
                    <input type="number" name="bike_cc" value="{{ old('bike_cc') }}" class="form-control" min="50" max="2000" required>
                    <small class="text-muted">Required for service calculations</small>
                    @error('bike_cc') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>

                {{-- Payment Mode --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Payment Mode</label>
                    <div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="payment_mode" id="financeRadio" value="finance" {{ old('payment_mode','finance')=='finance' ? 'checked' : '' }}>
                            <label class="form-check-label" for="financeRadio">Finance</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="payment_mode" id="cashRadio" value="cash" {{ old('payment_mode')=='cash' ? 'checked' : '' }}>
                            <label class="form-check-label" for="cashRadio">Cash</label>
                        </div>
                    </div>
                    @error('payment_mode') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>

                {{-- Finance Fields --}}
                <div id="financeFields">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Bike Price</label>
                            <input type="number" name="bike_price" value="{{ old('bike_price') }}" class="form-control">
                            @error('bike_price') <div class="text-danger small">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Down Payment</label>
                            <input type="number" name="down_payment" value="{{ old('down_payment') }}" class="form-control">
                            @error('down_payment') <div class="text-danger small">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Financier</label>
                        <select name="financier_id" class="form-select">
                            <option value="">-- Select Financier --</option>
                            @foreach($financiers as $financier)
                            <option value="{{ $financier->id }}" {{ old('financier_id')==$financier->id ? 'selected' : '' }}>
                                {{ $financier->name }} ({{ $financier->email }} / {{ $financier->getMeta('phone') }})
                            </option>
                            @endforeach
                        </select>
                        @error('financier_id') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-semibold">Tenure (Months)</label>
                            <input type="number" name="tenure" value="{{ old('tenure') }}" class="form-control">
                            @error('tenure') <div class="text-danger small">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-semibold">Monthly Amount</label>
                            <input type="number" name="monthly_amount" value="{{ old('monthly_amount') }}" class="form-control">
                            @error('monthly_amount') <div class="text-danger small">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-semibold">Disbursed Amount?</label>
                            <select name="disbursed" class="form-select">
                                <option value="no" {{ old('disbursed')=='no' ? 'selected' : '' }}>No</option>
                                <option value="yes" {{ old('disbursed')=='yes' ? 'selected' : '' }}>Yes</option>
                            </select>
                            @error('disbursed') <div class="text-danger small">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>

                {{-- Cash Fields --}}
                <div id="cashFields" class="d-none">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Bike Price</label>
                        <input type="number" name="cash_bike_price" value="{{ old('cash_bike_price') }}" class="form-control">
                        @error('cash_bike_price') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>
                </div>

                {{-- Documents --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Documents</label>
                    <div id="documentWrapper">
                        <div class="input-group mb-2">
                            <input type="file" name="documents[]" class="form-control">
                            <button type="button" class="btn btn-outline-secondary addDocument">Add New</button>
                        </div>
                    </div>
                    @error('documents') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>

                {{-- Submit --}}
                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary px-4">Save Customer</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('script')
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const financeFields = document.getElementById("financeFields");
        const cashFields = document.getElementById("cashFields");
        const financeRadio = document.getElementById("financeRadio");
        const cashRadio = document.getElementById("cashRadio");

        function toggleFields() {
            if (financeRadio.checked) {
                financeFields.classList.remove("d-none");
                cashFields.classList.add("d-none");
            } else {
                financeFields.classList.add("d-none");
                cashFields.classList.remove("d-none");
            }
        }

        financeRadio.addEventListener("change", toggleFields);
        cashRadio.addEventListener("change", toggleFields);

        // Document Add Button
        document.addEventListener("click", function(e) {
            if (e.target.classList.contains("addDocument")) {
                const wrapper = document.getElementById("documentWrapper");
                const newInput = document.createElement("div");
                newInput.classList.add("input-group", "mb-2");
                newInput.innerHTML = `
                    <input type="file" name="documents[]" class="form-control">
                    <button type="button" class="btn btn-outline-danger removeDocument">Remove</button>
                `;
                wrapper.appendChild(newInput);
            }
            if (e.target.classList.contains("removeDocument")) {
                e.target.closest(".input-group").remove();
            }
        });

        // 🔹 Auto-fill details on vehicle selection
        $('#vehicleSelect').on('change', function() {
            var selected = $(this).find(':selected');
            var price = selected.data('price') || '';
            var make = selected.data('make') || '';
            var model = selected.data('model') || '';

            // Update Price Fields
            $('input[name="bike_price"]').val(price);
            $('input[name="cash_bike_price"]').val(price);

            // Update Hidden Names
            $('#bikeName').val(make);
            $('#bikeModel').val(model);
        });

        });

        toggleFields();
        // Trigger change to populate fields if old value exists
        $('#vehicleSelect').trigger('change');
    });

</script>
@endpush

