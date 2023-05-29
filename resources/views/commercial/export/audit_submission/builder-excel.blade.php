<style>
    table,
    th,
    td {
        border: 1px solid black;
        border-collapse: collapse;
    }
</style>
<div class="panel">
    <div class="panel-body">
        <div id="report_section" class="report_section">
            <div class="top_summery_section">
                <div class="page-header">
                {{-- <table>

                <tr class="text-center">
                    <td colspan="15" style="text-align: center; font-weight: bold; border: 1px solid black;"><h3>{{$data[0]?$data[0]->b_shortname:''}} Freight Breakdown</h3></td>
                </tr>
                <tr class="text-center">
                    <td colspan="15" style="text-align: center; font-weight: bold; border: 1px solid black;"><h3>Report Print Date & Time : </h3></td>
                </tr>
         
                </table> --}}
                
                </div>
            </div>
            <div class="content_list_section">
                <table class="table table-bordered table-hover table-head" style="width: 100%; border: 1px solid #ccc; margin-bottom: 0; font-size: 14px; text-align: left;" border="1" cellpadding="5">
          <thead>
           <tr class="text-center">
                    <td colspan="14" style="text-align: center; font-weight: bold; border: 1px solid black; font-size: 18px;">{{$data[0]?$data[0]->b_shortname:''}} Freight Breakdown</td>
            </tr>
             <tr class="text-center">
                    <td colspan="14" style=" font-weight: bold; border: 1px solid black; font-size: 8px;">Report Print Date And Time : {{date("l jS \of F Y h:i:s A")}} </td>
            </tr>
              <tr class="text-center">
                    <td colspan="14" style=" font-weight: bold; border: 1px solid black; font-size: 8px;"></td>
            </tr>
          </thead>




                    <thead style="font-weight: bold; font-size: 14px; text-align: center;">
                        <tr>
                            <th style="border: 1px solid #ccc !important; text-align: center; font-weight: bold;">&nbsp;SL&nbsp;</th>
                            <th style="border: 1px solid #ccc !important; text-align: center; font-weight: bold;">&nbsp;FNO&nbsp;</th>
                            <th style="border: 1px solid #ccc !important; text-align: center; font-weight: bold;">&nbsp; Invoice No &nbsp;</th>
                            <th style="border: 1px solid #ccc !important; text-align: center; font-weight: bold;">&nbsp;Invoice Value&nbsp;</th>
                            <th style="border: 1px solid #ccc !important; text-align: center; font-weight: bold;">&nbsp;Item&nbsp;</th>
                            <th style="border: 1px solid #ccc !important; text-align: center; font-weight: bold;">&nbsp;Ship Date&nbsp;</th>
                            <th style="border: 1px solid #ccc !important; text-align: center; font-weight: bold;">&nbsp;Qty PCS&nbsp;</th>
                            <th style="border: 1px solid #ccc !important; text-align: center; font-weight: bold;">&nbsp;Freight Taka&nbsp;</th>
                            <th style="border: 1px solid #ccc !important; text-align: center; font-weight: bold;">&nbsp;Exchange Rate&nbsp;</th>
                            <th style="border: 1px solid #ccc !important; text-align: center; font-weight: bold;">&nbsp;Freight Usd&nbsp;</th>
                            <th style="border: 1px solid #ccc !important; text-align: center; font-weight: bold;">&nbsp;Freight Rcv Pcs&nbsp;</th>
                            <th style="border: 1px solid #ccc !important; text-align: center; font-weight: bold;">&nbsp;Freight Rcv Usd&nbsp;</th>
                            <th style="border: 1px solid #ccc !important; text-align: center; font-weight: bold;">&nbsp;Carrier&nbsp;</th>
                            <th style="border: 1px solid #ccc !important; text-align: center; font-weight: bold;">&nbsp;Country&nbsp;</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php 
                        $total_invoice_value = 0; 
                        $total_qty_pcs = 0; 
                        $total_freight_taka = 0;
                        $total_freight_usd = 0; 
                        $total_freight_rcv_usd = 0; 
                        $total_expenses = 0;
                        $total_freight_receive = 0; 
                        $over_freight_receive = 0;
                        $per_pcs_expenses = 0; 
                        foreach($data as $key=>$value) 
                        { 
                            $total_invoice_value += $value->total_invoice_value;
                            $total_qty_pcs += $value->total_invoice_qty;
                            $total_freight_taka += $value->feeder_amount;
                            $total_freight_usd += $value->feeder_dollar_amount; 
                            $total_freight_rcv_usd += $value->total_freight_rcv;
                         }
                          
                          $total_invoice_value = round($total_invoice_value);
                          $total_freight_taka = round($total_freight_taka);
                          $total_freight_usd = round( $total_freight_usd);
                          $total_freight_rcv_usd = round($total_freight_rcv_usd);
                          $total_qty_pcs = $total_qty_pcs; 
                          $total_expenses = round($total_freight_usd); 
                          $total_freight_receive =round($total_freight_rcv_usd);
                          $over_freight_receive = $total_freight_rcv_usd - $total_freight_usd;
                          $per_pcs_expenses = $total_qty_pcs!=0?$total_freight_usd / $total_qty_pcs:0;
                         @endphp

                        @if(!$data->isEmpty())
                        @foreach($data as $key => $item)
                        <tr>
                            <td style="border: 1px solid #ccc !important; text-align: center;">{{ $key+1 }}</td>
                            <td style="border: 1px solid #ccc !important; text-align: center;">{{ $item->file_no }}</td>
                            <td style="border: 1px solid #ccc !important; text-align: center;">{{ $item->invoice_no }}</td>
                            <td style="border: 1px solid #ccc !important; text-align: right;">$ {{ $item->total_invoice_value}}</td>
                            <td style="border: 1px solid #ccc !important; text-align: center;">{{ $item->item }}</td>
                            <td style="border: 1px solid #ccc !important; text-align: center;">{{ $item->vessel_sail }}</td>
                            <td style="border: 1px solid #ccc !important; text-align: center;">{{ $item->total_invoice_qty }}</td>
                            <td style="border: 1px solid #ccc !important; text-align: right;">Tk {{ $item->feeder_amount }}</td>
                            <td style="border: 1px solid #ccc !important; text-align: center;">{{ $item->feeder_exc_rate }}</td>
                            <td style="border: 1px solid #ccc !important; text-align: right;">$ {{ $item->feeder_dollar_amount }}</td>
                            <td style="border: 1px solid #ccc !important; text-align: right;">$ {{ $item->freight_rcv_usd }}</td>
                            <td style="border: 1px solid #ccc !important; text-align: right;">$ {{ $item->total_freight_rcv }}</td>
                            <td style="border: 1px solid #ccc !important; text-align: center;">{{ $item->shipping_company_name }}</td>
                            <td style="border: 1px solid #ccc !important; text-align: center;">{{ $item->country_name }}</td>
                        </tr>
                        @endforeach
                        <tr>
                            <th style="border: 1px solid #ccc !important; text-align: center; font-weight: bold;" colspan="3">Total</th>
                            <th style="border: 1px solid #ccc !important; text-align: right; font-weight: bold;">$ {{number_format($total_invoice_value) }}</th>
                            <th style="border: 1px solid #ccc !important; text-align: center; font-weight: bold;" colspan="2"></th>
                            <th style="border: 1px solid #ccc !important; text-align: center; font-weight: bold;">{{$total_qty_pcs }}</th>
                            <th style="border: 1px solid #ccc !important; text-align: right; font-weight: bold;">Tk {{ number_format($total_freight_taka)}}</th>
                            <th style="border: 1px solid #ccc !important; text-align: center; font-weight: bold;"></th>
                            <th style="border: 1px solid #ccc !important; text-align: right; font-weight: bold;">$ {{ number_format($total_freight_usd)}}</th>
                            <th style="border: 1px solid #ccc !important; text-align: center; font-weight: bold;"></th>
                            <th style="border: 1px solid #ccc !important; text-align: right; font-weight: bold;">$ {{number_format($total_freight_rcv_usd)}}</th>
                            <th style="border: 1px solid #ccc !important; text-align: center; font-weight: bold;"></th>
                            <th style="border: 1px solid #ccc !important; text-align: center; font-weight: bold;"></th>
                        </tr>
                        @endif
                    </tbody>
                </table>
                <br />
                <br />
                <table class="table table-bordered table-hover table-head" style="width: 100%; border: 1px solid #ccc; margin-bottom: 0; font-size: 14px; text-align: left;" border="1" cellpadding="5">
                    <tbody>
                        <tr>
                            <th style="border: 1px solid #ccc !important; text-align: center; font-weight: bold;" colspan="6">Summary</th>
                        </tr>
                        <tr>
                            <th style="border: 1px solid #ccc !important; text-align: right; font-weight: bold;" colspan="4">Total Expenses :</th>
                            <th style="border: 1px solid #ccc !important; text-align: right; font-weight: bold;" colspan="2">${{number_format(round($total_expenses))}}</th>
                        </tr>
                        <tr>
                            <th style="border: 1px solid #ccc !important; text-align: right; font-weight: bold;" colspan="4">Total Freight Receive :</th>
                            <th style="border: 1px solid #ccc !important; text-align: right; font-weight: bold;" colspan="2">${{number_format(round($total_freight_receive))}}</th>
                        </tr>
                        <tr>
                            <th style="text-align: right; font-weight: bold;" colspan="4">Over Freight Receive From {{$data[0]?$data[0]->b_shortname:''}}</th>
                            <th style="text-align: right; font-weight: bold;" colspan="2">${{number_format(round($over_freight_receive))}}</th>
                        </tr>
                        <tr>
                            <th style="text-align: right; font-weight: bold;" colspan="4">Per Pcs Expenses (Freight) :</th>
                            <th style="text-align: right; font-weight: bold;" colspan="2">${{number_format($per_pcs_expenses,2)}}</th>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
