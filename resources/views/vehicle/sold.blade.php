@extends('layouts.app')

@section('content')
<div class="container px-2">
    <div class="card p-0 rounded-2">
        <!-- 🔹 Header -->
        <div class="p-2 d-flex justify-content-between align-items-center flex-wrap border-bottom">
            <span class="fw-semibold">Sold Vehicles</span>
            <!-- No Add Button for Sold View -->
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
                    <div class="col-md-4 d-flex align-items-end">
                        <button class="btn btn-sm btn-outline-secondary w-100" id="resetFilters">
                            <i class="fas fa-undo me-1"></i> Reset Filters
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
                            <th class="text-center">Sold Date</th>
                            <th class="text-center">Ex-Showroom</th>
                            <th>Dealer</th>
                            <th class="text-center">Sold To</th>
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
                            <td class="text-center align-middle">{{ $v->sold_date ? date('d M, Y', strtotime($v->sold_date)) : '-' }}</td>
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
                                @if($v->lead)
                                    <div><strong>{{ $v->lead->name }}</strong></div>
                                    <small>{{ $v->lead->phone }}</small>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td class="d-none"></td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="12" class="text-center text-muted py-3">No sold vehicles found.</td>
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

                // Get Table Column Data
                // Col 1: Vehicle -> Make, Model, Colour
                var colVehicle = (data[1] || "").toLowerCase();
                var colVehicleText = colVehicle.replace(/<[^>]+>/g, " ").replace(/\s+/g, " ");
                
                // Col 5: In Date (Format: '08 Jan, 2026')
                var colDateStr = data[5] || "";
                var colDate = new Date(colDateStr); 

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

                return true;
            }
        );

        // 🔹 Trigger Redraw on Filter Change
        $('#filterMake, #filterDealer, #filterPayment, #filterModel, #filterDateFrom, #filterDateTo, #filterPriceMin, #filterPriceMax').on('change keyup', function() {
            table.draw();
        });

        // 🔹 Reset Button
        $('#resetFilters').on('click', function() {
            $('#filterMake, #filterModel, #filterDealer, #filterPayment, #filterDateFrom, #filterDateTo, #filterPriceMin, #filterPriceMax').val('');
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
