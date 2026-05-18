@extends('layouts.app')

@section('content')
<div class="container px-2">

    {{-- Success / Error Messages --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card p-0 rounded-2 shadow-sm">

        {{-- Header --}}
        <div class="p-2 d-flex justify-content-between align-items-center flex-wrap border-bottom">
            <span>Your Bikes</span>
            <button type="button" class="btn btn-bg btn-sm" style="background: #3a7bd5; color:white" data-bs-toggle="modal" data-bs-target="#addBikeModal">
                <i class="fas fa-plus me-1"></i> Add New Bike
            </button>
        </div>

        <div class="card-body px-0">
            <div class="table-responsive overflow-visible">
                <table id="bikesTable" class="table table-hover w-100" style="width:100%">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center font-weight-light">#</th>
                            <th>Bike Name</th>
                            <th>Bike Number</th>
                            <th>Category</th>
                            <th>Model</th>
                            <th>CC</th>
                            <th>Added On</th>
                            <th></th> <!-- column for responsive + button -->
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($bikes as $index => $bike)
                        <tr style="padding-right: 5px;">
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td>{{ $bike->bike_name }}</td>
                            <td><strong>{{ $bike->bike_number }}</strong></td>
                            <td>{{ $bike->bike_category }}</td>
                            <td>{{ $bike->bike_model }}</td>
                            <td>{{ $bike->bike_cc }}</td>
                            <td>{{ $bike->created_at->format('d M, Y') }}</td>
                            <td class="text-center pe-4"></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if(!$bikes->count())
                <div class="alert alert-info text-center m-3">
                    No bikes added yet.
                </div>
            @endif
        </div>
    </div>
</div>

{{-- Add Bike Modal --}}
<div class="modal fade" id="addBikeModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content rounded-3 shadow">
            <form method="POST" action="{{ route('customer.storeBike') }}">
                @csrf
                <div class="modal-header text-white" style="background:#0d1b61;">
                    <h5 class="modal-title">Add Bike</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="mb-3">
                        <label class="form-label">Bike Name</label>
                        <input type="text" name="bike_name" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Bike Number</label>
                        <input type="text" name="bike_number" class="form-control" placeholder="e.g., GJ-05-AB-1234" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Bike Category</label>
                        <select name="bike_category" class="form-control" required>
                            <option value="">-- Select Category --</option>
                            <option value="Scooter">Scooter</option>
                            <option value="Cruiser">Cruiser</option>
                            <option value="Normal">Normal</option>
                            <option value="Sports">Sports</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Bike Model</label>
                        <select name="bike_model" class="form-control" required>
                            <option value="">-- Select Model --</option>
                            <option value="Classic 350">Royal Enfield Classic 350</option>
                            <option value="Bullet 350">Royal Enfield Bullet 350</option>
                            <option value="Himalayan 450">Royal Enfield Himalayan 450</option>
                            <option value="Activa 6G">Honda Activa 6G</option>
                            <option value="Dio">Honda Dio</option>
                            <option value="Splendor Plus">Hero Splendor Plus</option>
                            <option value="Passion Pro">Hero Passion Pro</option>
                            <option value="Apache RTR 160">TVS Apache RTR 160</option>
                            <option value="Pulsar 150">Bajaj Pulsar 150</option>
                            <option value="Pulsar N160">Bajaj Pulsar N160</option>
                            <option value="FZ-S FI">Yamaha FZ-S FI</option>
                            <option value="R15 V4">Yamaha R15 V4</option>
                            <option value="Duke 200">KTM Duke 200</option>
                            <option value="RC 390">KTM RC 390</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Bike CC</label>
                        <input type="number" name="bike_cc" class="form-control" min="100" max="2000" required>
                        <small class="text-muted">Service available only for bikes between 100 - 2000 CC</small>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Add Bike</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('script')
<script>
    $(document).ready(function() {
        $("#bikesTable").DataTable({
            responsive: {
                details: {
                    type: 'column',
                    target: -1,
                    display: $.fn.dataTable.Responsive.display.modal({
                        header: function(row) {
                            return `
                                <div class="ms-2 d-flex align-items-center">
                                    <h5 class="m-0 fw-semibold">Bike Details</h5>
                                </div>
                            `;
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

                        return data ?
                            $('<div class="table-responsive p-2">')
                            .append('<table class="table table-sm table-borderless align-middle mb-0"><tbody>' + data + '</tbody></table>') :
                            false;
                    }
                }
            },
            columnDefs: [
                { className: 'dtr-control', orderable: false, targets: -1 },
                { width: "5%", targets: 0 }, // Sl No
                { width: "20%", targets: 1 }, // Bike Name
                { width: "15%", targets: 2 }, // Bike Number
                { width: "15%", targets: 3 }, // Category
                { width: "15%", targets: 4 }, // Model
                { width: "10%", targets: 5 }, // CC
                { width: "15%", targets: 6 }, // Added On
                { width: "5%", targets: 7 } // Responsive
            ],
            dom: '<"dt-top px-2 d-flex flex-wrap justify-content-between align-items-center"<"dt-length"l><"dt-search"f>>t<"dt-bottom pt-2 pe-2"p>',
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Search bikes...",
                lengthMenu: "_MENU_",
                info: "",
                infoEmpty: "",
                infoFiltered: "",
                zeroRecords: "No matching bikes found",
                paginate: {
                    previous: "‹",
                    next: "›"
                },
                emptyTable: "No bikes available"
            },
            order: [
                [0, 'asc']
            ],
            pageLength: 10,
            lengthMenu: [10, 25, 50, 100],
            drawCallback: function(settings) {
                var pagination = $(this).closest('.dataTables_wrapper').find('.dataTables_paginate');
                pagination.toggle(this.api().page.info().pages > 1);
            }
        });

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
