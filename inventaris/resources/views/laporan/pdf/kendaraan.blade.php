<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Inventaris Kendaraan</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 10px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #000; padding: 6px; }
        th { background: #eee; text-align: center; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
    </style>
</head>
<body>

    <h3 style="text-align:center;">LAPORAN INVENTARIS KENDARAAN</h3>
    <p style="text-align:center;">Dicetak Tanggal: {{ date('d F Y') }}</p>

    <table>
        <thead>
            <tr>
                <th width="30">No</th>
                <th>No. Polisi</th>
                <th>Merk & Model</th>
                <th>Tahun</th>
                <th>Kategori</th>
                <th>Kondisi</th>
                <th class="text-right">Nilai Aset</th>
                <th>Departemen</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($data as $i => $item)
                <tr>
                    <td class="text-center">{{ $i + 1 }}</td>

                    <td>{{ $item->police_number }}</td>

                    <td>{{ $item->brand }} {{ $item->model }}</td>

                    <td class="text-center">{{ $item->year ?? '-' }}</td>

                    {{-- KATEGORI (AMAN & BENAR) --}}
                    <td>
                        {{ optional($item->category)->nama ?? 'Tanpa Kategori' }}
                    </td>

                    {{-- KONDISI --}}
                    <td class="text-center">
                        {{ optional($item->condition)->name ?? '-' }}
                    </td>

                    <td class="text-right">
                        Rp {{ number_format($item->nilai_aset, 0, ',', '.') }}
                    </td>

                    <td>
                        {{ optional($item->department)->name ?? '-' }}
                    </td>
                </tr>
            @endforeach
        </tbody>

        <tfoot>
            <tr>
                <td colspan="6" class="text-center"><strong>TOTAL NILAI ASET</strong></td>
                <td class="text-right">
                    <strong>Rp {{ number_format($totalNilai, 0, ',', '.') }}</strong>
                </td>
                <td></td>
            </tr>
        </tfoot>
    </table>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Inventaris Kendaraan</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 10px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #000; padding: 6px; }
        th { background: #eee; text-align: center; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
    </style>
</head>
<body>

    <h3 style="text-align:center;">LAPORAN INVENTARIS KENDARAAN</h3>
    <p style="text-align:center;">Dicetak Tanggal: {{ date('d F Y') }}</p>

    <table>
        <thead>
            <tr>
                <th width="30">No</th>
                <th>No. Polisi</th>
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

                <td>{{ $item->police_number }}</td>

                <td>{{ $item->brand }} {{ $item->model }}</td>

                <td class="text-center">{{ $item->year ?? '-' }}</td>

                {{-- 🔑 FIX UTAMA DI SINI --}}
                <td>
                    {{
                        $item->category->nama
                        ?? $item->kategori->nama
                        ?? '-'
                    }}
                </td>

                <td class="text-center">
                    {{ $item->condition->name ?? '-' }}
                </td>

                <td class="text-right">
                    Rp {{ number_format($item->nilai_aset, 0, ',', '.') }}
                </td>

                <td>
                    {{ $item->department->name ?? '-' }}
                </td>
            </tr>
            @endforeach
        </tbody>

        <tfoot>
            <tr>
                <td colspan="6" class="text-center">
                    <strong>TOTAL NILAI ASET</strong>
                </td>
                <td class="text-right">
                    <strong>Rp {{ number_format($totalNilai, 0, ',', '.') }}</strong>
                </td>
                <td></td>
            </tr>
        </tfoot>
    </table>

</body>
</html>

</body>
</html>
