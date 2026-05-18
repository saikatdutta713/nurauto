@extends('layouts.app')

@section('content')
<div class="container px-2">
    <div class="card p-0 rounded-2">
        <div class="p-2 d-flex justify-content-between align-items-center flex-wrap border-bottom">
            <span>User List</span>
        </div>
        <div class="card-body px-0">
            <div class="table-responsive overflow-visible">
                <table id="userTable" class="table table-hover w-100" style="width:100%">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center font-weight-light">#</th>
                            <th class="sm:text-center">Name</th>
                            <th>Type</th>
                            <th>Username</th>
                            <th>Action</th>
                            <th>Details</th> <!-- column for responsive + button -->
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($conversions as $index => $conversion)
                            @php $user = $conversion->user; @endphp

                            @php
                                // dd(/App/Models\User::find($user->));
                            @endphp

                            @if($user)
                                <tr class="px-2">
                                    <td class="text-center align-middle">{{ $loop->iteration }}</td>
                                    <td>
                                        <div class="user-media d-flex align-items-center sm:justify-content-left justfy-content-center">
                                            <div class="w-fit d-flex row flex-nowrap align-items-center">
                                                <div class="avatar-table">
                                                    @if(!empty($user->avatar_url))
                                                        <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="avatar-img" />
                                                    @else
                                                        {{ strtoupper(substr($user->name, 0, 2)) }}
                                                    @endif
                                                </div>
                                                <div class="user-info">
                                                    <div class="user-name text-capitalize text-wrap text-left" style="max-width: 140px;">
                                                        {{ $user->name }}
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="sm:text-center align-middle">
                                        <span class="rounded-1 badge px-1 badge-{{ $user->roles->pluck('name')->first() }}">
                                            {{ ucfirst($user->roles->pluck('name')->first()) }}
                                        </span>
                                    </td>
                                    <td>{{ $user->username ?? $user->email }}</td>
                                    <td>
                                        <a href="{{ route('user.show', $user->uid) }}" class="btn btn-sm btn-info text-white d-flex align-items-center justify-content-center">
                                            <i class="fas fa-fw fa-eye me-2"></i> View
                                        </a>
                                    </td>
                                    <td class="text-center"></td> <!-- empty cell for + button -->
                                </tr>
                            @endif
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('style')
<style>
    .user-media {
        gap: 0.2rem;
    }

    .avatar-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .user-info {
        max-width: 50px !important;
    }

    .user-info .user-name {
        font-weight: 500;
        line-height: 1;
        font-size: 0.95rem;
        color: #111827;
    }

    table#userTable td .user-media {
        white-space: nowrap;
    }
</style>
@endpush

@push('script')
<script>
    $(document).ready(function() {
        let table = $("#userTable").DataTable({
            responsive: {
                details: {
                    type: 'column',
                    target: -1,
                    display: $.fn.dataTable.Responsive.display.modal({
                        header: function (row) {
                            return `
                                <div class="ms-2 d-flex align-items-center">
                                    <h5 class="m-0 fw-semibold">User Details</h5>
                                </div>
                            `;
                        }
                    }),
                    renderer: function (api, rowIdx, columns) {
                        let data = $.map(columns, function (col) {
                            if (col.columnIndex === 0) return ''; 
                            return `
                                <tr class="align-top">
                                    <td class="fw-semibold text-muted pb-3">${col.title}</td>
                                    <td class="text-dark pb-3">${col.data}</td>
                                </tr>
                            `;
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
                { width: "10%", targets: 0 },
                { width: "35%", targets: 1 },
                { width: "15%", targets: 2 },
                { width: "20%", targets: 3 },
                { width: "15%", targets: 4 },
                { width: "5%", targets: 5 }
            ],
            dom: '<"dt-top px-2 d-flex flex-wrap justify-content-between align-items-center"<"dt-length"l><"dt-search"f>>t<"dt-bottom pt-2 pe-2 "p>',
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Search users...",
                lengthMenu: "_MENU_",
                zeroRecords: "No matching users found",
                paginate: { previous: "‹", next: "›" },
                emptyTable: "No users available",
            },
            order: [[0, 'asc']],
            pageLength: 10,
            lengthMenu: [10, 25, 50, 100],
        });

        $(document).on('show.bs.modal', '.dtr-bs-modal', function () {
            $(this).addClass('d-flex align-items-center justify-content-center');
            $(this).find('.modal-dialog').removeClass('modal-dialog-scrollable')
                                        .addClass('m-0');
        });

        $(document).on('hidden.bs.modal', '.dtr-bs-modal', function () {
            $(this).remove();
        });
    });
</script>
@endpush
