@extends('layouts.app')

@section('content')
<div class="container px-2">
    <div class="card p-0 rounded-2">
        <div class="p-2 d-flex justify-content-between align-items-center flex-wrap border-bottom">
            <span>User-wise Broker List</span>
        </div>
        <div class="card-body px-0">
            <div class="table-responsive overflow-visible">
                <table id="brokerUserTable" class="table table-hover w-100" style="width:100%">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center font-weight-light">#</th>
                            <th>User</th>
                            <th>Broker Count</th>
                            <th>Action</th>
                            <th>Details</th> <!-- responsive + button -->
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($brokerCounts as $index => $row)
                        @if($row['user'])
                        <tr>
                            <td class="text-center align-middle">{{ $loop->iteration }}</td>
                            <td>{{ $row['user']->name ?? 'Unknown User' }}</td>
                            <td>{{ $row['total_brokers'] }}</td>
                            <td>
                                <a href="{{ route('broker.broker-by-user.list', $row['user']->uid) }}" 
                                   class="btn btn-sm text-white btn-primary">
                                    <i class="fas fa-fw fa-eye"></i> View
                                </a>
                            </td>
                            <td class="text-center"></td> <!-- responsive control -->
                        </tr>
                        @endif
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
        $("#brokerUserTable").DataTable({
            responsive: {
                details: {
                    type: 'column',
                    target: -1,
                    display: $.fn.dataTable.Responsive.display.modal({
                        header: function(row) {
                            var data = row.data();
                            return `
                                <div class="ms-2 d-flex align-items-center">
                                    <h5 class="m-0 fw-semibold">User Details - ${data[1]}</h5>
                                </div>
                            `;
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
                { width: "45%", targets: 1 },  // User
                { width: "20%", targets: 2 },  // Broker Count
                { width: "20%", targets: 3 },  // Action
                { width: "5%", targets: 4 }    // Responsive control (+)
            ],
            dom: '<"dt-top px-2 d-flex flex-wrap justify-content-between align-items-center"<"dt-length"l><"dt-search"f>>t<"dt-bottom pt-2 pe-2"p>',
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Search brokers...",
                lengthMenu: "_MENU_",
                info: "",
                infoEmpty: "",
                infoFiltered: "",
                zeroRecords: "No matching brokers found",
                paginate: {
                    previous: "‹",
                    next: "›"
                },
                emptyTable: "No data available",
            },
            order: [[0, 'asc']],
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