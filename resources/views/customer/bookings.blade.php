@extends('layouts.app')

@section('content')
<div class="container px-2">
    <div class="card p-0 rounded-2 shadow-sm">

        <!-- Header -->
        <div class="p-3 d-flex justify-content-between align-items-center flex-wrap border-bottom" style="background:white; color:black;">
            <h5 class="m-0">My Bookings</h5>
        </div>

        <!-- DATE FILTER -->
        <form method="GET" class="d-flex gap-2 px-3 mt-3 mb-2">
            <input type="date"
                   name="filter_date"
                   class="form-control"
                   value="{{ request('filter_date') }}">

            <button type="submit" class="btn btn-primary">Filter</button>

            @if(request('filter_date'))
                <a href="{{ url()->current() }}" class="btn btn-secondary">Reset</a>
            @endif
        </form>

        <div class="card-body px-0">
            @if($bookings->isEmpty())
                <div class="alert alert-info text-center m-3">You have no bookings yet.</div>
            @else
                <div class="table-responsive overflow-visible">
                    <table id="bookingTable" class="table table-hover w-100 align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Bike</th>
                                <th>Service Date</th>
                                <th>Time Slot</th>
                                <th>Total Cost</th>
                                <th>Services</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($bookings as $index => $booking)
                            <tr>
                                <td>{{ $index + 1 }}</td>

                                <td>
                                    <strong>{{ $booking->bike->bike_name ?? '' }}</strong><br>
                                    <small class="text-muted">{{ $booking->bike->bike_model ?? '' }}</small>
                                </td>

                                <td>{{ \Carbon\Carbon::parse($booking->service_date)->format('d M, Y') }}</td>
                                <td>{{ $booking->time_slot }}</td>
                                <td class="fw-bold text-success">₹{{ $booking->total_cost }}</td>

                                <td>
                                    <button class="btn btn-sm" style="background:#0d1b61; color:white;"
                                            data-bs-toggle="modal" data-bs-target="#servicesModal{{ $index }}">
                                        View Services
                                    </button>
                                </td>

                                <td>
                                    @php
                                        $statusColors = [
                                            'Requested' => 'bg-secondary text-white',
                                            'Confirmed' => 'bg-primary text-white',
                                            'Service Start' => 'bg-warning text-dark',
                                            'Service Done' => 'bg-success text-white',
                                            'Handed Over' => 'bg-info text-dark',
                                        ];
                                    @endphp

                                    <span class="badge {{ $statusColors[$booking->status] ?? 'bg-secondary text-white' }}">
                                        {{ $booking->status }}
                                    </span>
                                </td>

                                <td>
                                    @if($booking->status === 'Handed Over')
                                        <a href="{{ route('customer.downloadInvoice', $booking->id) }}" 
                                           class="btn btn-sm mt-1"
                                           style="background:#0d1b61; color:white; border-radius:6px;">
                                           <i class="bi bi-download me-1"></i> Download Invoice
                                        </a>
                                    @endif
                                </td>
                            </tr>

                            <!-- Services Modal -->
                            <div class="modal fade" id="servicesModal{{ $index }}" tabindex="-1">
                                <div class="modal-dialog modal-dialog-centered modal-lg">
                                    <div class="modal-content rounded-3 shadow">
                                        <div class="modal-header text-white" style="background-color:#0d1b61;">
                                            <h5 class="modal-title">Services</h5>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                        </div>

                                        <div class="modal-body">
                                            @if(!empty($booking->services))
                                                <div class="d-flex flex-wrap gap-2">
                                                    @foreach($booking->services as $srv)
                                                        <span class="badge border rounded-pill px-3 py-2"
                                                              style="background-color:#eaf0ff; color:#0d1b61; border-color:#0d1b61;">
                                                            {{ $allServices[$srv] ?? '' }}
                                                        </span>
                                                    @endforeach
                                                </div>
                                            @else
                                                <p class="text-muted">No services available.</p>
                                            @endif
                                        </div>

                                        <div class="modal-footer">
                                            <button type="button" class="btn" style="background-color:#0d1b61; color:#fff;" data-bs-dismiss="modal">
                                                Close
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection



@push('script')
<script>
$(document).ready(function() {
    $("#bookingTable").DataTable({
        responsive: true,
        pageLength: 10,
        lengthMenu: [10, 25, 50, 100],
        language: {
            searchPlaceholder: "Search bookings...",
            zeroRecords: "No matching bookings found",
        }
    });
});
</script>
@endpush
