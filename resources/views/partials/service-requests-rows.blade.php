@foreach($bookings as $index => $booking)
<tr>
    <td>{{ $index + 1 }}</td>
    <td>
        <button class="btn btn-primary btn-sm"
            onclick="viewUser({{ json_encode($booking->user_name) }},
                              {{ json_encode($booking->user_email) }},
                              {{ json_encode($booking->user_mobile) }})">
            View
        </button>
    </td>
    <td>
        <button class="btn btn-secondary btn-sm"
            onclick="viewServices({{ json_encode($booking->services_list) }})">
            View
        </button>
    </td>
    <td>{{ \Carbon\Carbon::parse($booking->service_date)->format('d M Y') }}</td>
    <td>{{ $booking->time_slot }}</td>
    <td>₹{{ $booking->total_amount }}</td>
    <td class="d-flex align-items-center gap-2">
        <select class="form-select form-select-sm w-auto"
            onchange="updateStatus({{ $booking->id }}, this.value)">
            @php $currentStatus = $booking->status; @endphp
            @foreach(['Requested', 'Confirmed', 'Service Start', 'Service Done', 'Handed Over'] as $status)
                <option value="{{ $status }}" {{ $currentStatus === $status ? 'selected' : '' }}>
                    {{ $status }}
                </option>
            @endforeach
        </select>

        @if($booking->status === 'Service Done')
            <button class="btn btn-outline-dark btn-sm" onclick="generateInvoice({{ $booking->id }})">
                <i class="fas fa-file-invoice"></i> Invoice
            </button>
        @endif
    </td>
    <td>
        <a href="{{ route('service.edit', $booking->id) }}" class="btn btn-warning btn-sm">
            <i class="fas fa-edit"></i> Edit
        </a>
    </td>
</tr>
@endforeach

@if($bookings->isEmpty())
<tr>
    <td colspan="8" class="text-center text-muted py-3">No service requests found for this date.</td>
</tr>
@endif
