{{-- resources/views/components/status-message.blade.php --}}
@props(['type' => 'success', 'message' => ''])

@if($message)
<div class="alert alert-{{ $type }} alert-dismissible fade show position-fixed m-3 shadow" role="alert" id="statusMessage">
    {{ $message }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    @php
    $typeColors = [
    'success' => ['fill' => '#198754', 'bg' => '#145c32'],
    'danger' => ['fill' => '#dc3545', 'bg' => '#a71d2a'],
    'warning' => ['fill' => '#ffc107', 'bg' => '#b38f00'],
    'info' => ['fill' => '#0dcaf0', 'bg' => '#0a6c8e'],
    ];
    $fillColor = $typeColors[$type]['fill'] ?? '#198754';
    $bgColor = $typeColors[$type]['bg'] ?? '#145c32';
    @endphp
    <div id="statusMessageBar" style="position: absolute; left: 0; bottom: 0; height: 4px; width: 100%; background: {{ $bgColor }}; border-radius: 0 0 8px 8px;">
        <div id="statusMessageBarFill" style="height: 100%; width: 100%; background: {{ $fillColor }}; transition: width 5s linear; border-radius: 0 0 8px 8px;"></div>
    </div>
</div>
<style>
    #statusMessage {
        z-index: 1050;
        min-width: 250px;
        max-width: 90vw;
        left: auto;
        right: 1rem;
        top: 2.5rem;
    }

    @media (max-width: 576px) {
        #statusMessage {
            left: 46vw;
            top: calc(80vh - 50px);
            transform: translateX(-50%);
            width: 95vw;
            min-width: 0;
            max-width: 95vw;
            height: fit-content;
            border-radius: 0 0 12px 12px;
        }
    }

</style>

<script>
    // Animate the load bar
    setTimeout(() => {
        document.getElementById('statusMessageBarFill').style.width = '0%';
    }, 10);

    // Auto-close the alert after 5 seconds
    setTimeout(() => {
        let alertBox = document.getElementById('statusMessage');
        if (alertBox) {
            let bsAlert = new bootstrap.Alert(alertBox);
            bsAlert.close();
        }
    }, 5000);

</script>
@endif
