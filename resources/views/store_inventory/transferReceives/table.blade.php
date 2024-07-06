<table id="customers" class="table table-bordered" style="font-size: 7px;">
    <thead>
            <tr>
                <th>Serial</th>
                <th>Date</th>
                <th>Transfer Challan No.</th>
                <th>Supplier Challan</th>
                <th>Source Unit</th>
                <th>Source Gate IN</th>
                <th>Destination Unit</th>
                <th>Destination Gate IN</th>
                <th>Total Rolls</th>
                <th>Total Roll Qty</th>
            </tr>
        </thead>
        <tbody>
        @foreach($data as $d)
            <tr>
                <td>{{ $d->serial }}</td>
                <td>{{ $d->challan_date }}</td>
                <td>{{ $d->transfer_challan_no }}</td>
                <td>{{ $d->gate_in_challan_no }}</td>
                <td>{{ $d->source->unit }}</td>
                <td>{{ strval($d->source->gate_in) }}</td>
                <td>{{ $d->destination->unit }}</td>
                <td>{{ strval($d->destination->gate_in) }}</td>
                <td>{{ $d->total_rolls }}</td>
                <td>{{ $d->total_roll_qty }}</td>
            </tr>
        @endforeach

    </tbody>
</table>