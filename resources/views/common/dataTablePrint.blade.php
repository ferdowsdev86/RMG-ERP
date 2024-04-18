<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <style>
        body {
            font-family: "Roboto", sans-serif;
            margin: 0;
            padding: 0;
        }
        table {
            border-collapse: collapse;
            width: 100%;
        }
        table th {
            white-space: nowrap;
            border: 0.5px solid #b7b6b6;
            padding: 2px;
            text-align: center;
        }
        table td {
            border: 0.5px solid #b7b6b6;
            padding: 2px;
            text-align: center;
        }
    </style>
</head>
<body>

<table id="customers" class="table table-bordered" style="font-size: 7px;">
    <thead>
    <tr>
        <th>Serial</th>
        @foreach($columns as $column)
            @if(isset($column['key']) && $column['key'] != 'actions' && $column['key'] != 'sl')
                <th>{{ $column['title'] }}</th>
            @endif
        @endforeach
    </tr>
    </thead>
    <tbody>
    @foreach($data as $key => $exportData)
        <tr>
            <td>{{ $key + 1 }}</td>
            @foreach($columns as $column)
                @if(isset($column['key']) && $column['key'] != 'actions' && $column['key'] != 'sl')
                    <td>
                        @if ($column['key'] == 'unit_id' && isset($unitList))
                            {{ $unitList[$exportData->{$column['key']}] ?? '' }}
                        @elseif ($column['key'] == 'mr_buyer_b_id' && isset($buyerList))
                            {{ $buyerList[$exportData->{$column['key']}] ?? '' }}
                        @elseif ($column['key'] == 'art_id' && isset($articles))
                            {{ $articles[$exportData->{$column['key']}] ?? '' }}
                        @elseif ($column['key'] == 'clr_id' && isset($colors))
                            {{ $colors[$exportData->{$column['key']}] ?? '' }}
                        @elseif ($column['key'] == 'po_delivery_country' && isset($countries))
                            {{ $countries[$exportData->{$column['key']}] ?? '' }}
                        @elseif ($column['key'] == 'pkg_uom_id' && isset($uom))
                            {{ $uom[$exportData->{$column['key']}] ?? '' }}
                        @elseif ($column['key'] == 'mr_supplier_id' && isset($supplier))
                            {{ $supplier[$exportData->{$column['key']}] ?? '' }}
                        @elseif ($column['key'] == 'gate_in_id' && isset($received_by_gate_in_id))
                            {{ $received_by_gate_in_id[$exportData->{$column['key']}] ?? '' }}
                        @else
                            {{ $exportData->{$column['key']} ?? '' }}
                        @endif
                    </td>
                @endif
            @endforeach
        </tr>
    @endforeach
    </tbody>
</table>    

</body>
</html>