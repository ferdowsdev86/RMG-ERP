<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <style>
        body{
            font-family: Poppins, sans-serif;
            font-weight: 500;
            margin: 0;
            padding:0;
        }
        .empty-cell {
            border: 1px solid white !important;
            background: white;
            padding: 5px;
        }
        .text-center{text-align: center;}
        .text-left{text-align: left;}
        .text-right{text-align: right;}
        .text-justify{text-align: justify;}
        .table-bordered {
            border: 1px solid #dee2e6;
        }
        table {
            border-collapse: collapse;
        }
        .table-bordered thead th, .table-bordered thead td {
            border-bottom-width: 2px;

        }
        .table-bordered thead th {
            border-bottom: 2px solid #dee2e6;
        }
        .table-bordered th, .table-bordered td {
            border: 1px solid #dee2e6;
        }
        .table-bordered td {
            padding: 3px 10px;
        }

    </style>
</head>
<body>
<div id="printarea">
    <table class="table table-bordered" style="margin:0;padding:0;">
        <thead>
        <tr>
            @foreach($columns as $key => $column)
                @if($column->isVisible == true)
                    <th style="background-color: #ededed;text-align: center">{{ $column->title }}</th>
                @endif
            @endforeach
        </tr>
        </thead>
        <tbody>
        @foreach($data as $key => $exportData)
            <tr>
                @foreach($columns as $column)
                    @if($column->isVisible == true)
                        @if($column->type != 'sl')
                            <td style="text-align: center;font-size: 11px;font-family:'Arial Narrow' !important;">{{ $exportData->{$column->key} ?? '' }}</td>
                        @else
                            <td style="text-align: center;font-size: 11px;font-family:'Arial Narrow' !important;">{{ ($key+1) }}</td>
                        @endif
                    @endif
                @endforeach
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
<script>
    window.print();
</script>
</body>
</html>
