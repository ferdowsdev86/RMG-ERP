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
            <td>{{ $poData['clr_name'] }}</td>    
            @endforeach
        </tr>
        <tr>
            <td><b>Color Qty:</b></td>
            @foreach ($export['po_data'] as $poData)
            <td>{{ $poData['clr_qty'] }}</td>    
            @endforeach
        </tr>
        <tr>
            <td><b>Order:</b></td>
            @foreach ($export['po_data'] as $poData)
            <td>{{ $poData['order_code'] }}</td>    
            @endforeach
        </tr>
        <tr>
            <td><b>Order Qty:</b></td>
            @foreach ($export['po_data'] as $poData)
            <td>{{ $poData['order_qty'] }}</td>    
            @endforeach
        </tr>
        <tr>
            <td><b>Ex Fty Date:</b></td>
            @foreach ($export['po_data'] as $poData)
            <td>{{ $poData['ex_fty_date'] }}</td>    
            @endforeach
        </tr>
    </table>
    
</body>
</html>
