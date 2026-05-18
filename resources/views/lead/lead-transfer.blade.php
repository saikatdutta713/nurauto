@extends('layouts.app')

@section('content')
<div class="container px-2">
    <div class="card p-0 rounded-2">
        <div class="p-2 d-flex justify-content-between align-items-center flex-wrap border-bottom">
            <span>Lead Transfer List</span>
        </div>
        <div class="card-body px-0">
            <div class="table-responsive overflow-visible">
                <table id="leadTransferTable" class="table table-hover w-100" style="width:100%">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center font-weight-light">#</th>
                            <th>Name</th>
                            <th>Contact</th>
                            <th>Bike Interest</th>
                            <th>Created By</th>
                            <th>Transfer</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($leads as $index => $lead)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td>{{ $lead->name }}</td>
                            <td>{{ $lead->phone }}</td>
                            <td>{{ $lead->getMeta('bike_of_interest') ?? '-' }}</td>
                            <td>{{ $lead->creator->name ?? '-' }}</td>
                            <td>
                                <!-- Single modal trigger -->
                                <button class="btn btn-primary btn-sm transfer-btn"
                                    data-lead-id="{{ $lead->id }}"
                                    data-lead-name="{{ $lead->name }}"
                                    data-created-by="{{ $lead->created_by }}">
                                    Transfer
                                </button>
                            </td>
                            <td class="text-center"></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Global Transfer Modal -->
<div class="modal fade" id="globalTransferModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md justify-content-center"> <!-- wider -->
        <form id="transferForm" action="{{ route('lead.lead-transfer') }}" method="POST">
            @csrf
            <input type="hidden" name="lead_id" id="transferLeadId">
            <div class="modal-content rounded-3 shadow">
                <div class="modal-header">
                    <h5 class="modal-title">Transfer Lead</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <!-- Highlight lead info -->
                    <div class="alert alert-info py-2 mb-3">
                        <strong id="transferLeadName"></strong>
                    </div>

                    <!-- Salesman dropdown -->
                    <div class="mb-3">
                        <label for="transferSalesmanSelect" class="form-label">Select Salesman</label>
                        <select class="form-select" name="new_user_id" id="transferSalesmanSelect" required>
                            <option value="">-- Select Salesman --</option>
                            @foreach($salesmen as $salesman)
                                <option value="{{ $salesman->id }}">{{ $salesman->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer d-flex justify-content-end">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-sm btn-success">Transfer</button>
                </div>
            </div>
        </form>
    </div>
</div>

@endsection

@push('script')
<script>
$(document).ready(function() {
    let transferModal = new bootstrap.Modal(document.getElementById('globalTransferModal'));

    $(document).on('click', '.transfer-btn', function() {
        // Close DataTables responsive modal if open
        $('.dtr-bs-modal').modal('hide');

        // Now open transfer modal
        let leadId = $(this).data('lead-id');
        let leadName = $(this).data('lead-name');
        let createdBy = $(this).data('created-by');

        $("#transferLeadId").val(leadId);
        $("#transferLeadName").text("Lead: " + leadName);

        $("#transferSalesmanSelect option").prop("disabled", false);
        $("#transferSalesmanSelect").val("");
        $("#transferSalesmanSelect option[value='"+createdBy+"']").prop("disabled", true);

        new bootstrap.Modal(document.getElementById('globalTransferModal')).show();
    });


    // DataTable config
    $("#leadTransferTable").DataTable({
        responsive: {
            details: {
                type: 'column',
                target: -1,
                display: $.fn.dataTable.Responsive.display.modal({
                    header: function(row) {
                        return `<h5 class="m-0 fw-semibold">Lead Details</h5>`;
                    }
                }),
                renderer: function(api, rowIdx, columns) {
                    let data = $.map(columns, function(col) {
                        if (col.columnIndex === 0) return '';
                        return `
                            <tr class="align-top pe-1">
                                <td class="fw-semibold text-muted pb-3">${col.title}</td>
                                <td class="text-dark pb-3">${col.data}</td>
                            </tr>
                        `;
                    }).join('');
                    return data ? $('<div class="table-responsive p-2">')
                        .append('<table class="table table-sm table-borderless align-middle mb-0">' +
                                '<tbody>' + data + '</tbody></table>') : false;
                }
            }
        },
        columnDefs: [
            { className: 'dtr-control', orderable: false, targets: -1 },
            { width: "5%", targets: 0 },
            { width: "15%", targets: 1 },
            { width: "15%", targets: 2 },
            { width: "20%", targets: 3 },
            { width: "15%", targets: 4 },
            { width: "10%", targets: 5 },
            { width: "5%", targets: 6 }
        ],
        dom: '<"dt-top px-2 d-flex flex-wrap justify-content-between align-items-center"<"dt-length"l><"dt-search"f>>t<"dt-bottom pt-2 pe-2"p>',
        language: {
            search: "_INPUT_",
            searchPlaceholder: "Search leads...",
            lengthMenu: "_MENU_",
            zeroRecords: "No matching leads found",
            emptyTable: "No leads available",
            paginate: { previous: "‹", next: "›" },
        },
        order: [[0, 'asc']],
        pageLength: 10,
        lengthMenu: [10, 25, 50, 100],
    });

    $(document).on('show.bs.modal', '.dtr-bs-modal', function () {
        $(this).addClass('d-flex align-items-center justify-content-center');
        $(this).find('.modal-dialog').removeClass('modal-dialog-scrollable')
                                    .addClass('m-0'); // remove margins
    });
    
    // **REMOVE modal from DOM after closing**
    $(document).on('hidden.bs.modal', '.dtr-bs-modal', function () {
        $(this).remove();
    });
});
</script>
@endpush
