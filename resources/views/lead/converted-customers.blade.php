@extends('layouts.app')

@section('content')
<div class="container px-2">
    <div class="card p-0 rounded-2">
        <div class="p-2 d-flex justify-content-between align-items-center flex-wrap border-bottom">
            <span class="fw-bold">Converted Customers (Workflow Management)</span>
        </div>
        <div class="card-body px-0">
            <div class="table-responsive">
                <table class="table table-hover w-100" id="convertedCustomerTable">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Customer</th>
                            <th>Vehicle Info</th>
                            <th>Dealer Payment</th>
                            <th>Insurance</th>
                            <th>Registration</th>
                            <th></th> <!-- Responsive Column -->
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($customers as $customer)
                        @php
                            $chassis = $customer->getMeta('chassis_no');
                            $vehicle = \App\Models\Vehicle::where('chassis_no', $chassis)->first();
                            $paymentType = $vehicle ? $vehicle->payment_type : 'unknown'; // Credit or Cash
                            
                            $dealerPaymentStatus = $customer->getMeta('dealer_payment_status');
                            $insuranceStatus = $customer->getMeta('insurance_status');
                            $registrationStatus = $customer->getMeta('registration_status');
                            $registrationPaymentStatus = $customer->getMeta('registration_payment_status');
                        @endphp
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $customer->name }} <br><small class="text-muted">{{ $customer->phone }}</small></td>
                            <td>
                                Model: {{ $customer->getMeta('bike_model') }} <br>
                                Chassis: {{ $chassis }} <br>
                                <span class="badge bg-secondary">{{ ucfirst($paymentType) }}</span>
                            </td>
                            
                            {{-- Step 1: Dealer Payment --}}
                            <td>
                                @if($paymentType === 'Credit')
                                    @if($dealerPaymentStatus === 'paid')
                                        <span class="badge bg-success">Paid</span>
                                    @elseif($dealerPaymentStatus === 'initiated')
                                        <span class="badge bg-warning text-dark">Initiated</span>
                                    @else
                                        <form action="{{ route('lead.initiate-dealer-payment') }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="customer_id" value="{{ $customer->id }}">
                                            <button type="submit" class="btn btn-sm btn-primary">Make Payment to Dealer</button>
                                        </form>
                                    @endif
                                @else
                                    <span class="text-muted">Skipped (Cash)</span>
                                @endif
                            </td>

                            {{-- Step 2: Insurance --}}
                            <td>
                                {{-- Logic: Show Initiate Insurance only if Dealer Payment is Done OR Skipped --}}
                                @php
                                    $dealerPaymentDone = ($paymentType === 'Cash' || $dealerPaymentStatus === 'paid');
                                @endphp

                                @if($dealerPaymentDone)
                                    @if(!$insuranceStatus)
                                        <button type="button" class="btn btn-sm btn-info text-white" data-bs-toggle="modal" data-bs-target="#assignAgentModal{{ $customer->id }}">
                                            Initiate Insurance
                                        </button>
                                    @elseif($insuranceStatus === 'assigned')
                                        <span class="badge bg-warning text-dark">Agent Assigned</span>
                                    @elseif($insuranceStatus === 'docs_uploaded' || $insuranceStatus === 'policy_generated')
                                        <span class="badge bg-success">Docs Uploaded</span>
                                        @if($doc = $customer->getMeta('insurance_document'))
                                            <br><a href="{{ asset('storage/' . $doc) }}" target="_blank" class="text-decoration-none small">View Doc</a>
                                        @endif
                                    @else 
                                        {{ ucfirst(str_replace('_', ' ', $insuranceStatus)) }}
                                    @endif
                                @else
                                    <small class="text-muted">Waiting for Dealer Payment</small>
                                @endif

                                <!-- Assign Agent Modal -->
                                <div class="modal fade" id="assignAgentModal{{ $customer->id }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <form action="{{ route('lead.assign-insurance-agent') }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="customer_id" value="{{ $customer->id }}">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Assign Insurance Agent</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <label class="form-label">Select Agent</label>
                                                        <select name="agent_id" class="form-select agent-select" required onchange="updateCreditInfo(this)">
                                                            <option value="">-- Select Agent --</option>
                                                            @foreach($insuranceAgents as $agent)
                                                                <option value="{{ $agent->id }}" 
                                                                    data-limit="{{ $agent->credit_limit }}" 
                                                                    data-balance="{{ $agent->wallet_balance }}">
                                                                    {{ $agent->name }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                        <div class="mt-2 text-info credit-info d-none">
                                                            <small>Credit Limit: ₹<span class="limit"></span> | Used: ₹<span class="used"></span> | Available: ₹<span class="available"></span></small>
                                                        </div>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Payment Mode</label>  
                                                        <div>
                                                            <div class="form-check form-check-inline">
                                                                <input class="form-check-input" type="radio" name="payment_mode" value="cash" required>
                                                                <label class="form-check-label">Cash</label>
                                                            </div>
                                                            <div class="form-check form-check-inline">
                                                                <input class="form-check-input" type="radio" name="payment_mode" value="credit" required>
                                                                <label class="form-check-label">Credit</label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                    <button type="submit" class="btn btn-primary">Assign</button>
                                                </div>
                                            </form>
                                            <script>
                                                function updateCreditInfo(select) {
                                                    const option = select.options[select.selectedIndex];
                                                    const limit = parseFloat(option.getAttribute('data-limit') || 0);
                                                    const balance = parseFloat(option.getAttribute('data-balance') || 0);
                                                    const infoDiv = select.parentElement.querySelector('.credit-info');
                                                    
                                                    if (select.value) {
                                                        infoDiv.querySelector('.limit').innerText = limit.toFixed(2);
                                                        infoDiv.querySelector('.used').innerText = balance.toFixed(2);
                                                        infoDiv.querySelector('.available').innerText = (limit - balance).toFixed(2);
                                                        infoDiv.classList.remove('d-none');
                                                    } else {
                                                        infoDiv.classList.add('d-none');
                                                    }
                                                }
                                            </script>
                                        </div>
                                    </div>
                                </div>
                            </td>

                            {{-- Step 3: Registration --}}
                            <td>
                                @if($insuranceStatus === 'docs_uploaded' || $insuranceStatus === 'policy_generated')
                                    @if(!$registrationStatus)
                                        @hasanyrole('backoffice|admin')
                                            <form action="{{ route('lead.initiate-registration') }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="customer_id" value="{{ $customer->id }}">
                                                <button type="submit" class="btn btn-sm btn-success">Initiate Registration</button>
                                            </form>]
                                        @endhasanyrole
                                    @else
                                        <span class="badge bg-success">Initiated</span>
                                        
                                        @if(!$registrationPaymentStatus)
                                            @if($customer->hasRole('customer'))
                                                @hasanyrole('backoffice|admin')
                                                    <form action="{{ route('lead.initiate-registration-payment') }}" method="POST" class="mt-2 text-center">
                                                        @csrf
                                                        <input type="hidden" name="customer_id" value="{{ $customer->id }}">
                                                        <button type="submit" class="btn btn-sm btn-outline-primary" title="Send to Accountant for Payment">
                                                            <i class="fas fa-money-bill-wave"></i> Initiate Payment
                                                        </button>
                                                    </form>
                                                @endhasanyrole
                                            @endif
                                        @elseif($registrationPaymentStatus === 'pending_accountant')
                                            <span class="badge bg-warning text-dark mt-2 d-block" style="font-size: 0.7rem;">Payment: Accountant</span>
                                        @elseif($registrationPaymentStatus === 'pending_admin')
                                            <span class="badge bg-info text-dark mt-2 d-block" style="font-size: 0.7rem;">Payment: Admin</span>
                                        @elseif($registrationPaymentStatus === 'paid')
                                            <span class="badge bg-success mt-2 d-block" style="font-size: 0.7rem;">Payment: Paid</span>
                                            
                                            @php
                                                $rtoStatus = $customer->getMeta('rto_status');
                                            @endphp

                                            @if(!$rtoStatus)
                                                @hasanyrole('backoffice|admin')
                                                    <button type="button" class="btn btn-sm btn-dark mt-2" data-bs-toggle="modal" data-bs-target="#assignRtoAgentModal{{ $customer->id }}">
                                                        Initiate RTO Process
                                                    </button>
                                                @endhasanyrole
                                            @else
                                                <span class="badge bg-secondary mt-2 d-block" style="font-size: 0.7rem;">RTO: {{ ucfirst($rtoStatus) }}</span>
                                                
                                                @php
                                                    $rtoDocs = json_decode($customer->getMeta('rto_documents', '[]'), true);
                                                @endphp

                                                @if(is_array($rtoDocs) && count($rtoDocs) > 0)
                                                    <div class="mt-1 text-center">
                                                        <a href="#" class="text-decoration-none small text-dark fw-bold" data-bs-toggle="modal" data-bs-target="#rtoDocsModal{{ $customer->id }}">
                                                            <i class="fas fa-paperclip"></i> Files ({{ count($rtoDocs) }})
                                                        </a>
                                                    </div>

                                                    <!-- RTO Docs Modal -->
                                                    <div class="modal fade" id="rtoDocsModal{{ $customer->id }}" tabindex="-1" aria-hidden="true">
                                                        <div class="modal-dialog modal-sm modal-dialog-centered">
                                                            <div class="modal-content">
                                                                <div class="modal-header py-2 bg-light">
                                                                    <h6 class="modal-title fw-bold small">RTO Documents</h6>
                                                                    <button type="button" class="btn-close btn-sm" data-bs-dismiss="modal"></button>
                                                                </div>
                                                                <div class="modal-body p-0">
                                                                    <div class="list-group list-group-flush">
                                                                        @foreach($rtoDocs as $doc)
                                                                            <a href="{{ asset('storage/' . $doc) }}" target="_blank" class="list-group-item list-group-item-action small d-flex align-items-center justify-content-between">
                                                                                <span><i class="fas fa-file-pdf text-danger me-2"></i> Document {{ $loop->iteration }}</span>
                                                                                <i class="fas fa-external-link-alt text-muted" style="font-size: 0.7rem;"></i>
                                                                            </a>
                                                                        @endforeach
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endif
                                            @endif

                                            <!-- Assign RTO Agent Modal -->
                                            <div class="modal fade" id="assignRtoAgentModal{{ $customer->id }}" tabindex="-1" aria-hidden="true">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <form action="{{ route('lead.assign-rto-agent') }}" method="POST">
                                                            @csrf
                                                            <input type="hidden" name="customer_id" value="{{ $customer->id }}">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title">Assign RTO Agent</h5>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <div class="mb-3">
                                                                    <label class="form-label">Select RTO Agent</label>
                                                                    <select name="agent_id" class="form-select agent-select" required onchange="updateCreditInfo(this)">
                                                                        <option value="">-- Select Agent --</option>
                                                                        @foreach($rtoAgents as $agent)
                                                                            <option value="{{ $agent->id }}" 
                                                                                data-limit="{{ $agent->credit_limit ?? 50000 }}" 
                                                                                data-balance="{{ $agent->wallet_balance ?? 0 }}">
                                                                                {{ $agent->name }}
                                                                            </option>
                                                                        @endforeach
                                                                    </select>
                                                                    <div class="mt-2 text-info credit-info d-none">
                                                                        <small>Credit Limit: ₹<span class="limit"></span> | Used: ₹<span class="used"></span> | Available: ₹<span class="available"></span></small>
                                                                    </div>
                                                                </div>
                                                                <div class="mb-3">
                                                                    <label class="form-label">Payment Mode</label>  
                                                                    <div>
                                                                        <div class="form-check form-check-inline">
                                                                            <input class="form-check-input" type="radio" name="payment_mode" value="cash" required>
                                                                            <label class="form-check-label">Cash</label>
                                                                        </div>
                                                                        <div class="form-check form-check-inline">
                                                                            <input class="form-check-input" type="radio" name="payment_mode" value="credit" required>
                                                                            <label class="form-check-label">Credit</label>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                                <button type="submit" class="btn btn-primary">Assign RTO Agent</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>

                                        @endif
                                    @endif
                                @else
                                    <small class="text-muted">Waiting for Insurance</small>
                                @endif
                            </td>
                            <td></td> <!-- Responsive -->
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
        $("#convertedCustomerTable").DataTable({
            responsive: {
                details: {
                    type: 'column',
                    target: -1,
                    display: $.fn.dataTable.Responsive.display.modal({
                        header: function(row) {
                            return `
                                <div class="ms-2 d-flex align-items-center">
                                    <h5 class="m-0 fw-semibold">Customer Details</h5>
                                </div>
                            `;
                        }
                    }),
                    renderer: function(api, rowIdx, columns) {
                        let data = $.map(columns, function(col) {
                            if (col.columnIndex === 0 || col.columnIndex === 6) return '';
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
                {width: "5%", targets: 0},
                {width: "20%", targets: 1}, // Customer
                {width: "20%", targets: 2}, // Vehicle
                {width: "15%", targets: 3}, // Dealer Payment
                {width: "15%", targets: 4}, // Insurance
                {width: "15%", targets: 5}, // Registration
                {width: "5%", targets: 6} // Resp
            ],
            dom: '<"dt-top px-2 d-flex flex-wrap justify-content-between align-items-center"<"dt-length"l><"dt-search"f>>t<"dt-bottom pt-2 pe-2"p>',
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Search...",
                lengthMenu: "_MENU_",
                info: "",
                infoEmpty: "",
                infoFiltered: "",
                zeroRecords: "No matching records found",
                emptyTable: "No converted customers found",
                paginate: {
                    previous: "‹",
                    next: "›"
                }
            },
            order: [[0, 'asc']],
            pageLength: 10,
            lengthMenu: [10, 25, 50, 100]
        });

        // Modal fixes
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
