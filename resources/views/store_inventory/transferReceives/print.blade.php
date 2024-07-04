<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <style>
        body{
            font-family: "Roboto", sans-serif;
            margin: 0;
            padding:0;
        }
        table{
            /*border-collapse: collapse;*/
            border-collapse: collapse;
            width: 100%;
        }
        table th {
            white-space: nowrap;
        }
        table th, table td{
            border: 0.5px solid #b7b6b6;
            padding: 2px;
            text-align: center;
        }
    </style>
</head>
<body onload="window.print()">

@include('store_inventory.transferReceives.table')

</body>
</html>

