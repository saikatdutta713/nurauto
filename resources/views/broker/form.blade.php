@extends('layouts.app')

@section('content')
<div class="container px-2">
    <div class="card p-0 rounded-2 shadow-sm">
        <!-- Header -->
        <div class="p-2 d-flex justify-content-between align-items-center flex-wrap border-bottom">
            <h6 class="m-0">{{ isset($broker) ? 'Edit Broker' : 'Broker Creation' }}</h6>
            <div>
                <a href="{{ route('broker.index') }}" class="btn btn-sm btn-secondary me-2">
                    <i class="fas fa-arrow-left me-1"></i> Back
                </a>
            </div>
        </div>

        <!-- Body -->
        <div class="card-body p-3">
            <form action="{{ isset($broker) ? route('broker.update', $broker->uid) : route('broker.store') }}" method="POST">
                @csrf
                @if(isset($broker))
                @method('PUT')
                @endif

                <!-- Broker Info -->
                <div class="row mb-4">
                    <div class="col-12">
                        <h6 class="text-primary border-bottom pb-2 mb-3">Broker Info</h6>
                    </div>

                    <!-- Name -->
                    <div class="col-md-6 mb-3">
                        <label for="name" class="form-label fw-semibold">Name*</label>
                        <input type="text" name="name" id="name" value="{{ old('name', $broker->name ?? '') }}" class="form-control @error('name') is-invalid @enderror" placeholder="Enter broker name">
                        @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Phone -->
                    <div class="col-md-6 mb-3">
                        <label for="phone" class="form-label fw-semibold">Phone*</label>
                        <input type="text" name="phone" id="phone" value="{{ old('phone', $broker->phone ?? '') }}" class="form-control @error('phone') is-invalid @enderror" placeholder="Enter phone number">
                        @error('phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Pincode -->
                    <div class="col-md-4 mb-3">
                        <label for="pincode" class="form-label fw-semibold">Pincode</label>
                        <input type="text" name="pincode" id="pincode" value="{{ old('pincode', isset($broker) ? $broker->getMeta('pincode') : '') }}" class="form-control @error('pincode') is-invalid @enderror" placeholder="Enter pincode">
                        @error('pincode')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Gram Panchayat -->
                    <div class="col-md-4 mb-3">
                        <label for="gram_panchayat" class="form-label fw-semibold">Gram Panchayat</label>
                        <select name="gram_panchayat" id="gram_panchayat" class="form-select @error('gram_panchayat') is-invalid @enderror">
                            <option value="">Select Gram Panchayat</option>
                            @php
                            $options = [
                            'Batika-Boinchee',
                            'Belun-Damasin',
                            'Berala-Konchmali',
                            'Haral-Daspur',
                            'Ilosova-Daspur',
                            'Itachuna-Khanyan',
                            'Jamgram-Mondalal',
                            'Jamna',
                            'Jayar-Dwarbasini',
                            'Khirkundi-Namajgram-Niala',
                            'Panchghora-Toregram',
                            'Pandua',
                            'Rameswarpur-Gopalnagar',
                            'Sarai-Tinna',
                            'Sikhara-Champta',
                            'Simlagarh-Vitasin'
                            ];
                            $selected = old('gram_panchayat', isset($broker) ? $broker->getMeta('gram_panchayat') : '');
                            @endphp

                            @foreach($options as $option)
                            <option value="{{ $option }}" {{ $selected == $option ? 'selected' : '' }}>
                                {{ $option }}
                            </option>
                            @endforeach
                        </select>

                        @error('gram_panchayat')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Area -->
                    <div class="col-md-4 mb-3">
                        <label for="area" class="form-label fw-semibold">Area</label>
                        <input type="text" name="area" id="area" value="{{ old('area', isset($broker) ? $broker->getMeta('area') : '') }}" class="form-control @error('area') is-invalid @enderror" placeholder="Enter area">
                        @error('area')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Additional Address -->
                    <div class="col-md-12 mb-3">
                        <label for="additional_address" class="form-label fw-semibold">Additional Address</label>
                        <textarea name="additional_address" id="additional_address" rows="3" class="form-control @error('additional_address') is-invalid @enderror" placeholder="Enter additional address">{{ old('additional_address', isset($broker) ? $broker->getMeta('additional_address') : '') }}</textarea>
                        @error('additional_address')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Bank Details -->
                <div class="row mb-4">
                    <div class="col-12">
                        <h6 class="text-primary border-bottom pb-2 mb-3">Bank Details</h6>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="bank_name" class="form-label fw-semibold">Bank Name</label>
                        <input type="text" name="bank_name" id="bank_name" value="{{ old('bank_name', isset($broker) ? $broker->getMeta('bank_name') : '') }}" class="form-control @error('bank_name') is-invalid @enderror" placeholder="Enter bank name">
                        @error('bank_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="account_number" class="form-label fw-semibold">Account Number</label>
                        <input type="text" name="account_number" id="account_number" value="{{ old('account_number', isset($broker) ? $broker->getMeta('account_number') : '') }}" class="form-control @error('account_number') is-invalid @enderror" placeholder="Enter account number">
                        @error('account_number')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="ifsc_code" class="form-label fw-semibold">IFSC Code</label>
                        <input type="text" name="ifsc_code" id="ifsc_code" value="{{ old('ifsc_code', isset($broker) ? $broker->getMeta('ifsc_code') : '') }}" class="form-control @error('ifsc_code') is-invalid @enderror" placeholder="Enter IFSC code">
                        @error('ifsc_code')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="branch_name" class="form-label fw-semibold">Branch Name</label>
                        <input type="text" name="branch_name" id="branch_name" value="{{ old('branch_name', isset($broker) ? $broker->getMeta('branch_name') : '') }}" class="form-control @error('branch_name') is-invalid @enderror" placeholder="Enter branch name">
                        @error('branch_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="upi_id" class="form-label fw-semibold">UPI ID</label>
                        <input type="text" name="upi_id" id="upi_id" value="{{ old('upi_id', isset($broker) ? $broker->getMeta('upi_id') : '') }}" class="form-control @error('upi_id') is-invalid @enderror" placeholder="e.g. user@upi">
                        @error('upi_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="row mt-4">
                    <div class="col-12 d-flex justify-content-end">
                        <a href="{{ route('broker.index') }}" class="btn btn-sm btn-secondary me-2">Cancel</a>
                        <button type="submit" class="btn btn-sm btn-primary @cannot(isset($broker) ? 'edit-broker' : 'create-broker') disabled @endcannot" @cannot(isset($broker) ? 'edit-broker' : 'create-broker' ) disabled @endcannot>
                            {{ isset($broker) ? 'Update Broker' : 'Create Broker' }}
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
