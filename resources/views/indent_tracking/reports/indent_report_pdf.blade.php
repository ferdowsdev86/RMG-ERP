<div class="panel">
    <div class="panel-body">
        <div id="report_section" class="report_section">
            <div class="top_summery_section">
                <div class="page-header">
                    
          <table style="width:100%;border:1px solid #000; border-collapse: collapse; margin-bottom:0;font-size:14px; text-align:left" >

                        <tr>
                            <td colspan="10" style="margin:4px 10px; font-weight: bold; text-align: center; border-collapse: collapse;"><h3 style="text-transform: capitalize;">Indent List</h3> </td>
                        </tr>
                    </table>
                </div>
            </div>
            <div class="content_list_section">
                <table class="table table-bordered table-hover table-head" style="width:100%; border:1px solid #000; border-collapse: collapse; margin-bottom:0;font-size:14px;text-align:left" border="1" cellpadding="5">
                    <thead style="font-weight: bold; font-size:14px; text-align: center;">
                        <tr>
                        <th style="border:1px solid #000 !important; border-collapse: collapse; text-align:center;">SL </th>
                            <th style="border:1px solid #000 !important; border-collapse: collapse;text-align:center;">Unit</th>
                            <th style="border:1px solid #000 !important; border-collapse: collapse; text-align:center;">Indent No</th>
                            <th style="border:1px solid #000 !important; border-collapse: collapse; text-align:center;">Indent Date</th>
                            <th style="border:1px solid #000 !important; border-collapse: collapse; text-align:center;">Priority</th>
                            <th style="border:1px solid #000 !important; border-collapse: collapse; text-align:center;">Status</th>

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
                                    <td  style="border:1px solid #ccc !important;text-align:center;  color: green; font-weight: bold;"> Complete </td>
                                    @elseif($item->item_status=='2')
                                    <td  style="border:1px solid #ccc !important;text-align:center; color: orange; font-weight: bold;"> Partial Complete </td>
                                    @elseif($item->item_status==null)
                                    <td  style="border:1px solid #ccc !important;text-align:center; color: red; font-weight: bold;"> Pendding </td>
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
