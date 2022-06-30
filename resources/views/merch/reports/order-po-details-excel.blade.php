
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

        @foreach ($data as $item)
            @php

                $rowNumber = count($item->poList) == 0 ? 1 : count($item->poList);

            @endphp

            <tr>
                <td rowspan="{{ $rowNumber }}"> {{ $item->unit ?? ''}}</td>
                <td rowspan="{{ $rowNumber }}"> {{ $item->order_no ?? ''}}</td>
                <td rowspan="{{ $rowNumber }}"> {{ $item->file_no ?? '' }}</td>
                <td rowspan="{{ $rowNumber }}"> {{ $item->month ?? '' }}</td>
                <td rowspan="{{ $rowNumber }}"> {{ $item->year ?? '' }}</td>
                <td rowspan="{{ $rowNumber }}"> {{ $item->buyer ?? '' }}</td>
                <td rowspan="{{ $rowNumber }}"> {{ $item->brand ?? '' }}</td>
                <td rowspan="{{ $rowNumber }}"> {{ $item->style ?? '' }}</td>
                <td rowspan="{{ $rowNumber }}"> {{ $item->season ?? '' }}</td>
                <td rowspan="{{ $rowNumber }}"> {{ $item->order_qty ?? '' }}</td>
                <td rowspan="{{ $rowNumber }}"> {{ $item->ex_factory_date ?? '' }}</td>
                <td rowspan="{{ $rowNumber }}"> {{ $item->pcd_date ?? '' }}</td>
                <td rowspan="{{ $rowNumber }}"> {{ $item->cm ?? '' }}</td>
                <td rowspan="{{ $rowNumber }}"> {{ $item->wash_cm ?? '' }}</td>
                <td rowspan="{{ $rowNumber }}"> {{ $item->total_fob ?? '' }}</td>

                @if (count($item->poList) == 0)
                <td rowspan="{{ $rowNumber }}">{{'-'}}</td>
                <td rowspan="{{ $rowNumber }}">{{'-'}}</td>
                <td rowspan="{{ $rowNumber }}">{{'-'}}</td>
                <td rowspan="{{ $rowNumber }}">{{'-'}}</td>
                <td rowspan="{{ $rowNumber }}">{{'-'}}</td>
                @elseif (count($item->poList) == 1)
                    @foreach ($item->poList as $po)
                        <td rowspan="{{ $rowNumber }}">{{ $po->po_no ?? 0 }}</td>
                        <td rowspan="{{ $rowNumber }}">{{ $po->clr_name ?? 0 }}</td>
                        <td rowspan="{{ $rowNumber }}">{{ $po->po_ex_fty ?? 0 }}</td>
                        <td rowspan="{{ $rowNumber }}">{{ $po->po_qty ?? 0 }}</td>
                        <td rowspan="{{ $rowNumber }}"> {{ $item->total_po }}</td>
                    @endforeach
                @else
                    <?php $flag = false; ?>
                    @foreach ($item->poList as $key => $po)
                        @if (!$flag)
                            <td>{{ $po->po_no ?? 0 }}</td>
                            <td>{{ $po->clr_name ?? 0 }}</td>
                            <td>{{ $po->po_ex_fty ?? 0 }}</td>
                            <td>{{ $po->po_qty ?? 0 }}</td>
                            @if ($loop->first)
                                <td rowspan="{{ $rowNumber }}"> {{ $item->total_po }}
                                </td>
                            @endif
            </tr>
        @else
            <tr>
                <td>{{ $po->po_no ?? 0 }}</td>
                <td>{{ $po->clr_name ?? 0 }}</td>
                <td>{{ $po->po_ex_fty ?? 0 }}</td>
                <td>{{ $po->po_qty ?? 0 }}</td>
                @if ($loop->first)
                    <td rowspan="{{ $rowNumber }}"> {{ $item->total_po }}
                    </td>
                @endif
            </tr>
        @endif


        <?php $flag = true; ?>
        @endforeach
        @endif
        @endforeach


    </tbody>

</table>
