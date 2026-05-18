<header class="sticky-top p-2 shadow-sm d-lg-none" style="background: #0a1733; color: white;">
    <div class="d-flex justify-content-between align-items-center">
        <div class="d-flex gap-2 align-items-center">
            <button class="btn btn-link text-white p-0 border-0 app-left-sidebar-toggler d-flex align-items-center justify-content-center" type="button" id="sidebarToggle" style="height: 40px; width: 40px; text-decoration: none;">
                <i class="fa-solid fa-bars fs-4"></i>
            </button>
            <div class="d-flex align-items-center gap-2 ms-1">
                <div class="bg-white rounded-circle d-flex align-items-center justify-content-center overflow-hidden" style="width: 32px; height: 32px;">
                    <img src="{{ asset(config('app.logo')) }}" alt="Logo" style="width: 100%; height: 100%; object-fit: contain;">
                </div>
                <span class="fw-bold fs-5">NURAUTO</span>
            </div>
        </div>

        <div class="d-flex gap-2 me-1 align-items-center">
            <!-- Mobile user info (visible only on mobile) -->
            <div class="mobile-user-info">
                @if($avatar = Auth::user()->getMeta('avatar'))
                <img src="{{ url('public/storage/' . $avatar) }}" alt="User" class="img-fluid rounded-circle" style="width:40px; height:40px; object-fit:cover; border: 2px solid white;">

                @else
                <img src="https://placehold.co/400x400/faf3e0/d72638/png?text={{ strtoupper(Auth::user()->name[0] ?? '?') }}" alt="User" class="img-fluid rounded-circle" style="width:40px; height:40px; object-fit:cover; border: 2px solid white;">
                @endif
            </div>

            <!-- Desktop profile dropdown (hidden on mobile, and now header hidden on desktop) -->
            <div class="profile-dropdown-container d-none">
                <ul class="navbar-nav flex-row align-items-center ms-auto">
                    <!-- User -->
                    <li class="nav-item dropdown">
                        <a class="nav-link p-0" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false" id="userDropdown">
                            <div class="avatar avatar-online">
                                <div class="user-menu d-flex align-items-center gap-2">
                                    @if($avatar = Auth::user()->getMeta('avatar'))
                                    <img src="{{ url('public/storage/' . $avatar) }}" alt="Avatar" class="avatar rounded-circle" style="width: 40px; height: 40px; object-fit: cover;">
                                    @else
                                    <img src="https://placehold.co/400x400/faf3e0/d72638/png?text={{ strtoupper(Auth::user()->name[0] ?? '?') }}" alt="Avatar" class="avatar rounded-circle" style="width: 40px; height: 40px; object-fit: cover;">
                                    @endif

                                    <div class="d-flex flex-column align-items-start justify-content-center small text-capitalize">
                                        <small class="fw-semibold">{{ Auth::user()->name ?? 'Unknown' }}</small>
                                        <small class="user-role -mt-2">
                                            <small>{{ implode(", ", Auth::user()?->roles?->pluck('name')->toArray() ??
                                                ['unknown']) }}</small>
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow-md rounded-4 p-3 profile-dropdown bg-light" id="profileDropdown">
                            <button type="button" class="btn-close position-absolute top-0 end-0 m-2" data-bs-dismiss="dropdown" style="transform: scale(0.75);" aria-label="Close"></button>
                            <li class="p-2 text-center mt-2">
                                <div class="d-flex align-items-center">
                                    <!-- Profile Image Column -->
                                    <div class="me-3 position-relative">
                                        @php
                                        $avatar = Auth::user()->getMeta('avatar');
                                        @endphp

                                        <img src="{{ $avatar ? url('public/storage/' . $avatar) : 'https://placehold.co/400x400/faf3e0/d72638/png?text='.urlencode(Auth::user()->name[0] ?? '?') }}" alt="{{ Auth::user()->name }}" class="rounded-circle" style="width: 50px; height: 50px; object-fit: cover;">

                                        <button type="button" class="btn btn-sm btn-primary rounded-circle position-absolute bottom-0 end-0 p-0" style="width: 20px; height: 20px; transform: translate(25%, 25%);" onclick="window.location.href='{{ route('user.profile.edit', Auth::user()->uid) }}?redirect={{ urlencode(request()->fullUrl()) }}'">
                                            <i class="fa-solid fa-pen fa-2xs"></i>
                                        </button>
                                    </div>
                                    <!-- Profile Details Column -->
                                    <div class="text-start">
                                        <h6 class="mb-0 fw-semibold">{{ Auth::user()->name ?? 'Unknown' }}</h6>
                                        <small class="d-block">{{ Auth::user()->email ?? 'Unknown' }}</small>
                                        <small>
                                            <small class="d-block" title="User Role">{{ implode(", ",
                                                Auth::user()?->roles?->pluck('name')->toArray() ?? ['unknown'])
                                                }}</small>
                                        </small>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <div class="dropdown-divider my-2"></div>
                            </li>
                            <li>
                                <a class="dropdown-item d-flex align-items-center py-1 text-muted" href="{{ route('user.account') }}">
                                    <i class="fa-solid fa-fw fa-user-circle me-2"></i> My Profile
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item d-flex align-items-center py-1 text-muted" href="#">
                                    <i class="fas fa-fw fa-question-circle me-2"></i> Help
                                </a>
                            </li>
                            <li>
                                <div class="dropdown-divider"></div>
                            </li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}" class="mb-0">
                                    @csrf
                                    <button type="submit" class="dropdown-item d-flex align-items-center py-1 text-muted">
                                        <i class="fa-solid fa-fw fa-sign-out-alt me-2"></i> Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                    <!--/ User -->
                </ul>
            </div>
        </div>
    </div>
</header>
