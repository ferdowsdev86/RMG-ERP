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
                        {{ $exportData->{$column['key']} ?? '' }}
                    </td>
                @endif
            @endforeach
        </tr>
    @endforeach
    </tbody>
</table>    

</body>
</html>