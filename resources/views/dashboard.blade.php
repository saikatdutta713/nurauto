@extends('layouts.app')

@section('content')
<div class="dashboard px-3">
    @php
    $isSalesman = auth()->user()->hasRole('salesman');
    $isCustomer = auth()->user()->hasRole('customer');

    // Override stats for salesman to show only their own data
    if ($isSalesman) {
        $totalLeads = $userTotalLeads;
        $hotLeads = $userHotLeads;
        $coldLeads = $userColdLeads;
        $dealCancel = $userDealCancel;
        $otherLeads = $userOtherLeads;
        $hotPercentage = $userHotPercentage;
        $coldPercentage = $userColdPercentage;
        $dealCancelPercentage = $userDealCancelPercentage;
        $otherLeadsPercentage = $userOtherLeadsPercentage;
    }
    @endphp

    {{-- IF customer show only name and email --}}
    @if($isCustomer)
    <div class="main-content">
        <div class="card p-3 shadow-sm rounded-2 mb-3">
            <h6 class="fw-bold mb-2">Customer Info</h6>
            <p class="m-0"><strong>Name:</strong> {{ Auth::user()->name }}</p>
            <p class="m-0"><strong>Email:</strong> {{ Auth::user()->email }}</p>
        </div>
    </div>
    @else
    <div class="main-content">
        <!-- Stats Cards -->
        <div class="mb-4">
            <h3 class="fw-bold mb-1">Lead Performance Overview</h3>
            <p class="text-muted text-sm">Real-time metrics for your lead management pipeline.</p>
        </div>

        <!-- Stats Cards -->
        <div class="stats-cards">
            <!-- Total Leads -->
            @can('view-card-total-leads')
            <div class="card stat-card border-top-blue cursor-pointer" onclick="window.location.href='{{ route('lead.index') }}'">
                <h6 class="stat-label">TOTAL LEADS</h6>
                <h2 class="stat-value">{{ $totalLeads }}</h2>
                <div class="stat-icon icon-blue">
                    <i class="fas fa-users"></i>
                </div>
            </div>
            @endcan
            
            <!-- Today's Leads -->
            @can('view-card-today-leads')
            <div class="card stat-card border-top-warning cursor-pointer" onclick="window.location.href='{{ route('lead.index') }}'">
                <h6 class="stat-label">TODAY'S LEADS</h6>
                <h2 class="stat-value">{{ $todayTotalLeads }}</h2>
                <div class="stat-icon icon-warning">
                    <i class="fas fa-calendar-day"></i>
                </div>
            </div>
            @endcan

            <!-- Today's New Leads -->
            @can('view-card-today-new-leads')
            <div class="card stat-card border-top-yellow cursor-pointer"
                onclick="window.location.href='{{ route('lead.today-new-leads') }}'">
                <h6 class="stat-label">TODAY'S NEW LEADS</h6>
                <h2 class="stat-value">{{ $todayNewLeads }}</h2>
                <div class="stat-icon icon-yellow">
                    <i class="fas fa-user-plus"></i>
                </div>
            </div>
            @endcan

            <!-- Today's Followup -->
            @can('view-card-today-followup')
            <div class="card stat-card border-top-orange cursor-pointer"
                onclick="window.location.href='{{ route('lead.today-followups') }}'">
                <h6 class="stat-label">TODAY'S FOLLOWUP</h6>
                <h2 class="stat-value">{{ $todayFollowups->count() }}</h2>
                <div class="stat-icon icon-orange">
                    <i class="fas fa-phone"></i>
                </div>
            </div>
            @endcan

            <!-- Hot Leads -->
            @can('view-card-hot-leads')
            <div class="card stat-card border-top-red cursor-pointer" onclick="window.location.href='{{ route('lead.index') }}'">
                <h6 class="stat-label">HOT LEADS</h6>
                <h2 class="stat-value">{{ $hotPercentage }}%</h2>
                <div class="stat-icon icon-red">
                    <i class="fas fa-fire"></i>
                </div>
            </div>
            @endcan

            <!-- Cold Leads -->
            @can('view-card-cold-leads')
            <div class="card stat-card border-top-cyan cursor-pointer" onclick="window.location.href='{{ route('lead.index') }}'">
                <h6 class="stat-label">COLD LEADS</h6>
                <h2 class="stat-value">{{ $coldPercentage }}%</h2>
                <div class="stat-icon icon-cyan">
                    <i class="fas fa-snowflake"></i>
                </div>
            </div>
            @endcan

            <!-- Deal Final -->
            @can('view-card-deal-final')
            <div class="card stat-card border-top-green cursor-pointer" onclick="window.location.href='{{ route('lead.index') }}'">
                <h6 class="stat-label">DEAL FINAL</h6>
                <h2 class="stat-value">{{ $todayDealFinals->count() }}</h2>
                <div class="stat-icon icon-green">
                    <i class="fas fa-handshake"></i>
                </div>
            </div>
            @endcan

            <!-- Deal Cancel -->
            @can('view-card-deal-cancel')
            <div class="card stat-card border-top-danger cursor-pointer" onclick="window.location.href='{{ route('lead.index') }}'">
                <h6 class="stat-label">DEAL CANCEL</h6>
                <h2 class="stat-value">{{ $todayDealCancels->count() }}</h2>
                <div class="stat-icon icon-danger">
                    <i class="fas fa-times-circle"></i>
                </div>
            </div>
            @endcan

            <!-- Today's Tasks -->
            @can('view-card-today-tasks')
            <div class="card stat-card border-top-purple cursor-pointer" onclick="window.location.href='{{ route('task.index') }}'">
                <h6 class="stat-label">TODAY'S TASKS</h6>
                <h2 class="stat-value">{{ $todayTotalTasks }}</h2>
                <div class="stat-icon icon-purple">
                    <i class="fas fa-tasks"></i>
                </div>
            </div>
            @endcan

            <!-- Aged Stock Alert -->
            @can('view-card-aged-stock')
            <div class="card stat-card border-top-danger cursor-pointer" onclick="window.location.href='{{ route('vehicle.index') }}'">
                <h6 class="stat-label">AGED STOCK (>90 Days)</h6>
                <h2 class="stat-value">{{ $agedVehiclesCount }}</h2>
                <div class="stat-icon icon-danger">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
            </div>
            @endcan

        </div>

        <!-- Charts Row -->
        <div class="row mb-4">
            <!-- Leads Rate Overview -->
            @can('view-chart-leads-rate')
            <div class="col-lg-6 mb-4 mb-lg-0">
                <div class="card chart-card h-100 p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="fw-bold m-0">Leads Rate Overview</h5>
                        <i class="fas fa-chart-pie text-muted"></i>
                    </div>
                    
                    <div class="row align-items-center h-100">
                        <!-- Chart -->
                        <div class="col-md-5">
                            <div class="position-relative chart-wrapper">
                                <canvas id="leadsRateChart"></canvas>
                            </div>
                        </div>
                        
                        <!-- Legend -->
                        <div class="col-md-7 mt-4 mt-md-0">
                            <div class="vstack gap-3">
                                <!-- Hot -->
                                <div class="stat-list-item">
                                    <div class="d-flex align-items-center">
                                        <span class="dot-indicator" style="background-color: #dc3545;"></span>
                                        <span class="fw-semibold ms-2">Hot</span>
                                    </div>
                                    <div class="text-end">
                                        <span class="fw-bold">{{ $hotPercentage }}%</span>
                                        <span class="text-muted small ms-1">({{ $hotLeads }} leads)</span>
                                    </div>
                                </div>
                                
                                <!-- Cold -->
                                <div class="stat-list-item">
                                    <div class="d-flex align-items-center">
                                        <span class="dot-indicator" style="background-color: #17a2b8;"></span>
                                        <span class="fw-semibold ms-2">Cold</span>
                                    </div>
                                    <div class="text-end">
                                        <span class="fw-bold">{{ $coldPercentage }}%</span>
                                        <span class="text-muted small ms-1">({{ $coldLeads }} leads)</span>
                                    </div>
                                </div>
                                
                                <!-- Deal Cancel -->
                                <div class="stat-list-item">
                                    <div class="d-flex align-items-center">
                                        <span class="dot-indicator" style="background-color: #ffc107;"></span>
                                        <span class="fw-semibold ms-2">Deal Cancel</span>
                                    </div>
                                    <div class="text-end">
                                        <span class="fw-bold">{{ $dealCancelPercentage }}%</span>
                                        <span class="text-muted small ms-1">({{ $dealCancel }} leads)</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endcan

            <!-- Lead Stage Distribution -->
            @can('view-chart-lead-stage')
            <div class="col-lg-6">
                <div class="card chart-card h-100 p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="fw-bold m-0">Lead Stage Distribution</h5>
                        <i class="fas fa-chart-pie text-muted"></i>
                    </div>

                    <div class="row align-items-center h-100">
                        <!-- Chart -->
                        <div class="col-md-5">
                            <div class="position-relative chart-wrapper">
                                <canvas id="leadStageChart"></canvas>
                                <div class="center-text">
                                    <h4 class="mb-0 fw-bold">{{ $totalLeads }}</h4>
                                    <small class="text-muted">LEADS</small>
                                </div>
                            </div>
                        </div>

                        <!-- Legend -->
                        <div class="col-md-7 mt-4 mt-md-0">
                            <div class="vstack gap-3 scrollable-stats-list" style="max-height: 300px; overflow-y: auto; padding-right: 5px;">
                                @php
                                $leadCounts = array_combine($chartData['labels'], $chartData['data']);
                                $backgroundColors = [
                                    'New' => '#0d6efd', 
                                    'Next Followup' => '#ffc107', 
                                    'Deal Final' => '#198754',
                                    'Deal Cancel' => '#dc3545', 
                                    'Not Interested' => '#6c757d', 
                                    'Followup' => '#fd7e14',
                                    'Not Work' => '#20c997', 
                                    'Overdue' => '#d63384',
                                    'Call Not Connected' => '#6f42c1'
                                ];
                                @endphp

                                @foreach($chartData['labels'] as $label)
                                <div class="stat-list-item">
                                    <div class="d-flex align-items-center">
                                        <span class="dot-indicator" style="background-color: {{ $backgroundColors[$label] ?? '#cccccc' }};"></span>
                                        <span class="fw-semibold ms-2 text-truncate" style="max-width: 120px;" title="{{ $label }}">{{ $label }}</span>
                                    </div>
                                    <div class="fw-bold">{{ $leadCounts[$label] ?? 0 }}</div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endcan
        </div>

        <!-- Today's Leads Report -->
        @can('view-lead-report')
        <div class="card leads-report-card border-0 shadow-sm rounded-lg mb-4">
            <!-- Header -->
            <div class="card-header bg-white border-bottom-0 pt-3 pb-3 px-4 d-flex justify-content-between align-items-center" style="border-top-left-radius: 0.5rem; border-top-right-radius: 0.5rem;">
                <h5 class="fw-bold mb-0 text-dark">Today's Leads Report</h5>
                <div class="d-flex align-items-center gap-3">
                    <span class="text-muted small">{{ date('M d, Y') }}</span>
                    <i class="fas fa-filter text-muted cursor-pointer"></i>
                </div>
            </div>

            <div class="card-body px-0 pt-0">
                <!-- Desktop Table -->
                <div class="table-responsive d-none d-md-block">
                    <table class="table custom-table align-middle mb-0">
                        <thead class="bg-white border-bottom">
                            <tr>
                                <th class="ps-4 text-primary" style="width: 50px;">#</th>
                                <th class="text-uppercase text-muted small fw-bold" style="width: 30%;">LEAD TYPE</th>
                                <th class="text-uppercase text-muted small fw-bold text-center">NUMBERS</th>
                                <th class="text-uppercase text-muted small fw-bold text-end pe-4">ACTION</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="ps-4 text-primary fw-bold">1</td>
                                <td class="fw-bold fs-6">OVER DUE</td>
                                <td class="text-center">
                                    <span class="badge rounded-pill bg-danger-subtle text-danger px-4 py-2">{{ $todayOverdueCount }}</span>
                                </td>
                                <td class="text-end pe-4">
                                    <button class="btn btn-dark-blue btn-sm px-4 fw-bold" onclick="window.location.href='{{ url('/lead/today/overdues') }}'">VIEW</button>
                                </td>
                            </tr>
                            <tr>
                                <td class="ps-4 text-primary fw-bold">2</td>
                                <td class="fw-bold fs-6">DEAL FINAL</td>
                                <td class="text-center">
                                    <span class="badge rounded-pill bg-success-subtle text-success px-4 py-2">{{ $todayDealFinals->count() }}</span>
                                </td>
                                <td class="text-end pe-4">
                                    <button class="btn btn-dark-blue btn-sm px-4 fw-bold" onclick="window.location.href='{{ url('/lead-by-status/deal_final') }}'">VIEW</button>
                                </td>
                            </tr>
                            <tr>
                                <td class="ps-4 text-primary fw-bold">3</td>
                                <td class="fw-bold fs-6">DEAL CANCEL</td>
                                <td class="text-center">
                                    <span class="badge rounded-pill bg-info-subtle text-info px-4 py-2">{{ $todayDealCancels->count() }}</span>
                                </td>
                                <td class="text-end pe-4">
                                    <button class="btn btn-dark-blue btn-sm px-4 fw-bold" onclick="window.location.href='{{ url('/lead-by-status/deal_cancel') }}'">VIEW</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Mobile Cards -->
                <div class="mobile-leads-cards px-3 d-md-none">
                    <div class="lead-card mb-3 p-3 chart-card">
                        <div class="d-flex justify-content-between align-items-center mb-2 border-bottom pb-2">
                            <span class="text-primary fw-bold">#1</span>
                            <span class="badge rounded-pill bg-danger-subtle text-danger">{{ $todayOverdueCount }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted small fw-bold">TYPE</span>
                            <span class="fw-bold">OVER DUE</span>
                        </div>
                        <button class="btn btn-dark-blue btn-sm w-100 fw-bold" onclick="window.location.href='{{ url('/lead/today/overdues') }}'">VIEW</button>
                    </div>

                    <div class="lead-card mb-3 p-3 chart-card">
                        <div class="d-flex justify-content-between align-items-center mb-2 border-bottom pb-2">
                            <span class="text-primary fw-bold">#2</span>
                            <span class="badge rounded-pill bg-success-subtle text-success">{{ $todayDealFinals->count() }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted small fw-bold">TYPE</span>
                            <span class="fw-bold">DEAL FINAL</span>
                        </div>
                        <button class="btn btn-dark-blue btn-sm w-100 fw-bold" onclick="window.location.href='{{ url('/lead-by-status/deal_final') }}'">VIEW</button>
                    </div>

                    <div class="lead-card mb-3 p-3 chart-card">
                        <div class="d-flex justify-content-between align-items-center mb-2 border-bottom pb-2">
                            <span class="text-primary fw-bold">#3</span>
                            <span class="badge rounded-pill bg-info-subtle text-info">{{ $todayDealCancels->count() }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted small fw-bold">TYPE</span>
                            <span class="fw-bold">DEAL CANCEL</span>
                        </div>
                        <button class="btn btn-dark-blue btn-sm w-100 fw-bold" onclick="window.location.href='{{ url('/lead-by-status/deal_cancel') }}'">VIEW</button>
                    </div>
                </div>
            </div>
        </div>
        @endcan

    </div>
    @endif
</div>

<script>
    const hotCount = {{ $hotLeads }};
    const coldCount = {{ $coldLeads }};
    const notWorkCount = {{ $dealCancel }};
    const otherCount = {{ $otherLeads }};

    document.addEventListener('DOMContentLoaded', function() {
        @can('view-chart-leads-rate')
        const ctx = document.getElementById('leadsRateChart').getContext('2d');
        const leadsRateChart = new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: [
                    `Hot (${hotCount})`,
                    `Cold (${coldCount})`,
                    `Deal Cancel (${notWorkCount})`,
                ],
                datasets: [{
                    data: [hotCount, coldCount, notWorkCount],
                    backgroundColor: ['#dc3545', '#17a2b8', '#ffc107'],
                    borderWidth: 0,
                    hoverOffset: 12
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '70%',
                plugins: {
                    legend: { display: false }
                }
            }
        });

        window.addEventListener('resize', function() {
            leadsRateChart.update();
        });
        @endcan

        @can('view-chart-lead-stage')
        const leadStageCtx = document.getElementById('leadStageChart').getContext('2d');
        new Chart(leadStageCtx, {
            type: 'doughnut',
            data: {
                labels: @json($chartData['labels']),
                datasets: [{
                    label: 'Leads',
                    data: @json($chartData['data']),
                    backgroundColor: [
                        '#0d6efd',
                        '#ffc107',
                        '#198754',
                        '#dc3545',
                        '#6c757d',
                        '#fd7e14',
                        '#20c997',
                        '#d63384',
                        '#6f42c1'
                    ],
                    borderWidth: 0,
                    hoverOffset: 12
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '70%',
                plugins: {
                    legend: { display: false }
                }
            }
        });
        @endcan
    });
</script>

@endsection