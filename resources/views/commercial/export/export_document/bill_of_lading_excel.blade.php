<html>

    <table>
        <tbody>
            <tr>
                <td valign="middle" colspan="11"  style="text-transform: uppercase;font-weight: bold; font-size:11px; background:#fff;text-align:center; border-top:1px solid black;border-left:1px solid black;border-right:1px solid black; ">BILL OF LADING DRAFT</td>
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
                <td valign="middle" colspan="4" rowspan="1" style=" font-size:11px; border-right:1px solid black; border-left:1px solid black; background:#fff;text-align:center; vertical-align: middle !important;">


                </td>
                <td colspan="2" rowspan="9" style=" font-size:11px;  background:#fff;text-align:center; text-align:center;"></td>
                <td colspan="5" rowspan="1" style=" font-size:11px;border:1px solid black;  background:#fff;text-align:center; text-align:center;"> </td>
            </tr>

            <tr>
                <td valign="middle" colspan="4" rowspan="1" style=" font-size:11px;border-right:1px solid black; border-left:1px solid black;  background:#fff;text-align:left; vertical-align: middle !important;">
                    <p>{{$export['export']->hr_unit_name}}</p>

                </td>
                
                <td colspan="2" rowspan="1" style="border-left:1px solid black;border-bottom:1px solid black; font-size:9px;  background:#fff;text-align:left; text-transform: uppercase;">{{"INV NO:"}}</td>
                <td colspan="3" rowspan="1" style="border-right:1px solid black;border-bottom:1px solid black; font-size:9px;  background:#fff;text-align:left; text-transform: uppercase;">{{$export['export']->invoice_no}}</td>
                
            </tr>
            <tr>
                <td valign="middle" colspan="4" rowspan="2" style=" font-size:11px;border-right:1px solid black; border-left:1px solid black;  background:#fff;text-align:left; vertical-align: middle !important;">

                    <p>{{$export['export']->hr_unit_address}}</p>
                </td>
                <td colspan="2" rowspan="1" style="border-left:1px solid black;border-bottom:1px solid black; font-size:9px;  background:#fff;text-align:left; text-transform: uppercase;">{{"DATE:)"}}</td>
                <td colspan="3" rowspan="1" style="border-right:1px solid black;border-bottom:1px solid black; font-size:9px;  background:#fff;text-align:left; text-transform: uppercase;">{{date('d-m-Y',strTotime($export['export']->invoice_date))}}</td>
                
            </tr>
            <tr>
                <td colspan="2" rowspan="1" style="border-left:1px solid black; border-bottom:1px solid black; font-size:9px;  background:#fff;text-align:left; text-transform: uppercase;">{{"EXP NO:"}}</td>
                <td colspan="3" rowspan="1" style="border-right:1px solid black;border-bottom:1px solid black; font-size:9px;  background:#fff;text-align:left; text-transform: uppercase;">{{$export['export']->exp_no}}</td>
                
            </tr>
            <tr>
                <td valign="middle" colspan="4" rowspan="1" style=" font-size:11px;border-left:1px solid black;  border-right:1px solid black;  background:#fff;text-align:center; vertical-align: middle !important;">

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
                <td colspan="4" rowspan="3" style="border:1px solid black; font-size:9px;  background:#fff;text-align:left; text-transform: uppercase;">
                    <p>TO THE ORDER OF</p>
                    <p>{{$export['export']->bank_name}}</p>
                    <p>{{$export['export']->bank_branch_address}}</p>
                </td>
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
            
            
            
           

    
            <tr>
                <td colspan="4" rowspan="1" style=" font-size:9px;border:1px solid black;  background:#fff;text-align:left;text-transform: uppercase;">
                <p style="border-botom:1px solid black;text-align: left;">SHIP TO ADDRESS:</p>
                <p style="border-botom:1px solid black;text-align: left;">{{$export['export']->delivery_address??''}}</p>
                
                </td>
                <td colspan="2" rowspan="1" style="font-weight: bold; font-size:11px;  background:#fff;text-align:center; text-align:center;"></td>
                <td colspan="5" rowspan="1" style=" font-size:9px;border:1px solid black;  background:#fff;text-align:center; text-align:left;text-transform: uppercase !important;"></td>
            </tr>


            <tr>
                <td colspan="4" rowspan="4" style=" font-size:11px;border:1px solid black;  background:#fff; text-align:left;">
                    <p style="border-botom:1px solid black !important;text-align: left;">NOTIFY PARTY</p>
                    <p>{{$export['export']->notify_party->first()->address ??''}}</p>
                </td>
                <td colspan="2" rowspan="4" style=" font-size:11px;  background:#fff;text-align:center; text-align:center;"></td>
                <td colspan="5" rowspan="4" style=" font-size:11px;border:1px solid black;  background:#fff;">
                    @foreach ($export['export']->also_notify_party as $key => $notify )
                        <p style="text-decoration: underline;text-align: left;">ALSO NOTIFY PARTY: {{$key+1}}</p>
                        <p>{{$notify->address??''}}</p>
                    @endforeach
                    
                </td> 
            </tr>
            <tr><td></td></tr>
            <tr><td></td></tr>
            <tr><td> </td></tr>

            <tr>
                <td colspan="4" rowspan="1" style=" font-size:11px;border-left:1px solid black; border-right:1px solid black; background:#fff; text-align:left;">PRE-CARRIGE BY</td>
                <td colspan="3" rowspan="1" style=" font-size:11px; border-right:1px solid black;border-top:1px solid black; background:#fff; text-align:left;">PLACE OF RECIEPT</td>
                <td colspan="4" rowspan="1" style=" font-size:11px; border-right:1px solid black;  border-bottom:1px solid black;background:#fff; text-align:left;">SPECIAL INSTRUCTION</td>
            </tr>
            <tr>
                <td colspan="4" rowspan="1" style=" font-size:11px;border-bottom:1px solid black;border-left:1px solid black; border-right:1px solid black; background:#fff; text-align:left;">{{$export['export']->feeder_vessel??''}}</td>
                <td colspan="3" rowspan="1" style=" font-size:11px; border-right:1px solid black; background:#fff; text-align:left;">{{$export['export']->port_of_loading??''}}</td>
                <td colspan="4" rowspan="5" style=" font-size:11px; border-right:1px solid black;  border-bottom:1px solid black;background:#fff; text-align:left;"><p>THIS B/L IS ISSUED FOR SHIPMENTS UNDER FCR NO. {{$export['export']->fcr_no??''}} ISSUED BY {{$export['export']->ship_company_name??''}}</p></td>
            </tr>
            <tr>
                <td colspan="4" rowspan="1" style=" font-size:11px;border-left:1px solid black; border-right:1px solid black; background:#fff; text-align:left;">OCEAN VESSEL / VOYAGE NO</td>
                <td colspan="3" rowspan="1" style=" font-size:11px; border-right:1px solid black;border-top:1px solid black; background:#fff; text-align:left;">PORT OF LOADING</td>
                
            </tr>
            <tr>
                <td colspan="4" rowspan="1" style=" font-size:11px;border-bottom:1px solid black;border-left:1px solid black; border-right:1px solid black; background:#fff; text-align:left;">{{$export['export']->mother_vessel??''}}</td>
                <td colspan="3" rowspan="1" style=" font-size:11px; border-right:1px solid black; background:#fff; text-align:left;">{{$export['export']->port_of_loading??''}}</td>
                
            </tr>
            <tr>
                <td colspan="4" rowspan="1" style=" font-size:11px;border-left:1px solid black; border-right:1px solid black; background:#fff; text-align:left;">PORT OF DISCHARGE</td>
                <td colspan="3" rowspan="1" style=" font-size:11px; border-right:1px solid black;border-top:1px solid black; background:#fff; text-align:left;">PORT OF DELIVERY</td>
                
            </tr>
            <tr>
                <td colspan="4" rowspan="1" style=" font-size:11px;border-bottom:1px solid black;border-left:1px solid black; border-right:1px solid black; background:#fff; text-align:left;">{{$export['export']->port_name??''}},{{$export['export']->cnt_name??''}}</td>
                <td colspan="3" rowspan="1" style=" font-size:11px; border-right:1px solid black;border-bottom:1px solid black; background:#fff; text-align:left;">{{$export['export']->port_name??''}},{{$export['export']->cnt_name??''}}</td>
                
            </tr>

            <tr>
                <td colspan="3" rowspan="1" style=" font-size:11px;border-bottom:1px solid black;border-left:1px solid black; border-right:1px solid black; background:#fff; text-align:center;">SHIPPING MARKS</td>
                <td colspan="1" rowspan="1" style=" font-size:11px; border-right:1px solid black;border-bottom:1px solid black; background:#fff; text-align:center;">QUANTITY</td>
                <td colspan="5" rowspan="1" style=" font-size:11px; border-right:1px solid black;border-bottom:1px solid black; background:#fff; text-align:center;">DESCRIPTION OF GOODS</td>
                <td colspan="1" rowspan="1" style=" font-size:11px; border-right:1px solid black;border-bottom:1px solid black; background:#fff; text-align:center;">{{"(KGS)"}}</td>
                <td colspan="1" rowspan="1" style=" font-size:11px; border-right:1px solid black;border-bottom:1px solid black; background:#fff; text-align:center;">{{"(CBM)"}}</td>
                
            </tr>
            <tr>
                <td colspan="3" rowspan="1" style=" font-size:11px;border-left:1px solid black; border-right:1px solid black; background:#fff; text-align:left;">
                    <p></p>
                    <p>{{$export['export']->warehouse_address? $export['export']->warehouse_address :$export['export']->cnt_name}}</p>
                    <p>C/NO:</p>
                    <p>MADE IN BANGLADESH</p>
                    <p></p>
                </td>
                <td colspan="1" rowspan="1" style=" font-size:11px; border-right:1px solid black; background:#fff; text-align:center;">{{$export['export']->total_carton??''}} CTNS</td>
                <td colspan="5" rowspan="1" style=" font-size:11px; border-right:1px solid black;border-bottom:1px solid black; background:#fff; text-align:left;">
                   @foreach ($export['export']->garment_description as $gd)
                       <p>{{$gd}}</p>
                   @endforeach
                </td>
                <td colspan="1" rowspan="1" style=" font-size:11px; border-right:1px solid black; background:#fff; text-align:center;">{{$export['export']->total_weight??''}}</td>
                <td colspan="1" rowspan="1" style=" font-size:11px; border-right:1px solid black; background:#fff; text-align:center;"></td>
                
            </tr>
            <tr>
                <td colspan="3" rowspan="1" style=" font-size:11pxborder-left:1px solid black; border-right:1px solid black; border-left:1px solid black; background:#fff; text-align:left;">
                    
                </td>
                <td colspan="1" rowspan="1" style=" font-size:11px; border-right:1px solid black; background:#fff; text-align:center;"></td>
                <td colspan="2" rowspan="1" style=" font-size:11px; border-right:1px solid black;border-bottom:1px solid black; background:#fff; text-align:center;">
                    MATERIAL
                </td>
                <td colspan="1" rowspan="1" style=" font-size:11px; border-right:1px solid black;border-bottom:1px solid black; background:#fff; text-align:center;">
                    PO NO
                </td>
                <td colspan="1" rowspan="1" style=" font-size:11px; border-right:1px solid black;border-bottom:1px solid black; background:#fff; text-align:center;">
                    QUANTITY
                </td>
                <td colspan="1" rowspan="1" style=" font-size:11px; border-right:1px solid black;border-bottom:1px solid black; background:#fff; text-align:center;">
                    CARTONS
                </td>
                <td colspan="1" rowspan="1" style=" font-size:11px; border-right:1px solid black; background:#fff; text-align:center;"></td>
                <td colspan="1" rowspan="1" style=" font-size:11px; border-right:1px solid black; background:#fff; text-align:center;"></td>
                
            </tr>
            @foreach ($export['export']->po_info as $key => $po)
            <tr>
                <td colspan="3" rowspan="1" style=" font-size:11px;border-left:1px solid black; border-right:1px solid black; background:#fff; text-align:left;">
                    
                </td>
                <td colspan="1" rowspan="1" style=" font-size:11px; border-right:1px solid black; background:#fff; text-align:center;"></td>
                <td colspan="2" rowspan="1" style=" font-size:11px; border-right:1px solid black;border-bottom:1px solid black; background:#fff; text-align:center;">
                    {{$po->remarks}}
                </td>
                <td colspan="1" rowspan="1" style=" font-size:11px; border-right:1px solid black;border-bottom:1px solid black; background:#fff; text-align:center;">
                    {{$po->po_no}}
                </td>
                <td colspan="1" rowspan="1" style=" font-size:11px; border-right:1px solid black;border-bottom:1px solid black; background:#fff; text-align:center;">
                    {{$po->po_qty}} PCS
                </td>
                <td colspan="1" rowspan="1" style=" font-size:11px; border-right:1px solid black;border-bottom:1px solid black; background:#fff; text-align:center;">
                    {{$po->carton_qty}} CTNS
                </td>
                <td colspan="1" rowspan="1" style=" font-size:11px; border-right:1px solid black; background:#fff; text-align:center;"></td>
                <td colspan="1" rowspan="1" style=" font-size:11px; border-right:1px solid black; background:#fff; text-align:center;"></td>
                
            </tr>
            @endforeach
            <tr>
                <td colspan="3" rowspan="1" style=" font-size:11px;border-left:1px solid black; border-right:1px solid black; background:#fff; text-align:left;">
                    
                </td>
                <td colspan="1" rowspan="1" style=" font-size:11px; border-right:1px solid black; background:#fff; text-align:center;"></td>
                <td colspan="5" rowspan="1" style=" font-size:11px; border-right:1px solid black; background:#fff; text-align:left;">
                    
                </td>
                <td colspan="1" rowspan="1" style=" font-size:11px; border-right:1px solid black; background:#fff; text-align:center;"></td>
                <td colspan="1" rowspan="1" style=" font-size:11px; border-right:1px solid black; background:#fff; text-align:center;"></td>
                
            </tr>
            <tr>
                <td colspan="3" rowspan="1" style=" font-size:11px;border-bottom:1px solid black;border-left:1px solid black; border-right:1px solid black; background:#fff; text-align:left;">
                    
                </td>
                <td colspan="1" rowspan="1" style=" font-size:11px; border-right:1px solid black;border-bottom:1px solid black; background:#fff; text-align:center;"></td>
                <td colspan="5" rowspan="1" style=" font-size:11px; border-right:1px solid black;border-bottom:1px solid black; background:#fff; text-align:left;">
                    <p>Stuffing Location:</p>
                    <p>{{$export['export']->staffing_location??''}}</p>
                    <p></p>
                    <p>HS CODE:{{$export['export']->hs_code??''}}</p>
                    <p></p>
                    <p>CUSTOM CODE: 301</p>
                    <p></p>
                </td>
                <td colspan="1" rowspan="1" style=" font-size:11px; border-right:1px solid black;border-bottom:1px solid black; background:#fff; text-align:center;"></td>
                <td colspan="1" rowspan="1" style=" font-size:11px; border-right:1px solid black;border-bottom:1px solid black; background:#fff; text-align:center;"></td>
                
            </tr>
            <tr>
                <td colspan="3" rowspan="1" style=" font-size:11px;border-bottom:1px solid black;border-left:1px solid black; border-right:1px solid black; background:#fff; text-align:center;">CONTAINER NO</td>
                <td colspan="2" rowspan="1" style=" font-size:11px; border-right:1px solid black;border-bottom:1px solid black; background:#fff; text-align:center;">SIZE</td>
                <td colspan="2" rowspan="1" style=" font-size:11px; border-right:1px solid black;border-bottom:1px solid black; background:#fff; text-align:center;">SEAL NO</td>
                <td colspan="2" rowspan="1" style=" font-size:11px; border-right:1px solid black;border-bottom:1px solid black; background:#fff; text-align:center;">QUANTITY</td>
                <td colspan="1" rowspan="1" style=" font-size:11px; border-right:1px solid black;border-bottom:1px solid black; background:#fff; text-align:center;">{{"(KGS)"}}</td>
                <td colspan="1" rowspan="1" style=" font-size:11px; border-right:1px solid black;border-bottom:1px solid black; background:#fff; text-align:center;">{{"(CBM)"}}</td>
                
            </tr>
            <tr>
                <td colspan="3" rowspan="1" style=" font-size:11px;border-bottom:1px solid black;border-left:1px solid black; border-right:1px solid black; background:#fff; text-align:center;">{{$export['export']->container_no??''}}</td>
                <td colspan="2" rowspan="1" style=" font-size:11px; border-right:1px solid black;border-bottom:1px solid black; background:#fff; text-align:center;"></td>
                <td colspan="2" rowspan="1" style=" font-size:11px; border-right:1px solid black;border-bottom:1px solid black; background:#fff; text-align:center;"></td>
                <td colspan="2" rowspan="1" style=" font-size:11px; border-right:1px solid black;border-bottom:1px solid black; background:#fff; text-align:center;">{{$export['export']->total_po_qty??''}}</td>
                <td colspan="1" rowspan="1" style=" font-size:11px; border-right:1px solid black;border-bottom:1px solid black; background:#fff; text-align:center;">{{$export['export']->total_weight??''}}</td>
                <td colspan="1" rowspan="1" style=" font-size:11px; border-right:1px solid black;border-bottom:1px solid black; background:#fff; text-align:center;"></td>
                
            </tr>
            <tr>
                <td colspan="11" rowspan="1" style=" font-size:11px;border-bottom:1px solid black;border-left:1px solid black; border-right:1px solid black; background:#fff; text-align:center;">FREIGHT: {{$export['export']->feeder_mode??''}}</td>
                
                
            </tr>
            <tr>
                <td colspan="11" rowspan="1" style=" font-size:11px;border-bottom:1px solid black;border-left:1px solid black; border-right:1px solid black; background:#fff; text-align:center;">
                    <p>ORIGINAL B/L ISSUE</p>
                    <p>3 {{"(THREE)"}}</p>
                </td>
                
                
            </tr>
            <tr>
                <td colspan="11" rowspan="1" style=" font-size:11px;border-bottom:1px solid black;border-left:1px solid black; border-right:1px solid black; background:#fff; text-align:left;">
                    <p style="border-botom:1px solid black !important;text-align: left;">SHIPPED ON BOARD</p>
                    <p style="border-botom:1px solid black !important;text-align: left;">Date:{{date('d-m-Y',strTotime($export['export']->vessel_sail))}}</p>
                </td>
                
                
            </tr>
            

            
                
        </tbody>
    
    </table>

</html>




                                                            

    