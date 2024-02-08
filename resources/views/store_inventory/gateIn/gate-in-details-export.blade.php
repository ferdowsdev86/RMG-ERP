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
                    {{-- <td colspan="12" style="text-align: center; font-weight: bold;"><h3>{{ $heading['title'] }}</h3></td> --}}
                </tr>
                
            </thead>
            <thead>
                <tr class="text-center">
                    @foreach ($columns as $column)
                    <th style="vertical-align: middle; text-align: middle; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">{{ $column['title'] }}</th>
                    @endforeach
                </tr>
            </thead>
            
            <tbody>
                @foreach ($data as $key => $row)
                    <tr data-key="{{ $key }}">
                        @foreach ($columns as $column)
                        <td style="border: 1px solid black; vertical-align: middle; text-align: left; background-color: #fff;">{{ $row[$column['key']] }}</td>
                        @endforeach
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>