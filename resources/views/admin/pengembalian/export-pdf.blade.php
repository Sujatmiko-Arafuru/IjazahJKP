<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Pengambilan Dokumen Kelulusan (PDF)</title>
    <style>
        @page {
            size: A4 landscape;
            margin: 8mm;
        }
        * {
            box-sizing: border-box;
        }
        body {
            font-family: Arial, Helvetica, sans-serif;
            color: #0f172a;
            margin: 0;
            padding: 10px;
            font-size: 9px;
            line-height: 1.25;
        }
        .toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #f1f5f9;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            padding: 8px 12px;
            margin-bottom: 10px;
        }
        .btn {
            display: inline-block;
            padding: 6px 12px;
            font-size: 11px;
            font-weight: bold;
            border-radius: 6px;
            text-decoration: none;
            cursor: pointer;
            border: none;
        }
        .btn-primary {
            background: #0f172a;
            color: #ffffff;
        }
        .btn-secondary {
            background: #ffffff;
            color: #334155;
            border: 1px solid #cbd5e1;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            border-bottom: 1.5px solid #0f172a;
            padding-bottom: 4px;
            margin-bottom: 6px;
        }
        .header h1 {
            font-size: 12px;
            margin: 0;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }
        .header .meta {
            font-size: 8px;
            color: #475569;
            text-align: right;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }
        thead {
            display: table-header-group;
        }
        tr {
            page-break-inside: avoid;
        }
        th, td {
            border: 0.75px solid #94a3b8;
            padding: 2.5px 4px;
            vertical-align: middle;
            word-wrap: break-word;
        }
        th {
            background-color: #1e293b;
            color: #ffffff;
            font-size: 8px;
            font-weight: bold;
            text-align: center;
        }
        tbody tr:nth-child(even) {
            background-color: #f8fafc;
        }
        .center { text-align: center; }
        .name { font-weight: bold; font-size: 8.5px; }
        .sub { font-size: 7.5px; color: #475569; }
        .badge-ok { color: #047857; font-weight: bold; font-size: 8px; }
        .badge-no { color: #be123c; font-weight: bold; font-size: 8px; }
        .badge-wait { color: #64748b; font-size: 8px; }
        .dt { display: block; font-size: 7px; color: #475569; margin-top: 1px; }
        @media print {
            body { padding: 0; }
            .toolbar { display: none !important; }
        }
    </style>
</head>
<body onload="window.print()">
    <div class="toolbar">
        <div style="font-size: 11px; color: #334155;">
            <strong>Pratinjau Cetak PDF</strong> — Gunakan orientasi <strong>Landscape</strong> &amp; ukuran kertas <strong>A4</strong> untuk hasil optimal.
        </div>
        <div style="display: flex; gap: 6px;">
            <button type="button" onclick="window.print()" class="btn btn-primary">Cetak / Simpan PDF</button>
            <button type="button" onclick="window.close()" class="btn btn-secondary">Tutup</button>
        </div>
    </div>

    <div class="header">
        <div>
            <h1>Laporan Pengambilan 6 Dokumen Kelulusan Alumni</h1>
            <div style="font-size: 8px; color: #334155; margin-top: 2px;">
                @if(request('program_studi')) Prodi: <strong>{{ request('program_studi') }}</strong> | @endif
                @if(request('search')) Pencarian: <strong>"{{ request('search') }}"</strong> | @endif
                Total: <strong>{{ $alumniList->count() }}</strong> Alumni
            </div>
        </div>
        <div class="meta">
            Dicetak: {{ now()->format('d/m/Y H:i') }}<br>
            Keterangan: ✓ = Sudah Diambil, ✕ = Belum Diambil
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 3%;">No</th>
                <th style="width: 11%;">No. Reg &amp; NIM</th>
                <th style="width: 18%;">Nama &amp; Program Studi</th>
                <th style="width: 11.3%;">1. Ijazah</th>
                <th style="width: 11.3%;">2. Transkrip</th>
                <th style="width: 11.3%;">3. Profesi</th>
                <th style="width: 11.3%;">4. SKPI</th>
                <th style="width: 11.3%;">5. Kartu Alumni</th>
                <th style="width: 11.2%;">6. Foto Wisuda</th>
            </tr>
        </thead>
        <tbody>
            @forelse($alumniList as $index => $alumni)
                @php $pengembalian = $alumni->pengembalian; @endphp
                <tr>
                    <td class="center">{{ $index + 1 }}</td>
                    <td>
                        <div class="name">{{ $alumni->nomor_registrasi }}</div>
                        <div class="sub">{{ $alumni->nim }}</div>
                    </td>
                    <td>
                        <div class="name">{{ $alumni->nama }}</div>
                        <div class="sub">{{ $alumni->program_studi }}</div>
                    </td>
                    @foreach(['foto_ijazah', 'bukti_transkrip', 'sertifikat_profesi', 'skpi', 'kartu_ikapode', 'foto_wisuda'] as $itemKey)
                        @php
                            $config = $documentConfig[$itemKey];
                            $status = $pengembalian ? $pengembalian->{$config['status_field']} : 'Belum Siap';
                            $verifiedAt = $pengembalian ? $pengembalian->{$config['verified_at_field']} : null;
                        @endphp
                        <td class="center">
                            @if($status === 'Diverifikasi')
                                <span class="badge-ok">✓ Sudah</span>
                            @elseif($status === 'Ditolak')
                                <span class="badge-no">✕ Belum</span>
                            @else
                                <span class="badge-wait">- Belum</span>
                            @endif
                            @if($verifiedAt)
                                <span class="dt">{{ $verifiedAt->format('d/m/y H:i') }}</span>
                            @endif
                        </td>
                    @endforeach
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="center" style="padding: 12px;">Tidak ada data alumni ditemukan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
