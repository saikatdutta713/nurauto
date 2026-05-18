@extends('layouts.app')

@section('content')
<div class="container px-2">
    <div class="card p-0 rounded-2">
        <div class="p-2 d-flex justify-content-between align-items-center flex-wrap border-bottom">
            <span class="fw-bold">Insurance Dashboard</span>
        </div>
        <div class="card-body px-0">
            <div class="table-responsive">
                <table class="table table-hover w-100" id="insuranceTable">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Customer Name</th>
                            <th>Bike Model / Chassis</th>
                            <th>Status</th>
                            <th>Amount</th>
                            <th>Document</th>
                            <th>Action</th>
                            <th></th> <!-- Responsive Column -->
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($customers as $customer)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $customer->name }} <br><small class="text-muted">{{ $customer->phone }}</small></td>
                            <td>
                                {{ $customer->getMeta('bike_model') ?? '-' }} <br>
                                <small class="text-muted">{{ $customer->getMeta('chassis_no') ?? '-' }}</small>
                            </td>
                            <td>
                                @php $status = $customer->getMeta('insurance_status'); @endphp
                                @if($status === 'docs_uploaded' || $status === 'policy_generated')
                                    <span class="badge bg-success">Uploaded</span>
                                @else 
                                    <span class="badge bg-warning text-dark">{{ ucfirst(str_replace('_', ' ', $status)) }}</span>
                                @endif
                            </td>
                            <td>
                                @if($amt = $customer->getMeta('insurance_amount'))
                                    <span class="fw-bold text-dark">₹{{ number_format($amt, 2) }}</span>
                                @else
                                    <span class="text-muted small">-</span>
                                @endif
                            </td>
                            <td>
                                @php
                                    $docKeys = ['aadhar_card', 'pan_card', 'Voters_Birth_Certificate', 'challan', 'bank_details', 'invoice', 'nominee_document'];
                                    $uploadedDocs = 0;
                                    foreach($docKeys as $key) {
                                        if($customer->getMeta($key)) $uploadedDocs++;
                                    }
                                @endphp
                                @if($uploadedDocs > 0)
                                    <span class="badge bg-info text-dark rounded-pill">
                                        <i class="fas fa-file-alt me-1"></i> {{ $uploadedDocs }} Available
                                    </span>
                                @else
                                    <span class="text-muted small">
                                        <i class="fas fa-times-circle me-1"></i> Not Available
                                    </span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('insurance.details', $customer->id) }}" class="btn btn-sm btn-dark text-white">
                                    <i class="fas fa-eye me-1"></i> View Details
                                </a>
                            </td>
                            <td></td> <!-- Responsive -->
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
        $("#insuranceTable").DataTable({
            responsive: {
                details: {
                    type: 'column',
                    target: -1,
                    display: $.fn.dataTable.Responsive.display.modal({
                        header: function(row) {
                            return `
                                <div class="ms-2 d-flex align-items-center">
                                    <h5 class="m-0 fw-semibold">Insurance Details</h5>
                                </div>
                            `;
                        }
                    }),
                    renderer: function(api, rowIdx, columns) {
                        let data = $.map(columns, function(col) {
                            if (col.columnIndex === 0 || col.columnIndex === 8) return '';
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
                {width: "20%", targets: 2},
                {width: "15%", targets: 3}, // Status
                {width: "10%", targets: 4}, // Amount
                {width: "15%", targets: 5}, // Doc
                {width: "15%", targets: 6}, // Action
                {width: "5%", targets: 7} // Resp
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
                emptyTable: "No insurance requests found",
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
