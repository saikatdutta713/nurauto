@extends('layouts.app')

@section('content')
<div class="container pt-1">
    <div class="card p-0 shadow-sm rounded-2">
        <div class="px-4 py-2 border-bottom text-black">
            <h6 class="m-0">{{ isset($dealer) ? 'Edit Dealer' : 'Create Dealer' }}</h6>
        </div>

        <div class="card-body p-4">
            <form action="{{ isset($dealer) ? route('dealer.update', $dealer->uid) : route('dealer.store') }}" method="POST">
                @csrf
                @if(isset($dealer))
                @method('PUT')
                @endif

                <div class="row mb-4">
                    <div class="col-12">
                        <h6 class="text-primary border-bottom pb-2 mb-3">Dealer Info</h6>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="name" class="form-label fw-bold">Name*</label>
                        <input type="text" id="name" name="name" value="{{ old('name', isset($dealer) ? $dealer->name : '') }}" class="form-control @error('name') is-invalid @enderror" placeholder="Enter dealer name" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="phone" class="form-label fw-bold">Phone Number*</label>
                        <input type="text" id="phone" name="phone" value="{{ old('phone', isset($dealer) ? $dealer->phone : '') }}" class="form-control @error('phone') is-invalid @enderror" placeholder="Enter phone number" required>
                        @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="email" class="form-label fw-bold">Email*</label>
                        <input type="email" id="email" name="email" value="{{ old('email', isset($dealer) ? $dealer->email : '') }}" class="form-control @error('email') is-invalid @enderror" placeholder="Enter email address" required>
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-12 d-flex justify-content-end">
                        <a href="{{ route('dealer.index') }}" class="btn btn-sm btn-secondary me-2">Cancel</a>
                        <button type="submit" class="btn btn-sm btn-primary">
                            {{ isset($dealer) ? 'Update Dealer' : 'Create Dealer' }}
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
