@extends('layouts.app')

@section('content')
<div class="container px-2">
    <div class="card p-0 rounded-2">
        <div class="p-2 d-flex justify-content-between align-items-center flex-wrap border-bottom gap-3">
            <span class="fw-semibold">Master Vehicle Stock Management</span>
            <div>
                @can('manage-vehicle-stock')
                <button type="button" class="btn btn-sm text-white me-2" style="background: #3a7bd5;" data-bs-toggle="modal" data-bs-target="#addBrandModal">
                    <i class="fas fa-plus me-1"></i> Add Brand
                </button>
                <button type="button" class="btn btn-sm text-white" style="background: #3a7bd5;" data-bs-toggle="modal" data-bs-target="#addModelModal">
                    <i class="fas fa-plus me-1"></i> Add Model
                </button>
                @endcan
            </div>
        </div>

        <div class="card-body px-0">
            <!-- Filters -->
            <div class="row p-3 bg-light border-bottom g-3 mx-0 mb-3">
                <div class="col-md-3">
                    <label class="form-label small fw-bold text-muted mb-1">Filter by Brand:</label>
                    <select id="filterBrand" class="form-select form-select-sm">
                        <option value="">All Brands</option>
                        @foreach($brands as $brand)
                            <option value="{{ $brand->name }}">{{ $brand->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold text-muted mb-1">Stock Status:</label>
                    <select id="filterStock" class="form-select form-select-sm">
                        <option value="">All Status</option>
                        <option value="in_stock">In Stock (Available)</option>
                        <option value="out_of_stock">Out of Stock</option>
                    </select>
                </div>
                <div class="col-md-6 d-flex align-items-end">
                    <button class="btn btn-sm btn-outline-secondary" id="resetFilters">
                        <i class="fas fa-undo me-1"></i> Reset Filters
                    </button>
                </div>
            </div>

             <div class="table-responsive p-2">
                <table id="stockTable" class="table table-hover w-100">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center font-weight-light">#</th>
                            <th class="align-middle">Make (Brand)</th>
                            <th class="align-middle">Model</th>
                            <th class="text-center align-middle">Stock</th>
                            <th class="text-center align-middle">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($models as $model)
                        <tr>
                            <td class="text-center align-middle">{{ $loop->iteration }}</td>
                            <td class="align-middle">{{ $model->brand->name ?? '-' }}</td>
                            <td class="align-middle">{{ $model->name }}</td>
                            <td class="text-center align-middle">
                                <span class="badge bg-info text-dark" title="Live Inventory Count">{{ $model->current_stock }}</span>
                            </td>
                            <td class="text-center align-middle">
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-primary dropdown-toggle my-1" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        Action
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end p-2" style="min-width: 140px;">
                                        @can('view-vehicle-stock')
                                        <li class="mb-1">
                                            <button type="button" class="btn btn-sm btn-info w-100 text-white view-stock-btn" data-id="{{ $model->id }}">
                                                <i class="fas fa-eye me-2"></i> View Stock
                                            </button>
                                        </li>
                                        @endcan
                                        @can('manage-vehicle-stock')
                                        <li class="mb-1">
                                            <a href="#" class="btn btn-sm btn-warning w-100 text-white">
                                                <i class="fas fa-edit me-2"></i> Edit
                                            </a>
                                        </li>
                                        <li>
                                            <button type="button" class="btn btn-sm btn-danger w-100">
                                                <i class="fas fa-trash me-2"></i> Delete
                                            </button>
                                        </li>
                                        @endcan
                                    </ul>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
             </div>
        </div>
    </div>
</div>

<!-- Add Brand Modal -->
<div class="modal fade" id="addBrandModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('vehicle-stock.store-brand') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title">Add Brand</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Brand Name</label>
                    <input type="text" name="name" class="form-control" required placeholder="e.g. Hero, Honda">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">Save Brand</button>
            </div>
        </form>
    </div>
</div>

<!-- Add Model Modal -->
<div class="modal fade" id="addModelModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('vehicle-stock.store-model') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title">Add Model</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Brand</label>
                    <select name="vehicle_brand_id" class="form-select" required>
                        <option value="">Select Brand</option>
                        @foreach($brands as $brand)
                            <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Model Name</label>
                    <input type="text" name="name" class="form-control" required placeholder="e.g. Splendor Plus">
                </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">Save Model</button>
            </div>
        </form>
    </div>
</div>






<style>
    @media print {
        @page {
            size: auto;
            margin: 5mm;
        }

        /* Hide the Scrollbar but allow printing flow */
        html, body {
            height: auto !important;
            overflow: visible !important;
            margin: 0 !important;
            padding: 0 !important;
            background-color: white !important;
        }

        /* Hide everything by default */
        body {
            visibility: hidden;
        }

        /* Only show modal and its children */
        #viewStockModal {
            visibility: visible !important;
            position: absolute; /* Key fix: fixed causes repetition */
            left: 0;
            top: 0;
            width: 100%;
            height: auto !important;
            margin: 0;
            padding: 0;
            background-color: white !important;
            z-index: 9999;
        }

        /* Force visibility of children */
        #viewStockModal * {
            visibility: visible !important;
        }

        #viewStockModal .modal-dialog {
            width: 100% !important;
            max-width: 100% !important;
            margin: 0 !important;
            padding: 20px !important;
            box-shadow: none !important;
        }

        #viewStockModal .modal-content {
            border: none !important;
            box-shadow: none !important;
        }

        /* Hide specific modal UI elements */
        .btn-close, 
        .modal-footer, 
        .fa-chevron-left, 
        .fa-chevron-right,
        .modal-backdrop {
            display: none !important;
        }

        /* Expand table content */
        .table-responsive {
            max-height: none !important;
            overflow: visible !important;
            display: block !important;
        }
    }
</style>

<!-- View Stock Modal -->
<div class="modal fade" id="viewStockModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <!-- Header -->
            <div class="modal-header border-bottom-0 p-4 pb-0">
                <div class="d-flex align-items-center w-100">
                    <div class="icon-box bg-primary bg-opacity-10 p-3 rounded-3 me-3 text-primary">
                        <i class="fas fa-box-open fa-lg"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold text-dark mb-0">Vehicle Stock Details</h5>
                        <p class="text-muted small mb-0">View current inventory status</p>
                    </div>
                    <button type="button" class="btn-close ms-auto" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
            </div>

            <div class="modal-body p-4">
                <!-- Info Section -->
                <div class="row g-3 align-items-center mb-4 border-bottom pb-4">
                    <div class="col-md-8">
                        <h4 class="fw-bold text-primary mb-1 text-break" id="viewStockModelName">LOADING...</h4>
                        <div class="d-flex flex-wrap align-items-center text-muted small gap-3">
                            <span><span class="fw-semibold text-dark">Make:</span> <span id="viewStockBrand">-</span></span>
                            <span><span class="fw-semibold text-dark">Year:</span> 2025</span>
                        </div>
                    </div>
                    <div class="col-md-4 d-flex justify-content-md-end">
                        <div class="card border-0 bg-light rounded-3 px-4 py-2 text-center w-auto shadow-sm">
                            <span class="text-uppercase text-muted" style="font-size: 0.7rem; letter-spacing: 0.5px;">Total Stock</span>
                            <h3 class="fw-bold text-dark mb-0 mt-1" id="viewStockTotalCount">0</h3>
                        </div>
                    </div>
                </div>

                <!-- Table Section -->
                <div class="border rounded-3 overflow-hidden">
                    <div class="table-responsive" style="max-height: 350px;">
                        <table class="table mb-0 align-middle">
                            <thead class="bg-light sticky-top">
                                <tr>
                                    <th class="py-3 ps-4 text-secondary text-uppercase fw-semibold" style="font-size: 0.75rem;">#</th>
                                    <th class="py-3 text-secondary text-uppercase fw-semibold" style="font-size: 0.75rem;">Chassis No</th>
                                    <th class="py-3 text-secondary text-uppercase fw-semibold" style="font-size: 0.75rem;">Engine No</th>
                                    <th class="py-3 text-secondary text-uppercase fw-semibold" style="font-size: 0.75rem;">Colour</th>
                                    <th class="py-3 text-secondary text-uppercase fw-semibold" style="font-size: 0.75rem;">Dealer</th>
                                    <th class="py-3 pe-4 text-end text-secondary text-uppercase fw-semibold" style="font-size: 0.75rem;">Status</th>
                                </tr>
                            </thead>
                            <tbody id="viewStockBody">
                                <!-- Data populated via JS -->
                            </tbody>
                        </table>
                    </div>
                    <!-- Mock Footer for Table (Pagination Look) -->
                    <div class="bg-light p-3 border-top d-flex justify-content-between align-items-center text-muted small">
                        <span id="viewStockResultCount">Showing 0 results</span>
                        <div>
                            <i class="fas fa-chevron-left me-3" style="cursor: pointer; opacity: 0.5;"></i>
                            <i class="fas fa-chevron-right" style="cursor: pointer; opacity: 0.5;"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <div class="modal-footer border-top-0 p-4 pt-0 bg-transparent">
                <button type="button" class="btn btn-outline-secondary px-4 me-2" onclick="window.print()">Print Details</button>
                <button type="button" class="btn btn-dark px-4" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('script')
<script>
    $(document).ready(function() {
        var table = $('#stockTable').DataTable({
            responsive: true,
            order: [[1, 'asc']], // Sort by Make (Brand) column by default
            columnDefs: [
                { width: "5%", targets: 0 },
                { width: "25%", targets: 1 },
                { width: "40%", targets: 2 },
                { width: "15%", targets: 3 },
                { width: "15%", targets: 4 }, // Action
                { orderable: false, targets: 4 }
            ],
            dom: '<"dt-top px-2 d-flex flex-wrap justify-content-between align-items-center"<"dt-length"l><"dt-search"f>>t<"dt-bottom pt-2 pe-2"p>',
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Search stocks...",
                lengthMenu: "_MENU_",
                zeroRecords: "No matching models found",
                emptyTable: "No models found. Add a brand and model to start.",
                paginate: { previous: "‹", next: "›" }
            },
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

        // Custom filtering function for 'Stock Status'
        $.fn.dataTable.ext.search.push(
            function(settings, data, dataIndex) {
                var status = $('#filterStock').val();
                // Column 3 is 'Stock', parse text content to get number
                var stockContent = data[3] || "0"; 
                // Remove HTML tags to get pure number (e.g., from <span...>1</span>)
                var stock = parseFloat(stockContent.replace(/<[^>]+>/g, "")) || 0;

                if (status === 'in_stock') {
                    return stock > 0;
                }
                if (status === 'out_of_stock') {
                    return stock === 0;
                }
                return true;
            }
        );

        // Filter Event Listeners
        $('#filterBrand').on('change', function() {
            table.column(1).search(this.value).draw();
        });

        $('#filterStock').on('change', function() {
            table.draw();
        });

        $('#resetFilters').on('click', function() {
            $('#filterBrand').val('').trigger('change');
            $('#filterStock').val('').trigger('change');
        });

        // View Stock Logic
        $(document).on('click', '.view-stock-btn', function() {
            let modelId = $(this).data('id');
            let modal = $('#viewStockModal');
            
            // Elements
            let elModelName = $('#viewStockModelName');
            let elBrand = $('#viewStockBrand');
            let elTotalCount = $('#viewStockTotalCount');
            let elBody = $('#viewStockBody');
            let elResultCount = $('#viewStockResultCount');

            // Show modal and Loading state
            modal.modal('show');
            elModelName.text('LOADING...');
            elBrand.text('-');
            elTotalCount.text('0');
            elBody.html('<tr><td colspan="6" class="text-center py-5"><div class="spinner-border text-primary" role="status"></div></td></tr>');

            // Fetch data
            $.ajax({
                url: '/vehicle-stock/' + modelId + '/vehicles',
                type: 'GET',
                success: function(response) {
                    elModelName.text(response.model);
                    elBrand.text(response.brand);
                    
                    let stockCount = response.vehicles.length;
                    elTotalCount.text(stockCount);
                    elResultCount.text('Showing ' + stockCount + ' result' + (stockCount !== 1 ? 's' : ''));
                    
                    elBody.empty();

                    if (stockCount > 0) {
                        $.each(response.vehicles, function(index, vehicle) {
                            let dealerName = vehicle.dealer ? vehicle.dealer.name : '—';
                            // Mock logic for status pill style
                            let statusBadge = '<span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-2"><i class="fas fa-circle me-1" style="font-size: 0.5rem;"></i> In Stock</span>';
                            
                            // Try to map basic colors to CSS valid colors, default to black if complex string
                            let colorDot = vehicle.colour ? vehicle.colour.toLowerCase() : 'black';
                            
                            elBody.append(`
                                <tr>
                                    <td class="ps-4 text-muted">${index + 1}</td>
                                    <td class="fw-bold text-dark">
                                        <i class="fas fa-barcode text-muted me-2"></i> ${vehicle.chassis_no}
                                    </td>
                                    <td class="text-secondary small font-monospace">${vehicle.engine_no}</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <span class="rounded-circle border me-2" style="width: 12px; height: 12px; background-color: ${colorDot};"></span>
                                            <span class="text-dark">${vehicle.colour || '-'}</span>
                                        </div>
                                    </td>
                                    <td class="text-muted small">${dealerName}</td>
                                    <td class="pe-4 text-end">${statusBadge}</td>
                                </tr>
                            `);
                        });
                    } else {
                        elBody.html('<tr><td colspan="6" class="text-center py-5 text-muted">No vehicles found currently in stock.</td></tr>');
                    }
                },
                error: function() {
                    elModelName.text('Error Loading Data');
                    elBody.html('<tr><td colspan="6" class="text-center py-5 text-danger">Failed to load data. Please try again.</td></tr>');
                }
            });
        });
    });
</script>
@endpush
