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
        <table class="table table-bordered" style="width: 100% !important;">
            <thead>
                <tr class="text-center">
                    <td colspan="11" style="text-align: center; font-weight: bold;"><h1>{{$heading['title']}}</h1></td>
                </tr>
                @php
                // if ($heading['report_type'] == 3) {
                //     $heading['title'] = $heading['title'] . ' (Till Date)';
                // }
                @endphp
                {{-- <tr class="text-center">
                    <td colspan="{{ $heading['type'] == 'material' | $heading['type'] == 'machinary' ? 8 : 6 }}" style="text-align: center; font-weight: bold;"><h3>{{ $heading['title'] }}</h3></td>
                </tr>
                <tr class="text-center">
                    @if ($heading['report_type'] == 1)
                    <td colspan="{{ $heading['type'] == 'material' | $heading['type'] == 'machinary' ? 8 : 6 }}" style="text-align: center; font-weight: bold;"><h3>Date : {{ $heading['start_date'] }}</h3></td>
                    @endif

                    @if ($heading['report_type'] == 2)
                    <td colspan="{{ $heading['type'] == 'material' | $heading['type'] == 'machinary' ? 8 : 6 }}" style="text-align: center; font-weight: bold;"><h3>Date : {{ $heading['start_date'] . ' to ' . $heading['end_date'] }}</h3></td>
                    @endif

                    @if ($heading['report_type'] == 3)
                    <td colspan="{{ $heading['type'] == 'material' | $heading['type'] == 'machinary' ? 8 : 6 }}" style="text-align: center; font-weight: bold;"><h3>Date : {{ $heading['start_date'] }}</h3></td>
                    @endif
                </tr> --}}
            </thead>
            <thead>
                <tr class="text-center">
                    <th style="vertical-align: middle; text-align: right; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Serial</th>
                    <th style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Category</th>
                    <th style="vertical-align: middle; text-align: left; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Buyer</th>
                    <th style="vertical-align: middle; text-align: left; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Order</th>
                    <th style="vertical-align: middle; text-align: left; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Color</th>
                    <th style="vertical-align: middle; text-align: left; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Article</th>
                    <th style="vertical-align: middle; text-align: left; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Size</th>
                    <th style="vertical-align: middle; text-align: left; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Shade</th>
                    <th style="vertical-align: middle; text-align: left; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Tape Color</th>
                    <th style="vertical-align: middle; text-align: left; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Item</th>
                    <th style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Quantity</th>
                </tr>
            </thead>
            
            <tbody>
                @foreach ($data as $key => $row)
                    <tr data-key="{{ $key }}">
                        <td style="border: 1px solid black; vertical-align: middle; text-align: right; background-color: #fde9d9;">{{ $row['serial'] }}</td>
                        <td style="border: 1px solid black; vertical-align: middle; text-align: left; background-color: #fde9d9;">{{ $row['itemtype'] }}</td>
                        <td style="border: 1px solid black; vertical-align: middle; text-align: left; background-color: #fde9d9;">{{ $row['buyer'] }}</td>
                        <td style="border: 1px solid black; vertical-align: middle; text-align: left; background-color: #fde9d9;">{{ $row['order'] }}</td>
                        <td style="border: 1px solid black; vertical-align: middle; text-align: left; background-color: #fde9d9;">{{ $row['color'] }}</td>
                        <td style="border: 1px solid black; vertical-align: middle; text-align: left; background-color: #fde9d9;">{{ $row['article'] }}</td>
                        <td style="border: 1px solid black; vertical-align: middle; text-align: left; background-color: #fde9d9;">{{ $row['size'] }}</td>
                        <td style="border: 1px solid black; vertical-align: middle; text-align: left; background-color: #fde9d9;">{{ $row['shade'] }}</td>
                        <td style="border: 1px solid black; vertical-align: middle; text-align: left; background-color: #fde9d9;">{{ $row['tape_color'] }}</td>
                        <td style="border: 1px solid black; vertical-align: middle; text-align: left; background-color: #fde9d9;">{{ $row['item_name'] }}</td>
                        <td style="border: 1px solid black; vertical-align: middle; text-align: center; background-color: #fde9d9;">{{ $row['qty'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>








