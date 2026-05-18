@extends('layouts.app')

@section('content')
<div class="container px-2">
    <div class="card p-0 rounded-2">
        <div class="p-2 d-flex justify-content-between align-items-center flex-wrap border-bottom">
            <span>Broker List</span>
            <a href="{{ route('broker.create') }}" @cannot('create-broker') disabled @endcannot class="btn btn-bg btn-sm @cannot('create-broker') disabled @endcannot" style="background: #3a7bd5; color:white">
                <i class="fas fa-plus me-1"></i> Add Broker
            </a>
        </div>
        <div class="card-body px-0">
            <div class="table-responsive overflow-visible">
                <table id="brokerTable" class="table table-hover w-100" style="width:100%">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center font-weight-light">#</th>
                            <th>Name</th>
                            <th>Status</th>
                            <th>Phone</th>
                            <th>Pincode</th>
                            <th>Gram Panchayat</th>
                            <th>Area</th>
                            <th>Additional Address</th>
                            <th>Date</th>
                            <th>Action</th>
                            <th>Details</th> <!-- column for responsive + button -->
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($brokers as $index => $broker)
                        <tr>
                            <td class="text-center align-middle">{{ $loop->iteration }}</td>
                            <td>{{ $broker->name }}</td>
                            <td>
                                <span class="badge {{ $broker->status === 'active' ? 'bg-success' : 'bg-danger' }}">
                                    {{ ucfirst($broker->status) }}
                                </span>
                            </td>
                            <td>{{ $broker->phone }}</td>
                            <td>{{ $broker->getMeta('pincode', '-') }}</td>
                            <td>{{ $broker->getMeta('gram_panchayat', '-') }}</td>
                            <td>{{ $broker->getMeta('area', '-') }}</td>
                            <td>{{ $broker->getMeta('additional_address', '-') }}</td>
                            <td>{{ $broker->created_at->format('d M, Y') }}</td>
                            <td>
                                @php
                                $user = Auth::user();
                                $isSalesman = $user?->roles?->pluck('name')->contains('salesman');
                                $isAdmin = $user?->roles?->pluck('name')->contains('admin');
                                $isCre = $user?->roles?->pluck('name')->contains('cre');
                                $isManager = $user?->roles?->pluck('name')->contains('manager');
                                @endphp

                                <div class="dropdown">
                                    <button class="btn btn-sm btn-primary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        Actions
                                    </button>
                                    <ul class="dropdown-menu p-2" style="min-width: 200px; widhth: max-content;">

                                        {{-- Salesman --}}
                                        @if($isSalesman || $isCre)
                                        @if($broker->isEditApprovedForUser($user->id))
                                        {{-- Approved: edit + delete --}}
                                        <li class="mb-1">
                                            <a href="{{ route('broker.edit', $broker->uid) }}" class="btn btn-sm btn-warning w-100 text-white @cannot('edit-broker') disabled @endcannot">
                                                <i class="fas fa-fw fa-edit me-2"></i>Edit
                                            </a>
                                        </li>
                                        <li>
                                            <form action="{{ route('broker.destroy', $broker->uid) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this broker?');">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger w-100 @cannot('delete-broker') disabled @endcannot">
                                                    <i class="fas fa-fw fa-trash me-2"></i>Delete
                                                </button>
                                            </form>
                                        </li>
                                        @elseif($broker->hasEditRequestPending())
                                        {{-- Request already pending --}}
                                        <li>
                                            <button class="btn btn-sm btn-warning w-100" disabled>
                                                <i class="fas fa-fw fa-clock me-2"></i>Pending
                                            </button>
                                        </li>
                                        @else
                                        {{-- No request yet --}}
                                        <li>
                                            <form action="{{ route('broker.requestEdit', $broker->uid) }}" method="POST" onsubmit="return confirm('Are you sure you want to request edit for this broker?');">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-primary w-100">
                                                    <i class="fas fa-fw fa-hand-paper me-2"></i>Request Edit
                                                </button>
                                            </form>
                                        </li>
                                        @endif
                                        @endif

                                        {{-- Admin --}}
                                        @if($isAdmin)
                                        {{-- Always show edit + delete --}}
                                        <li class="mb-1">
                                            <a href="{{ route('broker.edit', $broker->uid) }}" class="btn btn-sm btn-warning w-100 text-white @cannot('edit-broker') disabled @endcannot">
                                                <i class="fas fa-fw fa-edit me-2"></i>Edit
                                            </a>
                                        </li>
                                        <li class="mb-1">
                                            <form action="{{ route('broker.destroy', $broker->uid) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this broker?');">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger w-100 @cannot('delete-broker') disabled @endcannot">
                                                    <i class="fas fa-fw fa-trash me-2"></i>Delete
                                                </button>
                                            </form>
                                        </li>

                                        {{-- Show Approve if request pending --}}
                                        @if($broker->hasEditRequestPending())
                                        <li>
                                            <form action="{{ route('broker.approveEdit', $broker->uid) }}" method="POST" onsubmit="return confirm('Are you sure you want to approve edit for this broker?');">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-success w-100">
                                                    <i class="fas fa-fw fa-check me-2"></i>Approve Request <br />
                                                    @if($user = $broker->getEditRequestUser())
                                                    <small class="ms-2 text-white-50">
                                                        {{ $user->name }} ({{ $user->roles->pluck('name')->first() ?? 'No Role' }})
                                                    </small>
                                                    @endif
                                                </button>
                                            </form>
                                        </li>
                                        <li class="mb-1">
                                            <form action="{{ route('broker.rejectEdit', $broker->uid) }}" method="POST" onsubmit="return confirm('Are you sure you want to reject edit for this broker?');">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-danger w-100">
                                                    <i class="fas fa-fw fa-times me-2"></i>Reject Request <br />
                                                    @if($user = $broker->getEditRequestUser())
                                                    <small class="ms-2 text-white-50">
                                                        {{ $user->name }} ({{ $user->roles->pluck('name')->first() ?? 'No Role' }})
                                                    </small>
                                                    @endif
                                                </button>
                                            </form>
                                        </li>
                                        @endif
                                        @endif

                                        @if($isCre || $isAdmin || $isManager)
                                        <li class="mb-1">
                                            <a href="{{ route('broker.work.form', $broker->uid) }}" class="btn btn-sm btn-secondary w-100 cursor-pointer">
                                                <i class="fas fa-fw fa-plus me-2"></i>Register Work
                                            </a>
                                        </li>
                                        @endif

                                        @can('view-broker-commission')
                                        <li class="mb-1">
                                            <a href="{{ route('broker.commission.index', $broker->uid) }}" class="btn btn-sm text-white w-100 cursor-pointer" style="background-color: #6f42c1; border-color: #6f42c1;">
                                                <i class="fas fa-fw fa-wallet me-2"></i>Ledger
                                            </a>
                                        </li>
                                        @endcan
                                    </ul>
                                </div>
                            </td>

                            <td class="text-center"></td> <!-- empty cell for + button -->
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
        $("#brokerTable").DataTable({
            responsive: {
                details: {
                    type: 'column'
                    , target: -1
                    , display: $.fn.dataTable.Responsive.display.modal({
                        header: function(row) {
                            return `
                                <div class="ms-2 d-flex align-items-center">
                                    <h5 class="m-0 fw-semibold">Broker Details</h5>
                                </div>
                            `;
                        }
                    })
                    , renderer: function(api, rowIdx, columns) {
                        let data = $.map(columns, function(col) {
                            if (col.columnIndex === 0) return ''; // skip Sl No
                            return `
                                <tr class="align-top">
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
            }
            , columnDefs: [{
                    className: 'dtr-control'
                    , orderable: false
                    , targets: -1
                }
                , {
                    width: "5%"
                    , targets: 0
                }, // Sl No
                {
                    width: "12%"
                    , targets: 1
                }, // Name
                {
                    width: "8%"
                    , targets: 2
                }, // Status
                {
                    width: "8%"
                    , targets: 3
                }, // Phone
                {
                    width: "6%"
                    , targets: 4
                }, // Pincode
                {
                    width: "12%"
                    , targets: 5
                }, // Gram Panchayat
                {
                    width: "12%"
                    , targets: 6
                }, // Area
                {
                    width: "14%"
                    , targets: 7
                }, // Additional Address
                {
                    width: "8%"
                    , targets: 8
                }, // Date
                {
                    width: "10%"
                    , targets: 9
                }, // Action
                {
                    width: "5%"
                    , targets: 10
                } // Responsive control (+)
            ]
            , dom: '<"dt-top px-2 d-flex flex-wrap justify-content-between align-items-center"<"dt-length"l><"dt-search"f>>t<"dt-bottom pt-2 pe-2"p>'
            , language: {
                search: "_INPUT_"
                , searchPlaceholder: "Search brokers..."
                , lengthMenu: "_MENU_"
                , info: ""
                , infoEmpty: ""
                , infoFiltered: ""
                , zeroRecords: "No matching brokers found"
                , paginate: {
                    previous: "‹"
                    , next: "›"
                }
                , emptyTable: "No brokers available"
            , }
            , order: [
                [0, 'asc']
            ]
            , pageLength: 10
            , lengthMenu: [10, 25, 50, 100]
        , });

        $(document).on('show.bs.modal', '.dtr-bs-modal', function() {
            $(this).addClass('d-flex align-items-center justify-content-center');
            $(this).find('.modal-dialog').removeClass('modal-dialog-scrollable')
                .addClass('m-0'); // remove margins
        });

        // **REMOVE modal from DOM after closing**
        $(document).on('hidden.bs.modal', '.dtr-bs-modal', function() {
            $(this).remove();
        });
    });

</script>
@endpush
