@extends('layouts.app')

@section('content')
<div class="container px-2">
    <div class="card p-0 rounded-2">
        <div class="p-2 d-flex justify-content-between align-items-center flex-wrap border-bottom">
            <span>Lead List Grouped by Latest Followup Status</span>
            <a href="{{ url()->previous() }}" class="btn btn-sm btn-secondary">
                <i class="fas fa-arrow-left"></i> Back
            </a>
        </div>
        <div class="card-body px-0">
            <div class="table-responsive overflow-visible">
                <table id="leadStatusTable" class="table table-hover w-100" style="width:100%">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center font-weight-light">#</th>
                            <th>Status</th>
                            <th>Lead Count</th>
                            <th>Action</th>
                            <th>Details</th> <!-- responsive + button -->
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($grouped as $status => $leads)
                        <tr>
                            <td class="text-center align-middle">{{ $loop->iteration }}</td>
                            <td>{{ ucfirst(str_replace('_', ' ', $status)) }}</td>
                            <td>{{ $leads->count() }}</td>
                            <td>
                                <a href="{{ route('lead.lead-by-status.details', $status) }}" 
                                   class="btn btn-sm text-white btn-primary">
                                    <i class="fas fa-fw fa-eye"></i> View
                                </a>
                            </td>
                            <td class="text-center pe-4"></td> <!-- responsive control -->
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('style')
<style>
    /* Center responsive modal vertically */
    .dtr-modal {
        display: flex !important;
        align-items: center;
        justify-content: center;
        min-height: 100vh;
    }

    .dtr-modal div.modal-dialog {
        margin: auto;
    }
</style>
@endpush

@push('script')
<script>
    $(document).ready(function() {
        $("#leadStatusTable").DataTable({
            responsive: {
                details: {
                    type: 'column',
                    target: -1,
                    display: $.fn.dataTable.Responsive.display.modal({
                        header: function(row) {
                            var data = row.data();
                            return `<h5 class="m-0 fw-semibold">Status Details - ${data[1]}</h5>`;
                        }
                    }),
                    renderer: function(api, rowIdx, columns) {
                        let data = $.map(columns, function(col) {
                            if (col.columnIndex === 0) return ''; // skip Sl No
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
                { width: "10%", targets: 0 },   // Sl No
                { width: "45%", targets: 1 },   // Status
                { width: "20%", targets: 2 },   // Lead Count
                { width: "20%", targets: 3 },   // Action
                { width: "5%", targets: 4 }     // Responsive control (+)
            ],
            dom: '<"dt-top px-2 d-flex flex-wrap justify-content-between align-items-center"<"dt-length"l><"dt-search"f>>t<"dt-bottom pt-2 pe-2"p>',
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Search status...",
                lengthMenu: "_MENU_",
                info: "",
                infoEmpty: "",
                infoFiltered: "",
                zeroRecords: "No matching statuses found",
                paginate: { previous: "‹", next: "›" },
                emptyTable: "No data available",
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