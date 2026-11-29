<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Jalan &amp; BAST — {{ $route->waybill_number }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1f2937; line-height: 1.4; }
        h1 { font-size: 15px; margin: 0 0 4px 0; }
        h2 { font-size: 13px; margin: 14px 0 6px 0; border-bottom: 1px solid #d1d5db; padding-bottom: 3px; }
        .meta { margin-bottom: 10px; font-size: 10px; color: #4b5563; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 12px; }
        th, td { border: 1px solid #d1d5db; padding: 6px 8px; text-align: left; vertical-align: top; }
        th { background-color: #f3f4f6; width: 32%; }
        .sig-table td { width: 33.3%; text-align: center; height: 75px; }
        .sig-label { font-weight: bold; margin-bottom: 42px; display: block; }
        .page-break { page-break-before: always; }
        .box { border: 1px solid #d1d5db; padding: 8px; min-height: 56px; margin-bottom: 10px; }
    </style>
</head>
<body>
    <h1>SURAT JALAN DISTRIBUSI MAKAN BERGIZI GRATIS</h1>
    <div class="meta">SPPG Sungai Selayur 1 · No. Surat Jalan: <strong>{{ $route->waybill_number }}</strong> · Dicetak: {{ now('Asia/Jakarta')->format('d/m/Y H:i') }} WIB</div>

    <table>
        <tr>
            <th>Tanggal Operasional</th>
            <td>{{ $route->operational_date?->translatedFormat('l, d F Y') ?? '-' }}</td>
        </tr>
        <tr>
            <th>Tujuan Sekolah / Posyandu</th>
            <td><strong>{{ $route->location?->name ?? '-' }}</strong> ({{ $route->location?->address ?? '-' }})</td>
        </tr>
        <tr>
            <th>Kelompok Rute</th>
            <td>{{ $route->kelompok_rute ?? '-' }}</td>
        </tr>
        <tr>
            <th>Petugas Distribusi / Kurir</th>
            <td>{{ $route->courier_name ?? '-' }} · Armada: {{ $route->vehicle_plate ?? '-' }}</td>
        </tr>
        <tr>
            <th>Jadwal Berangkat / Estimasi Tiba</th>
            <td>{{ $route->planned_departure_time ?? '-' }} WIB / {{ $route->scheduled_arrival_time ?? '-' }} WIB</td>
        </tr>
        <tr>
            <th>Jumlah Porsi Dikirim</th>
            <td><strong>{{ number_format($route->dispatched_portions, 0, ',', '.') }} porsi</strong></td>
        </tr>
        @if($menu)
            <tr>
                <th>Menu Harian</th>
                <td>{{ $menu->menu_name }}</td>
            </tr>
        @endif
    </table>

    <h2>Tanda Tangan Keberangkatan &amp; Pengecekan Muatan</h2>
    <table class="sig-table">
        <tr>
            <td>
                <span class="sig-label">Petugas Gudang / Aslap</span>
                ( ______________________ )
            </td>
            <td>
                <span class="sig-label">Tim Distribusi / Kurir</span>
                ({{ $route->courier_name ?? '______________________' }})
            </td>
            <td>
                <span class="sig-label">Penerima (Guru PIC / Posyandu)</span>
                ( ______________________ )
            </td>
        </tr>
    </table>

    <div class="page-break"></div>

    <h1>BERITA ACARA SERAH TERIMA (BAST)</h1>
    <div class="meta">Ref. Surat Jalan: <strong>{{ $route->waybill_number }}</strong> · Tujuan: <strong>{{ $route->location?->name ?? '-' }}</strong></div>

    <p>
        Pada hari ini, tanggal {{ $route->operational_date?->translatedFormat('d F Y') ?? '____________' }}, pukul ______ WIB,
        telah dilakukan serah terima paket Makanan Bergizi Gratis sejumlah <strong>{{ number_format($route->dispatched_portions, 0, ',', '.') }} porsi</strong>
        (diterima baik: ______ porsi; kurang/rusak: ______ porsi) dari Tim Distribusi kepada Guru PIC / Perwakilan Posyandu.
    </p>

    <table class="sig-table">
        <tr>
            <td>
                <span class="sig-label">Yang Menyerahkan (Tim Distribusi)</span>
                ({{ $route->courier_name ?? '______________________' }})
            </td>
            <td>
                <span class="sig-label">Yang Menerima (Guru PIC / Posyandu)</span>
                ( ______________________ )
            </td>
        </tr>
    </table>

    <h2>Berita Acara Kejadian (Diisi Bila Ada Selisih, Keterlambatan, atau Kerusakan)</h2>
    <div class="box">
        [ ] Selisih Jumlah Porsi (kurang: ______ porsi) &nbsp;&nbsp;
        [ ] Keterlambatan (tiba pukul: ______ WIB) &nbsp;&nbsp;
        [ ] Kerusakan Kemasan / Kualitas<br><br>
        Catatan Kronologi &amp; Tindak Lanjut:
    </div>

    <table class="sig-table">
        <tr>
            <td>
                <span class="sig-label">Tim Distribusi</span>
                ({{ $route->courier_name ?? '______________________' }})
            </td>
            <td>
                <span class="sig-label">Guru PIC / Perwakilan Posyandu</span>
                ( ______________________ )
            </td>
        </tr>
    </table>
</body>
</html>
