{{-- resources/views/components/auth-session-status.blade.php --}}
@props(['status'])

@if ($status)
    <x-status-message type="success" :message="$status" />
@endif
