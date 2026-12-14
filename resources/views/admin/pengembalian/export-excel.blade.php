<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Pengambilan Dokumen Kelulusan</title>
    <style>
        table { border-collapse: collapse; width: 100%; font-family: Arial, sans-serif; font-size: 11px; }
        th, td { border: 1px solid #334155; padding: 6px 8px; text-align: left; vertical-align: middle; }
        th { background-color: #1e293b; color: #ffffff; font-weight: bold; text-align: center; }
        .center { text-align: center; }
        .title { font-size: 14px; font-weight: bold; margin-bottom: 4px; }
        .meta { font-size: 11px; color: #475569; margin-bottom: 10px; }
    </style>
</head>
<body>
    <div class="title">LAPORAN PENGAMBILAN 6 DOKUMEN KELULUSAN ALUMNI</div>
    <div class="meta">
        Dicetak pada: {{ now()->format('d/m/Y H:i') }} |
        Total Data: {{ $alumniList->count() }} Alumni
        @if(request('program_studi')) | Prodi: {{ request('program_studi') }} @endif
        @if(request('search')) | Pencarian: "{{ request('search') }}" @endif
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>No. Registrasi</th>
                <th>NIM</th>
                <th>Nama Alumni</th>
                <th>Program Studi</th>
                <th>1. Ijazah Asli</th>
                <th>2. Transkrip Nilai</th>
                <th>3. Sertifikat Profesi</th>
                <th>4. SKPI</th>
                <th>5. Kartu Alumni (IKAPODE)</th>
                <th>6. Foto Wisuda</th>
            </tr>
        </thead>
        <tbody>
            @forelse($alumniList as $index => $alumni)
                @php $pengembalian = $alumni->pengembalian; @endphp
                <tr>
                    <td class="center">{{ $index + 1 }}</td>
                    <td>{{ $alumni->nomor_registrasi }}</td>
                    <td style="mso-number-format:'\@';">{{ $alumni->nim }}</td>
                    <td>{{ $alumni->nama }}</td>
                    <td>{{ $alumni->program_studi }}</td>
                    @foreach(['foto_ijazah', 'bukti_transkrip', 'sertifikat_profesi', 'skpi', 'kartu_ikapode', 'foto_wisuda'] as $itemKey)
                        @php
                            $config = $documentConfig[$itemKey];
                            $status = $pengembalian ? $pengembalian->{$config['status_field']} : 'Belum Siap';
                            $verifiedAt = $pengembalian ? $pengembalian->{$config['verified_at_field']} : null;
                            $label = $status === 'Diverifikasi' ? 'Sudah Diambil' : ($status === 'Ditolak' ? 'Belum Diambil' : 'Belum Diambil');
                        @endphp
                        <td class="center">
                            {{ $label }}@if($verifiedAt) ({{ $verifiedAt->format('d/m/Y H:i') }})@endif
                        </td>
                    @endforeach
                </tr>
            @empty
                <tr>
                    <td colspan="11" class="center">Tidak ada data alumni ditemukan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
