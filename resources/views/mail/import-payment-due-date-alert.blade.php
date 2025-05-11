<!DOCTYPE html>
<html>
<head>
    <title>MBM</title>
</head>
<body>
    <table style="width: 90%; margin: auto;" border="1">
        @php $sl = 1; @endphp
        <tr>
            <td>Sl</td>
            <td>Unit</td>
            <td>Bank</td>
            <td>LC Number</td>
            <td>Bank Bill No</td>
            <td>Supplier</td>
            <td>Value</td>
            <td>Acceptance Date</td>
            <td>Due Date</td>
            <td>Supplier Due Date</td>
        </tr>
        @foreach($details['details'] as $detail)
        <tr>
            <td>{{ $sl++ }}</td>
            <td>{{ $detail['unit'] }}</td>
            <td>{{ $detail['bank'] }}</td>
            <td>{{ $detail['lc_no'] }}</td>
            <td>{{ $detail['bb_no'] }}</td>
            <td>{{ $detail['sup_name'] }}</td>
            <td>{{ $detail['value'] }}</td>
            <td>{{ $detail['acc_date'] }}</td>
            <td>{{ $detail['due_date'] }}</td>
            <td>{{ $detail['sdue_due'] }}</td>
        </tr>
        @endforeach
    </table>

    <p>Thank you</p>
</body>
</html>
