@extends('layouts.app')

@section('content')
<div class="container px-2">
    <div class="card p-0 rounded-2">
        <div class="p-2 d-flex justify-content-between align-items-center flex-wrap border-bottom">
            <span class="fw-bold">Pending Finance Disbursements</span>
        </div>
        <div class="card-body px-0">
            <div class="table-responsive">
                <table class="table table-hover w-100" id="financeDisbursementTable">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Customer Name</th>
                            <th>Financier</th>
                            <th>Tenure / EMI</th>
                            <th>First EMI Date</th>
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
                            <td>
                                @php $financierId = $customer->getMeta('financier_id'); 
                                     $financier = \App\Models\User::find($financierId);
                                @endphp
                                {{ $financier ? $financier->name : '-' }}
                            </td>
                            <td>
                                {{ $customer->getMeta('tenure') ?? '-' }} months <br>
                                ₹{{ $customer->getMeta('monthly_amount') ?? '-' }}
                            </td>
                            <td>{{ $customer->getMeta('first_emi_date') ?? '-' }}</td>
                            <td>
                                @php $status = $customer->getMeta('finance_status'); @endphp
                                @if($status === 'disbursed')
                                    <span class="badge bg-success">Disbursed</span>
                                @else
                                    <span class="badge bg-warning text-dark">Pending</span>
                                @endif
                            </td>
                            <td>
                                @if($status !== 'disbursed')
                                <form action="{{ route('accountant.confirm-disbursement') }}" method="POST" onsubmit="return confirm('Confirm disbursement?');">
                                    @csrf
                                    <input type="hidden" name="customer_id" value="{{ $customer->id }}">
                                    <button type="submit" class="btn btn-sm btn-primary">
                                        Confirm
                                    </button>
                                </form>
                                @else 
                                    <span class="text-success"><i class="fas fa-check-circle"></i> Confirmed</span>
                                @endif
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
        $("#financeDisbursementTable").DataTable({
            responsive: {
                details: {
                    type: 'column',
                    target: -1,
                    display: $.fn.dataTable.Responsive.display.modal({
                        header: function(row) {
                            return `
                                <div class="ms-2 d-flex align-items-center">
                                    <h5 class="m-0 fw-semibold">Disbursement Details</h5>
                                </div>
                            `;
                        }
                    }),
                    renderer: function(api, rowIdx, columns) {
                        let data = $.map(columns, function(col) {
                            if (col.columnIndex === 0 || col.columnIndex === 7) return '';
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
                {width: "15%", targets: 4},
                {width: "10%", targets: 5},
                {width: "10%", targets: 6}, // Action
                {width: "5%", targets: 7} // Resp
            ],
            dom: '<"dt-top px-2 d-flex flex-wrap justify-content-between align-items-center"<"dt-length"l><"dt-search"f>>t<"dt-bottom pt-2 pe-2"p>',
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Search...",
                lengthMenu: "_MENU_",
                info: "", // Hidden
                infoEmpty: "",
                infoFiltered: "",
                zeroRecords: "No matching records found",
                emptyTable: "No pending finance disbursements found",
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
