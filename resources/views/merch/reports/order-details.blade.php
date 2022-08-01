<div class="panel">
    <div class="panel-body">
        <div id="report_section" class="report_section">
            <div class="top_summery_section">
                <div class="page-header">

                    <table style="width:100%;border:1px solid #ccc;margin-bottom:0;font-size:14px;text-align:left" border="1">

                        <tr>
                            <td colspan="17" style="margin:4px 10px; font-weight: bold; text-align: center; "><h4 style="text-transform: capitalize;">Order Details Report</h4> </td>
                        </tr>
                        <tr>
                            <td colspan="17" style="margin:4px 10px; font-weight: bold; text-align: center; "><h4 style="text-transform: capitalize;"> Total Order Quantity: {{ $data->total_qty }} </h4> </td>
                        </tr>
                        <tr>
                            <td colspan="5"  style="text-align:left;"><b>Unit: </b>{{$data->unit}}</td>
                            <td colspan="2" style="text-align: center;"><b>Total CM: </b>{{ $data->total_cm > 0 ? number_format($data->total_cm,4,'.','') : '0' }}</td>
                            <td colspan="2" style="text-align: center;"><b>Total Wash: </b>{{ $data->total_wash > 0 ? number_format($data->total_wash,4,'.','') : '0' }}</td>
                            <td colspan="2" style="text-align: center;"><b>Total Fob: </b>{{ $data->total_fob > 0 ? number_format($data->total_fob,4,'.','') : '0'}}</td>
                            <td colspan="2" style="text-align: center;"><b>Month: </b>{{$data->month}}</td>
                            <td colspan="4" style="text-align:right;"><b>Year: </b>{{$data->year}}</td>
                        </tr>
                    </table>
                </div>
            </div>
            <div class="content_list_section">
                <table class="table table-bordered table-hover table-head" style="width:100%;border:1px solid #ccc;margin-bottom:0;font-size:14px;text-align:left" border="1" cellpadding="5">
                    <thead style="font-weight: bold; font-size:14px; text-align: center;">
                        <tr>
                            <th style="border:1px solid #ccc !important;text-align:center;">SL</th>
                            <th style="border:1px solid #ccc !important;text-align:center;">Order No.</th>
                            <th style="border:1px solid #ccc !important;text-align:center;">File No.</th>
                            <th style="border:1px solid #ccc !important;text-align:center;">Month</th>
                            <th style="border:1px solid #ccc !important;text-align:center;">Year</th>
                            <th style="border:1px solid #ccc !important;text-align:center;">Buyer</th>
                            <th style="border:1px solid #ccc !important;text-align:center;">Brand</th>
                            <th style="border:1px solid #ccc !important;text-align:center;">Style</th>
                            <th style="border:1px solid #ccc !important;text-align:center;">Season</th>
                            <th style="border:1px solid #ccc !important;text-align:center;">Order Qty</th>
                            <th style="border:1px solid #ccc !important;text-align:center;">PCD Date</th>
                            <th style="border:1px solid #ccc !important;text-align:center;">Ex Factory Date</th>
                            <th style="border:1px solid #ccc !important;text-align:center;">SMV</th>
                            <th style="border:1px solid #ccc !important;text-align:center;">CM</th>
                            <th style="border:1px solid #ccc !important;text-align:center;">Wash CM</th>
                            <th style="border:1px solid #ccc !important;text-align:center;">Total FOB</th>
                            <th style="border:1px solid #ccc !important;text-align:center;">SAH</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if (!empty($data->report))
                            @foreach ($data->report as $key => $item)
                                <tr>
                                    <td style="border:1px solid #ccc !important;text-align:center;">{{ $key+1 }}</td>
                                    <td style="border:1px solid #ccc !important;">{{ $item->order_no }}</td>
                                    <td style="border:1px solid #ccc !important;">{{ $item->file_no }}</td>
                                    <td style="border:1px solid #ccc !important;text-align:center;">{{ $item->month }}</td>
                                    <td style="border:1px solid #ccc !important;text-align:center;">{{ $item->year }}</td>
                                    <td style="border:1px solid #ccc !important;text-align:center;">{{ $item->buyer }}</td>
                                    <td style="border:1px solid #ccc !important;text-align:center;">{{ $item->brand }}</td>
                                    <td style="border:1px solid #ccc !important;">{{ $item->style }}</td>
                                    <td style="border:1px solid #ccc !important;text-align:center;">{{ $item->season }}</td>
                                    <td style="border:1px solid #ccc !important;text-align:center;">{{ $item->order_qty }}</td>
                                    <td style="border:1px solid #ccc !important;text-align:center;">{{ $item->pcd_date }}</td>
                                    <td style="border:1px solid #ccc !important;text-align:center;">{{ $item->ex_factory_date }}</td>
                                    <td style="border:1px solid #ccc !important;text-align:center;">{{ $item->smv }}</td>
                                    <td style="border:1px solid #ccc !important;text-align:center;">{{ $item->cm }}</td>
                                    <td style="border:1px solid #ccc !important;text-align:center;">{{ $item->wash_cm }}</td>
                                    <td style="border:1px solid #ccc !important;text-align:center;">{{ $item->total_fob }}</td>
                                    <td style="border:1px solid #ccc !important;text-align:center;">{{ $item->sah }}</td>
                                </tr>
                            @endforeach
                        @else
                            <tr><td colspan="17"  style="border:1px solid #ccc !important;text-align:center;">No Data Found</td></tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
