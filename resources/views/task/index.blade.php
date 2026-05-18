@extends('layouts.app')

@section('content')
<div class="container px-2">
    <div class="card p-0 rounded-2">
        <div class="p-2 d-flex justify-content-between align-items-center flex-wrap border-bottom">
            <span>Task List</span>
            @can('create-task')
                <a href="{{ route('task.create') }}" 
                class="btn btn-bg btn-sm" 
                style="background: #3a7bd5; color:white">
                    <i class="fas fa-plus me-1"></i> Add Task
                </a>
            @endcan
        </div>
        <div class="card-body px-0">
            <div class="table-responsive overflow-visible">
                <table id="taskTable" class="table table-hover w-100" style="width:100%">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center font-weight-light">#</th>
                            <th>Title</th>
                            <th>Description</th>
                            <th>Deadline</th>
                            <th>Broker</th>
                            <th>Assigned By</th>
                            <th>Status</th>
                            @if(auth()->user()->hasRole('admin'))
                                <th>Assigned To</th>
                            @endif
                            <th>File</th>
                            <th>Action</th>
                            <th>Detail</th> <!-- Responsive toggle -->
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($tasks as $index => $task)
                        <tr>
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td>{{ $task->title }}</td>
                            <td>{{ $task->getMeta('description') ?? '-' }}</td>
                            <td>{{ $task->getMeta('deadline') ?? '-' }}</td>
                            <td>
                                {{ implode(', ', $task->brokerNames()) ?: '-' }}
                            </td>
                            <td>{{ $task->assignedByUser()?->name ?? '-' }}</td>
                            <td>{{ ucwords(str_replace('_', ' ', $task->status)) }}</td>
                            @if(auth()->user()->hasRole('admin'))
                                <td>{{ $task->assignedToUser()?->name ?? '-' }}</td>
                            @endif
                            <td>
                                @php
                                $document = $task->getMeta('task_document');
                                @endphp

                                @if ($document)
                                <a href="{{ asset('public/storage/' . $document) }}" download target="_blank" class="badge bg-primary rounded-2 text-decoration-none py-2 px-2">
                                    <i class="fas fa-file-alt me-1"></i> Download
                                </a>
                                @else
                                -
                                @endif
                            </td>
                            
                            <td>
                                <div class="dropdown z-50">
                                    @if(!in_array($task->status, ['completed']))
                                        <button class="btn btn-sm btn-primary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                            Actions
                                        </button>
                                        <ul class="dropdown-menu p-2" style="min-width: 180px;">
                                            @can('finish-task')
                                                <li class="mb-1">
                                                    <a href="{{ route('task.finish', $task->uid) }}" 
                                                    class="btn btn-sm btn-success w-100 text-white">
                                                        <i class="fas fa-check me-2"></i> Submit
                                                    </a>
                                                </li>
                                            @endcan
                                            @can('edit-task')
                                                <li class="mb-1">
                                                    <a href="{{ route('task.edit', $task->uid) }}" 
                                                    class="btn btn-sm btn-warning w-100 text-white">
                                                        @if(in_array($task->status, ['not_fully_completed']))
                                                            <i class="fas fa-arrows-rotate me-2"></i> Re Assign
                                                        @else
                                                            <i class="fas fa-edit me-2"></i>Edit
                                                        @endif
                                                    </a>
                                                </li>
                                            @endcan
                                            @can('delete-task')
                                                <li>
                                                    <form action="{{ route('task.destroy', $task->uid) }}" method="POST" onsubmit="return confirm('Delete this task?');">
                                                        @csrf @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-danger w-100">
                                                            <i class="fas fa-trash me-2"></i> Delete
                                                        </button>
                                                    </form>
                                                </li>
                                            @endcan
                                        </ul>
                                    @else
                                        <span class="text-success d-block mb-1">
                                            <i class="fas fa-check me-1"></i> {{ ucfirst($task->status) }}
                                        </span>
                                        {{-- <small class="d-flex text-muted">
                                            <i class="fas fa-sticky-note me-1 mt-1"></i>
                                            <span class="text-wrap">{{ $task->getMeta('notes') ?? 'No notes' }}</span>
                                        </small> --}}
                                        @if(!empty($task->getMeta('notes')))
                                            <button class="btn btn-sm btn-primary view-notes" data-notes="{{ $task->getMeta('notes') }}">
                                                <i class="fas fa-eye"></i> Notes
                                            </button>
                                        @endif

                                        <small class="d-block text-muted">
                                            <i class="fas fa-clock me-1"></i> {{ $task->updated_at->timezone('Asia/Kolkata')->format('d M Y, h:i A') }}
                                        </small>
                                    @endif
                                </div>
                            </td>
                            <td class="text-center pe-4"></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal for viewing notes -->
<div class="modal fade" id="notesModal" tabindex="-1" aria-labelledby="notesModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="notesModalLabel">Work Notes</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p id="notesContent"></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('script')
<script>
    $(document).ready(function() {
        $("#taskTable").DataTable({
            responsive: {
                details: {
                    type: 'column',
                    target: -1,
                    display: $.fn.dataTable.Responsive.display.modal({
                        header: function(row) {
                            return `
                                <div class="ms-2 d-flex align-items-center">
                                    <h5 class="m-0 fw-semibold">Task Details</h5>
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
                { className: 'dtr-control', orderable: false, targets: -1 },
                { width: "5%",  targets: 0 },  // #
                { width: "15%", targets: 1 },  // Title
                { width: "20%", targets: 2 },  // Description
                { width: "12%", targets: 3 },  // Deadline
                { width: "12%", targets: 4 },  // Broker   ✅ new
                { width: "12%", targets: 5 },  // Assigned By
                { width: "10%", targets: 6 }, 
                { width: "8%", targets: 7 },  // Status
                @if(auth()->user()->hasRole('admin'))
                    { width: "10%", targets: 7 }, // Assigned To
                    { width: "10%", targets: 8 }, // Action
                    { width: "6%",  targets: 9 }  // Responsive +
                @else
                    { width: "10%", targets: 7 }, // Action
                    { width: "6%",  targets: 8 }  // Responsive +
                @endif
            ],
            dom: '<"dt-top px-2 d-flex flex-wrap justify-content-between align-items-center"<"dt-length"l><"dt-search"f>>t<"dt-bottom pt-2 pe-2"p>',
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Search tasks...",
                lengthMenu: "_MENU_",
                info: "",
                infoEmpty: "",
                infoFiltered: "",
                zeroRecords: "No matching tasks found",
                paginate: {
                    previous: "‹",
                    next: "›"
                },
                emptyTable: "No tasks available",
            },
            order: [[0, 'asc']],
            pageLength: 10,
            lengthMenu: [10, 25, 50, 100]
        });

        // Fix Bootstrap modal issue with responsive details
        $(document).on('show.bs.modal', '.dtr-bs-modal', function() {
            $(this).addClass('d-flex align-items-center justify-content-center');
            $(this).find('.modal-dialog').removeClass('modal-dialog-scrollable')
                .addClass('m-0');

            // Apply desktop width fix here
            if (window.innerWidth > 992) {
                $(this).find('.modal-dialog').css({
                    'max-width': '500px',
                    'width': '90%',
                    'margin': '0 auto'
                });
            }

        });

        $(document).on('hidden.bs.modal', '.dtr-bs-modal', function() {
            $(this).remove();
        });

        // View notes modal
        $(document).on('click', '.view-notes', function() {
            var notes = $(this).data('notes');

            // If DataTables responsive modal is open, close it first
            if ($('.dtr-bs-modal.show').length) {
                $('.dtr-bs-modal.show').one('hidden.bs.modal', function () {
                    $('#notesContent').text(notes || 'No notes available');
                    $('#notesModal').modal('show');
                }).modal('hide');
            } else {
                // Desktop or no DataTables modal open
                $('#notesContent').text(notes || 'No notes available');
                $('#notesModal').modal('show');
            }
        });


    });
</script>
@endpush