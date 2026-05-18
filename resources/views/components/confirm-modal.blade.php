<!-- Button trigger modal -->
<button type="button" class="btn btn-sm btn-success w-100" data-bs-toggle="modal" data-bs-target="#confirmModal-{{ $broker->uid }}">
    <i class="fas fa-fw fa-check me-2"></i>Approve <br />
    @if($user = $broker->getEditRequestUser())
    <small class="ms-2 text-white-50">
        {{ $user->name }} ({{ $user->roles->pluck('name')->first() ?? 'No Role' }})
    </small>
    @endif
</button>

<!-- Modal -->
<div class="modal fade" id="confirmModal-{{ $broker->uid }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirm Approval</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                Are you sure you want to approve edit for this broker?
            </div>
            <div class="modal-footer">
                <form action="{{ route('broker.approveEdit', $broker->uid) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-success">Yes, Approve</button>
                </form>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            </div>
        </div>
    </div>
</div>

