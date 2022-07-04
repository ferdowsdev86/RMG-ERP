<div class="panel">
    <div class="panel-body">
        <div id="report_section" class="report_section">
            <div class="top_summery_section">
                <div class="page-header">

                    <table style="width:100%;border:1px solid #ccc;margin-bottom:0;font-size:14px;text-align:left" border="1">

                        <tr>
                            <td colspan="6" style="margin:4px 10px; font-weight: bold; text-align: center; "><h4 style="text-transform: capitalize;">Document Report</h4> </td>
                        </tr>
                        {{-- <tr>
                            <td colspan="5"  style="text-align:center;"><b>Unit: </b>{{$units}}</td>
                        </tr> --}}
                    </table>
                </div>
            </div>
            <div class="content_list_section">
                <table class="table table-bordered table-hover table-head" style="width:100%;border:1px solid #ccc;margin-bottom:0;font-size:14px;text-align:left" border="1" cellpadding="5">
                    <thead style="font-weight: bold; font-size:14px; text-align: center;">
                        <tr>
                            <th style="border:1px solid #ccc !important;text-align:center;font-weight:bold;">SL</th>
                            <th style="border:1px solid #ccc !important;text-align:center;font-weight:bold;">Unit</th>
                            <th style="border:1px solid #ccc !important;text-align:center;font-weight:bold;">Category</th>
                            <th style="border:1px solid #ccc !important;text-align:center;font-weight:bold;">Document Type</th>
                            <th style="border:1px solid #ccc !important;text-align:center;font-weight:bold;">Renewal Date</th>
                            <th style="border:1px solid #ccc !important;text-align:center;font-weight:bold;">Expiry Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if (!empty($data))
                            @foreach ($data as $key => $item)
                                <tr>
                                    <td style="border:1px solid #ccc !important;text-align:center;">{{ $key+1 }}</td>
                                    <td style="border:1px solid #ccc !important;">{{ $item->unit }}</td>
                                    <td style="border:1px solid #ccc !important;">{{ $item->sub_category_name }}</td>
                                    <td style="border:1px solid #ccc !important;">{{ $item->name }}</td>
                                    <td style="border:1px solid #ccc !important;text-align:center;">{{ $item->renewal_date }}</td>
                                    <td style="border:1px solid #ccc !important;text-align:center;{{ $item->expiry_date_background == true ? 'background:red;color:white;' : '' }}">{{ $item->expiry_date }}</td>
                                </tr>
                            @endforeach
                        @else
                            <tr><td colspan="6"  style="border:1px solid #ccc !important;text-align:center;">No Data Found</td></tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
