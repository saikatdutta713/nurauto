@extends('layouts.app')

@section('content')
<div class="container px-2">
    <div class="card p-0 rounded-2">
        <div class="p-2 d-flex justify-content-between align-items-center flex-wrap border-bottom">
            <span>Lead List</span>
            <a href="{{ route('lead.create') }}" @cannot('create-lead') disabled @endcannot class="btn btn-bg btn-sm @cannot('create-lead') disabled @endcannot" style="background: #3a7bd5; color:white">
                <i class="fas fa-plus me-1"></i> Add Lead
            </a>
        </div>
        <div class="card-body px-0">
            <div class="table-responsive overflow-visible">
                <table id="leadTable" class="table table-hover w-100" style="width:100%">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center font-weight-light">#</th>
                            <th>Name</th>
                            <th class="lead_status">Lead Status</th>
                            <th class="bike_interest">Bike Interest</th>
                            <th>Broker</th>
                            <th class="notes">Notes</th>
                            <th>Contact</th>
                            <th>Date</th>
                            <th>Action</th>
                            <th></th> <!-- column for responsive + button -->
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($leads as $index => $lead)
                        <tr style="padding-right: 5px;">
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td>{{ $lead->name }}</td>
                            <td>
                                {{ $lead->latestFollowup?->status 
                                    ? ucfirst(str_replace('_', ' ', $lead->latestFollowup->status)) 
                                    : 'New Lead' }}
                            </td>
                            <td>{{ $lead->getMeta('bike_of_interest') ?? '-' }}</td>
                            <td>{{ $lead->getMeta('broker') ? $brokerList[$lead->getMeta('broker')] : '-' }}</td>
                            <td>{{ $lead->getMeta('notes') ?? '-' }}</td>
                            <td>{{ $lead->phone }}</td>
                            <td>{{ $lead->created_at->format('d M, Y') }}</td>
                            <td>
                                <div class="dropdown z-50">
                                    <button class="btn btn-sm btn-primary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        Actions
                                    </button>

                                    <ul class="dropdown-menu p-2" style="min-width: 200px;">

                                        @php 
                                        $user = Auth::user();
                                        $isSalesman = $user?->roles?->pluck('name')->contains('salesman');
                                        $isAdmin = $user?->roles?->pluck('name')->contains('admin');
                                        $isCre = $user?->roles?->pluck('name')->contains('cre');
                                        @endphp
                                        
                                        @can('create-booking')
                                            @if($lead->bookings->count() > 0)
                                            <li class="mb-1">
                                                <button class="btn btn-sm btn-secondary w-100" disabled>
                                                    <i class="fas fa-check-circle me-2"></i> Booked
                                                </button>
                                            </li>
                                            @else
                                            <li class="mb-1">
                                                <a href="{{ route('booking.create', $lead->uid) }}" class="btn btn-sm btn-success w-100 text-white">
                                                    <i class="fas fa-book me-2"></i> Book Now
                                                </a>
                                            </li>
                                            @endif
                                        @endcan

                                        {{-- Salesman / CRE Actions --}}
                                        @if($isSalesman || $isCre)

                                            @if($lead->isEditApprovedForUser($user->id))
                                                <li class="mb-1">
                                                    <a href="{{ route('lead.edit', $lead->uid) }}" class="btn btn-sm btn-warning w-100 text-white @cannot('edit-lead') disabled @endcannot" @cannot('edit-lead') disabled @endcannot>
                                                        <i class="fas fa-edit me-2"></i> Edit
                                                    </a>
                                                </li>
                                                <li class="mb-1">
                                                    <form action="{{ route('lead.destroy', $lead->uid) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this lead?');">
                                                        @csrf @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-danger w-100 @cannot('delete-lead') disabled @endcannot" @cannot('delete-lead') disabled @endcannot>
                                                            <i class="fas fa-trash me-2"></i> Delete
                                                        </button>
                                                    </form>
                                                </li>
                                            @elseif ($lead->hasEditRequestPending())
                                                <li class="mb-1">
                                                    <button class="btn btn-sm btn-secondary w-100" disabled>
                                                        <i class="fas fa-clock me-2"></i> Request Pending
                                                    </button>
                                                </li>
                                            @else
                                                <li class="mb-1">
                                                    <form action="{{ route('lead.requestEdit', $lead->uid) }}" method="POST" onsubmit="return confirm('Are you sure you want to request edit for this lead?');">
                                                        @csrf
                                                        <button type="submit" class="btn btn-sm btn-primary w-100">
                                                            <i class="fas fa-hand-paper me-2"></i> Request Edit
                                                        </button>
                                                    </form>
                                                </li>
                                            @endif
                                        @endif

                                        {{-- Admin Actions --}}
                                        @if($isAdmin)
                                        @if($lead->hasEditRequestPending())
                                        <li class="mb-1">
                                            <form action="{{ route('lead.approveEdit', $lead->uid) }}" method="POST" onsubmit="return confirm('Approve edit request?');">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-success w-100">
                                                    <i class="fas fa-check me-2"></i> Approve Request <br />
                                                    @if($user = $lead->getEditRequestUser())
                                                    <small class="ms-2 text-white-50">
                                                        {{ $user->name }} ({{ $user->roles->pluck('name')->first() ?? 'No Role' }})
                                                    </small>
                                                    @endif
                                                </button>
                                            </form>
                                        </li>
                                        <li class="mb-1">
                                            <form action="{{ route('lead.rejectEdit', $lead->uid) }}" method="POST" onsubmit="return confirm('Reject edit request?');">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-danger w-100">
                                                    <i class="fas fa-times me-2"></i> Reject Requet <br />
                                                    @if($user = $lead->getEditRequestUser())
                                                    <small class="ms-2 text-white-50">
                                                        {{ $user->name }} ({{ $user->roles->pluck('name')->first() ?? 'No Role' }})
                                                    </small>
                                                    @endif
                                                </button>
                                            </form>
                                        </li>
                                        @else
                                        <li class="mb-1">
                                            <a href="{{ route('lead.edit', $lead->uid) }}" class="btn btn-sm btn-warning w-100 text-white @cannot('edit-lead') disabled @endcannot" @cannot('edit-lead') disabled @endcannot>
                                                <i class="fas fa-edit me-2"></i> Edit
                                            </a>
                                        </li>
                                        <li class="mb-1">
                                            <form action="{{ route('lead.destroy', $lead->uid) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this lead?');">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger w-100 @cannot('delete-lead') disabled @endcannot" @cannot('delete-lead') disabled @endcannot>
                                                    <i class="fas fa-trash me-2"></i> Delete
                                                </button>
                                            </form>
                                        </li>
                                        @endif
                                        @endif

                                        {{-- Location --}}
                                        @if($lead->getMeta('latitude') && $lead->getMeta('longitude'))
                                            <li class="mb-1">
                                                <a href="https://www.google.com/maps?q={{ $lead->getMeta('latitude') }},{{ $lead->getMeta('longitude') }}" target="_blank" class="btn btn-sm btn-secondary w-100">
                                                    <i class="fas fa-map-marker-alt me-2"></i> View Location
                                                </a>
                                            </li>
                                        @endif
                                        
                                        @if ($lead->latestFollowup?->status === 'deal_final')
                                            @php
                                                $alreadyCustomer = $lead->metas()
                                                    ->where('meta_key', 'customer_created')
                                                    ->where('meta_value', '1')
                                                    ->exists();
                                            @endphp

                                            @unless($alreadyCustomer)
                                                <li class="mb-1">
                                                    <a href="{{ route('user.create', ['lead' => $lead->uid]) }}"
                                                        class="btn btn-sm btn-info w-100 text-white @cannot('create-user') disabled @endcannot"
                                                        @cannot('create-user') disabled @endcannot>
                                                        <i class="fas fa-user-plus me-2"></i> Create Customer
                                                    </a>
                                                </li>
                                            @endunless
                                        @else
                                            {{-- Add Followup --}}
                                            @can('create-followup')
                                                <li class="mb-1">
                                                    <a href="{{ route('lead.followups.create', $lead->uid) }}" class="btn btn-sm btn-success w-100 text-white">
                                                        <i class="fas fa-plus me-2"></i> Add Followup
                                                    </a>
                                                </li>
                                            @endcan
                                        @endif

                                        {{-- View Followups --}}
                                        <li>
                                            <a href="{{ route('lead.followups.index', $lead->uid) }}" class="btn btn-sm btn-primary w-100 text-white @cannot('view-followup') disabled @endcannot" @cannot('view-followup') disabled @endcannot>
                                                <i class="fas fa-list me-2"></i> View Followups
                                            </a>
                                        </li>

                                    </ul>
                                </div>
                            </td>
                            <td class="text-center pe-4"></td> <!-- empty cell for + button -->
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
        $("#leadTable").DataTable({
            responsive: {
                details: {
                    type: 'column',
                    target: -1,
                    display: $.fn.dataTable.Responsive.display.modal({
                        header: function(row) {
                            return `
                                <div class="ms-2 d-flex align-items-center">
                                    <h5 class="m-0 fw-semibold">Lead Details</h5>
                                </div>
                            `;
                        }
                    }),
                    renderer: function(api, rowIdx, columns) {
                        let data = $.map(columns, function(col) {
                            if (col.columnIndex === 0) return ''; // skip Sl No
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
                {width: "5%", targets: 0 }, // Sl No
                {width: "15%", targets: 1}, // Name
                {width: "10%", targets: 2}, // Lead Status
                {width: "10%", targets: 3}, // Bike of Interest
                {width: "10%", targets: 4}, // Broker
                {width: "15%", targets: 5}, // Notes
                {width: "10%", targets: 6}, // Contact Number
                {width: "10%", targets: 7 }, // Date
                {width: "10%", targets: 8}, // Action
                {width: "5%", targets: 9 } // Responsive control (+)
            ],
            // hiddenColumns is not a valid DataTables property. Responsive handles this automatically.
            dom: '<"dt-top px-2 d-flex flex-wrap justify-content-between align-items-center"<"dt-length"l><"dt-search"f>>t<"dt-bottom pt-2 pe-2"p>'
            , language: {
                search: "_INPUT_"
                , searchPlaceholder: "Search leads..."
                , lengthMenu: "_MENU_"
                , info: ""
                , infoEmpty: ""
                , infoFiltered: ""
                , zeroRecords: "No matching leads found"
                , paginate: {
                    previous: "‹"
                    , next: "›"
                }
                , emptyTable: "No leads available"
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
            console.log('removing modal');
            $(this).remove();
        });
    });

</script>
@endpush
