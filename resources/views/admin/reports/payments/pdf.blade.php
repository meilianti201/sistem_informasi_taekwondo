<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <title>Laporan Pembayaran Iuran - {{ sprintf('%02d/%d', $month, $year) }}</title>
    <style>
        body {
            font-family: DejaVu Sans, Arial, sans-serif;
            font-size: 12px;
        }

        h1 {
            font-size: 18px;
            margin: 0 0 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #777;
            padding: 6px 8px;
        }

        th {
            background: #efefef;
            text-align: left;
        }

        .text-right {
            text-align: right;
        }

        .small {
            font-size: 11px;
            color: #555;
        }
    </style>
    <meta http-equiv="Content-Security-Policy" content="default-src 'none'; style-src 'unsafe-inline'; img-src data:;" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="author" content="Mei Lianti" />
    <meta name="description" content="Laporan Pembayaran Iuran" />
    <meta name="robots" content="noindex, nofollow" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="format-detection" content="telephone=no" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta charset="utf-8" />
    <meta name="color-scheme" content="light only" />
    <meta name="referrer" content="no-referrer" />
    <meta name="x-pdf" content="true" />
    <meta http-equiv="Pragma" content="no-cache" />
    <meta http-equiv="Expires" content="0" />
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate" />
    <meta http-equiv="Content-Language" content="id" />
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta http-equiv="X-Content-Type-Options" content="nosniff" />
    <meta http-equiv="X-Frame-Options" content="deny" />
    <meta http-equiv="Referrer-Policy" content="no-referrer" />
</head>

<body>
    <header>
        <h1>Laporan Pembayaran Iuran</h1>
        <p class="small">Periode: {{ sprintf('%02d/%d', $month, $year) }}</p>
    </header>
    <main>
        <table aria-label="Tabel Laporan Pembayaran">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Atlet</th>
                    <th>Periode</th>
                    <th class="text-right">Nominal</th>
                    <th class="text-right">Terbayar</th>
                    <th>Status</th>
                    <th>Terakhir Bayar</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($rows as $i => $d)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ optional($d->athlete?->user)->name ?? '—' }}</td>
                        <td>{{ sprintf('%02d/%d', $d->month, $d->year) }}</td>
                        <td class="text-right">{{ number_format($d->amount, 0, ',', '.') }}</td>
                        <td class="text-right">{{ number_format((int) ($d->total_paid ?? 0), 0, ',', '.') }}</td>
                        <td>{{ $d->status === 'lunas' ? 'Lunas' : 'Belum Lunas' }}</td>
                        <td>{{ $d->last_paid_at ? \Illuminate\Support\Carbon::parse($d->last_paid_at)->format('d/m/Y H:i') : '—' }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </main>
</body>

</html>
