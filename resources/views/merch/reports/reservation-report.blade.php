<div class="panel">
    <div class="panel-body">
        <div id="report_section" class="report_section">
            <div class="top_summery_section">
                <div class="page-header">

                    <table style="width:100%;border:1px solid #ccc;margin-bottom:0;font-size:14px;text-align:left" border="1">

                        <tr>
                            <td colspan="9" style="margin:4px 10px; font-weight: bold; text-align: center; "><h4 style="text-transform: capitalize;">Capacity Reservation Report</h4> </td>
                        </tr>
                        <tr>
                            <td colspan="9" style="margin:4px 10px; font-weight: bold; text-align: center; "><h4 style="text-transform: capitalize;"> Total Reservation Quantity: {{ $totalResQty }} </h4> </td>
                        </tr>
                     
                    </table>
                </div>
            </div>
            <div class="content_list_section">
                <table class="table table-bordered table-hover table-head" style="width:100%;border:1px solid #ccc;margin-bottom:0;font-size:14px;text-align:left" border="1" cellpadding="5">
                    <thead style="font-weight: bold; font-size:14px; text-align: center;">
                        <tr>
                            <th style="border:1px solid #ccc !important;text-align:center;">SL </th>
                            <th style="border:1px solid #ccc !important;text-align:center;">Unit </th>
                            <th style="border:1px solid #ccc !important;text-align:center;">Buyer </th>
                            <th style="border:1px solid #ccc !important;text-align:center;">Month-Year </th>
                            <th style="border:1px solid #ccc !important;text-align:center;">Product Type</th>
                            <th style="border:1px solid #ccc !important;text-align:center;">SAH</th>
                            <th style="border:1px solid #ccc !important;text-align:center;">Projection</th>
                            <th style="border:1px solid #ccc !important;text-align:center;">Confirmed</th>
                            <th style="border:1px solid #ccc !important;text-align:center;">Balance</th>
                        </tr>
                    </thead>
                    <tbody>
                       @if(!$value->isEmpty())
                            @foreach($value as $key => $item)
                                <tr>
                                    <td  style="border:1px solid #ccc !important;text-align:center;"> {{ $key+1 }} </td>
                                    <td  style="border:1px solid #ccc !important;text-align:center;"> {{ $item->unit_name }} </td>
                                    <td  style="border:1px solid #ccc !important;text-align:center;"> {{ $item->buyer_name }} </td>
                                    <td  style="border:1px solid #ccc !important;text-align:center;"> {{ $item->month_year }} </td>
                                    <td  style="border:1px solid #ccc !important;text-align:center;"> {{ $item->prod_type_name }} </td>
                                    <td  style="border:1px solid #ccc !important;text-align:center;"> {{ $item->res_sah }} </td>
                                    <td  style="border:1px solid #ccc !important;text-align:center;"> {{ $item->res_quantity }} </td>
                                    <td  style="border:1px solid #ccc !important;text-align:center;"> {{ $item->ordered }} </td>
                                    <td  style="border:1px solid #ccc !important;text-align:center;"> {{ $item->balance }} </td>
                                </tr>
                            @endforeach
                       @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
