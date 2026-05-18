@extends('layouts.app')

@section('content')
<div class="container pt-1">
    {{-- <h5 class="page-title mb-3">{{ isset($user) ? 'Edit User' : 'User Creation' }}</h5> --}}

    <div class="card p-0 shadow-sm rounded-2">
        <div class="px-4 py-2 border-bottom text-black">
            <h6 class="m-0">{{ isset($user) ? 'Edit User' : 'Create User' }}</h6>
        </div>

        <div class="card-body p-4">
            <form action="{{ isset($user) ? route('user.profile.update', $user->uid) : route('user.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @if(isset($user))
                @method('PUT')
                @endif

                @if(!empty($redirect))
                <input type="hidden" name="redirect" value="{{ $redirect }}">
                @endif

                <!-- User Info Section -->
                <div class="row mb-4">
                    <div class="col-12">
                        <h6 class="text-primary border-bottom pb-2 mb-3">User Info</h6>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="fullname" class="form-label fw-bold">Full Name*</label>
                        <input type="text" id="fullname" name="name" value="{{ old('name', $user->name ?? '') }}" class="form-control @error('name') is-invalid @enderror" placeholder="Enter full name">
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
                        <input type="tel" id="phone" name="phone" value="{{ old('phone', isset($user) ? $user->getMeta('phone') : '') }}" class="form-control @error('phone') is-invalid @enderror" placeholder="Enter your phone number">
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

                <!-- User Type Section -->
                @if(auth()->user()?->roles?->pluck('name')->contains('admin'))
                <!-- Only show for admin users -->
                <div class="row mb-4">
                    <div class="col-12">
                        <h6 class="text-primary border-bottom pb-2 mb-3">User Type</h6>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-bold">Select User Type</label>
                        <div class="d-flex flex-wrap gap-4">
                            @foreach($roles as $role)
                            <div class="form-check">
                                <input type="radio" class="form-check-input @error('role') is-invalid @enderror" name="role" id="role-{{ $role->id }}" value="{{ $role->name }}" {{ old('role', isset($user) ? $user->roles->first()->name : '') === $role->name ? 'checked' : '' }}>
                                <label class="form-check-label" for="role-{{ $role->id }}">
                                    {{ ucfirst($role->name) }}
                                </label>
                            </div>
                            @endforeach
                            @error('role')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
                @endif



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

</script>
@endpush
