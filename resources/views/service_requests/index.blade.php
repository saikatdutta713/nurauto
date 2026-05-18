@extends('layouts.app')

@section('content')
<div class="container px-2">

    {{-- SUCCESS/ERROR --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card p-0 rounded-2 shadow-sm">

        {{-- HEADER --}}
        <div class="p-3 d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center border-bottom">
            <h5 class="m-0">Service Requests</h5>

            <form method="GET" action="{{ route('service.requests') }}" class="d-flex gap-2 mt-2 mt-md-0">
                <input type="date" name="filter_date"
                       class="form-control form-control-sm"
                       value="{{ request('filter_date', now()->format('Y-m-d')) }}">
                <button class="btn btn-primary btn-sm">Filter</button>

                @if(request('filter_date'))
                    <a href="{{ route('service.requests') }}" class="btn btn-secondary btn-sm">Reset</a>
                @endif
            </form>
        </div>

        <div class="card-body px-0">
            @if($bookings->count())

                <div class="table-responsive">
                    <table id="serviceRequestsTable" class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Customer</th>
                                <th>Services</th>
                                <th>Date</th>
                                <th>Time Slot</th>
                                <th>Total Cost</th>
                                <th>Status / Invoice</th>
                                <th>Edit</th>
                            </tr>
                        </thead>

                        <tbody>
                        @foreach($bookings as $index => $booking)
                            <tr>
                                <td>{{ $index + 1 }}</td>

                                {{-- CUSTOMER --}}
                                <td>
                                    <button class="btn btn-primary btn-sm"
                                            onclick="viewUser('{{ $booking->user_name }}','{{ $booking->user_email }}','{{ $booking->user_mobile }}')">
                                        View
                                    </button>
                                </td>

                                {{-- SERVICES --}}
                                <td>
                                    <button class="btn btn-secondary btn-sm"
                                            onclick='viewServices(@json($booking->services_list))'>
                                        View
                                    </button>
                                </td>

                                <td>{{ date('d M Y', strtotime($booking->service_date)) }}</td>
                                <td>{{ $booking->time_slot }}</td>
                                <td>₹{{ $booking->total_amount }}</td>

                                {{-- STATUS + INVOICE --}}
                                <td class="d-flex flex-column gap-1">

                                    <select class="form-select form-select-sm w-auto"
                                            onchange="updateStatus({{ $booking->id }}, this.value)">
                                        @foreach(['Requested','Confirmed','Service Start','Service Done','Handed Over'] as $status)
                                            <option value="{{ $status }}" {{ $booking->status === $status ? 'selected' : '' }}>
                                                {{ $status }}
                                            </option>
                                        @endforeach
                                    </select>

                                    {{-- VIEW --}}
                                    @if($booking->invoice_url)
                                        <a href="{{ asset($booking->invoice_url) }}" target="_blank"
                                           class="btn btn-outline-dark btn-sm">
                                            <i class="fas fa-file-invoice"></i> View Invoice
                                        </a>
                                    @endif

                                    {{-- EDIT --}}
                                    @if($booking->status === 'Service Done')
                                        <button class="btn btn-primary btn-sm"
                                                onclick="openEditInvoiceModal({{ $booking->id }})">
                                            <i class="fas fa-edit"></i> Edit Invoice
                                        </button>
                                    @endif

                                    {{-- DOWNLOAD --}}
                                    @if($booking->invoice_url)
                                        <a href="{{ asset($booking->invoice_url) }}" download
                                           class="btn btn-success btn-sm">
                                           <i class="fas fa-download"></i> Download
                                        </a>
                                    @endif

                                </td>

                                {{-- EDIT BOOKING --}}
                                <td>
                                    <a href="{{ route('service.edit', $booking->id) }}"
                                       class="btn btn-warning btn-sm">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                </td>

                            </tr>
                        @endforeach
                        </tbody>

                    </table>
                </div>

            @else
                <div class="alert alert-info text-center m-3">
                    No service requests available.
                </div>
            @endif
        </div>
    </div>
</div>




{{-- VIEW USER MODAL --}}
<div class="modal fade" id="viewModal">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">

      <div class="modal-header bg-dark text-white">
        <h5 class="modal-title">Details</h5>
        <button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body" id="modalBody"></div>

      <div class="modal-footer">
        <button class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
      </div>

    </div>
  </div>
</div>





{{-- EDIT INVOICE MODAL --}}
<div class="modal fade" id="editInvoiceModal">
  <div class="modal-dialog modal-xl modal-dialog-centered">
    <div class="modal-content">

      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title">Edit Invoice</h5>
        <button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">

        <input type="hidden" id="edit_invoice_id">

        <table class="table table-bordered">
            <tr>
                <th width="30%">Customer Name</th>
                <td id="edit_cust_name"></td>
            </tr>
            <tr>
                <th>Mobile</th>
                <td id="edit_cust_mobile"></td>
            </tr>
            <tr>
                <th>Email</th>
                <td id="edit_cust_email"></td>
            </tr>
            <tr>
                <th>Invoice Details</th>
                <td><textarea id="edit_details" class="form-control"></textarea></td>
            </tr>
            <tr>
                <th>Total Amount</th>
                <td><input id="edit_amount" type="number" class="form-control" style="width:200px"></td>
            </tr>
        </table>

        <h5 class="mt-4">Service Items</h5>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Service</th>
                    <th>Date</th>
                    <th>Time Slot</th>
                    <th>Price</th>
                </tr>
            </thead>
            <tbody id="edit_service_rows"></tbody>
        </table>

      </div>

      <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button onclick="saveInvoiceUpdate()" class="btn btn-success">Save Changes</button>
      </div>

    </div>
  </div>
</div>






@push('script')
<script>

function viewUser(name,email,mobile){
    document.getElementById('modalBody').innerHTML =
        `<p><b>Name:</b> ${name}</p>
         <p><b>Email:</b> ${email}</p>
         <p><b>Mobile:</b> ${mobile}</p>`;

    new bootstrap.Modal(document.getElementById('viewModal')).show();
}


function viewServices(services){
    let html = `<div class='list-group'>`;
    services.forEach(s=>{
        html+=`<div class='list-group-item d-flex justify-content-between'>
                <span>${s.name}</span>
                <span class='badge bg-primary'>₹${s.price}</span>
               </div>`;
    });
    html+=`</div>`;

    document.getElementById('modalBody').innerHTML = html;
    new bootstrap.Modal(document.getElementById('viewModal')).show();
}



function openEditInvoiceModal(id){

    document.getElementById("edit_invoice_id").value = id;

    fetch(`/invoice/get/${id}`)
    .then(res => res.json())
    .then(data => {

        document.getElementById("edit_amount").value  = data.amount;
        document.getElementById("edit_details").value = data.details;

        document.getElementById("edit_cust_name").innerText   = data.name;
        document.getElementById("edit_cust_mobile").innerText = data.mobile;
        document.getElementById("edit_cust_email").innerText  = data.email;

        let rows = "";
        data.services.forEach(s => {
            rows += `<tr>
                        <td>${s.name}</td>
                        <td>${s.date}</td>
                        <td>${s.time}</td>
                        <td>₹${s.price}</td>
                     </tr>`;
        });

        document.getElementById("edit_service_rows").innerHTML = rows;

        new bootstrap.Modal(document.getElementById('editInvoiceModal')).show();
    });
}



function saveInvoiceUpdate(){
    let id      = document.getElementById("edit_invoice_id").value;
    let amount  = document.getElementById("edit_amount").value;
    let details = document.getElementById("edit_details").value;

    fetch(`/invoice/update-ajax/${id}`,{
        method: "POST",
        headers:{
            "Content-Type":"application/json",
            "X-CSRF-TOKEN":document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({amount, details})
    })
    .then(res => res.json())
    .then(data => {
        alert(data.message);
        bootstrap.Modal.getInstance(document.getElementById('editInvoiceModal')).hide();
        location.reload();
    });
}


</script>
@endpush

@endsection
