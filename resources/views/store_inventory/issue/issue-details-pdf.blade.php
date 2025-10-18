<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Issue Details PDF</title>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #555; padding: 5px; text-align: center; }
        th { background-color: #eee; }
        h3, h4 { text-align: center; margin: 0; padding: 5px; }
    </style>
</head>
<body>

    <table>
        <thead>
            <tr>
                <th>Roll</th>
                <th>Sup Roll</th>
                <th>Shrinkage</th>
                <th>Width</th>
                <th>Shade</th>
                <th>Qty</th>
            </tr>
        </thead>
        <tbody>
            @foreach($issue->roll_data as $roll)
                <tr>
                    <td>{{ $roll->roll ?? '' }}</td>
                    <td>{{ $issue->roll_wise_sup_roll[$roll->roll] ?? '-' }}</td>
                    <td>{{ $roll->shrinkage_group ?? '' }}</td>
                    <td>{{ $roll->fab_width ?? '' }}</td>
                    <td>{{ $roll->shade ?? '' }}</td>
                    <td>{{ number_format($roll->qty ?? 0, 2) }}</td>
                </tr>
            @endforeach
            <tr>
                <td colspan="2" class="text-center">Total Rolls</td>
                <td>{{ number_format($issue->total_rolls, 2) }}</td>
                <td colspan="2" class="text-center">Total Yds</td>
                <td>{{ number_format($issue->total_qty, 2) }}</td>
            </tr>
        </tbody>
    </table>

</body>
</html>
