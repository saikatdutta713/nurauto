@extends('layouts.app')

@section('content')
<div class="container pt-1">

    <div class="card p-0 shadow-sm rounded-2">
        <div class="px-4 py-2 border-bottom text-black">
            <h6 class="m-0">{{ isset($financier) ? 'Edit Financier' : 'Create Financier' }}</h6>
        </div>

        <div class="card-body p-4">
            <form action="{{ isset($financier) ? route('financier.update', $financier->uid) : route('financier.store') }}" method="POST">
                @csrf
                @if(isset($financier))
                @method('PUT')
                @endif

                <!-- Financier Info Section -->
                <div class="row mb-4">
                    <div class="col-12">
                        <h6 class="text-primary border-bottom pb-2 mb-3">Financier Info</h6>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="name" class="form-label fw-bold">Name*</label>
                        <input type="text" id="name" name="name" value="{{ old('name', isset($financier) ? $financier->name : '') }}" class="form-control @error('name') is-invalid @enderror" placeholder="Enter financier name">

                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="mobile" class="form-label fw-bold">Phone Number*</label>
                        <input type="text" id="mobile" name="mobile" value="{{ old('mobile', isset($financier) ? $financier->getMeta('phone') : '') }}" class="form-control @error('mobile') is-invalid @enderror" placeholder="Enter phone number">
                        @error('mobile')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="email" class="form-label fw-bold">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email', isset($financier) ? $financier->email : '') }}" class="form-control @error('email') is-invalid @enderror" placeholder="Enter email address">

                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <!-- Bank Manager Info Section -->
                <div class="row mb-4">
                    <div class="col-12">
                        <h6 class="text-primary border-bottom pb-2 mb-3">Bank Manager Info</h6>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="bank_manager_name" class="form-label fw-bold">Name*</label>
                        <input type="text" id="bank_manager_name" name="bank_manager_name" value="{{ old('bank_manager_name', isset($financier) ? $financier->getMeta('bank_manager_name') : '') }}" class="form-control @error('bank_manager_name') is-invalid @enderror" placeholder="Enter bank manager name">

                        @error('bank_manager_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="bank_manager_phone" class="form-label fw-bold">Phone Number*</label>
                        <input type="text" id="bank_manager_phone" name="bank_manager_phone" value="{{ old('bank_manager_phone', isset($financier) ? $financier->getMeta('bank_manager_phone') : '') }}" class="form-control @error('bank_manager_phone') is-invalid @enderror" placeholder="Enter bank manager phone number">


                        @error('bank_manager_phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="bank_manager_email" class="form-label fw-bold">Email</label>
                        <input type="email" id="bank_manager_email" name="bank_manager_email" value="{{ old('bank_manager_email', isset($financier) ? $financier->getMeta('bank_manager_email') : '') }}" class="form-control @error('bank_manager_email') is-invalid @enderror" placeholder="Enter bank manager email address">


                        @error('bank_manager_email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="row">
                    <div class="col-12 d-flex justify-content-end">
                        <a href="{{ route('financier.index') }}" class="btn btn-sm btn-secondary me-2">Cancel</a>
                        <button type="submit" class="btn btn-sm btn-primary">
                            {{ isset($financier) ? 'Update Financier' : 'Create Financier' }}
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection