@extends('layouts.app')

@section('content')
<div class="container px-2">
    <div class="card p-0 rounded-2 shadow-sm">
        <!-- Header -->
        <div class="p-2 d-flex justify-content-between align-items-center flex-wrap border-bottom">
            <h6 class="m-0">Brokers Created by <strong>{{ $user->name }}</strong></h6>
            <a href="{{ url()->previous() }}" class="btn btn-sm btn-secondary">
                <i class="fas fa-arrow-left"></i> Back
            </a>
        </div>

        <!-- Body -->
        <div class="card-body">
            <div class="table-responsive overflow-visible">
                <table id="brokerUserDetailsTable" class="table table-hover w-100" style="width:100%">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Phone</th>
                            <th>Pincode</th>
                            <th>Gram Panchayat</th>
                            <th>Area</th>
                            <th>Additional Address</th>
                            <th>Action</th>
                            <th></th> <!-- responsive + button -->
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($brokers as $index => $broker)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $broker->name }}</td>
                            <td>{{ $broker->phone }}</td>
                            <td>{{ $broker->getMeta('pincode', '-') }}</td>
                            <td>{{ $broker->getMeta('gram_panchayat', '-') }}</td>
                            <td>{{ $broker->getMeta('area', '-') }}</td>
                            <td>{{ $broker->getMeta('additional_address', '-') }}</td>
                            <td>
                                @if (Auth::user()->hasAnyRole(['admin', 'manager']))
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-primary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        Actions
                                    </button>
                                    <ul class="dropdown-menu p-2" style="min-width: 160px;">
                                        {{-- Edit --}}
                                        <li class="mb-1">
                                            <a href="{{ route('broker.edit', $broker->uid) }}" class="btn btn-sm btn-warning w-100 text-white @cannot('edit-broker') disabled @endcannot" title="Edit">
                                                <i class="fas fa-fw fa-edit me-2"></i>Edit
                                            </a>
                                        </li>

                                        {{-- Delete --}}
                                        <li>
                                            <form action="{{ route('broker.destroy', $broker->uid) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this broker?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger w-100 @cannot('delete-broker') disabled @endcannot" @cannot('delete-broker') disabled @endcannot title="Delete">
                                                    <i class="fas fa-fw fa-trash me-2"></i>Delete
                                                </button>
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                                @else
                                -
                                @endif
                            </td>

                            <td></td> <!-- responsive control -->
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
        $("#brokerUserDetailsTable").DataTable({
            responsive: {
                details: {
                    type: 'column',
                    target: -1,
                    display: $.fn.dataTable.Responsive.display.modal({
                        header: function(row) {
                            var data = row.data();
                            return '<h5 class="m-0">Details for ' + data[1] + '</h5>';
                        }
                    }),
                    renderer: function(api, rowIdx, columns) {
                        let data = $.map(columns, function(col) {
                            return `
                                <tr data-dt-row="${col.rowIndex}" data-dt-column="${col.columnIndex}">
                                    <td><strong>${col.title}:</strong></td>
                                    <td class="text-start">${col.data}</td>
                                </tr>
                            `;
                        }).join('');
                        return data 
                            ? $('<table class="table table-sm table-borderless align-middle mb-0"/>')
                                .append('<tbody>' + data + '</tbody>')
                            : false;
                    }
                }
            },
            columnDefs: [
                { className: 'dtr-control', orderable: false, targets: -1 },
                { width: "5%", targets: 0 },
                { width: "35%", targets: 1 },
                { width: "22%", targets: 2 },
                { width: "10%", targets: 3, responsivePriority: 10001 },
                { width: "15%", targets: 4 },
                { width: "12%", targets: 5 },
                { width: "16%", targets: 6 },
                { width: "10%", targets: 7 },
                { width: "5%", targets: 8 }
            ],
            hiddenColumns: [3], // Hide Pincode column in modal if needed
            dom: '<"dt-top d-flex flex-wrap justify-content-between align-items-center"<"dt-length"l><"dt-search"f>>t<"dt-bottom mt-2 pe-2"p>',
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Search brokers...",
                lengthMenu: "_MENU_",
                info: "",
                infoEmpty: "",
                infoFiltered: "",
                paginate: { previous: "‹", next: "›" }
            }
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
