<html>

    <table>
        <tbody>
            <tr>
                <td valign="middle" colspan="11" rowspan="2" style="text-transform: uppercase;font-weight: bold; font-size:11px; background:#fff;text-align:center; border-top:1px solid black;border-left:1px solid black;border-right:1px solid black; ">BILL OF LADING DRAFT</td>
            </tr>
            <tr>
                <td colspan="1" rowspan="1" ></td>
            </tr>
            <tr>
                <td colspan="11" rowspan="1" style="background:#fff; border-bottom:1px solid black; border-left:1px solid black;border-right:1px solid black;"></td>
            </tr>
            
            <tr>
                <td colspan="4" rowspan="1" valign="middle" style=" font-size:9px;border:1px solid black;  background:#fff;text-align:center;text-transform: uppercase;">{{"SHIPPER (FULL NAME & ADDRESS)"}}</td>
                <td colspan="2" rowspan="1" style="font-weight: bold; font-size:11px;  background:#fff;text-align:center; text-align:center;"></td>
                <td colspan="2" rowspan="1" style=" font-size:9px;border-left:1px solid black;border-top:1px solid black;border-bottom:1px solid black;  background:#fff;text-align:center; text-align:left;text-transform: uppercase !important;">CARRIER BL NO:</td>
                <td colspan="3" rowspan="1" style=" font-size:9px;border-right:1px solid black;border-top:1px solid black;border-bottom:1px solid black;  background:#fff;text-align:center; text-align:left;text-transform: uppercase !important;">{{$export['export']->bl_no}}</td>
            </tr>
            <tr>
                <td valign="middle" colspan="4" rowspan="1" style=" font-size:11px; border-right:1px solid black; background:#fff;text-align:center; vertical-align: middle !important;">


                </td>
                <td colspan="2" rowspan="9" style=" font-size:11px;  background:#fff;text-align:center; text-align:center;"></td>
                <td colspan="5" rowspan="1" style=" font-size:11px;border:1px solid black;  background:#fff;text-align:center; text-align:center;"> </td>
            </tr>

            <tr>
                <td valign="middle" colspan="4" rowspan="1" style=" font-size:11px;border-right:1px solid black;  background:#fff;text-align:left; vertical-align: middle !important;">
                    <p>{{$export['export']->hr_unit_name}}</p>

                </td>
                
                <td colspan="2" rowspan="1" style="border-left:1px solid black;border-bottom:1px solid black; font-size:9px;  background:#fff;text-align:left; text-transform: uppercase;">{{"INV NO:"}}</td>
                <td colspan="3" rowspan="1" style="border-right:1px solid black;border-bottom:1px solid black; font-size:9px;  background:#fff;text-align:left; text-transform: uppercase;">{{$export['export']->invoice_no}}</td>
                
            </tr>
            <tr>
                <td valign="middle" colspan="4" rowspan="2" style=" font-size:11px;border-right:1px solid black;  background:#fff;text-align:left; vertical-align: middle !important;">

                    <p>{{$export['export']->hr_unit_address}}</p>
                </td>
                <td colspan="2" rowspan="1" style="border-left:1px solid black;border-bottom:1px solid black; font-size:9px;  background:#fff;text-align:left; text-transform: uppercase;">{{"DATE:)"}}</td>
                <td colspan="3" rowspan="1" style="border-right:1px solid black;border-bottom:1px solid black; font-size:9px;  background:#fff;text-align:left; text-transform: uppercase;">{{date('d-m-Y',strTotime($export['export']->invoice_date))}}</td>
                
            </tr>
            <tr>
                <td colspan="2" rowspan="1" style="border-left:1px solid black;border-bottom:1px solid black; font-size:9px;  background:#fff;text-align:left; text-transform: uppercase;">{{"EXP NO:"}}</td>
                <td colspan="3" rowspan="1" style="border-right:1px solid black;border-bottom:1px solid black; font-size:9px;  background:#fff;text-align:left; text-transform: uppercase;">{{$export['export']->exp_no}}</td>
                
            </tr>
            <tr>
                <td valign="middle" colspan="4" rowspan="1" style=" font-size:11px; border-right:1px solid black;  background:#fff;text-align:center; vertical-align: middle !important;">

                </td>
                <td colspan="2" rowspan="1" style="border-left:1px solid black;border-bottom:1px solid black; font-size:9px;  background:#fff;text-align:left; text-transform: uppercase;">{{"DATE:"}}</td>
                <td colspan="3" rowspan="1" style="border-right:1px solid black;border-bottom:1px solid black; font-size:9px;  background:#fff;text-align:left; text-transform: uppercase;">{{date('d-m-Y',strTotime($export['export']->exp_date))}}</td>
                
            </tr>
            <tr>
                <td colspan="4" rowspan="1" style="border:1px solid black; font-size:9px;  background:#fff;text-align:center; text-transform: uppercase;">{{"CONSIGNEE : (FULL NAME & ADDRESS)"}}</td>
                <td colspan="2" rowspan="1" style="border-left:1px solid black;border-bottom:1px solid black; font-size:9px;  background:#fff;text-align:left; text-transform: uppercase;">{{"CNT NO:"}}</td>
                <td colspan="3" rowspan="1" style="border-right:1px solid black;border-bottom:1px solid black; font-size:9px;  background:#fff;text-align:left; text-transform: uppercase;">{{$export['export']->lc_contract_no}}</td>
                
            </tr>
            
            <tr>
                <td colspan="4" rowspan="3" style="border:1px solid black; font-size:9px;  background:#fff;text-align:left; text-transform: uppercase;"><p>{{$export['export']->delivery_address}}</p></td>
                <td colspan="2" rowspan="1" style="border-left:1px solid black;border-bottom:1px solid black; font-size:9px;  background:#fff;text-align:left; text-transform: uppercase;">{{"DATE:"}}</td>
                <td colspan="3" rowspan="1" style="border-right:1px solid black;border-bottom:1px solid black; font-size:9px;  background:#fff;text-align:left; text-transform: uppercase;">{{date('d-m-Y',strTotime($export['export']->contract_issue_date))}}</td>
                
            </tr>
           
            <tr>
                
                <td colspan="2" rowspan="1" style="border-left:1px solid black;border-bottom:1px solid black; font-size:9px;  background:#fff;text-align:left; text-transform: uppercase;">{{"SHIPPING BILL NO:"}}</td>
                <td colspan="3" rowspan="1" style="border-right:1px solid black;border-bottom:1px solid black; font-size:9px;  background:#fff;text-align:left; text-transform: uppercase;">{{$export['export']->shipping_bill_no}}</td>
                
            </tr>
            <tr>
                
                <td colspan="2" rowspan="1" style="border-left:1px solid black;border-bottom:1px solid black; font-size:9px;  background:#fff;text-align:left; text-transform: uppercase;">{{"DATE:"}}</td>
                <td colspan="3" rowspan="1" style="border-right:1px solid black;border-bottom:1px solid black; font-size:9px;  background:#fff;text-align:left; text-transform: uppercase;">{{date('d-m-Y',strTotime($export['export']->shipping_bill_date))}}</td>
                
            </tr>
            
            
            
           
            @php
                $also_notify_row_span = count($export['export']->also_notify_party);
                $notify_row_span = 4*$also_notify_row_span;
            @endphp
    
            <tr>
                <td colspan="4" rowspan="2" style=" font-size:9px;border:1px solid black;  background:#fff;text-align:center; text-align:center;text-transform: uppercase;">{{"NOTIFY PARTY"}}</td>
                <td colspan="2" rowspan="2" style="font-weight: bold; font-size:11px;  background:#fff;text-align:center; text-align:center;"></td>
                <td colspan="5" @if ($also_notify_row_span<2)
                rowspan="1"
                @else
                rowspan="2"
                @endif style=" font-size:9px;border:1px solid black;  background:#fff;text-align:center; text-align:left;text-transform: uppercase !important;"></td>
            </tr>
            
            @if ($also_notify_row_span <2)
            <tr>
                <td colspan="5" rowspan="1" style=" font-size:11px;border:1px solid black;  background:#fff;text-align:center; text-align:center;">
                    {{"ALSO NOTIFY PARTY"}}
                </td>
                
            </tr>
                <tr>
                    <td colspan="4" rowspan="{{$notify_row_span}}" style=" font-size:11px;border:1px solid black;  background:#fff;text-align:center; text-align:center;">
                        <p>{{$export['export']->notify_party->first()->address}}</p>
                    </td>
                    <td colspan="2" rowspan="{{$notify_row_span}}" style=" font-size:11px;  background:#fff;text-align:center; text-align:center;"></td>
                    <td colspan="5" rowspan="4" style=" font-size:11px;border:1px solid black;  background:#fff;text-align:center; text-align:center;"><p>{{$export['export']->also_notify_party->first()->address}}</p></td> 
                </tr>
                
                
                
            @else
                <tr>
                    <td colspan="4" rowspan="{{$notify_row_span}}" style=" font-size:11px;border:1px solid black;  background:#fff;text-align:center; text-align:center;">
                        <p>{{$export['export']->notify_party->first()->address}}</p>
                    </td>
                    <td colspan="2" rowspan="10" style=" font-size:11px;  background:#fff;text-align:center; text-align:center;">{{$also_notify_row_span}}</td>
                    
                </tr>
            @endif
            <tr>
                <td colspan="4" rowspan="2" style=" font-size:9px;border:1px solid black;  background:#fff;text-align:center; text-align:center;text-transform: uppercase;">{{"NOTIFY PARTY"}}</td>
                <td colspan="2" rowspan="2" style="font-weight: bold; font-size:11px;  background:#fff;text-align:center; text-align:center;"></td>
                <td colspan="5" rowspan="2" style=" font-size:9px;border:1px solid black;  background:#fff;text-align:center; text-align:left;text-transform: uppercase !important;"></td>
            </tr>
            
            
        </tbody>
    
    </table>

</html>




                                                            

    