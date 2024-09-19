<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title> Color-Order Qty </title>
</head>
<body>
    <caption title="Container Table"> Container Table </caption>

    
    <table>
        <tr>
            <td><b>Color:</b></td>
            @foreach ($export['po_data'] as $poData)
            <td style="text-align: center;">{{ $poData['clr_name'] }}</td>    
            @endforeach
        </tr>
        <tr>
            <td><b>Color Qty:</b></td>
            @foreach ($export['po_data'] as $poData)
            <td style="text-align: center;">{{ $poData['clr_qty'] . ' pcs' ?? '' }}</td>    
            @endforeach
        </tr>
        <tr>
            <td><b>Order:</b></td>
            @foreach ($export['po_data'] as $poData)
            <td style="text-align: center;">{{ $poData['order_code'] }}</td>    
            @endforeach
        </tr>
        <tr>
            <td><b>Order Qty:</b></td>
            @foreach ($export['po_data'] as $poData)
            <td style="text-align: center;">{{ $poData['order_qty'] . ' pcs' ?? '' }}</td>    
            @endforeach
        </tr>
        <tr>
            <td><b>Ex Fty Date:</b></td>
            @foreach ($export['po_data'] as $poData)
            <td style="text-align: center;">{{ $poData['ex_fty_date'] }}</td>    
            @endforeach
        </tr>
    </table>
    
</body>
</html>
