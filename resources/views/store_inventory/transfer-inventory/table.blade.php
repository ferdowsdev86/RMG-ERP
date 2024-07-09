<table id="customers" class="table table-bordered" style="font-size: 7px;">
    <thead>
            <tr>
                <th>Serial</th>
                <th>Transfer Challan No.</th>
                <th>Supplier Challan</th>
                <th>Date</th>
                <th>Source Unit</th>
                <th>Destination Unit</th>
                <th>Total Rolls</th>
                <th>Total Roll Qty</th>
            </tr>
        </thead>
        <tbody>
        @foreach($data as $d)
            <tr>
                <td>{{ $d->serial }}</td>
                <td>{{ $d->transfered_challan }}</td>
                <td>{{ $d->challan_no }}</td>
                <td>{{ $d->challan_date }}</td>
                <td>{{ $d->source_unit }}</td>
                <td>{{ $d->destination_unit }}</td>
                <td>{{ $d->total_rolls }}</td>
                <td>{{ $d->total_roll_qty }}</td>
            </tr>
        @endforeach

    </tbody>
</table>