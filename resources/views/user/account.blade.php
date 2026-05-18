@extends('layouts.app')

@section('content')

<div class="w-100">
    <div>
        <div class="profile-header">
            {{-- Avatar initials --}}
            <div class="profile-avatar d-flex align-items-center justify-content-center rounded-circle overflow-hidden"
                style="width:120px; height:120px;">
                @if($avatar = Auth::user()->getMeta('avatar'))
                <img src="{{ url('public/storage/' . $avatar) }}" alt="Profile" class="img-fluid w-100 h-100 object-fit-cover object-top">

                @else
                <span class="fw-bold fs-2 text-white">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </span>
                @endif
            </div>
        </div>

        <div class="profile-content">
            {{-- Name & role --}}
            <h1 class="profile-name text-capitalize">{{ Auth::user()->name }}</h1>
            <div class="profile-title text-uppercase">{{ Auth::user()->roles->pluck('name')->first() ?? 'Customer' }}</div>

            <div class="profile-meta mt-2">
                <span>Joined {{ Auth::user()->created_at->format('F Y') }}</span>
                <span class="connected-badge">Active</span>
            </div>

            <div class="profile-grid">
                <div class="profile-section">
                    <h5 class="section-title">ABOUT</h5>
                    <div class="about-section-grid">
                        <div class="about-column">
                            <div class="info-item">
                                <div class="info-icon"><i class="fas fa-envelope"></i></div>
                                <div>
                                    <div class="info-label">Email</div>
                                    <div class="info-value">{{ Auth::user()->email }}</div>
                                </div>
                            </div>
                            <div class="info-item">
                                <div class="info-icon"><i class="fas fa-user-tag"></i></div>
                                <div>
                                    <div class="info-label">Role</div>
                                    <div class="info-value">{{ Auth::user()->roles->pluck('name')->first() ?? 'Customer' }}</div>
                                </div>
                            </div>
                        </div>

                        <div class="about-column">
                            <div class="info-item">
                                <div class="info-icon"><i class="fas fa-phone"></i></div>
                                <div>
                                    <div class="info-label">Contact</div>
                                    <div class="info-value">{{ Auth::user()->getMeta('phone') ?? 'Not Provided' }}</div>
                                </div>
                            </div>
                            <div class="info-item">
                                <div class="info-icon"><i class="fas fa-globe"></i></div>
                                <div>
                                    <div class="info-label">Pincode</div>
                                    <div class="info-value">{{ Auth::user()->getMeta('pincode') ?? 'Not Provided' }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Right side --}}
                <div class="groups-section">
                    {{-- <div class="profile-section">
                        <h3 class="section-title">GROUPS</h3>
                        <div class="badge-group">
                            <span class="group-badge"><i class="fas fa-users"></i> Backend Developer</span>
                            <span class="group-badge"><i class="fas fa-users"></i> React Developer</span>
                        </div>
                    </div> --}}

                    <div class="action-buttons">
                        {{-- Edit --}}
                        <button class="btn btn-edit" onclick="window.location.href='{{ route('user.profile.edit', Auth::user()->uid) }}'">
                            <i class="fas fa-edit me-2"></i> Edit Profile
                        </button>
                        {{-- Logout --}}
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-logout">
                                <i class="fas fa-sign-out-alt me-2"></i> Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection