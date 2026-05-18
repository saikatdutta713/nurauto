<div class="card-body p-0">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="bg-light">
                <tr>
                    <th class="ps-4 text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">User</th>
                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Role</th>
                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Action</th>
                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Description</th>
                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">IP Address</th>
                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Time</th>
                </tr>
            </thead>
            <tbody class="border-top-0">
                @forelse($logs as $log)
                <tr>
                    <td class="ps-4">
                        @if($log->user)
                            <div class="d-flex align-items-center">
                               <div class="d-flex flex-column justify-content-center">
                                    <h6 class="mb-0 text-sm font-weight-bold">{{ $log->user->name }}</h6>
                                    <p class="text-xs text-secondary mb-0">{{ $log->user->email }}</p>
                                </div>
                            </div>
                        @else
                            <span class="text-muted text-sm">Guest / Deleted</span>
                        @endif
                    </td>
                    <td>
                        <span class="badge bg-light text-dark border">{{ $log->role ?? 'N/A' }}</span>
                    </td>
                    <td>
                        @php
                            $badgeClass = match($log->action) {
                                'login' => 'bg-success',
                                'logout' => 'bg-secondary',
                                'create' => 'bg-primary',
                                'update' => 'bg-warning text-dark',
                                'delete' => 'bg-danger',
                                default => 'bg-info'
                            };
                        @endphp
                        <span class="badge {{ $badgeClass }}">
                            {{ ucfirst($log->action) }}
                        </span>
                    </td>
                    <td class="text-secondary text-sm">
                        <span class="d-inline-block text-truncate" style="max-width: 300px;" title="{{ $log->description }}">
                            {{ $log->description }}
                        </span>
                    </td>
                    <td class="text-secondary text-sm">{{ $log->ip_address }}</td>
                    <td class="text-secondary text-sm">
                        <div>{{ $log->created_at->format('M d, Y') }}</div>
                        <small>{{ $log->created_at->format('h:i A') }}</small>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-5 text-muted">
                        <i class="fas fa-history fa-2x mb-3 opacity-50"></i>
                        <p class="mb-0">No activity logs found matching the criteria.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@if($logs->hasPages())
<div class="card-footer bg-white border-0 py-3">
    {{ $logs->links() }}
</div>
@endif
