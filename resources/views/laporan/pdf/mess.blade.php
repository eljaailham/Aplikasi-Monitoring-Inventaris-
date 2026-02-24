<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Pengelolaan Mess</title>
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
        
        /* Summary Cards */
        .summary-table { width: 100%; border-collapse: separate; border-spacing: 10px 0; margin-bottom: 20px; }
        .summary-cell { border: 1px solid #ddd; padding: 10px; text-align: center; background: #fff; width: 25%; }
        .summary-label { font-size: 8px; text-transform: uppercase; color: #666; margin-bottom: 5px; font-weight: bold; }
        .summary-value { font-size: 12px; font-weight: bold; color: #333; }

        /* Section Title */
        .section-title {
            font-size: 11px;
            font-weight: bold;
            margin: 20px 0 10px 0;
            padding-bottom: 5px;
            border-bottom: 1px solid #ddd;
            text-transform: uppercase;
        }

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
        <h3>LAPORAN PENGELOLAAN MESS</h3>
        <p>Dicetak Tanggal: {{ date('d F Y') }}</p>
    </div>

    <!-- Combined Table -->
    <div class="section-title">Laporan Status Kamar & Penghuni Mess</div>
    <table class="data">
        <thead>
            <tr>
                <th width="10%">No. Kamar</th>
                <th width="15%">Gedung</th>
                <th width="10%" class="text-center">Kapasitas</th>
                <th width="10%" class="text-center">Status</th>
                <th width="55%">Data Penghuni</th>
            </tr>
        </thead>
        <tbody>
            @foreach($rooms as $room)
            <tr>
                <td style="font-weight: bold; vertical-align: top;">{{ $room->no_kamar }}</td>
                <td style="vertical-align: top;">{{ $room->gedung ?? '-' }}</td>
                <td class="text-center" style="vertical-align: top;">
                    {{ $room->activeOccupants->count() }} / {{ $room->kapasitas }}
                </td>
                <td class="text-center" style="vertical-align: top;">
                    {{ ucfirst($room->status) }}
                </td>
                <td style="vertical-align: top;">
                    @if($room->activeOccupants->count() > 0)
                        <table style="width: 100%; border: none;">
                            @foreach($room->activeOccupants as $occ)
                            <tr>
                                <td style="border: none; padding: 2px 0;">
                                    <strong>{{ $occ->karyawan_nama }}</strong><br>
                                    <span style="font-size: 8pt; color: #555;">
                                        {{ $occ->jabatan ?? '-' }} - {{ $occ->departemen ?? '-' }}
                                    </span><br>
                                    <span style="font-size: 8pt; color: #555;">
                                        Check In: {{ $occ->check_in_date ? \Carbon\Carbon::parse($occ->check_in_date)->format('d/m/Y') : '-' }}
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </table>
                    @else
                        <span style="color: #999; font-style: italic;">- Kosong -</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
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
