<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Inventaris Kendaraan</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 10px; }
        
        /* Kop Surat Styles */
        .kop-surat {
            text-align: center;
            border-bottom: 3px double #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .kop-surat table { width: 100%; border-collapse: collapse; border: none; }
        .kop-surat td { border: none; vertical-align: middle; }
        .kop-surat .logo-cell { width: 100px; text-align: center; }
        .kop-surat .text-cell { text-align: center; }
        .kop-surat img { max-height: 80px; max-width: 80px; }
        .kop-surat h2 { margin: 0; font-size: 16pt; text-transform: uppercase; font-weight: bold; color: #000; }
        .kop-surat p { margin: 2px 0; font-size: 9pt; color: #000; }

        .judul { text-align: center; margin-bottom: 20px; }
        .judul h3 { margin: 0; text-decoration: underline; font-size: 12pt; font-weight: bold; margin-bottom: 5px; }
        .judul p { margin: 2px 0; font-size: 9pt; }

        /* Table Styles */
        table.data { width: 100%; border-collapse: collapse; font-size: 9pt; margin-top: 10px; }
        table.data th, table.data td { border: 1px solid #000; padding: 6px; }
        table.data th { background-color: #eee; text-align: center; font-weight: bold; }
        table.data tr:nth-child(even) { background-color: #f9f9f9; }

        .text-center { text-align: center; }
        .text-right { text-align: right; }
        
        /* Signature Styles */
        .ttd-wrapper { width: 100%; margin-top: 40px; }
        .ttd-box { float: right; width: 40%; text-align: center; page-break-inside: avoid; }
        .ttd-image { height: 70px; margin: 5px auto; display: block; }
        .ttd-spacer { height: 70px; }
        .ttd-nama { font-weight: bold; text-decoration: underline; margin-top: 5px; }
        .ttd-jabatan { font-weight: bold; margin-bottom: 10px; }
    </style>
</head>
<body>

    <!-- Kop Surat -->
    <div class="kop-surat">
        <table>
            <tr>
                <td class="logo-cell">
                    @if(!empty($settings['logo_base64']))
                        <img src="{{ $settings['logo_base64'] }}" alt="Logo">
                    @endif
                </td>
                <td class="text-cell">
                    <h2>{{ $settings['company_name'] }}</h2>
                    <p>{{ $settings['company_address'] }}</p>
                    <p>
                        @if($settings['company_phone']) Telp: {{ $settings['company_phone'] }} @endif
                        @if($settings['company_phone'] && $settings['company_email']) | @endif
                        @if($settings['company_email']) Email: {{ $settings['company_email'] }} @endif
                    </p>
                </td>
                <td class="logo-cell"></td>
            </tr>
        </table>
    </div>

    <!-- Title -->
    <div class="judul">
        <h3>LAPORAN INVENTARIS KENDARAAN</h3>
        <p>Dicetak Tanggal: {{ date('d F Y') }}</p>
    </div>

    <!-- Data Table -->
    <table class="data">
        <thead>
            <tr>
                <th width="30">No</th>
                <th>No. Polisi / Lambung</th>
                <th>Merk & Model</th>
                <th>Tahun</th>
                <th>Kategori</th>
                <th>Kondisi</th>
                <th class="text-right">Nilai Aset</th>
                <th>Departemen</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $i => $item)
            <tr>
                <td class="text-center">{{ $i + 1 }}</td>
                <td style="font-weight: bold;">
                    {{ $item->police_number }}
                    @if($item->hull_number)<br><small>({{ $item->hull_number }})</small>@endif
                </td>
                <td>{{ $item->brand }} {{ $item->model }}</td>
                <td class="text-center">{{ $item->year }}</td>
                <td>{{ $item->kategori->nama ?? $item->kategori->name ?? '-' }}</td>
                <td class="text-center">{{ $item->condition->name ?? '-' }}</td>
                <td class="text-right">Rp {{ number_format($item->nilai_aset, 0, ',', '.') }}</td>
                <td>{{ $item->department->name ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="6" class="text-center" style="font-weight: bold;">TOTAL NILAI ASET</td>
                <td class="text-right" style="font-weight: bold;">Rp {{ number_format($totalNilai, 0, ',', '.') }}</td>
                <td></td>
            </tr>
        </tfoot>
    </table>

    <!-- Signature -->
    <div class="ttd-wrapper">
        <div class="ttd-box">
            <p>{{ $settings['ttd_city'] }}, {{ date('d F Y') }}</p>
            <p class="ttd-jabatan">{{ $settings['ttd_jabatan'] }}</p>
            
            @if(!empty($settings['ttd_image_base64']))
                <img src="{{ $settings['ttd_image_base64'] }}" class="ttd-image" alt="TTD">
            @else
                <div class="ttd-spacer"></div>
            @endif
            
            <div class="ttd-nama">{{ $settings['ttd_nama'] }}</div>
            @if(!empty($settings['ttd_nip']))
                <div>NIP. {{ $settings['ttd_nip'] }}</div>
            @endif
        </div>
    </div>

</body>
</html>
