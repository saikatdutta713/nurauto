@extends('layouts.app')

@section('content')
<div class="container px-2">
    <div class="card p-0 rounded-2">
        <div class="p-2 d-flex justify-content-between align-items-center flex-wrap border-bottom">
            <span>Leads with Latest Followup Status: {{ ucfirst(str_replace('_', ' ', $status)) }}</span>
            <a href="{{ url()->previous() }}" class="btn btn-sm btn-secondary">
                <i class="fas fa-arrow-left"></i> Back
            </a>
        </div>
        <div class="card-body px-0">
            <div class="table-responsive overflow-visible">
                <table id="leadTable" class="table table-hover w-100" style="width:100%">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center font-weight-light">#</th>
                            <th>Name</th>
                            <th>Contact</th>
                            <th class="bike_interest">Bike Interest</th>
                            <th class="notes">Notes</th>
                            <th class="lead_status">Lead Status</th>
                            <th>Data</th>
                            <th>Action</th>
                            <th></th> <!-- responsive + button -->
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($leads as $index => $lead)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td>{{ $lead->name }}</td>
                            <td>{{ $lead->phone }}</td>
                            <td>{{ $lead->getMeta('bike_of_interest') ?? '-' }}</td>
                            <td>{{ $lead->getMeta('notes') ?? '-' }}</td>
                            <td>
                                {{ $lead->latestFollowup?->status 
                                    ? ucfirst(str_replace('_', ' ', $lead->latestFollowup->status)) 
                                    : 'New Lead' }}
                            </td>
                            <td>{{ $lead->created_at->format('d M, Y') }}</td>
                            <td>
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-primary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        Actions
                                    </button>
                                    <ul class="dropdown-menu p-2" style="min-width: 180px;">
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
                                            <a href="{{ route('lead.followups.index', $lead->uid) }}" class="btn btn-sm btn-primary w-100 d-flex align-items-center justify-content-center text-white @cannot('view-followup') disabled @endcannot" @cannot('view-followup') disabled @endcannot>
                                                <i class="fas fa-list me-2"></i> View Followups
                                            </a>
                                        </li>

                                    </ul>
                                </div>
                            </td>
                            <td class="text-center"></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @if($leads->isEmpty())
                    <div class="text-center py-3 text-muted">No leads found for this status.</div>
                @endif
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
                            return `<div class="ms-2 d-flex align-items-center">
                                        <h5 class="m-0 fw-semibold">Lead Details</h5>
                                    </div>`;
                        }
                    }),
                    renderer: function(api, rowIdx, columns) {
                        let data = $.map(columns, function(col) {
                            if (col.columnIndex === 0) return '';
                            return `<tr class="align-top pe-1">
                                        <td class="fw-semibold text-muted pb-3">${col.title}</td>
                                        <td class="text-dark pb-3">${col.data}</td>
                                    </tr>`;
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
                { width: "15%", targets: 1 },  // Name
                { width: "10%", targets: 2 },  // Contact
                { width: "18%", targets: 3 },  // Bike Interest
                { width: "18%", targets: 4 },  // Notes
                { width: "10%", targets: 5 },  // Lead Status
                { width: "10%", targets:6 },   // Date
                { width: "10%", targets: 7 },  // Action
                { width: "5%", targets: 8 }    // Responsive +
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