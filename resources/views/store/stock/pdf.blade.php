<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Stock Report</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/css/bootstrap.min.css" integrity="sha384-zCbKRCUGaJDkqS1kPbPd7TveP5iyJE0EjAuZQTgFLD2ylzuqKfdKlfG/eSrtxUkn" crossorigin="anonymous">
    <style>
        body{
            font-family: Poppins,sans-serif;
        }
        table th,table td{
            font-size: 8px;
        }
    </style>
</head>
<body>
    <div class="w-100">
        <p class="text-center m-0"><b>Chemical Inventory</b></p>
        <p class="text-center m-0" style="font-size:13px;"><b>Stock Report</b></p>
        <p class="text-center mb-3" style="font-size:10px;">Date: {{ date('d-m-Y') }}</h2>
        <table class="table table-bordered mb-5">
            <thead class="bg-info text-white">
                <tr>
                    <th>SL</th>
                    <th>Item</th>
                    <th>Rack</th>
                    <th>Uom</th>
                    <th>Total Qty</th>
                    <th>Loan Qty</th>
                    <th>Unit Price</th>
                    <th>Stock Value</th>
                    <th>Loan Value</th>
                    <th>Total Value</th>
                </tr>
            </thead>
            <tbody>
                @if (!$stock_data->isEmpty())
                    @foreach($stock_data as $key => $data)
                    <tr>
                        <td class="text-center">{{ $key+1}}</td>
                        <td>{{ $data->item->item_name }}</td>
                        <td>{{ $data->rack->rack_name }}</td>
                        <td class="text-center">{{ $data->uom_id }}</td>
                        <td class="text-center {{ $data->total_qty < 10 ? 'bg-danger text-white' : '' }}">{{ number_format($data->total_qty,2,'.',',') }}</td>
                        <td class="text-center">{{ number_format($data->loan_qty,2,'.',',') }}</td>
                        <td class="text-center">{{ number_format($data->price,2,'.',',') }}</td>
                        <td class="text-right">{{ number_format($data->stock_value,2,'.',',') }}</td>
                        <td class="text-right">{{ number_format($data->loan_value,2,'.',',') }}</td>
                        <td class="text-right">{{ number_format($data->total_value,2,'.',',') }}</td>
                    </tr>
                    @endforeach
                @else 
                <tr><td colspan="10" class="text-danger">No Data Available</td></tr>
                @endif
            </tbody>
        </table>
    </div>
</body>
</html>