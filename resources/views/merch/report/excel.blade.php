<table class="table table-bordered table-responsive" border="1">

    <tr>
        <th colspan="18" class="border-0"></th>
        <th colspan="2" class="border-0">
            <h5><span style="font-weight:600"> Total Order :</span>{{ $totalOrder ?? '' }}
            </h5>
        </th>
    </tr>
    <tr>
        <th>Order No </th>
        <th>File No </th>
        <th>Month</th>
        <th>Year</th>
        <th>Buyer</th>
        <th>Brand</th>
        <th>Style</th>
        <th>Style Ref 2</th>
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

        @foreach ($monthlyOrder as $data)
            @php

                $rowNumber = count($data->poList) == 0 ? 1 : count($data->poList);

            @endphp

            <tr>
                <td rowspan="{{ $rowNumber }}"> {{ $data->order_code }}</td>
                <td rowspan="{{ $rowNumber }}"> {{ $data->file_no }}</td>
                <td rowspan="{{ $rowNumber }}"> {{ $data->order_mon }}</td>
                <td rowspan="{{ $rowNumber }}"> {{ $data->order_year }}</td>
                <td rowspan="{{ $rowNumber }}"> {{ $data->b_name }}</td>
                <td rowspan="{{ $rowNumber }}"> {{ $data->br_name }}</td>
                <td rowspan="{{ $rowNumber }}"> {{ $data->stl_no }}</td>
                <td rowspan="{{ $rowNumber }}"> {{ $data->style_ref_2 }}</td>
                <td rowspan="{{ $rowNumber }}"> {{ $data->se_name }}</td>
                <td rowspan="{{ $rowNumber }}"> {{ $data->order_qty }}</td>
                <td rowspan="{{ $rowNumber }}"> {{ $data->order_delivery_date }}</td>
                <td rowspan="{{ $rowNumber }}"> {{ $data->pcd }}</td>
                <td rowspan="{{ $rowNumber }}"> {{ $data->styleCM }}</td>
                <td rowspan="{{ $rowNumber }}"> {{ $data->stylewashcm }}</td>
                <td rowspan="{{ $rowNumber }}"> {{ $data->styleFob }}</td>

                @if (count($data->poList) == 0)
                    <td rowspan="{{ $rowNumber }}">0</td>
                    <td rowspan="{{ $rowNumber }}">0</td>
                    <td rowspan="{{ $rowNumber }}">0</td>
                    <td rowspan="{{ $rowNumber }}">0</td>
                    <td rowspan="{{ $rowNumber }}">0</td>
                @elseif (count($data->poList) == 1)
                    @foreach ($data->poList as $po)
                        <td rowspan="{{ $rowNumber }}">{{ $po->po_no ?? 0 }}</td>
                        <td rowspan="{{ $rowNumber }}">{{ $po->clr_name ?? 0 }}</td>
                        <td rowspan="{{ $rowNumber }}">{{ $po->po_ex_fty ?? 0 }}</td>
                        <td rowspan="{{ $rowNumber }}">{{ $po->po_qty ?? 0 }}</td>
                        <td rowspan="{{ $rowNumber }}"> {{ $data->totalPo }}</td>
                    @endforeach
                @else
                    <?php $flag = false; ?>
                    @foreach ($data->poList as $key => $po)
                        @if (!$flag)
                            <td>{{ $po->po_no ?? 0 }}</td>
                            <td>{{ $po->clr_name ?? 0 }}</td>
                            <td>{{ $po->po_ex_fty ?? 0 }}</td>
                            <td>{{ $po->po_qty ?? 0 }}</td>
                            @if ($loop->first)
                                <td rowspan="{{ $rowNumber }}"> {{ $data->totalPo }}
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
                    <td rowspan="{{ $rowNumber }}"> {{ $data->totalPo }}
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
