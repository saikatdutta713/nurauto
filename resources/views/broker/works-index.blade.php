@extends('layouts.app')

@section('content')
<div class="container px-2">
    <div class="card p-0 rounded-2">
        <div class="p-2 d-flex justify-content-between align-items-center flex-wrap border-bottom">
            <span>Broker Work History</span>
            <a href="{{ route('broker.index') }}" class="btn btn-sm btn-secondary">
                <i class="fas fa-arrow-left me-1"></i> Back to Brokers
            </a>
        </div>
        <div class="card-body px-0">
            <div class="table-responsive">
                <table id="brokerWorkTable" class="table table-hover w-100">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center">#</th>
                            <th>Broker Name</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th>Notes</th>
                            <th>Added On</th>
                            <th>Actions</th>
                            <th>Detail</th> <!-- Responsive toggle -->
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($works as $index => $work)
                        <tr>
                            <td class="text-center align-middle">{{ $loop->iteration }}</td>
                            <td>{{ $work->broker->name }}</td>
                            <td>{{ $work->start_date->format('d M, Y') }}</td>
                            <td>{{ $work->end_date->format('d M, Y') }}</td>
                            <td>{{ Str::limit($work->notes, 50) }}</td>
                            <td>{{ $work->created_at->format('d M, Y') }}</td>
                            <td>
                                <button class="btn btn-sm btn-info view-notes" data-notes="{{ $work->notes }}">
                                    <i class="fas fa-eye"></i> View Notes
                                </button>
                            </td>
                            <td></td> <!-- Responsive toggle -->
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal for viewing notes -->
<div class="modal fade" id="notesModal" tabindex="-1" aria-labelledby="notesModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="notesModalLabel">Work Notes</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p id="notesContent"></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('script')
<script>
    $(document).ready(function() {
        $("#brokerWorkTable").DataTable({
            responsive: {
                details: {
                    type: 'column',
                    target: -1, // use last column as the trigger
                    display: $.fn.dataTable.Responsive.display.modal({
                        header: function(row) {
                            let data = row.data();
                            return `
                                <div class="ms-2 d-flex align-items-center">
                                    <h5 class="m-0 fw-semibold">Work Details</h5>
                                </div>
                            `;
                        }
                    }),
                    renderer: function(api, rowIdx, columns) {
                        let data = $.map(columns, function(col) {
                            if (col.columnIndex === 0) return ''; // skip #
                            return `
                                <tr>
                                    <td class="fw-semibold text-muted pb-2">${col.title}</td>
                                    <td class="text-dark pb-2">${col.data}</td>
                                </tr>
                            `;
                        }).join('');

                        return data ?
                            $('<div class="table-responsive p-2">')
                                .append('<table class="table table-sm table-borderless align-middle mb-0"><tbody>' + data + '</tbody></table>') :
                            false;
                    }
                }
            },
            columnDefs: [
                { className: 'dtr-control', orderable: false, targets: -1 }, // Responsive toggle
                { responsivePriority: 1, targets: 0 }, // Sl No
                { responsivePriority: 2, targets: 1 }, // Broker Name
                { responsivePriority: 3, targets: -1 } // Actions
            ],
            dom: '<"dt-top px-2 d-flex flex-wrap justify-content-between align-items-center"<"dt-length"l><"dt-search"f>>t<"dt-bottom pt-2 pe-2"p>',
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Search work history...",
                lengthMenu: "_MENU_",
                info: "",
                infoEmpty: "",
                infoFiltered: "",
                zeroRecords: "No matching records found",
                paginate: {
                    previous: "‹",
                    next: "›"
                },
                emptyTable: "No work history available"
            },
            pageLength: 10,
            lengthMenu: [10, 25, 50, 100]
        });

        // View notes modal
        $(document).on('click', '.view-notes', function() {
            var notes = $(this).data('notes');

            // If DataTables responsive modal is open, close it first
            if ($('.dtr-bs-modal.show').length) {
                $('.dtr-bs-modal.show').one('hidden.bs.modal', function () {
                    $('#notesContent').text(notes || 'No notes available');
                    $('#notesModal').modal('show');
                }).modal('hide');
            } else {
                // Desktop or no DataTables modal open
                $('#notesContent').text(notes || 'No notes available');
                $('#notesModal').modal('show');
            }
        });

        // Fix Bootstrap modal issue with responsive details
        $(document).on('show.bs.modal', '.dtr-bs-modal', function() {
            $(this).addClass('d-flex align-items-center justify-content-center');
            $(this).find('.modal-dialog').removeClass('modal-dialog-scrollable')
            .addClass('m-0');

            // Apply desktop width fix here
            if (window.innerWidth > 992) {
                $(this).find('.modal-dialog').css({
                    'max-width': '500px',
                    'width': '90%',
                    'margin': '0 auto'
                });
            }

        });

        $(document).on('hidden.bs.modal', '.dtr-bs-modal', function() {
            $(this).remove();
        });

    });
</script>
@endpush