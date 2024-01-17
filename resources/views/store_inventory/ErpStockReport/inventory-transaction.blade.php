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
                    {{-- <td colspan="23" style="text-align: center; font-weight: bold;"><h1>{{$heading['unit_name']}}</h1></td> --}}
                </tr>
                @php
                if ($heading['report_type'] == 3) {
                    $heading['title'] = $heading['title'] . ' (Till Date)';
                }
                @endphp
                <tr class="text-center">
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
                </tr>
            </thead>
            <thead>
                <tr class="text-center">

                    <th style="vertical-align: middle; text-align: right; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Serial</th>
                    <th style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Category</th>

                    @if ($heading['type'] == 'material')
                        <th style="vertical-align: middle; text-align: left; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Buyer</th>
                        <th style="vertical-align: middle; text-align: left; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Order</th>
                    @endif

                    @if ($heading['type'] == 'machinary')
                        <th style="vertical-align: middle; text-align: left; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Model</th>
                        <th style="vertical-align: middle; text-align: left; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Type</th>
                    @endif

                    <th style="vertical-align: middle; text-align: left; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Item</th>
                    @if ($heading['report_type'] == 1 || $heading['report_type'] == 2)
                    <th style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Opening</th>
                    @endif
                    <th style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Receive Qty.</th>
                    <th style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Issue Qty.</th>
                    <th style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Balance</th>
                </tr>
            </thead>
            
            <tbody>
                @foreach ($data as $key => $row)
                    <tr data-key="{{ $key }}">
                        <td style="border: 1px solid black; vertical-align: middle; text-align: right; background-color: #fde9d9;">{{ $row['serial'] }}</td>
                        <td style="border: 1px solid black; vertical-align: middle; text-align: left; background-color: #fde9d9;">{{ $row['category'] }}</td>

                        @if ($heading['type'] == 'material')
                            <td style="border: 1px solid black; vertical-align: middle; text-align: left; background-color: #fde9d9;">{{ $row['buyer'] }}</td>
                            <td style="border: 1px solid black; vertical-align: middle; text-align: left; background-color: #fde9d9;">{{ $row['order_code'] }}</td>
                        @endif

                        @if ($heading['type'] == 'machinary')
                            <td style="border: 1px solid black; vertical-align: middle; text-align: left; background-color: #fde9d9;">{{ $row['model'] }}</td>
                            <td style="border: 1px solid black; vertical-align: middle; text-align: left; background-color: #fde9d9;">{{ $row['type'] }}</td>
                        @endif

                        <td style="border: 1px solid black; vertical-align: middle; text-align: left; background-color: #fde9d9;">{{ $row['item_name'] }}</td>

                        @if ($heading['report_type'] == 1 || $heading['report_type'] == 2)
                        <th style="border: 1px solid black; vertical-align: middle; text-align: center; background-color: #fde9d9;">{{ $row['opening'] }}</th>
                        @endif
                        <td style="border: 1px solid black; vertical-align: middle; text-align: center; background-color: #fde9d9;">{{ $row['rcv_qty'] }}</td>
                        <td style="border: 1px solid black; vertical-align: middle; text-align: center; background-color: #fde9d9;">{{ $row['iss_qty'] }}</td>
                        <td style="border: 1px solid black; vertical-align: middle; text-align: center; background-color: #fde9d9;">{{ $row['closing'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>