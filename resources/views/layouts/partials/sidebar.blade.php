<aside class="sidebar" id="appSidebar">
    <!-- Brand -->
    <div class="sidebar-header">
        <div class="brand">
            <div class="brand-icon">
                <img src="{{ asset(config('app.logo')) }}" alt="Logo" style="width: 100%; height: 100%; object-fit: contain;">
            </div>
            <span class="brand-name">{{ config('app.name') }}</span>
        </div>
    </div>

    <!-- Menu -->
    <ul class="sidebar-menu">

        {{-- ================= For Customer Role ================= --}}
        @if(Auth::user()->hasRole('customer'))
            <li>
                <a href="{{ route('customer.dashboard') }}" class="menu-link {{ Request::routeIs('customer.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-home"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li>
                <a href="{{ route('customer.mybike') }}" class="menu-link {{ Route::is('customer.mybike') ? 'active' : '' }}">
                    <i class="fas fa-motorcycle"></i>
                    <span>My Bike</span>
                </a>
            </li>
            <li>
                <a href="{{ route('customer.service') }}" class="menu-link {{ Route::is('customer.service') ? 'active' : '' }}">
                    <i class="fas fa-tools"></i>
                    <span>Service</span>
                </a>
            </li>
            <li>
                <a href="{{ route('customer.bookings') }}" class="menu-link {{ Route::is('customer.bookings') ? 'active' : '' }}">
                    <i class="fas fa-calendar-check"></i>
                    <span>My Bookings</span>
                </a>
            </li>
        @else
        {{-- ================= For Other Roles (Admin/Manager/CRE/Salesman) ================= --}}

            <li>
                <a href="{{ url('/') }}" class="menu-link {{ Route::is('dashboard') ? 'active' : '' }}">
                    <i class="fas fa-home"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            {{-- Task Management --}}
            @can('view-task')
            <li>
                <a href="{{ route('task.index') }}" class="menu-link {{ Route::is('task.index') ? 'active' : '' }}">
                    <i class="fas fa-tasks"></i>
                    <span>Task Management</span>
                </a>
            </li>
            @endcan

            {{-- Booking List --}}
            {{-- Booking Management --}}
            @can('view-booking-list')
            <li class="menu-group">
                <a data-bs-toggle="collapse" href="#bookingMenu" class="menu-link {{ Route::is('booking.*') ? 'active' : 'collapsed' }}" aria-expanded="{{ Route::is('booking.*') ? 'true' : 'false' }}">
                    <i class="fas fa-fw fa-book-open"></i>
                    <span>Booking</span>
                    <i class="fas fa-chevron-down ms-auto arrow"></i>
                </a>
                <ul class="submenu collapse {{ Route::is('booking.*') ? 'show' : '' }}" id="bookingMenu">
                    <li>
                        <a href="{{ route('booking.index') }}" class="{{ Route::is('booking.index') ? 'active-dot' : '' }}">
                            Booking List
                        </a>
                    </li>
                    
                    @can('collect-booking-money')
                    <li>
                        <a href="{{ route('booking.money-collection') }}" class="{{ Route::is('booking.money-collection') ? 'active-dot' : '' }}">
                            Money Collection
                        </a>
                    </li>
                    @endcan
                </ul>
            </li>
            @endcan

            {{-- Brokers --}}
            @can('view-broker')
            <li class="menu-group">
                <a data-bs-toggle="collapse" href="#brokersMenu" class="menu-link {{ Route::is('broker.*') ? 'active' : 'collapsed' }}" aria-expanded="{{ Route::is('broker.*') ? 'true' : 'false' }}">
                    <i class="fas fa-users"></i>
                    <span>Brokers</span>
                    <i class="fas fa-chevron-down ms-auto arrow"></i>
                </a>
                <ul class="submenu collapse {{ Route::is('broker.*') ? 'show' : '' }}" id="brokersMenu">
                    <li><a href="{{ route('broker.index') }}" class="{{ Route::is('broker.index') ? 'active-dot' : '' }}">All Brokers</a></li>
                    
                    @can('view-broker-by-user')
                    <li><a href="{{ route('broker.broker-by-user') }}" class="{{ Route::is('broker.broker-by-user') ? 'active-dot' : '' }}">Broker By User</a></li>
                    @endcan

                    @can('view-broker-work')
                    <li><a href="{{ route('broker.works.index') }}" class="{{ Route::is('broker.works.index') ? 'active-dot' : '' }}">Broker Work</a></li>
                    @endcan

                    @can('view-all-broker-commissions')
                    <li><a href="{{ route('broker.commission.all') }}" class="{{ Route::is('broker.commission.all') ? 'active-dot' : '' }}">All Commissions</a></li>
                    @endcan

                    @can('approve-broker-commission')
                    <li><a href="{{ route('broker.commission.pending') }}" class="{{ Route::is('broker.commission.pending') ? 'active-dot' : '' }}">Commission Approvals</a></li>
                    @endcan
                </ul>
            </li>
            @endcan


            {{-- Dealers --}}
            @can('view-dealer')
            <li>
                <a href="{{ route('dealer.index') }}" class="menu-link {{ Route::is('dealer.*') ? 'active' : '' }}">
                    <i class="fas fa-handshake"></i> <span>Dealers</span>
                </a>
            </li>
            @endcan

            {{-- Leads --}}
            @can('view-lead')
            <li class="menu-group">
                <a data-bs-toggle="collapse" href="#leadsMenu" class="menu-link {{ Route::is('lead.*') && !Route::is('lead.conversions') ? 'active' : 'collapsed' }}" aria-expanded="{{ Route::is('lead.*') && !Route::is('lead.conversions') ? 'true' : 'false' }}">
                    <i class="fas fa-bolt"></i>
                    <span>Leads</span>
                    <i class="fas fa-chevron-down ms-auto arrow"></i>
                </a>
                <ul class="submenu collapse {{ Route::is('lead.*') && !Route::is('lead.conversions') ? 'show' : '' }}" id="leadsMenu">
                    <li><a href="{{ route('lead.index') }}" class="{{ Route::is('lead.index') ? 'active-dot' : '' }}">All Leads</a></li>

                    @can('view-today-new-leads')
                    <li><a href="{{ route('lead.today-new-leads') }}" class="{{ Route::is('lead.today-new-leads') ? 'active-dot' : '' }}">Today's New Leads</a></li>
                    @endcan

                    @can('view-today-followups')
                    <li><a href="{{ route('lead.today-followups') }}" class="{{ Route::is('lead.today-followups') ? 'active-dot' : '' }}">Today's Followups</a></li>
                    @endcan

                    @can('view-overdue-leads')
                    <li><a href="{{ route('lead.today-overdues') }}" class="{{ Route::is('lead.today-overdues') ? 'active-dot' : '' }}">Overdue Followups</a></li>
                    @endcan

                    @can('lead-by-user')
                    <li><a href="{{ route('lead.lead-by-user') }}" class="{{ Route::is('lead.lead-by-user') ? 'active-dot' : '' }}">Lead By User</a></li>
                    @endcan

                    @can('lead-by-status')
                    <li><a href="{{ route('lead.lead-by-status') }}" class="{{ Route::is('lead.lead-by-status') ? 'active-dot' : '' }}">Lead By Status</a></li>
                    @endcan

                    @can('transfer-lead')
                    <li><a href="{{ route('lead.lead-transfer-list') }}" class="{{ Route::is('lead.lead-transfer-list') ? 'active-dot' : '' }}">Transfer Lead</a></li>
                    @endcan
                </ul>
            </li>
            @endcan

            {{-- Lead Customers --}}
            @can('view-lead-customers')
            <li>
                <a href="{{ route('lead.conversions') }}" class="menu-link {{ Route::is('lead.conversions') ? 'active' : '' }}">
                    <i class="fas fa-user-check"></i>
                    <span>Lead Customers</span>
                </a>
            </li>
            @endcan

            {{-- Users (Permissions) --}}
            @can('view-user')
            <li class="menu-group">
                <a data-bs-toggle="collapse" href="#usersMenu" class="menu-link {{ Route::is('user.*') || Route::is('roles.*') ? 'active' : 'collapsed' }}" aria-expanded="{{ Route::is('user.*') || Route::is('roles.*') ? 'true' : 'false' }}">
                    <i class="fas fa-user"></i>
                    <span>Users</span>
                    <i class="fas fa-chevron-down ms-auto arrow"></i>
                </a>
                <ul class="submenu collapse {{ Route::is('user.*') || Route::is('roles.*') ? 'show' : '' }}" id="usersMenu">
                    <li><a href="{{ route('user.index') }}" class="{{ Route::is('user.index') ? 'active-dot' : '' }}">All Users</a></li>
                    
                    @can('manage-roles')
                    <li><a href="{{ route('roles.index') }}" class="{{ Route::is('roles.*') ? 'active-dot' : '' }}">Roles & Permissions</a></li>
                    @endcan

                    @role('admin')
                    <li><a href="{{ route('activity-logs.index') }}" class="{{ Route::is('activity-logs.*') ? 'active-dot' : '' }}">Activity Logs</a></li>
                    @endrole

                    @can('view-customers')
                    <li><a href="{{ route('user.user-by-customers') }}" class="{{ Route::is('user.user-by-customers') ? 'active-dot' : '' }}">Customers</a></li>
                    @endcan

                    @can('view-non-customers')
                    <li><a href="{{ route('user.non-customers') }}" class="{{ Route::is('user.non-customers') ? 'active-dot' : '' }}">Non Customers</a></li>
                    @endcan

                    @can('view-financier')
                    <li><a href="{{ route('financier.index') }}" class="{{ Route::is('financier.index') ? 'active-dot' : '' }}">Financiers</a></li>
                    @endcan

                    @can('view-backoffice')
                    <li>
                        <a href="{{ route('user.backoffice') }}" class="{{ Route::is('user.backoffice') ? 'active-dot' : '' }}">
                            Backoffice
                        </a>
                    </li>
                    @endcan

                    @can('view-accountant')
                    <li>
                        <a href="{{ route('user.accountant') }}" class="{{ Route::is('user.accountant') ? 'active-dot' : '' }}">
                            Accountant
                        </a>
                    </li>
                    @endcan

                    @can('view-insurance-agent')
                    <li>
                        <a href="{{ route('user.insurance-agent') }}" class="{{ Route::is('user.insurance-agent') ? 'active-dot' : '' }}">
                            Insurance Agent
                        </a>
                    </li>
                    @endcan

                    @role('admin')
                    <li>
                        <a href="{{ route('user.rto-agent') }}" class="{{ Route::is('user.rto-agent') ? 'active-dot' : '' }}">
                            RTO Agent
                        </a>
                    </li>
                    @endrole
                </ul>
            </li>
            @endcan

            {{-- Vehicle --}}
            @canany(['view-vehicle', 'view-sold-vehicle', 'view-vehicle-stock'])
            <li class="menu-group">
                <a data-bs-toggle="collapse" href="#vehicleMenu" class="menu-link {{ Route::is('vehicle.*') || Route::is('vehicle-stock.*') ? 'active' : 'collapsed' }}" aria-expanded="{{ Route::is('vehicle.*') || Route::is('vehicle-stock.*') ? 'true' : 'false' }}">
                    <i class="fas fa-car"></i>
                    <span>Vehicle</span>
                    <i class="fas fa-chevron-down ms-auto arrow"></i>
                </a>
                <ul class="submenu collapse {{ Route::is('vehicle.*') || Route::is('vehicle-stock.*') ? 'show' : '' }}" id="vehicleMenu">
                    @can('view-vehicle')
                    <li>
                        <a href="{{ route('vehicle.index') }}" class="{{ Route::is('vehicle.index') ? 'active-dot' : '' }}">
                            Stock Vehicles
                        </a>
                    </li>
                    @endcan
                    @can('view-sold-vehicle')
                    <li>
                        <a href="{{ route('vehicle.sold') }}" class="{{ Route::is('vehicle.sold') ? 'active-dot' : '' }}">
                            Sold Vehicles
                        </a>
                    </li>
                    @endcan
                    @can('view-vehicle-stock')
                    <li>
                        <a href="{{ route('vehicle-stock.index') }}" class="{{ Route::is('vehicle-stock.index') ? 'active-dot' : '' }}">
                            Master Stock Management
                        </a>
                    </li>
                    @endcan
                </ul>
            </li>
            @endcanany

            {{-- Service Requests --}}
            @can('view-service-request')
            <li>
                <a href="{{ route('service.requests') }}" class="menu-link {{ Route::is('service.requests') ? 'active' : '' }}">
                    <i class="fas fa-tools"></i>
                    <span>Service Requests</span>
                </a>
            </li>
            @endcan

            {{-- Workflow Management --}}
            
            {{-- Backoffice: Converted Customers --}}
            @can('view-converted-customers')
            <li>
                <a href="{{ route('lead.converted-customers') }}" class="menu-link {{ Route::is('lead.converted-customers') ? 'active' : '' }}">
                    <i class="fas fa-tasks"></i> <span>Workflow Management</span>
                </a>
            </li>
            @endcan

            {{-- Accountant: Dealer Payments --}}
            @can('view-dealer-payments')
            <li class="menu-group">
                <a data-bs-toggle="collapse" href="#accountantMenu" class="menu-link {{ Route::is('accountant.*') ? 'active' : 'collapsed' }}" aria-expanded="{{ Route::is('accountant.*') ? 'true' : 'false' }}">
                    <i class="fas fa-file-invoice-dollar"></i>
                    <span>Finance & Accounts</span>
                    <i class="fas fa-chevron-down ms-auto arrow"></i>
                </a>
                <ul class="submenu collapse {{ Route::is('accountant.*') ? 'show' : '' }}" id="accountantMenu">
                    <li>
                        <a href="{{ route('accountant.dealer-payments') }}" class="{{ Route::is('accountant.dealer-payments') ? 'active-dot' : '' }}">
                            Dealer Payments
                        </a>
                    </li>
                    @can('view-finance-disbursements')
                    <li>
                        <a href="{{ route('accountant.finance-disbursements') }}" class="{{ Route::is('accountant.finance-disbursements') ? 'active-dot' : '' }}">
                            Finance Disbursements
                        </a>
                    </li>
                    @endcan
                    <li>
                        <a href="{{ route('accountant.registration-payments') }}" class="{{ Route::is('accountant.registration-payments') ? 'active-dot' : '' }}">
                            Registration Payments
                        </a>
                    </li>
                </ul>
            </li>
            @endcan
            
            @role('admin')
            <li>
                <a href="{{ route('admin.payment.approvals') }}" class="menu-link {{ Route::is('admin.payment.*') ? 'active' : '' }}">
                    <i class="fas fa-money-check-alt"></i> <span>Payment Approvals</span>
                </a>
            </li>
            @endrole

            {{-- Insurance Agent: Dashboard --}}
            @can('view-insurance-dashboard')
            <li>
                <a href="{{ route('insurance.dashboard') }}" class="menu-link {{ Route::is('insurance.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-shield-alt"></i> <span>Insurance Dashboard</span>
                </a>
            </li>
            @endcan

            {{-- RTO Agent: Dashboard --}}
            @can('view-rto-dashboard')
            <li>
                <a href="{{ route('rto.dashboard') }}" class="menu-link {{ Route::is('rto.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-id-card"></i> <span>RTO Dashboard</span>
                </a>
            </li>
            @endcan

            {{-- Financier: Dashboard --}}
            @can('view-financier-dashboard')
            <li>
                <a href="{{ route('financier.dashboard') }}" class="menu-link {{ Route::is('financier.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-money-bill-wave"></i> <span>Financier Dashboard</span>
                </a>
            </li>
            @endcan

        @endif
    </ul>

    <!-- Sidebar Bottom -->
    <div style="background: #0a1733;">
        <div class="sidebar-footer">
            <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&color=7F9CF5&background=EBF4FF" alt="{{ Auth::user()->name }}">
            <div class="user-info">
                <span onclick="window.location.href='{{ url('/account') }}'" class="text-white text-decoration-none" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-container="body" title="Go to Profile" style="cursor: pointer;">
                    <strong style="text-transform: capitalize;">{{ Auth::user()->name }}</strong>
                </span>
                <small>{{ ucfirst(Auth::user()->getRoleNames()->first()) }}</small>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="text-white-50 hover-text-white bg-transparent border-0 p-0" title="Log Out" style="color: #cbd5e1;">
                    <i class="fas fa-sign-out-alt"></i>
                </button>
            </form>
        </div>
        <div class="text-center p-2 border-top border-white-10 text-white-50" style="font-size: 11px;">
            © 2025 Design by <strong>DigitakeWeb</strong>
        </div>
    </div>
</aside>
