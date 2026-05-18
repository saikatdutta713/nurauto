@extends('layouts.app')

@section('content')
<div class="container px-2">
    <div class="card p-0 rounded-2">
        <!-- 🔹 Header -->
        <div class="p-2 d-flex justify-content-between align-items-center flex-wrap border-bottom">
            <span class="fw-semibold">Vehicle Management</span>
            @can('create-vehicle')
            <a href="{{ route('vehicle.create') }}" class="btn btn-bg btn-sm" style="background: #3a7bd5; color:white">
                <i class="fas fa-plus me-1"></i> Add Vehicle
            </a>
            @endcan
        </div>

        <!-- 🔹 Table Section -->
        <div class="card-body px-0">
            <!-- Filters -->
            <div class="p-3 bg-light border-bottom mb-3">
                <div class="row g-3">
                    <!-- Row 1: Basic Details -->
                    <div class="col-md-3">
                        <label class="form-label small fw-bold text-muted mb-1">Filter by Make:</label>
                        <select id="filterMake" class="form-select form-select-sm select2" data-placeholder="All Makes">
                            <option value="">All Makes</option>
                            @foreach($brands as $brand)
                                <option value="{{ $brand->name }}">{{ $brand->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold text-muted mb-1">Filter by Model:</label>
                        <select id="filterModel" class="form-select form-select-sm select2" data-placeholder="All Models">
                            <option value="">All Models</option>
                            @foreach($models as $model)
                                <option value="{{ $model->name }}">{{ $model->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold text-muted mb-1">Filter by Dealer:</label>
                        <select id="filterDealer" class="form-select form-select-sm select2" data-placeholder="All Dealers">
                            <option value="">All Dealers</option>
                            @foreach($dealers as $dealer)
                                <option value="{{ $dealer->name }}">{{ $dealer->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold text-muted mb-1">Payment Type:</label>
                        <select id="filterPayment" class="form-select form-select-sm">
                            <option value="">All Types</option>
                            <option value="Cash">Cash</option>
                            <option value="Finance">Finance</option>
                        </select>
                    </div>

                    <!-- Row 2: Ranges -->
                    <div class="col-md-2">
                        <label class="form-label small fw-bold text-muted mb-1">Date From:</label>
                        <input type="date" id="filterDateFrom" class="form-control form-control-sm">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small fw-bold text-muted mb-1">Date To:</label>
                        <input type="date" id="filterDateTo" class="form-control form-control-sm">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small fw-bold text-muted mb-1">Price Min (₹):</label>
                        <input type="number" id="filterPriceMin" class="form-control form-control-sm" placeholder="Min">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small fw-bold text-muted mb-1">Price Max (₹):</label>
                        <input type="number" id="filterPriceMax" class="form-control form-control-sm" placeholder="Max">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small fw-bold text-muted mb-1">Stock Age:</label>
                        <select id="filterAge" class="form-select form-select-sm">
                            <option value="">All</option>
                            <option value="0-30">0 - 30 Days</option>
                            <option value="31-60">31 - 60 Days</option>
                            <option value="61-90">61 - 90 Days</option>
                            <option value="90plus">> 90 Days</option>
                        </select>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button class="btn btn-sm btn-outline-secondary w-100" id="resetFilters">
                            <i class="fas fa-undo me-1"></i> Reset
                        </button>
                    </div>
                </div>
            </div>
            <div class="table-responsive overflow-visible">
                <table id="vehicleTable" class="table table-hover w-100" style="width:100%">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center font-weight-light">#</th>
                            <th>Vehicle</th>
                            <th>Chassis & Engine</th>
                            <th>Key & S.Book</th>
                            <th>Battery Details</th>
                            <th class="text-center">In Date</th>
                            <th class="text-center">Ex-Showroom</th>
                            <th>Dealer</th>
                            <th class="text-center">Action</th>
                            <th class="d-none"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($vehicles as $v)
                        <tr class="px-2">
                            <td class="text-center align-middle">{{ $loop->iteration }}</td>
                            <td class="align-middle">
                                <div class="fw-bold text-dark">{{ $v->make }}</div>
                                <div>{{ $v->model }}</div>
                                <small class="text-muted">{{ $v->colour }}</small>
                            </td>
                            <td class="align-middle">
                                <div title="Chassis No">{{ $v->chassis_no }}</div>
                                <small class="text-muted" title="Engine No">{{ $v->engine_no }}</small>
                            </td>
                            <td class="align-middle">
                                <div title="Key No">{{ $v->key_no ?? '-' }}</div>
                                <small class="text-muted" title="Service Book No">{{ $v->service_book_no ?? '-' }}</small>
                            </td>
                            <td class="align-middle">
                                <div title="Battery Make">{{ $v->battery_make ?? '-' }}</div>
                                <small class="text-muted" title="Battery No">{{ $v->battery_no ?? '-' }}</small>
                            </td>
                            @php
                                $age = $v->in_date ? \Carbon\Carbon::parse($v->in_date)->diffInDays(now()) : 0;
                                $age = (int)$age; // Ensure Integer
                                $bgClass = '';
                                if ($age > 60) {
                                    $bgClass = 'bg-danger text-white check-red';
                                } elseif ($age > 30) {
                                    $bgClass = 'bg-warning text-dark check-yellow';
                                }
                            @endphp
                            <td class="text-center align-middle {{ $bgClass }}">
                                <div>{{ $v->in_date ? date('d M, Y', strtotime($v->in_date)) : '-' }}</div>
                                @if($v->in_date)
                                <small class="fw-bold" style="font-size: 0.75rem;">
                                    {{ $age }} Days Old
                                </small>
                                @endif
                            </td>
                            <td class="text-center align-middle">₹{{ $v->exshowroom ? number_format($v->exshowroom, 2) : '-' }}</td>
                            <td class="align-middle">
                                <div>{{ $v->dealer?->name ?? '-' }}</div>
                                @if($v->payment_type)
                                <span class="badge {{ $v->payment_type == 'Cash' ? 'bg-success' : 'bg-primary' }} mt-1">
                                    {{ ucfirst($v->payment_type) }}
                                </span>
                                @else
                                <small class="text-muted">-</small>
                                @endif
                            </td>
                            <td class="text-center align-middle">
                                <div class="dropdown z-50">
                                    <button class="btn btn-sm btn-primary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        Action
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end p-2" style="min-width: 140px;">
                                        @can('edit-vehicle')
                                        <li class="mb-1">
                                            <a href="{{ route('vehicle.edit', $v->id) }}" class="btn btn-sm btn-warning w-100 text-white">
                                                <i class="fas fa-edit me-2"></i> Edit
                                            </a>
                                        </li>
                                        @endcan
                                        
                                        @can('mark-sold-vehicle')
                                        <li class="mb-1">
                                             <button type="button" class="btn btn-sm btn-success w-100" data-bs-toggle="modal" data-bs-target="#markSoldModal{{ $v->id }}">
                                                <i class="fas fa-check-circle me-2"></i> Mark Sold
                                            </button>
                                        </li>
                                        @endcan

                                        @can('delete-vehicle')
                                        <li>
                                            <form action="{{ route('vehicle.destroy', $v->id) }}" method="POST" onsubmit="return confirm('Delete this vehicle?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger w-100">
                                                    <i class="fas fa-trash me-2"></i> Delete
                                                </button>
                                            </form>
                                        </li>
                                        @endcan
                                    </ul>
                                </div>

                                <!-- Mark Sold Modal -->
                                <div class="modal fade" id="markSoldModal{{ $v->id }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <form action="{{ route('vehicle.mark-sold', $v->id) }}" method="POST" class="modal-content">
                                            @csrf
                                            <div class="modal-header">
                                                <h5 class="modal-title">Mark Vehicle as Sold</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body text-start">
                                            <p class="mb-3">Are you sure you want to mark <strong>{{ $v->make }} {{ $v->model }}</strong> as sold?</p>
                                            
                                            <div class="mb-3">
                                                    <label class="form-label">Sold Date</label>
                                                    <input type="date" name="sold_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                                            </div>
                                            
                                            <p class="text-muted small"><i class="fas fa-info-circle me-1"></i> This will move the vehicle to the "Sold Vehicles" list.</p>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                <button type="submit" class="btn btn-success">Confirm Sold</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </td>
                            <td class="d-none"></td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="12" class="text-center text-muted py-3">No vehicles found.</td>
                        </tr>
                        @endforelse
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
        var table = $('#vehicleTable').DataTable({
            responsive: {
                details: {
                    type: 'column',
                    target: -1, // Target the last column (hidden one)
                    display: $.fn.dataTable.Responsive.display.modal({
                        header: function(row) {
                            var data = row.data();
                            return 'Details for ' + data[1]; // Use Vehicle Name
                        }
                    }),
                    renderer: function(api, rowIdx, columns) {
                        let data = $.map(columns, function(col) {
                            if (col.columnIndex === 0) return '';
                            // Don't show hidden control column in details
                            if (col.columnIndex === 9) return ''; 
                            return `
                                <tr class="align-top pe-1">
                                    <td class="fw-semibold text-muted pb-2">${col.title}</td>
                                    <td class="text-dark pb-2">${col.data}</td>
                                </tr>
                            `;
                        }).join('');
                        return data ? $('<div class="table-responsive p-2"><table class="table table-sm table-borderless align-middle mb-0"><tbody>' + data + '</tbody></table></div>') : false;
                    }
                }
            },
            columnDefs: [
                { className: 'dtr-control', orderable: false, targets: -1 },
                { width: "5%", targets: 0 },  // #
                { width: "25%", targets: 1 }, // Make, Model & Colour
                { width: "15%", targets: 2 }, // Chassis & Engine
                { width: "10%", targets: 3 }, // Key & S.Book
                { width: "10%", targets: 4 }, // Battery
                { width: "10%", targets: 5 }, // In Date
                { width: "10%", targets: 6 }, // Ex-Showroom
                { width: "10%", targets: 7 }, // Dealer
                { width: "5%", targets: 8 },  // Action
                { width: "0%", targets: 9 }   // Resp Control
            ],
            dom: '<"dt-top px-2 d-flex flex-wrap justify-content-between align-items-center"<"dt-length"l><"dt-search"f>>t<"dt-bottom pt-2 pe-2"p>',
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Search vehicles...",
                lengthMenu: "_MENU_",
                zeroRecords: "No matching vehicles found",
                emptyTable: "No vehicles available",
                paginate: { previous: "‹", next: "›" }
            },
            order: [[0, 'asc']],
            pageLength: 10,
            lengthMenu: [10, 25, 50, 100],
            drawCallback: function(settings) {
                var api = this.api();
                var pages = api.page.info().pages;
                // 'dt-bottom' is the custom class used in 'dom' for the pagination container
                if (pages <= 1) {
                    $('.dt-bottom').hide();
                } else {
                    $('.dt-bottom').show();
                }
            }
        });

        // 🔹 Custom Filtering Logic (Robust)
        $.fn.dataTable.ext.search.push(
            function(settings, data, dataIndex) {
                // Return true if table id doesn't match (avoid conflict if multiple tables)
                if (settings.nTable.id !== 'vehicleTable') {
                    return true;
                }

                // Get Filter Values (Trimmed and Lowercase)
                var make = ($('#filterMake').val() || '').toLowerCase().trim();
                var model = ($('#filterModel').val() || '').toLowerCase().trim();
                var dealer = ($('#filterDealer').val() || '').toLowerCase().trim();
                var payment = ($('#filterPayment').val() || '').toLowerCase().trim();
                
                var dateFrom = $('#filterDateFrom').val();
                var dateTo = $('#filterDateTo').val();
                var priceMin = parseFloat($('#filterPriceMin').val());
                var priceMax = parseFloat($('#filterPriceMax').val());
                var ageFilter = $('#filterAge').val();

                // Get Table Column Data
                // Col 1: Vehicle -> Make, Model, Colour
                var colVehicle = (data[1] || "").toLowerCase();
                var colVehicleText = colVehicle.replace(/<[^>]+>/g, " ").replace(/\s+/g, " ");
                
                // Col 5: In Date (Format: '08 Jan, 2026')
                var colDateRaw = data[5] || "";
                // Extract date string by regex to avoid HTML tag interference
                var colDateText = colDateRaw.replace(/<[^>]+>/g, " ").trim();
                var dateMatch = colDateText.match(/(\d{1,2}\s[a-zA-Z]{3},\s\d{4})/);
                var colDate = dateMatch ? new Date(dateMatch[0]) : new Date("Invalid"); 

                // Col 6: Ex-Showroom (Format: '₹1,20,000.00')
                var colPriceStr = data[6] || "0";
                var colPrice = parseFloat(colPriceStr.replace(/[^\d.-]/g, ''));

                // --- Check Matches ---

                // Check Make
                if (make !== '' && !colVehicleText.includes(make)) return false;

                // Check Model
                if (model !== '' && !colVehicleText.includes(model)) return false;

                // Check Dealer
                var colDealerText = (data[7] || "").toLowerCase().replace(/<[^>]+>/g, " ");
                if (dealer !== '' && !colDealerText.includes(dealer)) return false;

                // Check Payment Type
                if (payment !== '' && !colDealerText.includes(payment)) return false;

                // Check Date Range
                if (dateFrom) {
                    var dFrom = new Date(dateFrom);
                    // Reset time to midnight for fair comparison
                    dFrom.setHours(0,0,0,0);
                    if (colDate < dFrom) return false;
                }
                if (dateTo) {
                    var dTo = new Date(dateTo);
                    dTo.setHours(23,59,59,999);
                    if (colDate > dTo) return false;
                }

                // Check Price Range
                if (!isNaN(priceMin) && colPrice < priceMin) return false;
                if (!isNaN(priceMax) && colPrice > priceMax) return false;

                // Check Age
                if (ageFilter) {
                    // Calculate days old
                    var today = new Date();
                    today.setHours(0,0,0,0);
                    // colDate is already parsed above. Ensure it's valid.
                    if (colDate.toString() !== 'Invalid Date') {
                         var diffTime = Math.abs(today - colDate);
                         var diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)); 
                         
                         if (ageFilter === '0-30' && diffDays > 30) return false;
                         if (ageFilter === '31-60' && (diffDays < 31 || diffDays > 60)) return false;
                         if (ageFilter === '61-90' && (diffDays < 61 || diffDays > 90)) return false;
                         if (ageFilter === '90plus' && diffDays <= 90) return false;
                    }
                }

                return true;
            }
        );

        // 🔹 Trigger Redraw on Filter Change
        $('#filterMake, #filterDealer, #filterPayment, #filterModel, #filterDateFrom, #filterDateTo, #filterPriceMin, #filterPriceMax, #filterAge').on('change keyup', function() {
            table.draw();
        });

        // 🔹 Reset Button
        $('#resetFilters').on('click', function() {
            $('#filterMake, #filterModel, #filterDealer, #filterPayment, #filterDateFrom, #filterDateTo, #filterPriceMin, #filterPriceMax, #filterAge').val('');
            table.draw();
        });

        // Fix modal layout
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
