
<table class="table table-bordered table-responsive" border="1">

    <tr>
        <th colspan="18" class="border-0"></th>
        <th colspan="2" class="border-0">
            <h5><span style="font-weight:600"> Total Order :</span>{{ $total_order ?? '' }}
            </h5>
        </th>
    </tr>
    <tr>
        <th>Unit </th>
        <th>Order No </th>
        <th>File No </th>
        <th>Month</th>
        <th>Year</th>
        <th>Buyer</th>
        <th>Brand</th>
        <th>Style</th>
        <th>Season</th>
        <th>Order Quantity</th>
        <th>Ex-Factory Date</th>
        <th>Pcd Date</th>
        <th>CM</th>
        <th>Wash CM</th>
        <th>Total FOB</th>
        <th>Po Number</th>
        <th>Po Color</th>
        <th>Po Ex-Factory Date</th>
        <th>Po Quantity</th>
        <th>Total Po</th>
    </tr>


    <tbody>

        {{-- @foreach ($data as $item)
            @php

                $rowNumber = count($item->poList) == 0 ? 1 : count($item->poList);

            @endphp

            <tr>

                @if (count($item->poList) == 0)
                
                <td> {{ $item->unit ?? ''}}</td>
                <td> {{ $item->order_no ?? ''}}</td>
                <td> {{ $item->file_no ?? '' }}</td>
                <td> {{ $item->month ?? '' }}</td>
                <td> {{ $item->year ?? '' }}</td>
                <td> {{ $item->buyer ?? '' }}</td>
                <td> {{ $item->brand ?? '' }}</td>
                <td> {{ $item->style ?? '' }}</td>
                <td> {{ $item->season ?? '' }}</td>
                <td> {{ $item->order_qty ?? '' }}</td>
                <td> {{ $item->ex_factory_date ?? '' }}</td>
                <td> {{ $item->pcd_date ?? '' }}</td>
                <td> {{ $item->cm ?? '' }}</td>
                <td> {{ $item->wash_cm ?? '' }}</td>
                <td> {{ $item->total_fob ?? '' }}</td>
                <td>0</td>
                <td>0</td>
                <td>0</td>
                <td>0</td>
                <td>0</td>
                @elseif(count($item->poList) != 0)
                    @foreach ($item->poList as $po)
                    <td > {{ $item->unit ?? ''}}</td>
                    <td > {{ $item->order_no ?? ''}}</td>
                    <td > {{ $item->file_no ?? '' }}</td>
                    <td > {{ $item->month ?? '' }}</td>
                    <td > {{ $item->year ?? '' }}</td>
                    <td > {{ $item->buyer ?? '' }}</td>
                    <td > {{ $item->brand ?? '' }}</td>
                    <td > {{ $item->style ?? '' }}</td>
                    <td > {{ $item->season ?? '' }}</td>
                    <td > {{ $item->order_qty ?? '' }}</td>
                    <td > {{ $item->ex_factory_date ?? '' }}</td>
                    <td > {{ $item->pcd_date ?? '' }}</td>
                    <td > {{ $item->cm ?? '' }}</td>
                    <td > {{ $item->wash_cm ?? '' }}</td>
                    <td > {{ $item->total_fob ?? '' }}</td>
                    <td >{{ $po->po_no ?? 0 }}</td>
                    <td >{{ $po->clr_name ?? 0 }}</td>
                    <td >{{ $po->po_ex_fty ?? 0 }}</td>
                    <td >{{ $po->po_qty ?? 0 }}</td>
                    <td > {{ $item->total_po }}</td>
                    @endforeach

                    
                @endif
        @endforeach --}}

        @foreach ($data->poList as $item)

            <tr>

                @if (count($item->poList) == 0)
                
                <td> {{ $item->unit ?? ''}}</td>
                <td> {{ $item->order_no ?? ''}}</td>
                <td> {{ $item->file_no ?? '' }}</td>
                <td> {{ $item->month ?? '' }}</td>
                <td> {{ $item->year ?? '' }}</td>
                <td> {{ $item->buyer ?? '' }}</td>
                <td> {{ $item->brand ?? '' }}</td>
                <td> {{ $item->style ?? '' }}</td>
                <td> {{ $item->season ?? '' }}</td>
                <td> {{ $item->order_qty ?? '' }}</td>
                <td> {{ $item->ex_factory_date ?? '' }}</td>
                <td> {{ $item->pcd_date ?? '' }}</td>
                <td> {{ $item->cm ?? '' }}</td>
                <td> {{ $item->wash_cm ?? '' }}</td>
                <td> {{ $item->total_fob ?? '' }}</td>
                <td>0</td>
                <td>0</td>
                <td>0</td>
                <td>0</td>
                <td>0</td>
                @elseif(count($item->poList) != 0)
                    @foreach ($item->poList as $po)
                    <td > {{ $item->unit ?? ''}}</td>
                    <td > {{ $item->order_no ?? ''}}</td>
                    <td > {{ $item->file_no ?? '' }}</td>
                    <td > {{ $item->month ?? '' }}</td>
                    <td > {{ $item->year ?? '' }}</td>
                    <td > {{ $item->buyer ?? '' }}</td>
                    <td > {{ $item->brand ?? '' }}</td>
                    <td > {{ $item->style ?? '' }}</td>
                    <td > {{ $item->season ?? '' }}</td>
                    <td > {{ $item->order_qty ?? '' }}</td>
                    <td > {{ $item->ex_factory_date ?? '' }}</td>
                    <td > {{ $item->pcd_date ?? '' }}</td>
                    <td > {{ $item->cm ?? '' }}</td>
                    <td > {{ $item->wash_cm ?? '' }}</td>
                    <td > {{ $item->total_fob ?? '' }}</td>
                    <td >{{ $po->po_no ?? 0 }}</td>
                    <td >{{ $po->clr_name ?? 0 }}</td>
                    <td >{{ $po->po_ex_fty ?? 0 }}</td>
                    <td >{{ $po->po_qty ?? 0 }}</td>
                    <td > {{ $item->total_po }}</td>
                    @endforeach

                    
                @endif
        @endforeach


    </tbody>

</table>
