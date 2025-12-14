@extends('layouts.app')

@section('title', 'Status & Riwayat Iuran Anak')

@section('content')
    <header class="mb-3">
        <h1 class="h4 mb-1">Status & Riwayat Iuran Anak</h1>
        <p class="text-muted mb-0">Pastikan pembayaran iuran anak Anda dan tinjau riwayatnya.</p>
    </header>

    @include('components.alerts')

    <section aria-labelledby="pilih-anak">
        <h2 id="pilih-anak" class="visually-hidden">Pilih Anak</h2>
        <form id="selectChildForm" class="row gy-2 gx-2 mb-3" method="GET" action="{{ route('parent.payments.index') }}">
            <div class="col-12 col-md-4">
                <label for="athlete_id" class="form-label">Pilih Anak</label>
                <select id="athlete_id" name="athlete_id" class="form-select">
                    @foreach ($children as $c)
                        <option value="{{ $c->id }}" @selected(optional($selectedChild)->id === $c->id)>{{ $c->user?->name }}</option>
                    @endforeach
                </select>
            </div>
        </form>
    </section>

    <section aria-labelledby="status-iuran-anak">
        <h2 id="status-iuran-anak" class="h5">Status Iuran Bulan Ini</h2>
        <div class="card shadow-sm mb-4 border-success">
            <div
                class="card-body d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
                @php
                    $status = $currentDue?->status ?? 'belum_tersedia';
                    $badgeClass =
                        $status === 'lunas'
                            ? 'bg-success'
                            : ($status === 'belum_lunas'
                                ? 'bg-warning text-dark'
                                : 'bg-secondary');
                    $label =
                        $status === 'lunas' ? 'Lunas' : ($status === 'belum_lunas' ? 'Belum Lunas' : 'Belum Tersedia');
                @endphp
                <div>
                    <div class="fw-semibold">Periode:
                        {{ $currentDue ? sprintf('%02d/%d', $currentDue->month, $currentDue->year) : '—' }}</div>
                    <div class="small text-muted">Nominal: Rp {{ number_format($currentDue->amount ?? 0, 0, ',', '.') }}
                    </div>
                </div>
                <div>
                    <span class="badge {{ $badgeClass }} px-3 py-2">{{ $label }}</span>
                </div>
            </div>
        </div>
    </section>

    <section aria-labelledby="riwayat-pembayaran-anak">
        <h2 id="riwayat-pembayaran-anak" class="h5">Riwayat Pembayaran</h2>
        <form id="filterForm" class="row gy-2 gx-2 mb-3" method="GET" action="{{ route('parent.payments.index') }}">
            <input type="hidden" id="athlete_id_hidden" name="athlete_id" value="{{ optional($selectedChild)->id }}">
            <div class="col-12 col-md-3">
                <label for="from_date" class="form-label">Dari Tanggal</label>
                <input type="date" name="from_date" id="from_date" class="form-control"
                    value="{{ request('from_date') }}">
            </div>
            <div class="col-12 col-md-3">
                <label for="to_date" class="form-label">Sampai Tanggal</label>
                <input type="date" name="to_date" id="to_date" class="form-control" value="{{ request('to_date') }}">
            </div>
            <div class="col-12 col-md-6 d-flex align-items-end gap-2">
                <button type="submit" class="btn btn-success"><i class="bi bi-funnel me-1"></i>Filter</button>
                <a href="{{ route('parent.payments.index', ['athlete_id' => optional($selectedChild)->id]) }}"
                    class="btn btn-outline-dark"><i class="bi bi-arrow-repeat me-1"></i>Reset</a>
            </div>
        </form>

        <div class="card shadow-sm border-success">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="paymentsTable" class="table table-striped w-100" style="width:100%">
                        <thead class="table-success">
                            <tr>
                                <th>No</th>
                                <th>Periode</th>
                                <th>Tanggal Bayar</th>
                                <th>Nominal</th>
                                <th>Metode</th>
                                <th>Referensi</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('script')
    <script src="{{ asset('assets/vendor/datatables.min.js') }}"></script>
    <script>
        const table = $('#paymentsTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: '{{ route('parent.payments.index') }}',
                data: function(d) {
                    d.athlete_id = $('#athlete_id').val();
                    d.from_date = $('#from_date').val();
                    d.to_date = $('#to_date').val();
                }
            },
            order: [
                [2, 'desc']
            ],
            columns: [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'period',
                    name: 'due.month'
                },
                {
                    data: 'paid_at',
                    name: 'paid_at'
                },
                {
                    data: 'paid_amount',
                    name: 'paid_amount'
                },
                {
                    data: 'method',
                    name: 'method'
                },
                {
                    data: 'reference',
                    name: 'reference'
                },
            ],
            language: {
                url: '{{ asset('assets/vendor/id.json') }}'
            }
        });

        document.getElementById('filterForm').addEventListener('submit', function(e) {
            e.preventDefault();
            table.ajax.reload();
        });
        document.getElementById('athlete_id').addEventListener('change', function() {
            document.getElementById('athlete_id_hidden').value = this.value;
            table.ajax.reload();
        });
    </script>
@endpush
