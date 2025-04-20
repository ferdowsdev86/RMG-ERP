<table border="1" cellpadding="8" cellspacing="0" style="margin: 0 auto;">
    <thead>
        <tr>
            <th>Change Type</th>
            <th>Size Name</th>
            <th>Old Qty</th>
            <th>New Qty</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($sizeDiff as $row)
            <tr>
                <td>{{ $row['type'] }}</td>
                <td>{{ $row['name'] }}</td>
                <td>{{ $row['from'] }}</td>
                <td>{{ $row['to'] }}</td>
            </tr>
        @endforeach
    </tbody>
</table>