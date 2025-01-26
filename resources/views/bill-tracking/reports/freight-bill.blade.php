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
                    <td colspan="12" style="text-align: center; font-weight: bold;">
                        <h3>{{ $attrs['title'] }}</h3>
                    </td>
                </tr>

            </thead>
            <thead>
                <tr class="text-center">
                    <th
                        style="vertical-align: middle; text-align: right; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">
                        Serial</th>

                    <th
                        style="vertical-align: middle; text-align: right; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">
                        Unit</th>
                    <th
                        style="vertical-align: middle; text-align: right; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">
                        Bill Type</th>
                    <th
                        style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">
                        Mode</th>
                    <th
                        style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">
                        Status</th>
                    <th
                        style="vertical-align: middle; text-align: left; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">
                        Bill Date</th>
                    <th
                        style="vertical-align: middle; text-align: left; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">
                        Invoice No</th>
                    <th
                        style="vertical-align: middle; text-align: left; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">
                        Department</th>
                    <th
                        style="vertical-align: middle; text-align: left; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">
                        Amount</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($data as $key => $row)
                    <tr data-key="{{ $key }}">
                        <td
                            style="border: 1px solid black; vertical-align: middle; text-align: right; background-color: #fde9d9;">
                            {{ $key + 1 ?? '' }}</td>
                        <td
                            style="border: 1px solid black; vertical-align: middle; text-align: right; background-color: #fde9d9;">
                            {{ $row->unit ?? '' }}</td>
                        <td
                            style="border: 1px solid black; vertical-align: middle; text-align: left; background-color: #fde9d9;">
                            {{ $row->bill_type ?? '' }}</td>
                        <td
                            style="border: 1px solid black; vertical-align: middle; text-align: left; background-color: #fde9d9;">
                            {{ $row->freight_mode ?? '' }}</td>
                        <td
                            style="border: 1px solid black; vertical-align: middle; text-align: left; background-color: #fde9d9;">
                            {{ $row->status ?? '' }}</td>
                        <td
                            style="border: 1px solid black; vertical-align: middle; text-align: left; background-color: #fde9d9;">
                            {{ $row->bill_date ?? '' }}</td>
                        <td
                            style="border: 1px solid black; vertical-align: middle; text-align: center; background-color: #fde9d9;">
                            {{ $row->invoice_no ?? '' }}</td>
                        <td
                            style="border: 1px solid black; vertical-align: middle; text-align: center; background-color: #fde9d9;">
                            {{ $row->department ?? '' }}</td>
                        <td
                            style="border: 1px solid black; vertical-align: middle; text-align: center; background-color: #fde9d9;">
                            {{ $row->amount ?? '' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
