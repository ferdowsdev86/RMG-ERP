<div class="panel">
    <div class="panel-body">
        <div id="report_section" class="report_section">
            <div class="top_summery_section">
                <div class="page-header" >
                    
          <table style="width:100%; border-collapse: collapse; margin-bottom:0; font-size:14px; text-align:left" >

                        <tr>
                            <td colspan="10" style="margin:4px 10px; font-weight: bold; text-align: center; border-collapse: collapse;"><h3 style="text-transform: capitalize;">Journal Report</h3> </td>
                        </tr>
                    </table>
                    <table style="padding: 5px; margin-bottom:5px; background-color: #eeeeee; border-radius: 10px;width:100%;border:1px solid #000;  font-size:14px; " >
                    
                    <tr >
                    <td ><b>Supplier :</b> </td>
                  
                    <td style="text-align: center;"><b>GRN No :</b></td>
                    </tr>
                    <tr >
                    <td ><b>Bill Type :</b></td>
                  
                    <td style="text-align: center;"><b>Invoice :</b></td>
                    </tr>
                    
                    </table>
                </div>
            </div>
            <div class="content_list_section">
                <table class="table table-bordered table-hover table-head" style="width:100%; border:1px solid #000; border-collapse: collapse; margin-bottom:0;font-size:14px;text-align:left" border="1" cellpadding="5">
                    <thead style="font-weight: bold; font-size:14px; text-align: center;">
                        <tr>
                            <th style="border:1px solid #000 !important; text-align:center;">Date</th>
                            <th style="border:1px solid #000 !important;   text-align:center;">Head Code</th>
                            <th style="border:1px solid #000 !important; text-align:center;">Cost Center</th>
                            <th style="border:1px solid #000 !important;  text-align:center;">Debit</th>
                            <th style="border:1px solid #000 !important; text-align:center;">Credit</th>
                            <th style="border:1px solid #000 !important; text-align:center;">Amount(Dr)</th>
                            <th style="border:1px solid #000 !important; text-align:center;">Amount(Cr)</th>
                         <th style="border:1px solid #000 !important; text-align:center;">Remarks</th>
                        </tr>
                    </thead>
                    <tbody>

            

                    @if(!$journal->isEmpty())
                            @foreach($journal as $key => $item)
                                <tr>
                                    <td  style="border:1px solid #000 !important; border-collapse: collapse; text-align:center;"> {{ $item->date}} </td>
                                    <td  style="border:1px solid #000 !important; border-collapse: collapse; text-align:center;"> {{ $item->head_code}} </td>
                                    <td  style="border:1px solid #000 !important; border-collapse: collapse; text-align:center;"> {{ $item->cost_center }} </td>
                                    
                                    @if($item->gr_ir==1 && $item->expense==0)
                                    <td  style="border:1px solid #000 !important;text-align:center; border-collapse: collapse;"> GRIR </td>
                                    <td  style="border:1px solid #000 !important;text-align:center; border-collapse: collapse;"> Expense </td>
                                    @else{
                                       
                                    <td  style="border:1px solid #000 !important;text-align:center; border-collapse: collapse;"> Expense </td>
                                    <td  style="border:1px solid #000 !important;text-align:center; border-collapse: collapse;"> GRIR </td>
                                         }
                                   @endif
                                
                                    <td  style="border:1px solid #000 !important;text-align:center; border-collapse: collapse;"> {{ $item->grir_amount}} </td>
                                    <td  style="border:1px solid #000 !important;text-align:center; border-collapse: collapse;"> {{ $item->expense_amount}} </td>
                                    <td  style="border:1px solid #000 !important;text-align:center; border-collapse: collapse;"> {{ $item->remarks}} </td>
                                
                                </tr>
                            @endforeach
                       @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
