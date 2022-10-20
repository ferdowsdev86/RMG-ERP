<div class="panel">
    <div class="panel-body">
        <div id="report_section" class="report_section">
            <div class="top_summery_section">
                <div class="page-header">
                    
          <table style="width:100%;border:1px solid #ccc;margin-bottom:0;font-size:14px;text-align:left" border="1">

                        <tr>
                            <td colspan="6" style="margin:4px 10px; font-weight: bold; text-align: center; "><h4 style="text-transform: capitalize;">Indent Report</h4> </td>
                        </tr>
                    </table>
                </div>
            </div>
            <div class="content_list_section">
                <table class="table table-bordered table-hover table-head" style="width:100%;border:1px solid #ccc;margin-bottom:0;font-size:14px;text-align:left" border="1" cellpadding="5">
                    <thead style="font-weight: bold; font-size:14px; text-align: center;">
                        <tr>
                            <th style="border:1px solid #ccc !important;text-align:center;font-weight: bold;">SL </th>
                            <th style="border:1px solid #ccc !important;text-align:center;font-weight: bold;">Unit</th>
                            <th style="border:1px solid #ccc !important;text-align:center;font-weight: bold;">Indent No</th>
                            <th style="border:1px solid #ccc !important;text-align:center;font-weight: bold;">Indent Date</th>
                            <th style="border:1px solid #ccc !important;text-align:center;font-weight: bold;">Priority</th>
                            <th style="border:1px solid #ccc !important;text-align:center;font-weight: bold;">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                    @if(!$indent->isEmpty())
                            @foreach($indent as $key => $item)
                                <tr>
                                    <td  style="border:1px solid #ccc !important;text-align:center;"> {{ $key+1 }} </td>
                                    <td  style="border:1px solid #ccc !important;text-align:center;"> {{ $item->unit}} </td>
                                    <td  style="border:1px solid #ccc !important;text-align:center;"> {{ $item->indent_no}} </td>
                                    <td  style="border:1px solid #ccc !important;text-align:center;"> {{ $item->indent_date !=null ? date('F j, Y',strtotime($item->indent_date)):''  }} </td>
                                   
                                    
                                   
                                    @if($item->priority=='N')
                                    <td  style="border:1px solid #ccc !important;text-align:center;"> Normal </td>
                                    @elseif($item->priority=='V')
                                    <td  style="border:1px solid #ccc !important;text-align:center;"> Very Important </td>
                                    @elseif($item->priority=='U')
                                    <td  style="border:1px solid #ccc !important;text-align:center;"> Urgent </td>
                                    @endif

                                    @if($item->item_status=='1')
                                    <td  style="border:1px solid #ccc !important;text-align:center;"> Complete </td>
                                    @elseif($item->item_status=='2')
                                    <td  style="border:1px solid #ccc !important;text-align:center;"> Partial Complete </td>
                                    @elseif($item->item_status==null)
                                    <td  style="border:1px solid #ccc !important;text-align:center;"> Pendding </td>
                                    @endif
                                 

                                </tr>
                            @endforeach
                       @endif

                 
                    
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
