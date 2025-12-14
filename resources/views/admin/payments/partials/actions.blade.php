@php
    $isPaid = $d->status === 'lunas';
@endphp
<div class="btn-group" role="group" aria-label="Aksi">
    <a href="{{ $historyUrl }}" class="btn btn-sm btn-outline-dark"><i class="bi bi-clock-history"></i> Riwayat</a>
    <a href="{{ $createUrl }}" class="btn btn-sm btn-success {{ $isPaid ? 'disabled' : '' }}">
        <i class="bi bi-cash-coin"></i> Catat
    </a>
</div>
