@extends('layouts.app')

@section('content')
<div class="container pt-1">
    <div class="card p-0 shadow-sm rounded-2">
        <div class="px-4 py-2 border-bottom text-black">
            <h6 class="m-0">{{ isset($user) ? 'Edit User' : 'Create User' }}</h6>
        </div>

        <div class="card-body p-4">
            <form action="{{ isset($user) ? route('user.update', $user->uid) : route('user.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @if(isset($user))
                @method('PUT')
                @endif

                @if(!empty($redirect))
                <input type="hidden" name="redirect" value="{{ $redirect }}">
                @endif
                
                @php
                    // Check if user was created from a lead conversion
                    $fromLeadConversion = false;
                    $leadId = null;
                    if (isset($user)) {
                        $fromLeadConversion = \App\Models\LeadMeta::where('meta_key', 'lead_customer_convert')
                            ->where('meta_value', $user->id)
                            ->exists();
                            
                        if ($fromLeadConversion) {
                            $leadMeta = \App\Models\LeadMeta::where('meta_key', 'lead_customer_convert')
                                ->where('meta_value', $user->id)
                                ->first();
                            $leadId = $leadMeta->ref_parent;
                        }
                    }
                @endphp
                
                <!-- ADD THIS: Hidden field for lead_id when creating from lead -->
                @if(isset($fromLead) && $fromLead && isset($lead) && $lead)
                    <input type="hidden" name="lead_id" value="{{ $lead->id }}">
                @endif

                @if($fromLeadConversion && $leadId)
                    <input type="hidden" name="lead_id" value="{{ $leadId }}">
                @endif

                <!-- User Info Section -->
                <div class="row mb-4">
                    <div class="col-12">
                        <h6 class="text-primary border-bottom pb-2 mb-3">User Info</h6>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="fullname" class="form-label fw-bold">Full Name*</label>
                        <input type="text" id="fullname" name="name" value="{{ old('name', $user->name ?? ($lead->name ?? '')) }}" class="form-control @error('name') is-invalid @enderror" placeholder="Enter full name">
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="email" class="form-label fw-bold">Email*</label>
                        <input type="email" id="email" name="email" value="{{ old('email', $user->email ?? '') }}" class="form-control @error('email') is-invalid @enderror" placeholder="Enter your email" {{
                            isset($user) ? 'readonly' : '' }}>
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="pincode" class="form-label fw-bold">Pincode</label>
                        <input type="text" id="pincode" name="pincode" value="{{ old('pincode', isset($user) ? $user->getMeta('pincode') : '') }}" class="form-control @error('pincode') is-invalid @enderror" placeholder="Enter your pincode">
                        @error('pincode')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="phone" class="form-label fw-bold">Phone Number</label>
                        <input type="tel" id="phone" name="phone" value="{{ old('phone', isset($user) ? $user->getMeta('phone') : ($lead->phone ?? '')) }}" class="form-control @error('phone') is-invalid @enderror" placeholder="Enter your phone number">
                        @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="password" class="form-label fw-bold">
                            Password{{ !isset($user) ? '*' : '' }}
                        </label>
                        <div class="input-group">
                            <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="{{ isset($user) ? 'Leave blank to keep current password' : 'Enter password' }}">
                            <button type="button" class="btn btn-outline-secondary" id="togglePassword">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        @error('password')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        <div class="form-text">
                            {{ isset($user) ? 'Leave blank to keep the current password' : 'Minimum 6 characters
                            required' }}
                        </div>
                    </div>
                </div>

                @if((isset($fromLead) && $fromLead && isset($lead) && $lead) || $fromLeadConversion)
                {{-- Post Office / Police Station / District --}}
                <div class="row mb-4">
                    <div class="col-12">
                        <h6 class="text-primary border-bottom pb-2 mb-3">Address</h6>
                    </div>

                    {{-- Address --}}
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Residential Address</label>
                        <textarea name="address" class="form-control" rows="2">{{ old('address', isset($user) ? $user->getMeta('address') : '') }}</textarea>
                        @error('address') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <label class="form-label fw-semibold">Post Office</label>
                            <input type="text" name="post_office" value="{{ old('post_office', isset($user) ? $user->getMeta('post_office') : '') }}" class="form-control">
                            @error('post_office') <div class="text-danger small">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label fw-semibold">RTO</label>
                            <input type="text" name="rto" value="{{ old('rto', isset($user) ? $user->getMeta('rto') : '') }}" class="form-control">
                            @error('rto') <div class="text-danger small">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label fw-semibold">Police Station</label>
                            <input type="text" name="police_station" value="{{ old('police_station', isset($user) ? $user->getMeta('police_station') : '') }}" class="form-control">
                            @error('police_station') <div class="text-danger small">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label fw-semibold">District</label>
                            <input type="text" name="district" value="{{ old('district', isset($user) ? $user->getMeta('district') : '') }}" class="form-control">
                            @error('district') <div class="text-danger small">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>

                {{-- Father & Nominee & Relationship --}}
                <div class="row mb-4">
                    <div class="col-12">
                        <h6 class="text-primary border-bottom pb-2 mb-3">Family Information</h6>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-semibold">Father's Name</label>
                        <input type="text" name="father_name" value="{{ old('father_name', isset($user) ? $user->getMeta('father_name') : '') }}" class="form-control">
                        @error('father_name') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-semibold">Nominee Name</label>
                        <input type="text" name="nominee_name" value="{{ old('nominee_name', isset($user) ? $user->getMeta('nominee_name') : '') }}" class="form-control">
                        @error('nominee_name') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-semibold">Relationship with Nominee</label>
                        <input type="text" name="relationship" value="{{ old('relationship', isset($user) ? $user->getMeta('relationship') : '') }}" class="form-control">
                        @error('relationship') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>
                </div>

                {{-- Broker --}}
                @php
                $selectedBroker = old('broker');
                
                // If editing a user, try to get broker from user meta
                if (!$selectedBroker && isset($user)) {
                    $selectedBroker = $user->getMeta('broker_id');
                }
                
                // If creating from a lead (and broker not set yet), try to get broker from lead meta
                if (!$selectedBroker && isset($lead)) {
                    $selectedBroker = $lead->getMeta('broker'); 
                    
                    // Fallback to 'broker_id' if 'broker' is not found
                    if (!$selectedBroker) {
                        $selectedBroker = $lead->getMeta('broker_id');
                    }
                }
                @endphp

                <div class="row mb-4">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Select Broker</label>
                        <select name="broker" class="form-select select2">
                            <option value="">-- Select Broker --</option>
                            @foreach($brokers as $broker)
                            <option value="{{ $broker->uid }}" {{ $selectedBroker == $broker->uid ? 'selected' : '' }}>
                                {{ $broker->name }}
                            </option>
                            @endforeach
                        </select>
                        @error('broker')
                        <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    @if((isset($fromLead) && $fromLead) || (isset($fromLeadConversion) && $fromLeadConversion))
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Broker Commission</label>
                        <input type="number" name="broker_commission_amount" value="{{ old('broker_commission_amount', isset($user) ? (\App\Models\BrokerCommission::where('customer_id', $user->id)->value('amount') ?? $user->getMeta('broker_commission_amount')) : '') }}" class="form-control" placeholder="Enter commission amount">
                        @error('broker_commission_amount') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>
                    @endif
                </div>

                <!-- Bike Details -->
                <div class="row mb-4">
                    <div class="col-12">
                        <h6 class="text-primary border-bottom pb-2 mb-3">Vehicle Details</h6>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label fw-semibold">Chassis No</label>
                        <select id="chassis_no" name="chassis_no" class="form-select select2" style="width: 100%;">
                            @if(old('chassis_no', isset($user) ? $user->getMeta('chassis_no') : ''))
                                <option value="{{ old('chassis_no', isset($user) ? $user->getMeta('chassis_no') : '') }}" selected>
                                    {{ old('chassis_no', isset($user) ? $user->getMeta('chassis_no') : '') }}
                                </option>
                            @else
                                <option value="">Type to search Chassis No</option>
                            @endif
                        </select>
                        @error('chassis_no') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label fw-semibold">Vehicle Model</label>
                        <input type="text" id="bike_model" name="bike_model" value="{{ old('bike_model', isset($user) ? $user->getMeta('bike_model') : (isset($booking) ? $booking->getMeta('vehicle_model') : '')) }}" class="form-control">
                        @error('bike_model') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-2 mb-3">
                        <label class="form-label fw-semibold">Engine No</label>
                        <input type="text" id="engine_no" name="engine_no" value="{{ old('engine_no', isset($user) ? $user->getMeta('engine_no') : '') }}" class="form-control">
                        @error('engine_no') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div> 
                    <div class="col-md-2 mb-3">
                        <label class="form-label fw-semibold">Ex-showroom Price</label>
                        <input type="text" id="ex_showroom_price" name="ex_showroom_price" value="{{ old('ex_showroom_price', isset($user) ? $user->getMeta('ex_showroom_price') : '') }}" class="form-control">
                        @error('ex_showroom_price') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-2 mb-3">
                        <label class="form-label fw-semibold">On Road Price</label>
                        <input type="text" name="on_road_price" value="{{ old('on_road_price', isset($user) ? $user->getMeta('on_road_price') : '') }}" class="form-control">
                        @error('on_road_price') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-12">
                        <h6 class="text-primary border-bottom pb-2 mb-3">Gifts</h6>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Gifts</label>
                        <textarea rows="4" type="text" name="gifts" class="form-control">{{ old('gifts', isset($user) ? $user->getMeta('gifts') : '') }}</textarea>
                        @error('gifts') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>
                </div>

                {{-- Payment Mode --}}
                <div class="mb-4">
                    <label class="form-label fw-semibold">Payment Mode</label>
                    <div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="payment_mode" id="financeRadio" value="finance" {{ old('payment_mode', isset($user) ? $user->getMeta('payment_mode') : 'finance') == 'finance' ? 'checked' : '' }}>
                            <label class="form-check-label" for="financeRadio">Finance</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="payment_mode" id="cashRadio" value="cash" {{ old('payment_mode', isset($user) ? $user->getMeta('payment_mode') : '') == 'cash' ? 'checked' : '' }}>
                            <label class="form-check-label" for="cashRadio">Cash</label>
                        </div>
                    </div>
                    @error('payment_mode') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>

                {{-- Finance Fields --}}
                <div id="financeFields" class="{{ old('payment_mode', isset($user) ? $user->getMeta('payment_mode') : 'finance') == 'finance' ? '' : 'd-none' }}">
                    <div class="row d-flex align-items-center">
                        <div class="mb-3 col-md-6">
                            <label class="form-label fw-semibold">Financier</label>
                            <select name="financier_id" id="financierSelect" class="form-select">
                                <option value="">-- Select Financier --</option>
                                @foreach($financiers as $financier)
                                <option value="{{ $financier->id }}" data-roi="{{ $financier->getMeta('roi') }}" data-irr="{{ $financier->getMeta('irr') }}" data-hypothecation="{{ $financier->getMeta('hypothecation') }}" {{ old('financier_id', isset($user) ? $user->getMeta('financier_id') : '') == $financier->id ? 'selected' : '' }}>
                                    {{ $financier->name }} ({{ $financier->email }} / {{ $financier->getMeta('phone') }})
                                </option>
                                @endforeach
                            </select>
                            @error('financier_id') <div class="text-danger small">{{ $message }}</div> @enderror
                        </div>

                        {{-- <div id="financierDetails" class="mt-3 col-md-6" style="display: none;">
                            <div class="p-3 border">
                                <p>Rate of Interest (ROI): <span id="showRoi">—</span>%</p>
                                <p>Internal Rate of Return (IRR): <span id="showIrr">—</span>%</p>
                                <p>Hypothecation: <span id="showHypothecation">—</span></p>
                            </div>
                        </div> --}}
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-3 mb-3">
                            <label class="form-label fw-semibold">Down Payment</label>
                            <input type="number" name="down_payment" value="{{ old('down_payment', isset($user) ? $user->getMeta('down_payment') : (isset($booking) ? $booking->amount : '')) }}" class="form-control">
                            @error('down_payment') <div class="text-danger small">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label fw-semibold">Tenure (Months)</label>
                            <input type="number" name="tenure" value="{{ old('tenure', isset($user) ? $user->getMeta('tenure') : '') }}" class="form-control">
                            @error('tenure') <div class="text-danger small">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label fw-semibold">Monthly Amount</label>
                            <input type="number" name="monthly_amount" value="{{ old('monthly_amount', isset($user) ? $user->getMeta('monthly_amount') : '') }}" class="form-control">
                            @error('monthly_amount') <div class="text-danger small">{{ $message }}</div> @enderror
                        </div>
                        {{-- <div class="col-md-3 mb-3">
                            <label class="form-label fw-semibold">Disbursed Amount?</label>
                            <select name="disbursed" class="form-select">
                                <option value="no" {{ old('disbursed', isset($user) ? $user->getMeta('disbursed') : 'no') == 'no' ? 'selected' : '' }}>No</option>
                                <option value="yes" {{ old('disbursed', isset($user) ? $user->getMeta('disbursed') : '') == 'yes' ? 'selected' : '' }}>Yes</option>
                            </select>
                            @error('disbursed') <div class="text-danger small">{{ $message }}</div> @enderror
                        </div> --}}
                        <div class="col-md-3 mb-3">
                            <label class="form-label fw-semibold">First EMI Date</label>
                            <input type="date" name="first_emi_date" value="{{ old('first_emi_date', isset($user) ? $user->getMeta('first_emi_date') : '') }}" class="form-control">
                            @error('first_emi_date') <div class="text-danger small">{{ $message }}</div> @enderror
                        </div>

                        {{-- Hypothecation Field --}}
                        <div class="col-md-3 mb-3">
                            <label class="form-label fw-semibold">Hypothecation</label>
                            <select name="hypothecation" id="hypothecationSelect" class="form-select">
                                <option value="no" {{ old('hypothecation', isset($user) ? $user->getMeta('hypothecation') : 'no') == 'no' ? 'selected' : '' }}>No</option>
                                <option value="yes" {{ old('hypothecation', isset($user) ? $user->getMeta('hypothecation') : '') == 'yes' ? 'selected' : '' }}>Yes</option>
                            </select>
                            @error('hypothecation') <div class="text-danger small">{{ $message }}</div> @enderror
                        </div>

                        {{-- Hypothecation Amount (only if yes) --}}
                        <div class="col-md-3 mb-3 d-none" id="hypothecationAmountField">
                            <label class="form-label fw-semibold">Hypothecation Amount</label>
                            <input type="number" name="hypothecation_amount" value="{{ old('hypothecation_amount', isset($user) ? $user->getMeta('hypothecation_amount') : '') }}" class="form-control">
                            @error('hypothecation_amount') <div class="text-danger small">{{ $message }}</div> @enderror
                        </div>

                    </div>
                </div>

                {{-- Cash Fields --}}
                <div id="cashFields" class="{{ old('payment_mode', isset($user) ? $user->getMeta('payment_mode') : '') == 'cash' ? '' : 'd-none' }} mb-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Discounted Vehicle Price</label>
                        <input type="number" name="cash_bike_price" value="{{ old('cash_bike_price', isset($user) ? $user->getMeta('cash_bike_price') : '') }}" class="form-control">
                        @error('cash_bike_price') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>
                </div>

                {{-- Documents --}}
                <div class="row mb-4">
                    <div class="col-12">
                        <h6 class="text-primary border-bottom pb-2 mb-3">Documents</h6>
                    </div>

                    <div class="col-md-6 mb-4">
                        <label class="form-label fw-semibold">Voter/Birth Certificate</label>
                        <div id="documentWrapper">
                            <div class="input-group mb-2">
                                <input type="file" name="Voters_Birth_Certificate" class="form-control">
                            </div>
                        </div>
                        @if(isset($user) && $user->getMeta('Voters_Birth_Certificate'))
                            <div class="mt-2">
                                <a href="{{ url('storage/' . $user->getMeta('Voters_Birth_Certificate')) }}" target="_blank" class="btn btn-sm btn-outline-primary">View Current Document</a>
                            </div>
                        @endif
                        @error('Voters_Birth_Certificate') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6 mb-4">
                        <label class="form-label fw-semibold">Aadhar</label>
                        <div id="documentWrapper">
                            <div class="input-group mb-2">
                                <input type="file" name="aadhar_card" class="form-control">
                            </div>
                        </div>
                        @if(isset($user) && $user->getMeta('aadhar_card'))
                            <div class="mt-2">
                                <a href="{{ url('storage/' . $user->getMeta('aadhar_card')) }}" target="_blank" class="btn btn-sm btn-outline-primary">View Current Document</a>
                            </div>
                        @endif
                        @error('aadhar_card') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>
                </div>
                <div class="row mb-4">
                    <div class="col-md-6 mb-4">
                        <label class="form-label fw-semibold">PAN</label>
                        <div id="documentWrapper">
                            <div class="input-group mb-2">
                                <input type="file" name="pan_card" class="form-control">
                            </div>
                        </div>
                        @if(isset($user) && $user->getMeta('pan_card'))
                            <div class="mt-2">
                                <a href="{{ url('storage/' . $user->getMeta('pan_card')) }}" target="_blank" class="btn btn-sm btn-outline-primary">View Current Document</a>
                            </div>
                        @endif
                        @error('pan_card') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6 mb-4">
                        <label class="form-label fw-semibold">Bank Details</label>
                        <div id="documentWrapper">
                            <div class="input-group mb-2">
                                <input type="file" name="bank_details" class="form-control">
                            </div>
                        </div>
                        @if(isset($user) && $user->getMeta('bank_details'))
                            <div class="mt-2">
                                <a href="{{ url('storage/' . $user->getMeta('bank_details')) }}" target="_blank" class="btn btn-sm btn-outline-primary">View Current Document</a>
                            </div>
                        @endif
                        @error('bank_details') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>
                </div>
                <div class="row mb-4">
                    <div class="col-md-6 mb-4">
                        <label class="form-label fw-semibold">Invoice</label>
                        <div id="documentWrapper">
                            <div class="input-group mb-2">
                                <input type="file" name="invoice" class="form-control">
                            </div>
                        </div>
                        @if(isset($user) && $user->getMeta('invoice'))
                        <div class="mt-2">
                            <a href="{{ url('storage/' . $user->getMeta('invoice')) }}" target="_blank" class="btn btn-sm btn-outline-primary">View Current Document</a>
                        </div>
                        @endif
                        @error('invoice') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6 mb-4">
                        <label class="form-label fw-semibold">Challan</label>
                        <div id="documentWrapper">
                            <div class="input-group mb-2">
                                <input type="file" name="challan" class="form-control">
                            </div>
                        </div>
                        @if(isset($user) && $user->getMeta('challan'))
                        <div class="mt-2">
                            <a href="{{ url('storage/' . $user->getMeta('challan')) }}" target="_blank" class="btn btn-sm btn-outline-primary">View Current Document</a>
                        </div>
                        @endif
                        @error('challan') <div class="text-danger small">{{ $message }}</div> @enderror

                    </div>
                </div>
                <div class="row mb-4">
                    <div class="col-md-6 mb-4">
                        <label class="form-label fw-semibold">Nominee</label>
                        <div id="documentWrapper">
                            <div class="input-group mb-2">
                                <input type="file" name="nominee_document" class="form-control">
                            </div>
                        </div>
                        <!-- Credit Wallet Section (For Insurance Agents) -->
                <div id="creditWalletSection" class="row mb-4 d-none">
                    <div class="col-12">
                        <h6 class="text-primary border-bottom pb-2 mb-3">Credit Wallet</h6>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Credit Limit</label>
                        <input type="number" name="credit_limit" value="{{ old('credit_limit', isset($user) ? $user->credit_limit : 0) }}" class="form-control" placeholder="Enter Credit Limit">
                        @error('credit_limit')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Wallet Balance (Used)</label>
                        <input type="number" name="wallet_balance" value="{{ old('wallet_balance', isset($user) ? $user->wallet_balance : 0) }}" class="form-control" placeholder="Enter Current Balance">
                        <small class="text-muted">Amount currently used/owed.</small>
                        @error('wallet_balance')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                </div>

                @if(isset($user) && $user->getMeta('nominee_document'))
                        <div class="mt-2">
                            <a href="{{ url('storage/' . $user->getMeta('nominee_document')) }}" target="_blank" class="btn btn-sm btn-outline-primary">View Current Document</a>
                        </div>
                        @endif
                        @error('nominee_document') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>
                </div>
                @endif

                <!-- User Type Section -->
                <div class="row mb-4">
                    <div class="col-12">
                        <h6 class="text-primary border-bottom pb-2 mb-3">User Type</h6>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-bold">Select User Type</label>
                        <div class="d-flex flex-wrap gap-4">
                            @php
                            $fromLead = request()->has('lead') || request()->has('booking'); // detect if coming from lead conversion or booking
                            $userRole = isset($user) ? $user->roles->first()->name : ($fromLead ? 'customer' : '')
                            @endphp

                            @foreach($roles as $role)
                                @if(($fromLead && strtolower($role->name) !== 'customer') || 
                                    ($fromLeadConversion && strtolower($role->name) !== 'customer'))
                                    {{-- Hide all roles except Customer when from lead or editing lead-converted user --}}
                                    @continue
                                @endif

                                <div class="form-check">
                                    <input type="radio" class="form-check-input @error('role') is-invalid @enderror" 
                                        name="role" id="role-{{ $role->id }}" value="{{ $role->name }}" 
                                        {{ old('role', $userRole) === $role->name ? 'checked' : '' }} 
                                        {{ $fromLeadConversion ? 'disabled' : '' }}>
                                    <label class="form-check-label" for="role-{{ $role->id }}">
                                        {{ ucfirst($role->name) }}
                                    </label>
                                </div>
                            @endforeach

                            {{-- Add hidden input for disabled role field to ensure it gets submitted --}}
                            @if($fromLeadConversion)
                                <input type="hidden" name="role" value="{{ $userRole }}">
                            @endif

                            @error('role')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        @if($fromLeadConversion)
                        <div class="form-text text-muted">
                            User role cannot be changed for customers created from lead conversion.
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Profile Image Section -->
                <div class="row mb-4">
                    <div class="col-12">
                        <h6 class="text-primary border-bottom pb-2 mb-3">Profile Image (Optional)</h6>
                    </div>
                    <div class="col-12">
                        <label for="formFile" class="form-label fw-bold">Upload Profile Image</label>
                        <input type="file" id="formFile" name="avatar" class="form-control @error('avatar') is-invalid @enderror">
                        @error('avatar')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        @if(isset($user) && $user->getMeta('avatar'))
                        <div class="mt-2">
                            <img src="{{ url('public/storage/' . $user->getMeta('avatar')) }}" alt="Profile Image" class="img-thumbnail" width="100">
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="row">
                    <div class="col-12 d-flex justify-content-end">
                        <a href="{{ route('user.index') }}" class="btn btn-sm btn-secondary me-2">Cancel</a>
                        <button type="submit" class="btn btn-sm btn-primary @cannot(isset($user) ? 'edit-user' : 'create-user') disabled @endcannot" @cannot(isset($user) ? 'edit-user' : 'create-user' ) disabled @endcannot>
                            {{ isset($user) ? 'Update User' : 'Create User' }}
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
    document.getElementById('togglePassword').addEventListener('click', function() {
        const input = document.getElementById('password');
        input.setAttribute('type', input.type === 'password' ? 'text' : 'password');
        this.querySelector('i').classList.toggle('fa-eye');
        this.querySelector('i').classList.toggle('fa-eye-slash');
    });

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

        // Toggle Credit Wallet Section based on Role
        const creditWalletSection = document.getElementById('creditWalletSection');
        const roleInputs = document.querySelectorAll('input[name="role"]');

        function toggleCreditSection() {
            let isAgent = false;
            roleInputs.forEach(input => {
                if (input.checked && (input.value === 'insurance-agent' || input.value === 'insurance_agent')) {
                    isAgent = true;
                }
            });

            if (creditWalletSection) {
                if (isAgent) {
                    creditWalletSection.classList.remove('d-none');
                } else {
                    creditWalletSection.classList.add('d-none');
                }
            }
        }
        
        // Listen for role changes
        roleInputs.forEach(input => {
            input.addEventListener('change', toggleCreditSection);
        });
        
        // Initial check
        toggleCreditSection();

        // Initialize based on current selection
        toggleFields();

        // Hypothecation Field
        const hypothecationSelect = document.getElementById("hypothecationSelect");
        const hypothecationAmountField = document.getElementById("hypothecationAmountField");

        function toggleHypothecationAmount() {
            if (hypothecationSelect.value === "yes") {
                hypothecationAmountField.classList.remove("d-none");
            } else {
                hypothecationAmountField.classList.add("d-none");
            }
        }

        // Initial check on page load
        toggleHypothecationAmount();

        // Listen for changes
        hypothecationSelect.addEventListener("change", toggleHypothecationAmount);

    });

    function updateFinancierDetails(selected) {
        const roi = selected.getAttribute('data-roi');
        const irr = selected.getAttribute('data-irr');
        const hypothecation = selected.getAttribute('data-hypothecation');

        if (selected.value) {
            document.getElementById('showRoi').textContent = roi ? roi : '—';
            document.getElementById('showIrr').textContent = irr ? irr : '—';
            document.getElementById('showHypothecation').textContent = hypothecation ? hypothecation : '—';
            document.getElementById('financierDetails').style.display = 'block';
        } else {
            document.getElementById('financierDetails').style.display = 'none';
        }
    }

    const select = document.getElementById('financierSelect');

    // On change
    select.addEventListener('change', function() {
        updateFinancierDetails(this.options[this.selectedIndex]);
    });

    // On page load (check if already selected)
    window.addEventListener('DOMContentLoaded', function() {
        if (select.value) {
            updateFinancierDetails(select.options[select.selectedIndex]);
        }
    });



    // Vehicle Search Logic using Select2
    $(document).ready(function() {
        $('#chassis_no').select2({
            placeholder: 'Type to search Chassis No',
            allowClear: true,
            ajax: {
                url: '{{ route("api.vehicles.search") }}',
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    return {
                        term: params.term // search term
                    };
                },
                processResults: function (data) {
                    return {
                        results: $.map(data, function (item) {
                            return {
                                text: item.chassis_no + ' (' + item.model + ')',
                                id: item.chassis_no,
                                vehicle: item // Attach full vehicle object
                            }
                        })
                    };
                },
                cache: true
            },
            minimumInputLength: 0
        });

        // Event listener for selection
        $('#chassis_no').on('select2:select', function (e) {
            var data = e.params.data;
            var vehicle = data.vehicle;
            
            if (vehicle) {
                // Determine which object contains the data.
                // The API search returns top-level properties.
                // If using getByChassis from separate call, we'd fetch fresh.
                // Here we used the data attached to the result item.
                
                // Let's ensure we have valid fields to populate
                if ($('#engine_no').length) $('#engine_no').val(vehicle.engine_no);
                if ($('#ex_showroom_price').length) $('#ex_showroom_price').val(vehicle.exshowroom);
                if ($('#bike_model').length) $('#bike_model').val(vehicle.model);
            }
        });

        // Clear fields on clear
        $('#chassis_no').on('select2:clear', function (e) {
             if ($('#engine_no').length) $('#engine_no').val('');
             if ($('#ex_showroom_price').length) $('#ex_showroom_price').val('');
             if ($('#bike_model').length) $('#bike_model').val('');
        });
    });
</script>
@endpush