<div class="panel">
    <div class="panel-body">
        <div id="report_section" class="report_section">
            <div class="top_summery_section">
                <div class="page-header">
                    
                    <table style="width:100%;border:1px solid #ccc;margin-bottom:0;font-size:14px;text-align:left" border="1">
                        @php
                            $attColCount = 0;
                            if($input['report_type'] == 'attendance'){
                                $attColCount = count($addColumnInfo) + 3;
                            }else{
                                $attColCount = 1;
                            }
                            $totalCol = count($input['columns']) + 1 + $attColCount;
                        @endphp
                        <tr>
                            <td colspan="{{ $totalCol }}" style="margin:4px 10px; font-weight: bold; text-align: center; "><h4 style="text-transform: capitalize;">{{ $input['report_type'] }} Report</h4> </td>
                        </tr>
                        @if($input['report_type'] == 'attendance' || $input['report_type'] == 'absenteeism')
                        <tr>
                            <td colspan="{{ $totalCol }}" style="margin:4px 10px; font-weight: bold; text-align: center; text-transform:capitalize"><h4>{{ $start_date }} to {{ $end_date }}</h4> </td>
                        </tr>
                        @endif
                        <tr>
                            <td colspan="{{ $totalCol }}" style="margin:4px 10px; font-weight: bold; text-align: center; text-transform:capitalize"><h4>Total Employee : {{ $totalEmployees }}</h4> </td>
                        </tr>
                    </table>
                </div>
            </div>
            <div class="content_list_section">
                <table class="table table-bordered table-hover table-head" style="width:100%;border:1px solid #ccc;margin-bottom:0;font-size:14px;text-align:left" border="1" cellpadding="5">
                    <thead style="font-weight: bold; font-size:14px; text-align: center;">
                        @if($input['report_type'] == 'attendance' || $input['report_type'] == 'absenteeism' || $input['report_type'] == 'management_late')
                            <tr>
                                <th rowspan="2">SL</th>
                                @foreach($input['columns'] as $col)
                                    <th rowspan="2" style="text-transform:capitalize">{{ $col['name'] }}</th>
                                @endforeach
                                @foreach($addColumnSummary as $addSum)
                                    <th rowspan="2">{{ $addSum }}</th>
                                @endforeach
                                @foreach($addColumnInfo as $addInfo)
                                    @if($input['report_type'] == 'attendance' || $input['report_type'] == 'management_late')
                                    <th colspan="2" style="border: 1px solid #000; text-align:center">{{ $addInfo }}</th>
                                    @else
                                    <th rowspan="2" style="border: 1px solid #000; text-align:center">{{ $addInfo }}</th>
                                    @endif
                                @endforeach
                                
                            </tr>
                            @if($input['report_type'] == 'attendance' || $input['report_type'] == 'management_late')
                            <tr>
                                @foreach($addColumnInfo as $addInfo)
                                    <th style="border: 1px solid #000;">In</th>
                                    <th style="border: 1px solid #000;">Out</th>
                                @endforeach
                            </tr>
                            @endif
                        @else
                            <tr>
                                <th>SL</th>
                                @foreach($input['columns'] as $col)
                                    <th>{{ $col['name'] }}</th>
                                @endforeach
                            </tr>
                        @endif
                            
                    </thead>
                    <tbody>
                    @php $i = 0; @endphp
                    @if(count($data) > 0)
                        @if($input['report_type'] == 'attendance' || $input['report_type'] == 'absenteeism' || $input['report_type'] == 'management_late')
                        @foreach($data as $d)
                            <tr>
                                <td> {{ ++$i }} </td>
                                @foreach($input['columns'] as $col)
                                <td>
                                    @php
                                        $cols = $col['name'];
                                    @endphp
                                    {{ $d->$cols }}
                                </td>
                                @endforeach
                                @foreach($addColumnSummary as $addSum)
                                    <td>
                                        {{ $d->attendance[$addSum]['status'] }}
                                    </td>
                                @endforeach
                                @foreach($addColumnInfo as $addInfo)
                                    @if($input['report_type'] == 'attendance' || $input['report_type'] == 'management_late')
                                        @if($d->attendance[$addInfo]['status'] == 'present')
                                        <td style="border: 1px solid #000; background: @if($d->attendance[$addInfo]['info']->late_status == 1) #fff271 @else #4ac223; @endif">
                                            @if($d->attendance[$addInfo]['info']->intime != null && $d->attendance[$addInfo]['info']->remarks != 'DSI')
                                                {{ $d->attendance[$addInfo]['info']->intime }}
                                            @endif
                                        </td>
                                        <td style="border: 1px solid #000; background: @if($d->attendance[$addInfo]['info']->late_status == 1) #fff271 @else #4ac223; @endif">
                                            {{ $d->attendance[$addInfo]['info']->outtime }}
                                        </td>
                                        @else
                                        <td colspan="2" style="border: 1px solid #000; text-align:center; background: @if($d->attendance[$addInfo]['status'] == 'absent') #ff7775 @endif">
                                            {{ $d->attendance[$addInfo]['status'] }}
                                        </td>
                                        @endif
                                    @else
                                        <td style="border: 1px solid #000; text-align:center;">
                                            @if($d->attendance[$addInfo]['status'] == 'absent')
                                                A
                                            @endif
                                        </td>
                                        
                                    @endif
                                @endforeach
                                
                            </tr>
                        @endforeach
                        @else
                        @foreach($data as $d)
                            <tr>
                                <td> {{ ++$i }} </td>
                                @foreach($input['columns'] as $col)
                                <td>
                                    @php
                                        $cols = $col['name'];
                                    @endphp
                                    {{ $d->$cols }}
                                </td>
                                @endforeach
                            </tr>
                        @endforeach
                        @endif
                    @endif
                    </tbody>
                    
                </table>
            </div>
        </div>
    </div>
</div>
