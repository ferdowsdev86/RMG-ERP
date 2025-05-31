<div class="panel">
    <div class="panel-body">
        <div id="report_section" class="report_section">
            <div class="top_summery_section">
                <div class="page-header">

                    <table style="width:100%;border:1px solid #ccc;margin-bottom:0;font-size:14px;text-align:left" border="1">
                        @php
                            $totalCol = count($input['columns']) + 1;
                        @endphp
                        <tr>
                            <td colspan="{{ $totalCol }}" style="margin:4px 10px; font-weight: bold; text-align: center; "><h4 style="text-transform: capitalize;"> {{ ucwords(str_replace('_',' ',$input['report_type'])).' Report' }} </h4> </td>
                        </tr>

                        @if($input['report_type'] == 'import_bill_due_monitoring' || $input['report_type'] == 'export_bill_receive')
                            @if($date_range)
                            <tr>
                                <td colspan="{{ $totalCol }}" style="margin:4px 10px; font-weight: bold; text-align: center; "><h4 style="text-transform: capitalize;">Date: {!! $date_range !!} </h4> </td>
                            </tr>
                            @endif
                        @endif
                        @if($input['report_type'] == 'import_bill_due_monitoring' || $input['report_type'] == 'export_bill_receive')
                        <tr>
                            <td colspan="{{ $totalCol }}" style="margin:4px 10px; font-weight: bold; text-align: center; "><h4 style="text-transform: capitalize;">Total Value: $ {{ $total_value }} </h4> </td>
                        </tr>
                        @endif
                        @if($input['report_type'] == 'po_wise_ex_fty' || $input['report_type'] == 'po_wise_ex_bd')
                        <tr>
                            @php
                                $colspan = $current_month_value > 0 ?  floor($totalCol/3) : $totalCol;
                            @endphp
                            <td colspan="{{ $colspan }}" style="margin:4px 10px; font-weight: bold; text-align: center; "><h4 style="text-transform: capitalize;">Total Ship Value: $ {{ $total_ship_value }} </h4> </td>
                            @if($current_month_value  > 0)
                            <td colspan="{{ $colspan }}" style="margin:4px 10px; font-weight: bold; text-align: center; "><h4 style="text-transform: capitalize;">Current Month Ship Value: $ {{ $current_month_value }} </h4> </td>
                            <td colspan="{{ $colspan }}" style="margin:4px 10px; font-weight: bold; text-align: center; "><h4 style="text-transform: capitalize;">Others Month Ship Value: $ {{ $others_month_value }} </h4> </td>
                            @endif
                        </tr>
                        @endif
                    </table>
                </div>
            </div>
            <div class="content_list_section">
                <table class="table table-bordered table-hover table-head" style="width:100%;border:1px solid #ccc;margin-bottom:0;font-size:14px;text-align:left" border="1" cellpadding="5">
                    <thead style="font-weight: bold; font-size:14px; text-align: center;">
                        <tr>
                            <th style="border:1px solid #ccc !important;">SL</th>
                            @foreach($input['columns'] as $col)
                                <th style="border:1px solid #ccc !important;">{{ ucwords(str_replace('_',' ',$col['name'])) }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                    @php $i = 0; @endphp
                    @if(count($data) > 0)
                        @foreach($data as $d)
                            <tr>
                                <td style="border:1px solid #ccc !important;"> {{ ++$i }} </td>
                                @foreach($input['columns'] as $col)
                                <td style="border:1px solid #ccc !important;">
                                    @php
                                        $cols = $col['name'];
                                    @endphp
                                    {{ $d->$cols }}
                                </td>
                                @endforeach
                            </tr>
                        @endforeach
                    @endif
                    </tbody>

                </table>
            </div>
        </div>
    </div>
</div>
