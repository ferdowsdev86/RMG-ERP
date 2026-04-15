<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8" />
    <style>

        /* Use full legal landscape width */
        @page {
            size: legal landscape;
            margin: 20px 20px 40px 20px; /* bottom more for footer */
        }

        body {
            font-family: sans-serif;
            font-size: 11px;
        }

        /* Force table to fit page width */
        table {
            width: 100%;
            table-layout: fixed; /* CRITICAL – prevents overflow */
            border-collapse: collapse;
            font-size: 10px; /* reduce slightly to fit */
            word-wrap: break-word;
        }


        thead {
            display: table-header-group;
        }

        /* HEADER ROW STYLE */
        thead th {
            background: #008026;
            color: white;
            font-weight: bold;
            font-size: 11px;
        }

        tfoot {
            display: table-footer-group;
        }

        th, td {
            border: 1px solid #666;
            padding: 4px 3px;
            text-align: center;
            vertical-align: middle;
            word-wrap: break-word;
            white-space: normal;
            overflow-wrap: break-word;
            max-width: 120px;
        }

         /* Title area */
        .title {
            text-align: center;
            font-weight: bold;
            font-size: 22px;
            margin-bottom: 15px;
        }

        .title-area {
            text-align: center;
            font-size: 20px;
            font-weight: bold;
            padding-top: 10px;
        }

        /* Only first page title + logo */
        .header-first-page {
            position: relative;
            height: 120px;
            width: 100%;
            margin-bottom: 10px;
        }

        .logo {
            position: absolute;
            left: 0;
            top: 10px;
            height: 80px;
        }

        /* Footer page number */
        .footer {
            position: fixed;
            bottom: -10px;
            left: 0;
            right: 0;
            width: 100%;
            text-align: center;
            font-size: 10px;
            color: #555;
        }

        .page-number:before {
            content: "Page " counter(page) " of " counter(pages);
        }
    </style>
</head>

<body>

    <!-- ✔ Only show on the FIRST PAGE -->
    <div class="header-first-page">
        <img src="{{ public_path($unit['hr_unit_logo']) }}" class="logo">
        <div class="title-area">
            Fabric Inventory Status <br>
            <small>{{ $unit['hr_unit_name'] }}</small>
        </div>
    </div>

    <table>
        <thead>
            <tr style="background:#008026; color:white; font-weight:bold;">
                @foreach($data[0] as $col)
                    <th>{{ $col }}</th>
                @endforeach
            </tr>
        </thead>

        <tbody>
            @foreach(array_slice($data,1) as $row)
                <tr>
                    @foreach($row as $key=>$cell)
                        @php
                            // SHORT/EX (Column #12 = L)
                            if ($key == 11) {
                                $num = (int) $cell;
                                if ($num > 0)        $cell = '(' . $num . ')';
                                else if ($num < 0)  $cell = abs($num);
                                else                $cell = '0';
                            }
                        @endphp

                        <td
                            @if($key == 11)
                                @php 
                                    $num = (int) $cell;
                                @endphp
                                @if($num > 0)
                                    style="color:red; font-weight:bold;"
                                @elseif($num < 0)
                                    style="color:green; font-weight:bold;"
                                @else
                                    style="color:green; font-weight:bold;"
                                @endif
                            @endif
                        >
                            {{ $cell }}
                        </td>
                    @endforeach
                </tr>
            @endforeach
        </tbody>

        <tfoot>
            <tr>
                <td colspan="{{ count($data[0]) }}" style="text-align:center;">
                    <span class="page-number"></span>
                </td>
            </tr>
        </tfoot>
    </table>

</body>
</html>