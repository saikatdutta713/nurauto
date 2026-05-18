@extends('layouts.app')

@section('content')
<div class="container py-4">

    {{-- Dashboard Stats --}}
    <div class="stats-cards d-flex flex-wrap gap-4">

        {{-- Total Bikes --}}
        <div class="card stat-card cursor-pointer" onclick=" ">
            <h3>Total Bikes</h3>
            <h2>{{ $bikes->count() }}</h2>
            <div class="icon" style="background: rgba(0, 123, 255, 0.1); color: #007bff;">
                <i class="fas fa-motorcycle"></i>
            </div>
        </div>

        {{-- Total Bookings --}}
        <div class="card stat-card cursor-pointer"  >
            <h3>Total Bookings</h3>
            <h2>{{ $serviceBookings->count() }}</h2>
            <div class="icon" style="background: rgba(40, 167, 69, 0.1); color: #28a745;">
                <i class="fas fa-calendar-check"></i>
            </div>
        </div>

        {{-- Upcoming Bookings --}}
        <div class="card stat-card cursor-pointer" onclick="window.location.href=''">
            <h3>Upcoming Bookings</h3>
            <h2>{{ $upcomingBookings }}</h2>
            <div class="icon" style="background: rgba(255, 193, 7, 0.1); color: #ffc107;">
                <i class="fas fa-clock"></i>
            </div>
        </div>

        {{-- Total Spent --}}
        <div class="card stat-card cursor-pointer" onclick="window.location.href=''">
            <h3>Total Spent</h3>
            <h2>₹{{ $totalSpent }}</h2>
            <div class="icon" style="background: rgba(220, 53, 69, 0.1); color: #dc3545;">
                <i class="fas fa-dollar-sign"></i>
            </div>
        </div>

    </div>

    <!-- CSS -->
    <style>
    .stats-cards {
        display: flex;
        flex-wrap: wrap;
        gap: 1rem;
    }

    .stat-card {
        flex: 1 1 220px;
        background: #fff;
        border-radius: 12px;
        padding: 20px;
        position: relative;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        transition: transform 0.2s, box-shadow 0.2s;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 6px 20px rgba(0,0,0,0.1);
    }

    .stat-card h3 {
        font-size: 14px;
        font-weight: 500;
        color: #6c757d;
        margin-bottom: 8px;
    }

    .stat-card h2 {
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 15px;
    }

    .stat-card .icon {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 22px;
    }
    </style>

    {{-- Charts --}}
  <div class="row g-4 mt-3">
    <div class="col-12 col-lg-6">
        <div class="card shadow-sm p-3 h-100">
            <h5 class="fw-semibold mb-3"><i class="fas fa-chart-line me-2"></i> Monthly Bookings</h5>
            <canvas id="bookingsChart" style="height:300px;"></canvas>
        </div>
    </div>

    <div class="col-12 col-lg-6">
        <div class="card shadow-sm p-3 h-100">
            <h5 class="fw-semibold mb-3"><i class="fas fa-chart-pie me-2"></i> Services Distribution</h5>
            <canvas id="servicesChart" style="height:300px;"></canvas>
        </div>
    </div>
</div>


    {{-- Bikes List --}}
    <div class="card shadow-sm mt-4">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5>Your Bikes</h5>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Bike Name</th>
                            <th>Category</th>
                            <th>Model</th>
                            <th>CC</th>
                            <th>Added On</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($bikes as $bike)
                        <tr>
                            <td>{{ $bike->bike_name }}</td>
                            <td>{{ $bike->bike_category }}</td>
                            <td>{{ $bike->bike_model }}</td>
                            <td>{{ $bike->bike_cc }}</td>
                            <td>{{ $bike->created_at->format('d M Y') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Add Bike Modal --}}
    <div class="modal fade" id="addBikeModal" tabindex="-1" aria-labelledby="addBikeModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST" action="{{ route('customer.storeBike') }}">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="addBikeModalLabel">Add Bike</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Bike Name</label>
                            <input type="text" name="bike_name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Bike Category</label>
                            <select name="bike_category" class="form-control" required>
                                <option value="">-- Select --</option>
                                <option value="Scooter">Scooter</option>
                                <option value="Cruiser">Cruiser</option>
                                <option value="Normal">Normal</option>
                                <option value="Sports">Sports</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Bike Model</label>
                            <input type="text" name="bike_model" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Bike CC</label>
                            <input type="number" name="bike_cc" class="form-control" min="100" max="2000" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Add Bike</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>

{{-- Charts Scripts --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const bookingsCtx = document.getElementById('bookingsChart').getContext('2d');
    const servicesCtx = document.getElementById('servicesChart').getContext('2d');

    const bookingsChart = new Chart(bookingsCtx, {
        type: 'line',
        data: {
            labels: {!! json_encode($monthlyLabels) !!},
            datasets: [{
                label: 'Bookings',
                data: {!! json_encode($monthlyData) !!},
                borderColor: '#0d6efd',
                backgroundColor: 'rgba(13, 110, 253, 0.2)',
                tension: 0.3,
                fill: true,
                pointRadius: 5
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } }
        }
    });

    const servicesChart = new Chart(servicesCtx, {
        type: 'doughnut',
        data: {
            labels: {!! json_encode($servicesLabels) !!},
            datasets: [{
                data: {!! json_encode($servicesData) !!},
                backgroundColor: ['#0d6efd', '#198754', '#ffc107', '#dc3545', '#6c757d'],
                hoverOffset: 10
            }]
        },
        options: { responsive: true }
    });
</script>
@endsection
