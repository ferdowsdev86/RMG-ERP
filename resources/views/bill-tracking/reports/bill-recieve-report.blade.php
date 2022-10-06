<div class="panel">
    <div class="panel-body">
        <div id="report_section" class="report_section">
            <div class="top_summery_section">
                <div class="page-header">
                    
          <table style="width:100%;border:1px solid #ccc;margin-bottom:0;font-size:14px;text-align:left" border="1">

                        <tr>
                            <td colspan="6" style="margin:4px 10px; font-weight: bold; text-align: center; "><h4 style="text-transform: capitalize;">Bill Receive Report</h4> </td>
                        </tr>
                    </table>
                </div>
            </div>
            <div class="content_list_section">
                <table class="table table-bordered table-hover table-head" style="width:100%;border:1px solid #ccc;margin-bottom:0;font-size:14px;text-align:left" border="1" cellpadding="5">
                    <thead style="font-weight: bold; font-size:14px; text-align: center;">
                        <tr>
                            <th style="border:1px solid #ccc !important;text-align:center;">SL </th>
                            <th style="border:1px solid #ccc !important;text-align:center;">Bill Type</th>
                            <th style="border:1px solid #ccc !important;text-align:center;">Commercial Invoice</th>
                            <th style="border:1px solid #ccc !important;text-align:center;">Bill Date</th>
                            <th style="border:1px solid #ccc !important;text-align:center;">Invoice</th>
                            <th style="border:1px solid #ccc !important;text-align:center;">Amount</th>
                            <th style="border:1px solid #ccc !important;text-align:center;">Remarks</th>
                        </tr>
                    </thead>
                    <tbody>

                    @if(!$billReceive->isEmpty())
                            @foreach($billReceive as $key => $item)
                                <tr>
                                    <td  style="border:1px solid #ccc !important;text-align:center;"> {{ $key+1 }} </td>
                                    <td  style="border:1px solid #ccc !important;text-align:center;"> {{ $item->bill->bill_type??'' }} </td>
                                    <td  style="border:1px solid #ccc !important;text-align:center;"> {{ $item->commercial_invoice}} </td>
                                    <td  style="border:1px solid #ccc !important;text-align:center;"> {{ $item->bill_of_date }} </td>
                                    <td  style="border:1px solid #ccc !important;text-align:center;"> {{ $item->invoice}} </td>
                                    <td  style="border:1px solid #ccc !important;text-align:center;"> {{ $item->amount}} </td>
                                    <td  style="border:1px solid #ccc !important;text-align:center;"> {{ $item->remarks}} </td>
                                </tr>
                            @endforeach
                       @endif
                    
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
