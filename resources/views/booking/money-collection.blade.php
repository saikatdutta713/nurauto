@extends('layouts.app')

@section('content')
<div class="container px-2">
    <div class="card p-0 rounded-2">
        <div class="p-2 d-flex justify-content-between align-items-center flex-wrap border-bottom">
            <span>Money Collection (Pending Cash Bookings)</span>
        </div>
        <div class="card-body px-0">
            @if(session('status'))
                <div class="alert alert-{{ session('status')['type'] }} mx-3">
                    {{ session('status')['message'] }}
                </div>
            @endif

            <!-- Filters -->
            <div class="px-3 mb-3 mt-3">
                <div class="row g-2">
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">Booking Date</label>
                        <input type="date" id="filter_date" class="form-control form-control-sm">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">Collected By</label>
                        <input type="text" id="filter_collected_by" class="form-control form-control-sm" placeholder="Search User...">
                    </div>
                    <div class="col-md-3 offset-md-3 d-flex align-items-end">
                        <button id="clear_filters" class="btn btn-sm btn-secondary w-100">Clear Filters</button>
                    </div>
                </div>
            </div>

            <div class="table-responsive overflow-visible">
                <table id="moneyCollectionTable" class="table table-hover w-100" style="width:100%">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center font-weight-light">#</th>
                            <th class="text-center">Date</th>
                            <th class="text-center">Customer Name</th>
                            <th class="text-center">Amount</th>
                            <th class="text-center">Collected By</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($bookings as $booking)
                        <tr class="px-2">
                            <td class="text-center align-middle">{{ $loop->iteration }}</td>
                            <td class="text-center align-middle" data-date="{{ \Carbon\Carbon::parse($booking->booking_date)->format('Y-m-d') }}">
                                {{ \Carbon\Carbon::parse($booking->booking_date)->format('d M, Y') }}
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
                                        <span class="badge bg-light text-dark border mt-1" style="font-size: 0.65rem;">Walk-in</span>
                                    </div>
                                @else
                                    <span class="text-danger">Unknown</span>
                                @endif
                            </td>
                            <td class="text-center align-middle">
                                <div class="d-flex flex-column align-items-center">
                                    <span class="fw-bold text-success">₹{{ number_format($booking->amount, 2) }}</span>
                                    <small class="text-muted">Cash</small>
                                </div>
                            </td>
                            <td class="text-center align-middle">
                                @php
                                    $creator = \App\Models\User::find($booking->created_by);
                                @endphp
                                {{ $creator ? $creator->name : 'Unknown' }}
                            </td>
                            <td class="text-center align-middle">
                                <span class="badge bg-warning text-dark">Pending</span>
                            </td>
                            <td class="text-center align-middle">
                                <button type="button" class="btn btn-sm btn-success" onclick="confirmCollection('{{ $booking->uid }}', '{{ $booking->amount }}')">
                                    <i class="fas fa-check-circle me-1"></i> Confirm
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Confirmation Form (Hidden) -->
<form id="confirmPaymentForm" action="{{ route('booking.confirm-payment') }}" method="POST" style="display: none;">
    @csrf
    <input type="hidden" name="booking_uid" id="booking_uid_input">
    <input type="hidden" name="receipt_no" id="receipt_no_input">
</form>

@endsection

@push('script')
<script>
    $(document).ready(function() {
        var table = $('#moneyCollectionTable').DataTable({
            responsive: true,
            dom: '<"dt-top px-2 d-flex flex-wrap justify-content-between align-items-center"<"dt-length"l><"dt-search"f>>t<"dt-bottom pt-2 pe-2 "p>',
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Search...",
                lengthMenu: "_MENU_",
                zeroRecords: "No pending records found",
                emptyTable: "No pending cash collections.",
                paginate: {
                    previous: "‹",
                    next: "›",
                }
            },
            pageLength: 10,
            columnDefs: [
                { width: "5%", targets: 0 },
                { width: "15%", targets: 1 },
                { width: "20%", targets: 2 },
                { width: "15%", targets: 3 },
                { width: "15%", targets: 4 },
                { width: "10%", targets: 5 },
                { width: "20%", targets: 6 }
            ]
        });

         // Custom Filtering Function
        $.fn.dataTable.ext.search.push(
            function(settings, data, dataIndex) {
                // Date Filter
                var filterDate = $('#filter_date').val();
                if (filterDate) {
                    var rowDate = $(table.row(dataIndex).node()).find('td:eq(1)').data('date');
                    if (rowDate !== filterDate) return false;
                }

                // Collected By Filter
                 var filterUser = $('#filter_collected_by').val().toLowerCase();
                if (filterUser) {
                     var rowUser = $(table.row(dataIndex).node()).find('td:eq(4)').text().toLowerCase();
                     if (rowUser.indexOf(filterUser) === -1) return false;
                }

                return true;
            }
        );

        $('#filter_date, #filter_collected_by').on('change keyup', function() {
            table.draw();
        });

        $('#clear_filters').on('click', function() {
            $('#filter_date').val('');
            $('#filter_collected_by').val('');
            table.draw();
        });
    });

    function confirmCollection(uid, amount) {
        Swal.fire({
            title: '<h5 class="fw-bold m-0 text-start">Confirm Payment Collection</h5>',
            html: `
                <div class="text-start mt-4">
                    <div class="alert alert-light border-0 bg-light d-flex align-items-center mb-3 rounded-3 p-3">
                        <div class="bg-white p-2 rounded-circle shadow-sm me-3 d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
                            <i class="fas fa-coins text-warning fs-5"></i>
                        </div>
                        <div>
                            <small class="text-muted d-block text-uppercase fw-bold" style="font-size: 0.65rem; letter-spacing: 0.5px;">Amount to Collect</small>
                            <span class="fs-4 fw-bold text-dark">₹${amount}</span>
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small text-muted fw-bold mb-3">Receipt Number <span class="fw-normal text-muted">(Optional)</span></label>
                        <input type="text" id="swal_receipt_no" class="form-control bg-light border-0" style="font-size: 0.9rem;" placeholder="e.g. RCP-001">
                    </div>
                </div>
            `,
            showCloseButton: true,
            showCancelButton: true,
            focusConfirm: false,
            confirmButtonText: '<i class="fas fa-check me-1"></i> Confirm Received',
            cancelButtonText: 'Cancel',
            customClass: {
                popup: 'rounded-4 border-0 shadow-lg p-3',
                header: 'border-bottom pb-2 mx-2',
                confirmButton: 'btn btn-success rounded-3 px-4 fw-medium',
                cancelButton: 'btn btn-light text-muted rounded-3 px-4 fw-medium border',
                actions: 'd-flex gap-2 justify-content-end w-100 pt-2 pe-4'
            },
            buttonsStyling: false,
            preConfirm: () => {
                return document.getElementById('swal_receipt_no').value;
            }
        }).then((result) => {
            if (result.isConfirmed) {
                const receiptNo = result.value;
                document.getElementById('booking_uid_input').value = uid;
                document.getElementById('receipt_no_input').value = receiptNo;
                document.getElementById('confirmPaymentForm').submit();
            }
        });
    }
</script>
@endpush
