@extends('layouts.app')

@section('content')
<div class="container px-2">
    <div class="card p-0 rounded-2">
        <div class="p-2 d-flex justify-content-between align-items-center flex-wrap border-bottom">
            <span>Booking List</span>
            @can('create-booking')
            <a href="{{ route('booking.create.direct') }}" class="btn btn-sm btn-bg text-white" style="background: #3a7bd5;">
                <i class="fas fa-plus me-1"></i> Create Booking
            </a>
            @endcan
        </div>
        <div class="card-body px-0">
            
            <!-- Filters -->
            <ul class="nav nav-tabs px-3 mb-3 border-bottom-0" id="bookingFilters" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="all-tab" data-bs-toggle="tab" data-filter="all" type="button">
                        All Bookings <span class="badge bg-secondary ms-1">{{ $totalBookings }}</span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="new-tab" data-bs-toggle="tab" data-filter="new" type="button">
                        New Bookings <span class="badge bg-warning text-dark ms-1">{{ $newBookingsCount }}</span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="created-tab" data-bs-toggle="tab" data-filter="created" type="button">
                        Customer Created <span class="badge bg-success ms-1">{{ $customerCreatedCount }}</span>
                    </button>
                </li>
            </ul>
            
            <!-- Additional Filters -->
            <div class="px-3 mb-3">
                <div class="row g-2">
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">Booking Date</label>
                        <input type="date" id="filter_date" class="form-control form-control-sm">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">Commitment Date</label>
                        <input type="date" id="filter_commitment_date" class="form-control form-control-sm">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">Payment Mode</label>
                        <select id="filter_payment_mode" class="form-select form-select-sm">
                            <option value="">All</option>
                            <option value="Cash">Cash</option>
                            <option value="Online">Online</option>
                            <option value="Cheque">Cheque</option>
                        </select>
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <button id="clear_filters" class="btn btn-sm btn-secondary w-100">Clear Filters</button>
                    </div>
                </div>
            </div>

            <div class="table-responsive overflow-visible">
                <table id="bookingTable" class="table table-hover w-100" style="width:100%">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center font-weight-light">#</th>
                            <th class="text-center">Date</th>
                            <th class="text-center">Commitment Date</th>
                            <th class="text-center">Customer Name</th>
                            <th class="text-center">Review Amount</th>
                            {{-- <th class="text-center">Amount</th> --}}
                            {{-- <th class="text-center">Payment Mode</th> --}}
                            {{-- <th class="text-center">Receipt No</th> --}}
                            <th class="text-center">Status</th>
                            <th class="text-center">Action</th>
                            <th></th> <!-- column for responsive + button -->
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($bookings as $booking)
                        
                        @php
                            $lead = $booking->lead;
                            $customerCreated = false;
                            
                            if($lead) {
                                $customerCreated = $lead->getMeta('customer_created');
                            }
                            // Logic for walk-ins (assumed new/pending unless explicitly handled)

                            $filterClass = $customerCreated ? 'filter-created' : 'filter-new';
                        @endphp

                        <tr class="px-2 {{ $filterClass }}">
                            <td class="text-center align-middle">{{ $loop->iteration }}</td>
                            <td class="text-center align-middle" data-date="{{ \Carbon\Carbon::parse($booking->booking_date)->format('Y-m-d') }}">
                                {{ \Carbon\Carbon::parse($booking->booking_date)->format('d M, Y') }}
                            </td>
                            <td class="text-center align-middle" data-date="{{ $booking->commitment_date ? \Carbon\Carbon::parse($booking->commitment_date)->format('Y-m-d') : '' }}">
                                @if($booking->commitment_date)
                                    {{ \Carbon\Carbon::parse($booking->commitment_date)->format('d M, Y') }}
                                @else
                                    <span class="text-muted small">-</span>
                                @endif
                            </td>
                            <td class="text-center align-middle">
                                @if($booking->lead)
                                    <div class="d-flex flex-column align-items-center">
                                        <span class="fw-medium">{{ $booking->lead->name }}</span>
                                        <small class="text-muted">{{ $booking->lead->phone }}</small>
                                    </div>
                                @elseif($booking->getMeta('customer_name'))
                                    <div class="text-center">
                                        <div class="fw-medium">{{ $booking->getMeta('customer_name') }}</div>
                                        <div class="small text-muted">{{ $booking->getMeta('customer_phone') }}</div>
                                        <span class="badge bg-light text-dark border mt-1 px-1" style="font-size: 0.65rem;">Walk-in</span>
                                    </div>
                                @else
                                    <span class="text-danger">Lead Deleted</span>
                                @endif
                            </td>
                            <td class="text-center align-middle">
                                <div class="d-flex flex-column align-items-center">
                                    <span class="fw-bold text-success">₹{{ number_format($booking->amount, 2) }}</span>
                                    <small class="text-muted">{{ ucfirst($booking->payment_mode) }}</small>
                                    @if($booking->receipt_no)
                                    <small class="text-muted">Rcpt: {{ $booking->receipt_no }}</small>
                                    @endif
                                </div>
                            </td>
                            {{-- <td class="text-center align-middle">₹{{ number_format($booking->amount, 2) }}</td>
                            <td class="text-center align-middle">{{ ucfirst($booking->payment_mode) }}</td>
                            <td class="text-center align-middle">{{ $booking->receipt_no ?? '—' }}</td> --}}
                            <td class="text-center align-middle">
                                <span class="badge {{ $booking->status == 'confirmed' ? 'bg-success' : 'text-white' }}" style="{{ $booking->status != 'confirmed' ? 'background-color: #fd7e14;' : '' }}">
                                    {{ ucfirst($booking->status) }}
                                </span>
                            </td>
                            <td class="text-center align-middle">
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-primary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                        Action
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end p-2" style="min-width: 180px;">
                                        
                                        @if(!$customerCreated)
                                            <li class="mb-1">
                                                <a href="{{ route('user.create', ['booking' => $booking->uid]) }}" class="btn btn-sm btn-info w-100 text-white">
                                                    <i class="fas fa-user-plus me-2"></i> Create Customer
                                                </a>
                                            </li>
                                        @else
                                            <li class="mb-1">
                                                <button class="btn btn-sm btn-secondary w-100" disabled>
                                                    <i class="fas fa-check-circle me-2"></i> Customer Created
                                                </button>
                                            </li>
                                        @endif
                                    </ul>
                                </div>
                            </td>
                            <td class="text-center align-middle"></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('script')
<script>
    $(document).ready(function() {
        var table = $("#bookingTable").DataTable({
            responsive: {
                details: {
                    type: 'column',
                    target: -1,
                    display: $.fn.dataTable.Responsive.display.modal({
                        header: function (row) {
                            return `
                                <div class="ms-2 d-flex align-items-center">
                                    <h5 class="m-0 fw-semibold">Booking Details</h5>
                                </div>
                            `;
                        }
                    }),
                    renderer: function (api, rowIdx, columns) {
                        let data = $.map(columns, function (col) {
                            if (col.columnIndex === 0) return ''; 
                            if (col.columnIndex === 7) return ''; // Responsive
                            if (col.columnIndex === 6) return ''; // Action
                            
                            return `
                                <tr class="align-top">
                                    <td class="fw-semibold text-muted pb-3">${col.title}</td>
                                    <td class="text-dark pb-3">${col.data}</td>
                                </tr>
                            `;
                        }).join('');

                        return data
                            ? $('<div class="table-responsive p-2">')
                                .append('<table class="table table-sm table-borderless align-middle mb-0">' +
                                        '<tbody>' + data + '</tbody></table>')
                            : false;
                    }
                }
            },
            columnDefs: [
                { className: 'dtr-control', orderable: false, targets: -1 },
                { width: "5%", targets: 0 },   // Sl No
                { width: "15%", targets: 1 },  // Date
                { width: "15%", targets: 2 },  // Commitment Date
                { width: "20%", targets: 3 },  // Customer
                { width: "15%", targets: 4 },  // Review Amount
                { width: "10%", targets: 5 },  // Status
                { width: "10%", targets: 6 },  // Action (Corrected Index)
                { width: "5%", targets: 7 }    // Responsive
            ],
            dom: '<"dt-top px-2 d-flex flex-wrap justify-content-between align-items-center"<"dt-length"l><"dt-search"f>>t<"dt-bottom pt-2 pe-2 "p>',
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Search bookings...",
                lengthMenu: "_MENU_",
                zeroRecords: "No matching records found",
                emptyTable: "No bookings available",
                paginate: {
                    previous: "‹",
                    next: "›",
                }
            },
            order: [[0, 'asc']], 
            pageLength: 10,
            lengthMenu: [10, 25, 50, 100],
        });

        // Custom Filtering Function
        $.fn.dataTable.ext.search.push(
            function(settings, data, dataIndex) {
                // Tab Filter
                var activeTab = $('.nav-link.active').data('filter');
                if (activeTab === 'new' && !$(table.row(dataIndex).node()).hasClass('filter-new')) return false;
                if (activeTab === 'created' && !$(table.row(dataIndex).node()).hasClass('filter-created')) return false;

                // Date Filter (Column 1)
                var filterDate = $('#filter_date').val();
                if (filterDate) {
                    var rowDate = $(table.row(dataIndex).node()).find('td:eq(1)').data('date');
                    if (rowDate !== filterDate) return false;
                }

                // Commitment Date Filter (Column 2)
                var filterCommDate = $('#filter_commitment_date').val();
                if (filterCommDate) {
                    var rowCommDate = $(table.row(dataIndex).node()).find('td:eq(2)').data('date');
                    if (rowCommDate !== filterCommDate) return false;
                }

                // Payment Mode Filter (Inside Column 4 - Review Amount)
                // We need to check the raw data or text content. 
                // Since data[4] contains HTML, we might need to be careful.
                // However, data[] usually returns the rendered string if not configured otherwise.
                // Let's use the DOM element content for reliability or check the text.
                var filterPayment = $('#filter_payment_mode').val().toLowerCase();
                if (filterPayment) {
                     var rowPayment = $(table.row(dataIndex).node()).find('td:eq(4)').text().toLowerCase();
                     if (rowPayment.indexOf(filterPayment) === -1) return false;
                }

                return true;
            }
        );

        // Event Listeners for Filters
        $('button[data-bs-toggle="tab"]').on('shown.bs.tab', function (e) {
            table.draw();
        });

        $('#filter_date, #filter_commitment_date, #filter_payment_mode').on('change', function() {
            table.draw();
        });

        $('#clear_filters').on('click', function() {
            // Reset inputs
            $('#filter_date').val('');
            $('#filter_commitment_date').val('');
            $('#filter_payment_mode').val('');
            
            // Reset Tab to All (optional, user might want to keep tab but clear other filters)
            // Let's keep the tab as is, just clear the inputs.
            table.draw();
        });

        $(document).on('show.bs.modal', '.dtr-bs-modal', function () {
            $(this).addClass('d-flex align-items-center justify-content-center');
            $(this).find('.modal-dialog').removeClass('modal-dialog-scrollable')
                                        .addClass('m-0'); 
        });

        $(document).on('hidden.bs.modal', '.dtr-bs-modal', function () {
            $(this).remove();
        });
    });
</script>
@endpush
