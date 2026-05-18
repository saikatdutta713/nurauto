@extends('layouts.app')

@section('content')
<div class="container px-2">
    <div class="card p-0 rounded-2">
        <div class="p-2 d-flex justify-content-between align-items-center flex-wrap border-bottom">
            <span>Followups for Lead: <strong>{{ $lead->name }}</strong></span>
            <a href="{{ url()->previous() }}" class="btn btn-sm btn-secondary">
                <i class="fas fa-arrow-left"></i> Back
            </a>
        </div>
        <div class="card-body px-0">
            <div class="table-responsive overflow-visible">
                <table id="followupTable" class="table table-hover w-100">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center font-weight-light">#</th>
                            <th>Followup Date</th>
                            <th>Rating</th>
                            <th>Status</th>
                            <th>Notes</th>
                            <th>Created At</th>
                            <th></th> <!-- responsive -->
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($followups as $index => $followup)
                        <tr>
                            <td class="text-center align-middle">{{ $loop->iteration }}</td>
                            <td>{{ $followup->getMeta('followup_date') ?? '-' }}</td>
                            <td>{{ $followup->rating }}</td>
                            <td>{{ $followup->status }}</td>
                            <td>{{ $followup->getMeta('notes') ?? '-' }}</td>
                            <td>{{ $followup->created_at->format('d M Y h:i A') }}</td>
                            <td class="text-center"></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="px-3 mt-2">
                {{ $followups->links() }}
            </div>
        </div>
    </div>
</div>
@endsection

@push('script')
<script>
    $(document).ready(function() {
        $("#followupTable").DataTable({
            responsive: {
                details: {
                    type: 'column',
                    target: -1,
                    display: $.fn.dataTable.Responsive.display.modal({
                        header: function(row) {
                            return `
                                <div class="ms-2 d-flex align-items-center">
                                    <h5 class="m-0 fw-semibold">Followup Details</h5>
                                </div>
                            `;
                        }
                    }),
                    renderer: function(api, rowIdx, columns) {
                        let data = $.map(columns, function(col) {
                            if (col.columnIndex === 0) return ''; // skip index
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
                { width: "20%", targets: 1 },  // Followup Date
                { width: "15%", targets: 2 },  // Rating
                { width: "15%", targets: 3 },  // Status
                { width: "25%", targets: 4 },  // Notes
                { width: "20%", targets: 5 },  // Created At
                { width: "5%", targets: 6 }    // Responsive control
            ],
            dom: '<"dt-top px-2 d-flex flex-wrap justify-content-between align-items-center"<"dt-length"l><"dt-search"f>>t<"dt-bottom pt-2"p>',
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Search followups...",
                lengthMenu: "_MENU_",
                info: "",
                infoEmpty: "",
                infoFiltered: "",
                zeroRecords: "No matching followups found",
                paginate: { previous: "‹", next: "›" },
                emptyTable: "No followups available",
            },
            order: [[1, 'desc']], // order by followup date
            pageLength: 10,
            lengthMenu: [10, 25, 50, 100],
        });

        $(document).on('show.bs.modal', '.dtr-bs-modal', function () {
            $(this).addClass('d-flex align-items-center justify-content-center');
            $(this).find('.modal-dialog').removeClass('modal-dialog-scrollable')
                                        .addClass('m-0');
        });

        // **REMOVE modal from DOM after closing**
        $(document).on('hidden.bs.modal', '.dtr-bs-modal', function () {
            $(this).remove();
        });
    });
</script>
@endpush
