<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Laporan Harian SIAP KLU</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 11pt;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 5px;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 5px 8px;
            text-align: center;
        }

        th {
            background-color: #8da4c8;
            /* blueish background similar to the image */
            font-weight: bold;
        }

        .text-left {
            text-align: left;
        }

        .header-title {
            text-align: center;
            font-size: 14pt;
            font-weight: normal;
        }

        .category-row td {
            background-color: #fce4d6;
            /* yellowish/reddish background */
            font-weight: bold;
            color: #c00000;
            text-align: center;
        }

        .footer-note {
            background-color: #fce4d6;
            font-weight: bold;
            color: #c00000;
            text-align: center;
        }
    </style>
</head>

<body>

    <div class="header-title">
        SIAP KLU {{ $tanggal_format }}
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 5%;">NO</th>
                <th style="width: 35%;">BAG,SAT,SI,DAN POLSEK</th>
                <th style="width: 25%;">SUDAH UPLOAD</th>
                <th style="width: 25%;">BELUM UPLOAD</th>
                <th style="width: 10%;">KET</th>
            </tr>
        </thead>
        <tbody>
            @php $no = 1; @endphp
            @foreach($categories as $catName => $items)
                <tr class="category-row">
                    <td></td>
                    <td colspan="4">{{ $catName }}</td>
                </tr>
                @foreach($items as $itemName)
                    @php 
                                                        if ($itemName == 'SI KEU' && array_search('SUI KEU', $items) !== false)
                            continue; // Skip to avoid duplicate if we are checking both forms of spelling
                        $matchName = $itemName;
                        if (isset($uploadCounts[$itemName])) {
                            $matchName = $itemName;
                        } elseif ($itemName == 'SUI KEU' && isset($uploadCounts['SI KEU'])) {
                            $matchName = 'SI KEU';
                        }
                    @endphp
                    <tr>
                        <td>{{ $no++ }}</td>
                        <td class="text-left">{{ $itemName }}</td>
                        @if(isset($uploadCounts[$matchName]) && $uploadCounts[$matchName] > 0)
                            <td>SUDAH</td>
                            <td></td>
                            <td>{{ $uploadCounts[$matchName] }} GIAT</td>
                        @else
                            <td></td>
                            <td>BELUM</td>
                            <td></td>
                        @endif
                    </tr>
                @endforeach
            @endforeach
            <tr>
                <td style="font-weight:bold; color:red;">KET</td>
                <td colspan="4" class="footer-note">
                    LAPORAN SIAP KLU PERHARI INI SAMPAI DENGAN JAM {{ date('H:i') }}
                </td>
            </tr>
        </tbody>
    </table>

</body>

</html>