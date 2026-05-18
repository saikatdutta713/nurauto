@extends('layouts.app')

@section('content')
<div class="container px-2">
    <div class="card p-0 rounded-2">
        <div class="p-2 d-flex justify-content-between align-items-center flex-wrap border-bottom">
            <span>Financier List</span>

        </div>
        <div class="card-body px-0">
            <div class="table-responsive overflow-visible">
                <table id="financierTable" class="table table-hover w-100" style="width:100%">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center font-weight-light">#</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Mobile</th>
                            <th>Bank Manager</th>
                            <th>Manager Mobile</th>
                            <th>Manager Email</th>
                            {{-- <th>ROI</th>
                            <th>IRR</th>
                            <th>Hypothecation</th> --}}
                            <th>Action</th>
                            <th>Details</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($financiers as $financier)
                        <tr class="px-2">
                            <td class="text-center align-middle">{{ $loop->iteration }}</td>
                            <td>{{ $financier->name }}</td>
                            <td>{{ $financier->email ?? '—' }}</td>
                            <td>{{ $financier->getMeta('phone') ?? '—' }}</td>
                            <td>{{ $financier->getMeta('bank_manager_name') ?? '—' }}</td>
                            <td>{{ $financier->getMeta('bank_manager_phone') ?? '—' }}</td>
                            <td>{{ $financier->getMeta('bank_manager_email') ?? '—' }}</td>
                            {{-- <td>{{ $financier->getMeta('roi') ? $financier->getMeta('roi') . '%' : '—' }}</td>
                            <td>{{ $financier->getMeta('irr') ? $financier->getMeta('irr') . '%' : '—' }}</td>
                            <td>{{ $financier->getMeta('hypothecation') ?? '—' }}</td> --}}
                            <td>
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-primary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        Actions
                                    </button>
                                    <ul class="dropdown-menu p-2" style="min-width: 160px;">
                                        {{-- Edit --}}
                                        <li class="mb-1">
                                            <a href="{{ route('financier.edit', $financier->uid) }}" class="btn btn-sm btn-warning w-100 d-flex align-items-center justify-content-center text-white">
                                                <i class="fas fa-fw fa-edit me-2"></i> Edit
                                            </a>
                                        </li>

                                        {{-- Delete --}}
                                        <li>
                                            <form action="{{ route('financier.destroy', $financier->uid) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this financier?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger w-100 d-flex align-items-center justify-content-center">
                                                    <i class="fas fa-fw fa-trash me-2"></i> Delete
                                                </button>
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                            <td class="text-center"></td>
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
        let table = $("#financierTable").DataTable({
            responsive: {
                details: {
                    type: 'column'
                    , target: -1
                    , display: $.fn.dataTable.Responsive.display.modal({
                        header: function(row) {
                            return `
                                <div class="ms-2 d-flex align-items-center">
                                    <h5 class="m-0 fw-semibold">Financier Details</h5>
                                </div>
                            `;
                        }
                    })
                    , renderer: function(api, rowIdx, columns) {
                        let data = $.map(columns, function(col) {
                            if (col.columnIndex === 0) return '';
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
            , columnDefs: [
                {className: 'dtr-control', orderable: false, targets: -1}, 
                {width: "7%", targets: 0 }, 
                {width: "25%", targets: 1}, 
                {width: "20%", targets: 2}, 
                {width: "10%", targets: 3},
                {width: "15%", targets: 4},
                {width: "12%", targets: 5},
                {width: "14%", targets: 6},
                {width: "15%", targets: 7},
                {width: "3%", targets: 8},
                // {width: "3%", targets: 9},
                // {width: "3%", targets: 10},
                // {width: "5%", targets: 11}
            ]
            , dom: '<"dt-top px-2 d-flex flex-wrap justify-content-between align-items-center"<"dt-length"l><"dt-search"f>>t<"dt-bottom pt-2 pe-2 "p>'
            , language: {
                search: "_INPUT_"
                , searchPlaceholder: "Search financiers..."
                , lengthMenu: "_MENU_"
                , zeroRecords: "No financiers found"
                , emptyTable: "No financiers available"
                , paginate: {
                    previous: "‹"
                    , next: "›"
                }
            }
            , order: [
                [0, 'asc']
            ]
            , pageLength: 10
            , lengthMenu: [10, 25, 50, 100]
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