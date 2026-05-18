@extends('layouts.app')

@section('content')
<div class="container px-2">
    {{-- <h5 class="page-title mb-3">User Management</h5> --}}

    <div class="card p-0 rounded-2">
        <div class="p-2 d-flex justify-content-between align-items-center flex-wrap border-bottom">
            <span>{{ $title ?? 'User List' }}</span>
            <a href="{{ route('user.create') }}" @cannot('create-user') disabled @endcannot
                class="btn btn-bg btn-sm @cannot('create-user') disabled @endcannot"
                style="background: #3a7bd5; color:white"><i class="fas fa-plus me-1"></i>
                Add User</a>
        </div>
        <div class="card-body px-0">
            <div class="table-responsive overflow-visible">
                <table id="userTable" class="table table-hover w-100" style="width:100%">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center font-weight-light">#</th>
                            <th class="sm:text-center">Name</th>
                            @if(!request()->routeIs('user.insurance-agent') && !request()->routeIs('user.rto-agent'))
                            <th>Type</th>
                            @endif
                            <th>Username</th>
                            {{-- <th>Avatar</th> --}}
                            @if(request()->routeIs('user.insurance-agent') || request()->routeIs('user.rto-agent'))
                            <th>Credit Limit</th>
                            <th>Credit Balance</th>
                            <th>Available Limit</th>
                            @endif
                            <th>Action</th>
                            <th>Details</th> <!-- column for responsive + button -->
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $index => $user)
                        <tr class="px-2">
                            <td class="text-center align-middle">{{ $loop->iteration }}</td>
                            <td>
                                <div
                                    class="user-media d-flex align-items-center sm:justify-content-left justfy-content-center">
                                    <div class="w-fit d-flex row flex-nowrap align-items-center">
                                        <div class="avatar-table ">
                                            @if(!empty($user->avatar_url))
                                            <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}"
                                                class="avatar-img" />
                                            @else
                                            {{ strtoupper(substr($user->name, 0, 2)) }}
                                            @endif
                                        </div>
                                        <div class="user-info">
                                            <div class="user-name text-capitalize text-wrap text-left"
                                                style="max-width: 140px;">{{ $user->name }}</div>
                                            {{-- <div class="user-subtitle text-muted">
                                                {{
                                                $user->profile->designation ??
                                                ucfirst($user->roles->pluck('name')->first()
                                                ?? '')
                                                }}
                                            </div> --}}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            </td>
                            @if(!request()->routeIs('user.insurance-agent') && !request()->routeIs('user.rto-agent'))
                            <td class="sm:text-center align-middle">
                                @php
                                    $role = $user->roles->first();
                                    $roleColor = $role->color ?? '#0d6efd';
                                @endphp
                                <span class="badge rounded-pill" style="background-color: {{ $roleColor }}; font-weight: 500;">
                                    {{ ucfirst($role->name ?? 'No Role') }}
                                </span>
                            </td>
                            @endif
                            <td>{{ $user->username ?? $user->email }}</td>
                            {{-- <td>
                                <div class="avatar-table">
                                    {{ strtoupper(substr($user->name, 0, 2)) }}
                                </div>
                            </td> --}}
                            @if(request()->routeIs('user.insurance-agent') || request()->routeIs('user.rto-agent'))
                            <td>₹{{ number_format($user->credit_limit, 2) }}</td>
                            <td>₹{{ number_format($user->wallet_balance, 2) }}</td>
                            <td>
                                @php $avail = $user->credit_limit - $user->wallet_balance; @endphp
                                <span class="badge {{ $avail < 1000 ? 'bg-danger' : 'bg-success' }}">
                                    ₹{{ number_format($avail, 2) }}
                                </span>
                            </td>
                            @endif
                            <td>
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-primary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        Actions
                                    </button>
                                    <ul class="dropdown-menu p-2" style="min-width: 160px;">
                                        {{-- Edit --}}
                                        <li class="mb-1">
                                            <a href="{{ route('user.edit', $user->uid) }}?redirect={{ urlencode(request()->fullUrl()) }}" class="btn btn-sm btn-warning w-100 d-flex align-items-center justify-content-center text-white @cannot('edit-user') disabled @endcannot" @cannot('edit-user') disabled @endcannot>
                                                <i class="fas fa-fw fa-edit me-2"></i> Edit
                                            </a>
                                        </li>

                                        {{-- View --}}
                                        <li class="mb-1">
                                            <a href="{{ route('user.show', $user->uid) }}" class="btn btn-sm btn-info w-100 d-flex align-items-center justify-content-center text-white @cannot('view-user') disabled @endcannot" @cannot('view-user') disabled @endcannot>
                                                <i class="fas fa-fw fa-eye me-2"></i> View
                                            </a>
                                        </li>
                                        
                                        @if(request()->routeIs('user.insurance-agent') || request()->routeIs('user.rto-agent'))
                                        <li class="mb-1">
                                            <a href="{{ route('user.account.view', $user->uid) }}" class="btn btn-sm btn-dark w-100 d-flex align-items-center justify-content-center text-white">
                                                <i class="fas fa-fw fa-wallet me-2"></i> View Account
                                            </a>
                                        </li>
                                        <li class="mb-1">
                                            <a href="{{ route('user.credit.history', $user->uid) }}" class="btn btn-sm btn-secondary w-100 d-flex align-items-center justify-content-center text-white">
                                                <i class="fas fa-fw fa-history me-2"></i> Credit History
                                            </a>
                                        </li>
                                        @endif

                                        {{-- Delete --}}
                                        <li>
                                            <form action="{{ route('user.destroy', $user->uid) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this user?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger w-100 d-flex align-items-center justify-content-center @cannot('delete-user') disabled @endcannot" @cannot('delete-user') disabled @endcannot>
                                                    <i class="fas fa-fw fa-trash me-2"></i> Delete
                                                </button>
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                            </td>


                            <td class="text-center"></td> <!-- empty cell for + button -->
                        </tr>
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
    /* user list: avatar + name + subtitle */
    .user-media {
        gap: 0.2rem;
    }

    .user-media .avatar .avatar-img,
    .avatar-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .user-info {
        max-width: 50px !important;
    }

    /* text */
    .user-info .user-name {
        font-weight: 500;
        line-height: 1;
        font-size: 0.95rem;
        color: #111827;
        /* dark */
    }

    .user-info .user-subtitle {
        font-size: 0.8rem;
        color: #6c757d;
        /* muted grey */
        margin-top: 2px;
        line-height: 1;
    }

    /* ensure small screens keep spacing tidy inside the table cell */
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
                            if (col.columnIndex === 0) return ''; // Skip Sl No column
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
                { width: "10%", targets: 0 },   // Sl No
                { width: "20%", targets: 1 },   // Name
                // { width: "12%", targets: 4 }, // Avatar (hidden if needed)
                @if(request()->routeIs('user.insurance-agent') || request()->routeIs('user.rto-agent'))
                { width: "20%", targets: 2 },   // Username (Shifted from 3)
                { width: "10%", targets: 3 }, // Limit
                { width: "10%", targets: 4 }, // Balance
                { width: "10%", targets: 5 }, // Avail
                { width: "15%", targets: 6 }, // Action
                { width: "5%", targets: 7 }  // Resp
                @else
                { width: "15%", targets: 2 },   // Type
                { width: "20%", targets: 3 },   // Username
                { width: "15%", targets: 4 },   // Action
                { width: "5%", targets: 5 }     // Responsive control (+)
                @endif
            ],
            dom: '<"dt-top px-2 d-flex flex-wrap justify-content-between align-items-center"<"dt-length"l><"dt-search"f>>t<"dt-bottom pt-2 pe-2 "p>',
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Search users...",
                lengthMenu: "_MENU_",
                info: "",
                infoEmpty: "",
                infoFiltered: "",
                zeroRecords: "No matching users found",
                paginate: {
                    previous: "‹",
                    next: "›",
                },
                emptyTable: "No users available",
            },
            order: [[0, 'asc']], // Default sorting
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