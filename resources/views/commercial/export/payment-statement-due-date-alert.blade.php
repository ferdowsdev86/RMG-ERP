<table style="width: 90%; margin: auto;" border="1">
    <tr>
        <td>Unit</td>
        <td>Buyer</td>
        <td>Bank</td>
        <td>File No</td>
        <td>Invoice No</td>
        <td>Statement Date</td>
    </tr>
    @foreach($details['details'] as $detail)
    <tr>
        <td>{{ $detail['unit'] }}</td>
        <td>{{ $detail['buyer'] }}</td>
        <td>{{ $detail['bank'] }}</td>
        <td>{{ $detail['file_no'] }}</td>
        <td>{{ $detail['invoice_no'] }}</td>
        <td>{{ $detail['statement_date'] }}</td>
    </tr>
    @endforeach
</table>