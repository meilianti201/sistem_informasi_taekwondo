<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <title>Laporan Perkembangan Atlet</title>
    <style>
        body {
            font-family: DejaVu Sans, Arial, sans-serif;
            font-size: 12px;
        }

        h1 {
            font-size: 18px;
            margin: 0 0 12px;
        }

        h2 {
            font-size: 15px;
            margin: 18px 0 8px;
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
    <meta name="robots" content="noindex, nofollow" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta charset="utf-8" />
    <meta name="color-scheme" content="light only" />
    <meta http-equiv="X-Content-Type-Options" content="nosniff" />
    <meta http-equiv="X-Frame-Options" content="deny" />
    <meta http-equiv="Content-Language" content="id" />
    <meta http-equiv="Referrer-Policy" content="no-referrer" />
    <meta http-equiv="Pragma" content="no-cache" />
    <meta http-equiv="Expires" content="0" />
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate" />
    <meta name="x-pdf" content="true" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="description" content="Laporan Perkembangan Atlet" />
    <meta name="author" content="Mei Lianti" />
    <meta name="referrer" content="no-referrer" />
    <meta http-equiv="Referrer-Policy" content="no-referrer" />
</head>

<body>
    <header>
        <h1>Laporan Perkembangan Atlet</h1>
        @php
            $periodText = '';
            if (!empty($startDate) && !empty($endDate)) {
                $periodText =
                    \Illuminate\Support\Carbon::parse($startDate)->format('d/m/Y') .
                    ' - ' .
                    \Illuminate\Support\Carbon::parse($endDate)->format('d/m/Y');
            } elseif (!empty($startDate)) {
                $periodText = 'Sejak ' . \Illuminate\Support\Carbon::parse($startDate)->format('d/m/Y');
            } elseif (!empty($endDate)) {
                $periodText = 'Sampai ' . \Illuminate\Support\Carbon::parse($endDate)->format('d/m/Y');
            } else {
                $periodText = 'Seluruh Periode';
            }
        @endphp
        <p class="small">Periode: {{ $periodText }}</p>
    </header>
    <main>
        @if (($mode ?? 'summary') === 'detail')
            <section>
                <h2>Data Atlet</h2>
                <table>
                    <tbody>
                        <tr>
                            <th style="width: 200px;">Nama</th>
                            <td>{{ $athlete->user?->name ?? '—' }}</td>
                        </tr>
                        <tr>
                            <th>Sabuk Saat Ini</th>
                            <td>{{ $athlete->belt?->name ?? '—' }}</td>
                        </tr>
                    </tbody>
                </table>
            </section>

            <section>
                <h2>Riwayat Prestasi</h2>
                <table aria-label="Tabel Prestasi">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Nama Event</th>
                            <th>Kategori</th>
                            <th>Medali</th>
                            <th>Catatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($achievements as $i => $a)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td>{{ optional($a->event_date)->format('d/m/Y') }}</td>
                                <td>{{ $a->event_name }}</td>
                                <td>{{ $a->category ?? '—' }}</td>
                                <td>{{ $a->medal ?? '—' }}</td>
                                <td>{{ $a->notes ?? '—' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6">Tidak ada data prestasi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </section>

            <section>
                <h2>Riwayat Kenaikan Sabuk</h2>
                <table aria-label="Tabel Kenaikan Sabuk">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal Ujian</th>
                            <th>Dari</th>
                            <th>Ke</th>
                            <th>Disetujui Oleh</th>
                            <th>Catatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($progressions as $i => $p)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td>{{ optional($p->exam_date)->format('d/m/Y') }}</td>
                                <td>{{ $p->fromBelt?->name ?? '—' }}</td>
                                <td>{{ $p->toBelt?->name ?? '—' }}</td>
                                <td>{{ $p->approver?->user?->name ?? '—' }}</td>
                                <td>{{ $p->notes ?? '—' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6">Tidak ada data kenaikan sabuk.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </section>
        @else
            <section>
                <table aria-label="Tabel Ringkasan Perkembangan">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Atlet</th>
                            <th>Sabuk Saat Ini</th>
                            <th class="text-right">Jumlah Prestasi</th>
                            <th>Prestasi Terakhir</th>
                            <th class="text-right">Jumlah Kenaikan Sabuk</th>
                            <th>Ujian Sabuk Terakhir</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($rows as $i => $d)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td>{{ $d->user?->name ?? '—' }}</td>
                                <td>{{ $d->belt?->name ?? '—' }}</td>
                                <td class="text-right">{{ (int) ($d->achievements_count ?? 0) }}</td>
                                <td>{{ $d->last_achievement_at ? \Illuminate\Support\Carbon::parse($d->last_achievement_at)->format('d/m/Y') : '—' }}
                                </td>
                                <td class="text-right">{{ (int) ($d->promotions_count ?? 0) }}</td>
                                <td>{{ $d->last_belt_exam_at ? \Illuminate\Support\Carbon::parse($d->last_belt_exam_at)->format('d/m/Y') : '—' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </section>
        @endif
    </main>
</body>

</html>
