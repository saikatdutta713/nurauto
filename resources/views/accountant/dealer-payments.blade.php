@extends('layouts.app')

@section('content')
<div class="container px-2">
    <div class="card p-0 rounded-2">
        <div class="p-2 d-flex justify-content-between align-items-center flex-wrap border-bottom">
            <span class="fw-bold">Pending Dealer Payments</span>
        </div>
        <div class="card-body px-0">
            <div class="table-responsive">
                <table class="table table-hover w-100" id="dealerPaymentTable">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Customer Name</th>
                            <th>Bike Model</th>
                            <th>Chassis No</th>
                            <th>Status</th>
                            <th>Action</th>
                            <th></th> <!-- Responsive Column -->
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($customers as $customer)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $customer->name }} <br><small class="text-muted">{{ $customer->phone }}</small></td>
                            <td>{{ $customer->getMeta('bike_model') ?? '-' }}</td>
                            <td>{{ $customer->getMeta('chassis_no') ?? '-' }}</td>
                            <td>
                                @php $status = $customer->getMeta('dealer_payment_status'); @endphp
                                @if($status === 'paid')
                                    <span class="badge bg-success">Paid</span>
                                @else
                                    <span class="badge bg-warning text-dark">{{ ucfirst($status) }}</span>
                                @endif
                            </td>
                            <td>
                                @if($status !== 'paid')
                                <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#paymentModal{{ $customer->id }}">
                                    Make Payment
                                </button>
                                @else 
                                    @if($receipt = $customer->getMeta('dealer_payment_receipt'))
                                        <a href="{{ asset('public/storage/' . $receipt) }}" target="_blank" class="btn btn-sm btn-info text-white">View Receipt</a>
                                    @endif
                                @endif

                                <!-- Modal -->
                                <div class="modal fade" id="paymentModal{{ $customer->id }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <form action="{{ route('accountant.store-dealer-payment') }}" method="POST" enctype="multipart/form-data">
                                                @csrf
                                                <input type="hidden" name="customer_id" value="{{ $customer->id }}">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Upload Payment Receipt</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <label class="form-label">Customer</label>
                                                        <input type="text" class="form-control" value="{{ $customer->name }}" disabled>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Upload Receipt (Image/PDF)</label>
                                                        <input type="file" name="receipt" class="form-control" required accept=".jpg,.jpeg,.png,.pdf">
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                    <button type="submit" class="btn btn-success">Submit Payment</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td></td> <!-- Responsive Column -->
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
        $("#dealerPaymentTable").DataTable({
            responsive: {
                details: {
                    type: 'column',
                    target: -1,
                    display: $.fn.dataTable.Responsive.display.modal({
                        header: function(row) {
                            return `
                                <div class="ms-2 d-flex align-items-center">
                                    <h5 class="m-0 fw-semibold">Payment Details</h5>
                                </div>
                            `;
                        }
                    }),
                    renderer: function(api, rowIdx, columns) {
                        let data = $.map(columns, function(col) {
                            if (col.columnIndex === 0 || col.columnIndex === 6) return ''; // skip # and Action? No, allow action? No, skip responsive col
                            return `
                                <tr class="align-top pe-1">
                                    <td class="fw-semibold text-muted pb-3">${col.title}</td>
                                    <td class="text-dark pb-3">${col.data}</td>
                                </tr>
                            `;
                        }).join('');

                        return data ?
                            $('<div class="table-responsive p-2">')
                            .append('<table class="table table-sm table-borderless align-middle mb-0">' +
                                '<tbody>' + data + '</tbody></table>') :
                            false;
                    }
                }
            },
            columnDefs: [
                {className: 'dtr-control', orderable: false, targets: -1},
                {width: "5%", targets: 0},
                {width: "20%", targets: 1},
                {width: "15%", targets: 2},
                {width: "15%", targets: 3},
                {width: "10%", targets: 4},
                {width: "15%", targets: 5},
                {width: "5%", targets: 6}
            ],
            dom: '<"dt-top px-2 d-flex flex-wrap justify-content-between align-items-center"<"dt-length"l><"dt-search"f>>t<"dt-bottom pt-2 pe-2"p>',
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Search...",
                lengthMenu: "_MENU_",
                info: "",
                infoEmpty: "",
                infoFiltered: "",
                zeroRecords: "No matching records found",
                emptyTable: "No pending dealer payments found",
                paginate: {
                    previous: "‹",
                    next: "›"
                }
            },
            order: [[0, 'asc']],
            pageLength: 10,
            lengthMenu: [10, 25, 50, 100]
        });

        // Modal fixes
        $(document).on('show.bs.modal', '.dtr-bs-modal', function() {
            $(this).addClass('d-flex align-items-center justify-content-center');
            $(this).find('.modal-dialog').removeClass('modal-dialog-scrollable').addClass('m-0');
        });
        $(document).on('hidden.bs.modal', '.dtr-bs-modal', function() {
            $(this).remove();
        });
    });
</script>
@endpush
