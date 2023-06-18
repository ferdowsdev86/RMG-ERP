<html>
<head>

  <style>
    @page { margin: 60px 50px; }
    #header { position: fixed; left: 0px; top: -60px; right: 0px; height: 100px; text-align: left; }
    #footer { position: fixed; left: 0px; bottom: -60px; right: 0px; height: 60px;  }
    #footer .page:after { content: counter(page, upper-roman); }
    body{
            font-family: Poppins, sans-serif;
        }
        td,tr{
         height: 20px !important;
         font-size: 11px;
         }
        .table-heading th,.table-heading td{
            font-size: 11px;
            padding: 0 !important;
        }
        .table-heading p{
            font-size: 11px;
            padding: 0 !important;
            margin: 0 !important;
        }
        .table-authorize{
            font-size: 11px;
            padding: 0 !important;
        }
        .text-center{text-align: center;}
        .text-left{text-align: left;}
        .text-right{text-align: right;}
        .text-justify{text-align: justify;}
        .terms_conditions{
            font-size: 11px;
        }
        .terms_conditions table {
            font-size: 11px;
        }
        .finish-goods th,.finish-goods td{
            font-size: 11px;
            vertical-align: middle;
        }
        .table-bordered {
        border: 1px solid #dee2e6;
        }
        table {
         height: auto !important;
        border-collapse: collapse;
        }
        .table-bordered thead th, .table-bordered thead td {
        border-bottom-width: 2px;
        }
        .table-bordered thead th {
        border-bottom: 2px solid #dee2e6;
        }
        .table-bordered th, .table-bordered td {
        border: 1px solid #dee2e6;
        }
        .fa {
            display: inline;
            font-style: normal;
            font-variant: normal;
            font-weight: normal;
            font-size: 14px;
            line-height: 1;
            font-family: FontAwesome;
            font-size: inherit;
            text-rendering: auto;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            }

  </style>
<body>
  <div id="header">

  </div>
  <div id="footer">
   
  </div>
  <div id="content">
  <table class="table  finish-goods" style="width:100%;">
            <tr>
           <td style="font-size:8px; text-align: left;  width:15%;" >
           <img 
               src="{{'assets/vgm.png'}}" width="100" height="65" alt="No Image">
         </div>
        
        </td>
           <td style="font-size:20px; text-align: center;  width:85%; " colspan="3">
        SHIPPER VGM FROM FOR SOLAS
        </td>
           </tr>
        </table>

        <h6 style=" margin-bottom:3px;">VGM Weight</h6>
        <table class="table table-bordered finish-goods" style="width:100%;">
            <thead>
                <tr>
                    <th style="font-size:8px; text-align: center;  width:10%; border:1px solid black;">PO Number</th>
                    <th style="font-size:8px; text-align: center;  width:10%; border:1px solid black;">Carrier CSO# <br> or APLL BKG#</th>
                    <th style="font-size:8px; text-align: center;  width:10%; border:1px solid black;">VGM Weight (KGS)</th>
                    <th style="font-size:8px; text-align: center;  width:10%; border:1px solid black;">Method (1 or 2)</th>
                    <th style="font-size:8px; text-align: center;  width:10%; border:1px solid black;">Weighing <br>Date / Time</th>
                    <th style="font-size:8px; text-align: center;  width:10%; border:1px solid black;">Authorized Person's Name - Signature of the Shipper (In Capital Letters)</th>
                </tr>
            </thead>
          
            <tbody>


        @foreach($export_po as $key=>$export_po_data)

        @if ($export_po_data->line_status == 1)

      @foreach(json_decode($export_po_data->line_booking_no)  as $key1=>$value)
         <tr>
           <td style="font-size:8px; text-align: center;  width:10%; border:1px solid black;">
            {{$export_po_data->sl_no ? $export_po_data->po_no.'-'.$export_po_data->sl_no : $export_po_data->po_no.'-'.$value->key}}
           </td>
           <td style="font-size:8px; text-align: center;  width:10%; border:1px solid black;">{{$value->value}}</td>
           <td style="font-size:8px; text-align: center;  width:10%; border:1px solid black;">{{$export_po_data->gross_weight}}</td>
           <td style="font-size:8px; text-align: center;  width:10%; border:1px solid black;">  <input type="checkbox" id="actual1" name="actual1" value="actual"><label for="actual1"> 1-actual</label>
           <input type="checkbox" id="calculated2" name="calculated2" value="calculated" checked>
           <label for="calculated2"> 2-calculated</label></td>

           @if($key==0)
           <td style="font-size:8px; text-align: center;  width:10%; border:1px solid black;">{{ $currentDate !=null ? date('d-M-y',strtotime($currentDate)):''  }}</td>
           @else
           <td style="font-size:8px; text-align: center;  width:10%; border:1px solid black;">"</td>
           @endif

           @if($key==0)
            <td style="font-size:8px; text-align: center;  width:10%; border:1px solid black;" rowspan="<?php print($export_po->count()==0?1:$export_po->count()+1); ?>">
                    <img 
                src="{{ public_path($signatureImage)}}" style="vertical-align: text-top; margin:0px; padding:0px;" width="80" height="50" alt="No Image">
            
                </td>
            @endif
           </tr> 
        @endforeach
        @else

           <tr>
           <td style="font-size:8px; text-align: center;  width:10%; border:1px solid black;">
            {{$export_po_data->sl_no ? $export_po_data->po_no.'-'.$export_po_data->sl_no : $export_po_data->po_no}}
           </td>
           <td style="font-size:8px; text-align: center;  width:10%; border:1px solid black;">{{$export_po_data->booking_no}}</td>
           <td style="font-size:8px; text-align: center;  width:10%; border:1px solid black;">{{$export_po_data->gross_weight}}</td>
           <td style="font-size:8px; text-align: center;  width:10%; border:1px solid black;">  <input type="checkbox" id="actual1" name="actual1" value="actual"><label for="actual1"> 1-actual</label>
           <input type="checkbox" id="calculated2" name="calculated2" value="calculated" checked>
           <label for="calculated2"> 2-calculated</label></td>

           @if($key==0)
           <td style="font-size:8px; text-align: center;  width:10%; border:1px solid black;">{{ $currentDate !=null ? date('d-M-y',strtotime($currentDate)):''  }}</td>
           @else
           <td style="font-size:8px; text-align: center;  width:10%; border:1px solid black;">"</td>
           @endif

           @if($key==0)
            <td style="font-size:8px; text-align: center;  width:10%; border:1px solid black;" rowspan="<?php print($export_po->count()==0?1:$export_po->count()+1); ?>">
                    <img 
                src="{{ public_path($signatureImage)}}" style="vertical-align: text-top; margin:0px; padding:0px;" width="80" height="50" alt="No Image">
            
                </td>
            @endif
           </tr>  

        @endif

        @endforeach
     
           <tr>
           <td style="font-size:8px; text-align: center;  width:10%; border:1px solid black;"></td>
           <td style="font-size:8px; text-align: center;  width:10%; border:1px solid black;">Inv#{{$data->invoice_no}}</td>
           <td style="font-size:8px; text-align: center;  width:10%; border:1px solid black;">{{$gross_weight}}</td>
           <td style="font-size:8px; text-align: center;  width:10%; border:1px solid black;"></td>
           <td style="font-size:8px; text-align: center;  width:10%; border:1px solid black;">{{ $currentDate !=null ? date('d-M-y',strtotime($currentDate)):''  }}</td>
          
           </tr>
                    
            </tbody>
        </table>

        

        <h6 style=" margin-bottom:3px;">Weighing Party (optional)</h6>
        <table class="table table-bordered finish-goods" style="width:100%;">
            <tr>
           <td style="font-size:8px; text-align: left;   border:1px solid black; background-color: #efeded; " >Company Name :</td>
           <td style="font-size:8px; text-align: left;   border:1px solid black;" colspan="5">{{$data->hr_unit_name}}</td>
           </tr>
           <tr>
           <td style="font-size:8px; text-align: left;   border:1px solid black; background-color: #efeded; " >Address :</td>
           <td style="font-size:8px; text-align: left;   border:1px solid black;" colspan="5">{{$data->hr_unit_address}}</td>
           </tr>

          

           <tr>
           <td style="font-size:8px; text-align: left; width:16%; border:1px solid black; background-color: #efeded;" >City:</td>
           <td style="font-size:8px; text-align: left; width:16%; border:1px solid black;" >{{$data->hr_unit_id ==1 ? 'Dhaka' : 'Gazipur'}}</td>
           <td style="font-size:8px; text-align: left; width:16%; border:1px solid black; background-color: #efeded;"  >State/Province</td>
           <td style="font-size:8px; text-align: left; width:16%; border:1px solid black;" ></td>
           <td style="font-size:8px; text-align: left; width:16%; border:1px solid black; background-color: #efeded;" >Postal Code:</td>
           <td style="font-size:8px; text-align: left; width:16%; border:1px solid black;" >{{$data->hr_unit_id ==1 ? '1206' : '1612'}}</td>
           </tr>

           <tr>
           <td style="font-size:8px; text-align: left;  border:1px solid black; background-color: #efeded; " >Country :</td>
           <td style="font-size:8px; text-align: left;  border:1px solid black;" colspan="5">BANGLADESH</td>
           </tr>

           <tr>
           <td style="font-size:8px; text-align: left; border:1px solid black; background-color: #efeded;" >Contact:</td>
           <td style="font-size:8px; text-align: left; border:1px solid black;" colspan="2" >Mr. Zahead</td>
           <td style="font-size:8px; text-align: left; border:1px solid black; background-color: #efeded;" >EMail:</td>
           <td style="font-size:8px; text-align: center; border:1px solid black;" colspan="2" >export0@mbmdhaka.com</td>
           </tr>

           <tr>
           <td style="font-size:8px; text-align: left; border:1px solid black; background-color: #efeded;" >Phone:</td>
           <td style="font-size:8px; text-align: left; border:1px solid black;" colspan="2">01911-519426</td>
           <td style="font-size:8px; text-align: left; border:1px solid black; background-color: #efeded;" >Fax:</td>
           <td style="font-size:8px; text-align: center; border:1px solid black;" colspan="2">(8802)801-3515</td>
           </tr>

           <tr>
           <td style="font-size:8px; text-align: left;   border:1px solid black; background-color: #efeded; " colspan="4">Authorized Person's Name - Signature of the Responsible Party (In Capital Letters) :</td>
           <td style="font-size:8px; text-align: left; border:1px solid black;" colspan="2"></td>
           </tr>
        </table>

        <h6 style=" margin-bottom:3px;">Responsible Party (Please input when it is not the same as the shipper on the booking.)</h6>
        <table class="table table-bordered finish-goods" style="width:100%;">
            <tr>
           <td style="font-size:8px; text-align: left;   border:1px solid black; background-color: #efeded; " >Company Name :</td>
           <td style="font-size:8px; text-align: left;   border:1px solid black;" colspan="5">{{$data->hr_unit_name}}</td>
           </tr>
           <tr>
           <td style="font-size:8px; text-align: left;   border:1px solid black; background-color: #efeded; " >Address :</td>
           <td style="font-size:8px; text-align: left;   border:1px solid black;" colspan="5">{{$data->hr_unit_address}}</td>
           </tr>

          

           <tr>
           <td style="font-size:8px; text-align: left; width:16%; border:1px solid black; background-color: #efeded;" >City:</td>
           <td style="font-size:8px; text-align: left; width:16%; border:1px solid black;" >{{$data->hr_unit_id ==1 ? 'Dhaka' : 'Gazipur'}}</td>
           <td style="font-size:8px; text-align: left; width:16%; border:1px solid black; background-color: #efeded;"  >State/Province</td>
           <td style="font-size:8px; text-align: left; width:16%; border:1px solid black;" ></td>
           <td style="font-size:8px; text-align: left; width:16%; border:1px solid black; background-color: #efeded;" >Postal Code:</td>
           <td style="font-size:8px; text-align: left; width:16%; border:1px solid black;" >{{$data->hr_unit_id ==1 ? '1206' : '1612'}}</td>
           </tr>

           <tr>
           <td style="font-size:8px; text-align: left;  border:1px solid black; background-color: #efeded; " >Country :</td>
           <td style="font-size:8px; text-align: left;  border:1px solid black;" colspan="5">BANGLADESH</td>
           </tr>

           <tr>
           <td style="font-size:8px; text-align: left; border:1px solid black; background-color: #efeded;" >Contact:</td>
           <td style="font-size:8px; text-align: left; border:1px solid black;" colspan="2" >Mr. Zahead</td>
           <td style="font-size:8px; text-align: left; border:1px solid black; background-color: #efeded;" >EMail:</td>
           <td style="font-size:8px; text-align: center; border:1px solid black;" colspan="2" >export0@mbmdhaka.com</td>
           </tr>

           <tr>
           <td style="font-size:8px; text-align: left; border:1px solid black; background-color: #efeded;" >Phone:</td>
           <td style="font-size:8px; text-align: left; border:1px solid black;" colspan="2">01911-519426</td>
           <td style="font-size:8px; text-align: left; border:1px solid black; background-color: #efeded;" >Fax:</td>
           <td style="font-size:8px; text-align: center; border:1px solid black;" colspan="2">(8802)801-3515</td>
           </tr>

           <tr>
           <td style="font-size:8px; text-align: left;   border:1px solid black; background-color: #efeded; " colspan="4">Authorized Person's Name - Signature of the Responsible Party (In Capital Letters) :</td>
           <td style="font-size:8px; text-align: left; border:1px solid black;" colspan="2"></td>
           </tr>
        </table>


        <h6 style=" margin-bottom:3px;">Country Specific Information (optional)</h6>
        <table class="table table-bordered finish-goods" style="width:100%;">
            <tr>
           <td style="font-size:8px; text-align: left;  width:30%; border:1px solid black; background-color: #efeded; " >Cetification ID:</td>
           <td style="font-size:8px; text-align: left;  width:70%; border:1px solid black;" colspan="3"></td>
           </tr>

           <tr>
           <td style="font-size:8px; text-align: left;  width:50%; border:1px solid black;" colspan="2">Certification Issue Date:</td>
           <td style="font-size:8px; text-align: left;  width:50%; border:1px solid black;" colspan="2">Certification Expire Date:</td>
           </tr>

           <tr>
           <td style="font-size:8px; text-align: left;  width:30%; border:1px solid black; background-color: #efeded; " >Reference 1:</td>
           <td style="font-size:8px; text-align: left;  width:70%; border:1px solid black;" colspan="3"></td>
           </tr>

           <tr>
           <td style="font-size:8px; text-align: left;  width:30%; border:1px solid black; background-color: #efeded; " >Reference 2:</td>
           <td style="font-size:8px; text-align: left;  width:70%; border:1px solid black;" colspan="3"></td>
           </tr>

           <tr>
           <td style="font-size:8px; text-align: left;  width:30%; border:1px solid black; background-color: #efeded; " >Reference 3:</td>
           <td style="font-size:8px; text-align: left;  width:70%; border:1px solid black;" colspan="3"></td>
           </tr>

           <tr>
           <td style="font-size:8px; text-align: left;  width:30%; border:1px solid black; background-color: #efeded; " >Reference 4:</td>
           <td style="font-size:8px; text-align: left;  width:70%; border:1px solid black;" colspan="3"></td>
           </tr>
           <tr>
           <td style="font-size:8px; text-align: left;  width:30%; border:1px solid black; background-color: #efeded; " >Reference 5:</td>
           <td style="font-size:8px; text-align: left;  width:70%; border:1px solid black;" colspan="3"></td>
           </tr>   
        </table>


        <div class="terms_conditions" style="text-align:justify;margin-top:5px; ">
            
            <table class="table table-borderless table-authorize" style="width:100%;">
                   <tbody>
                      <tr>
                         <td style=" text-align:left; font-size:8px; ">
                         The duly authorized contact person of the shipper (by name and signature provided in the statement) hereby certifies, that the above mentioned shipment details have been evaluated carefully and according to the requirements of the International Convention for the Safety of Life at Sea (SOLAS); as they have been published in Chapter VI, Part A, Regulation 2 - Cargo Information.
                         
                         </td>
                         </tr>
                         <tr>
                         <td style=" text-align:left; font-size:8px;">
                       
                         </td>
                         </tr>
                         <tr>
                         <td style=" text-align:left; font-size:8px;">
                         This Verified Gross Mass statement contains the VGM amount per container (for FCL cargo). Amendments, updates and/ or corrections to the verified weights have to be communicated and submitted to APL Logistics before VGM cut off time and without any delay.
                        </td>
                         </tr>
                         <tr>
                         <td style=" text-align:left; font-size:8px;">
                       
                         </td>
                         </tr>
                         <tr>
                         <td style=" text-align:left; font-size:8px;">
                          We, as the shipper, understand and confirm that missing, incorrect and/ or belated VGM statements may result in non-acceptance of the shipment by the vessel operating ocean carriers and a delay in the originally planned schedule. Any additional cost caused by delay due to non-acceptance of the shipment by the carrier to be covered by us.
                         </td>
                        </tr>
                   </tbody>
                </table>
            
          
            </div>



  </div>
</body>
</html>



