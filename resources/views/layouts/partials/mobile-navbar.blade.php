@php
    $active = [
        'dashboard' => request()->is('dashboard'),
        'transactions' => request()->is('lead*'),
        'broker' => request()->is('broker*'),
        'profile' => request()->is('account*'),
        'task' => request()->is('task*'),
    ];
@endphp

<nav class="bottom-nav d-lg-none">
    <a href="{{ route('dashboard') }}" class="bottom-nav-item {{ $active['dashboard'] ? 'active' : '' }}">
        <i class="fas fa-home"></i>
        <span>Dashboard</span>
    </a>
    <a href="{{ route('lead.index') }}" class="bottom-nav-item {{ $active['transactions'] ? 'active' : '' }}">
        <i class="fas fa-plug"></i>
        <span>Leads</span>
    </a>
    @if(Auth::user()->can('view-broker'))
        <a href="{{ route('broker.index') }}" class="bottom-nav-item {{ $active['broker'] ? 'active' : '' }}">
            <i class="fas fa-users"></i>
            <span>Brokers</span>
        </a>
    @else
        <a href="{{ route('task.index') }}" class="bottom-nav-item {{ $active['task'] ? 'active' : '' }}">
            <i class="fas fa-clipboard-list"></i>
            <span>Tasks</span>
        </a>
        
    @endif
    <a href="{{ route('user.account') }}" class="bottom-nav-item {{ $active['profile'] ? 'active' : '' }}">
        <i class="fas fa-user"></i>
        <span>Profile</span>
    </a>
</nav>