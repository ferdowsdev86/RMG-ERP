<style>
    table,
    th,
    td {
        border: 1px solid black;
        border-collapse: collapse;
    }
</style>
<div class="row fs-10 m-0">
    <div class="col-sm-12 table-responsive">
        {{-- @dd($heading) --}}
        <table class="table table-bordered" style="width: 100% !important;">
            <thead>
                <tr class="text-center">
                    {{-- <td colspan="23" style="text-align: center; font-weight: bold;"><h1>{{$heading['unit_name']}}</h1></td> --}}
                </tr>
                <tr class="text-center">
                    <td colspan="12" style="text-align: center; font-weight: bold;"><h3>{{ $heading['title'] }}</h3></td>
                </tr>

            </thead>
            <thead>
                <tr class="text-center">

                    <th style="vertical-align: middle; text-align: right; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Serial</th>
                    <th style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Unit</th>
                    <th style="vertical-align: middle; text-align: left; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Category</th>
                    {{-- @if (!is_null($heading['category']) && $$heading['category'] == "2")
                    <th style="vertical-align: middle; text-align: left; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Additional Category</th>
                    @endif --}}
                    <th style="vertical-align: middle; text-align: left; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Buyer</th>
                    <th style="vertical-align: middle; text-align: left; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Order</th>
                    <th style="vertical-align: middle; text-align: left; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Style</th>
                    <th style="vertical-align: middle; text-align: left; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Color</th>
                    {{-- <th style="vertical-align: middle; text-align: left; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Article</th> --}}
                    {{-- <th style="vertical-align: middle; text-align: left; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Supplier</th> --}}
                    <th style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Item Name</th>
                    <th style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Item Code</th>
                    @if (is_null($heading['category']) || (!is_null($heading['category']) && $heading['category'] == "2"))
                    {{-- <th style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Size</th>
                    <th style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Shade</th>
                    <th style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Tabe Color</th> --}}
                    @endif
                    <th style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">UOM</th>
                    <th style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Opening</th>
                    <th style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Receive</th>
                    <th style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Issue</th>
                    <th style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Retun Qty</th>
                    <th style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Closing</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($data as $key => $row)
                    <tr data-key="{{ $key }}">
                        <td style="border: 1px solid black; vertical-align: middle; text-align: right; background-color: #fde9d9;">{{ $row['serial'] ?? '' }}</td>
                        <td style="border: 1px solid black; vertical-align: middle; text-align: left; background-color: #fde9d9;">{{ $row['unit'] ?? '' }}</td>
                        <td style="border: 1px solid black; vertical-align: middle; text-align: left; background-color: #fde9d9;">{{ $row['category'] ?? '' }}</td>
                        {{-- @if (!is_null($heading['category']) && $$heading['category'] == "2")
                        <td style="border: 1px solid black; vertical-align: middle; text-align: left; background-color: #fde9d9;">{{ $row->acctype }}</td>
                        @endif --}}
                        <td style="border: 1px solid black; vertical-align: middle; text-align: left; background-color: #fde9d9;">{{ $row['buyer'] ?? '' }}</td>
                        <td style="border: 1px solid black; vertical-align: middle; text-align: center; background-color: #fde9d9;">{{ $row['order_code'] ?? '' }}</td>
                        <td style="border: 1px solid black; vertical-align: middle; text-align: center; background-color: #fde9d9;">{{ $row['style_no'] ?? '' }}</td>
                        <td style="border: 1px solid black; vertical-align: middle; text-align: center; background-color: #fde9d9;">{{ $row['color'] ?? '' }}</td>
                        {{-- <td style="border: 1px solid black; vertical-align: middle; text-align: center; background-color: #fde9d9;">{{ $row['article'] }}</td> --}}
                        {{-- <td style="border: 1px solid black; vertical-align: middle; text-align: center; background-color: #fde9d9;">{{ $row->sup_name }}</td> --}}
                        <td style="border: 1px solid black; vertical-align: middle; text-align: center; background-color: #fde9d9;">{{ $row['item_name'] ?? '' }}</td>
                        <td style="border: 1px solid black; vertical-align: middle; text-align: center; background-color: #fde9d9;">{{ $row['item_code'] ?? '' }}</td>
                        @if (is_null($heading['category']) || (!is_null($heading['category']) && $heading['category'] == "2"))
                        {{-- <td style="border: 1px solid black; vertical-align: middle; text-align: center; background-color: #fde9d9;">{{ $row['size'] }}</td>
                        <td style="border: 1px solid black; vertical-align: middle; text-align: center; background-color: #fde9d9;">{{ $row['shade'] }}</td>
                        <td style="border: 1px solid black; vertical-align: middle; text-align: center; background-color: #fde9d9;">{{ $row['tape_color'] }}</td> --}}
                        @endif
                        <td style="border: 1px solid black; vertical-align: middle; text-align: center; background-color: #fde9d9;">{{ $row['uom'] ?? '' }}</td>
                        <td style="border: 1px solid black; vertical-align: middle; text-align: center; background-color: #fde9d9;">{{ $row['opening'] ?? '' }}</td>
                        <td style="border: 1px solid black; vertical-align: middle; text-align: center; background-color: #fde9d9;">{{ $row['rcv_qty'] ?? '' }}</td>
                        <td style="border: 1px solid black; vertical-align: middle; text-align: center; background-color: #fde9d9;">{{ $row['iss_qty'] ?? '' }}</td>
                        <td style="border: 1px solid black; vertical-align: middle; text-align: center; background-color: #fde9d9;">{{ $row['retun_qty'] ?? '' }}</td>
                        <td style="border: 1px solid black; vertical-align: middle; text-align: center; background-color: #fde9d9;">{{ $row['closing'] ?? '' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
