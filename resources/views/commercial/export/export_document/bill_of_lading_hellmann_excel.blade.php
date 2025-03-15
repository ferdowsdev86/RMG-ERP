@php
    $stl_no = $export['export']->b_id == 68 ?  implode(', ',collect($export['export']->po_info)->pluck('remarks')->unique()->filter()->all()) : $export['export']->style_no;
@endphp
<table>
    <tr>
        <td colspan='10' style="height: 30px;font-size:14px;border:1px solid black;">
            <h4 style="font-weight: bold;"><b>BILL OF LADING</b></h4>
        </td>
    </tr>
    <tr>
        <td colspan='4' style="border-top: 1px solid black;border-left: 1px solid black;border-right: 1px solid black;border-bottom: 1px solid white;">
            <b>Shipper</b>
        </td>
        <td style="border:1px solid black;border-bottom:1px solid white;">Shipper's Ref.</td>
        <td colspan="5" style="border:1px solid black;border-bottom:1px solid white;">Bill of Lading No. {{$export['export']->bl_no??null}}</td>
    </tr>
    <tr>
        <td style="vertical-align:top;height:80px;border:1px solid black;border-top: 1px solid white;" rowspan="2" colspan="4">
            {{$export['export']->hr_unit_name??null}}<br>
            {{$export['export']->hr_unit_address??null}}
        </td>
        <td style="height: 20px;border:1px solid black;border-top:1px solid white;"></td>
        <td colspan="5"  style="height: 20px;border:1px solid black;border-top:1px solid white;color:blue;font-size:12px;text-align:center;"><b style="font-size:12px;">CGPHAM 00000</b></td>
    </tr>

    <tr>
        <td style="vertical-align:top;height:40px;border:1px solid black;">Country of Origin</td>
        <td style="vertical-align:top;height:40px;border:1px solid black;" colspan="5">License No.</td>
    </tr>

    <tr>
        <td colspan='4' style="border:1px solid black;border-bottom:1px solid white;">
            <b>Consignee</b>
        </td>
        <td style="text-align: center;vertical-align:middle;border:1px solid black;border-right:1px solid white;" rowspan="2"></td>
        <td colspan="5" rowspan="2" style="vertical-align: middle;font-size:8px;border:1px solid black;border-left:1px solid white;">
           PEROLUS SHIPPING LINE LTD<br>
           Room 905, Silvercord Tower II, 30<br>
            Canton Road, Tsimshatsue, Kowloon <br>
            Hong Kong
        </td>
    </tr>
    <tr>
        <td colspan='4'  style="vertical-align:top;height:120px;border:1px solid black;border-top:1px solid white;">
            TO THE ORDER:<br>
            {{$export['export']->bank_name}}<br>
            {!!str_replace("&","&amp;",$export['export']->bank_branch_address) ??''!!}
        </td>
    </tr>

    <tr>
        <td colspan="4" style="border:1px solid black;border-bottom:1px solid white;"><b>Notify Party</b></td>
        <td colspan='6' style="border:1px solid black;border-bottom:1px solid white;"><b>For Delivery, Please Apply To</b></td>
    </tr>
    <tr>
        <td colspan="4" rowspan="2" style="word-wrap: break-word;height:100px;vertical-align: top;border:1px solid black;border-top: 1px solid white;">
            {!!(str_replace("&","&amp;",$export['export']->notify_party->first()->address) ??'')!!}
        </td>
        <td></td>
        <td colspan='5' style="border-left: 1px solid white;border-top: 1px solid white;border-right: 1px solid black;border-bottom: 1px solid black;font-suze:12px;vertical-align: top;">
            HELLMANN WORLDWIDE LOGISTICS<br>GMBH &amp; CO KG
        </td>
    </tr>

    <tr>
        <td style="border:1px solid black;height:30px;vertical-align: top;">Port of Transhipment</td>
        <td colspan="5" style="border:1px solid black;height:30px;vertical-align: top;">Transhipment Vessel</td>
    </tr>

    <tr>
        <td style="border:1px solid black;border-right: 1px solid white;vertical-align: top;">Pre-Carriage by</td>
        <td style='border:1px solid black;border-left: 1px solid white;'>&nbsp;</td>
        <td style="border:1px solid black;border-right: 1px solid white;height:30px;vertical-align: top;">Place of Receipt</td>
        <td style="border:1px solid black;border-left: 1px solid white;"></td>
        <td style="border:1px solid black;height:30px;vertical-align: top;">Port of Loading</td>
        <td colspan="5" style="border:1px solid black;"></td>
    </tr>
    <tr>
        <td style="border:1px solid black;border-right: 1px solid white;vertical-align: top;">Vessel</td>
        <td style='border:1px solid black;border-left: 1px solid white;'>&nbsp;</td>
        <td style="border:1px solid black;border-right: 1px solid white;vertical-align: top;">Port of Discharge</td>
        <td style="border:1px solid black;border-left: 1px solid white;"></td>
        <td style="border:1px solid black;height:30px;vertical-align: top;">Place of Delivery</td>
        <td style="border:1px solid black;vertical-align: top;" colspan="5">No. of Original Bills of Lading</td>
    </tr>
    <tr>
        <td style="border:1px solid black;border-right: 1px solid white;"><strong>Marks &amp; Numbers </strong></td>
        <td style="text-align: center;border:1px solid black;border-left: 1px solid white;border-right: 1px solid white;"><strong>Number of pkgs.</strong></td>
        <td colspan="4" style="text-align: center;border:1px solid black;border-left: 1px solid white;border-right: 1px solid white;"><strong>Description of Goods and Pkgs.  </strong></td>
        <td style="text-align: center;border:1px solid black;border-left: 1px solid white;border-right: 1px solid white;" colspan="2"><strong>Weight</strong></td>
        <td style="text-align: center;border:1px solid black;border-left: 1px solid white;" colspan="2"><strong>CBM</strong></td>
    </tr>
    <tr>
        <td style="border:1px solid black;border-bottom:1px solid white;"></td>
        <td style="text-align: center;border:2px solid black;color: blue;"><strong style="color: blue;">{{$export['export']->total_carton}}</strong></td>
        <td colspan="4"  style="text-align: center;border:1px solid black;border-bottom:1px solid white;color: blue;"><strong style="color: blue;">DON'T EDIT ANYTHING OF THIS FORMAT (MAX 34 WORD)</strong></td>
        <td style="text-align: center;border:2px solid black;color: blue;" colspan="2"><strong style="color: blue;">{{$export['export']->total_weight}}</strong></td>
        <td style="text-align: center;border:2px solid black;color: blue;" colspan="2"><strong style="color: blue;">{{$export['export']->total_cbm}}</strong></td>
    </tr>
    <tr>
        <td style="border:1px solid white;border-left:1px solid black;">SHIPPING MARK</td>
        <td style="border:1px solid white;border-right:1px solid black;"></td>
        <td colspan="4" style="border:1px solid white;border-right:1px solid black;">READYMADE GARMENTS</td>
        <td style="border:1px solid white;border-right:1px solid black;" colspan="2"></td>
        <td style="border:1px solid white;border-right:1px solid black;" colspan="2"></td>
    </tr>
    <tr>
        <td style="border:1px solid white;border-left:1px solid black;"></td>
        <td style="border:1px solid white;border-right:1px solid black;"></td>
        <td style="border:1px solid white;border-right:1px solid black;" colspan="4">{{ $export['export']->garment_description}}</td>
        <td style="border:1px solid white;border-right:1px solid black;" colspan="2"></td>
        <td style="border:1px solid white;border-right:1px solid black;" colspan="2"></td>
    </tr>
    <tr>
        <td style="border:1px solid white;border-left:1px solid black;"></td>
        <td style="border:1px solid white;border-right:1px solid black;"></td>
        <td style="border:1px solid white;border-right:1px solid black;" colspan="4"></td>
        <td style="border:1px solid white;border-right:1px solid black;" colspan="2"></td>
        <td style="border:1px solid white;border-right:1px solid black;" colspan="2"></td>
    </tr>

    <tr>
        <td colspan="2" rowspan="10" style="vertical-align:top;border-right:1px solid black;border-left:1px solid black;">
            @if($export['export']->country_id == 230)
            MARKS &amp; NUMBER<br>
            MAIN MARK<br>
            STYLE NO. {{$stl_no }}<br>
            TO: 5002-UK DC<br>
            CARTON NO:<br>
            MADE IN BANGLADESH<br>
            SIDE MARK<br>
            GROSS WEIGHT<br>
            NET WEIGHT<br>
            C.M<br>
            MEASUREMENT
            @elseif($export['export']->country_id == 174)
            MARKS &amp; NUMBER<br>
            DESTINATION: PH<br>
            STYLE NO. {{ $stl_no }}<br>
            C/NO:<br>
            MADE IN BANGLADESH
            @elseif($export['export']->country_id == 80)
            MARKS &amp; NUMBER<br>
            MAIN MARK<br>
            STYLE NO. {{ $stl_no }}<br>
            TO: 5045-LS GERMANY<br>
            CARTON NO:<br>
            MADE IN BANGLADESH<br>
            SIDE MARK<br>
            GROSS WEIGHT<br>
            NET WEIGHT<br>
            C.M<br>
            MEASUREMENT
            @elseif($export['export']->country_id == 55)
            MARKS &amp; NUMBER<br>
            MAIN MARK<br>
            STYLE NO. {{ $stl_no }}<br>
            TO: 5003-CZECH REPUBLIC<br>
            CARTON NO:<br>
            MADE IN BANGLADESH<br>
            SIDE MARK<br>
            GROSS WEIGHT<br>
            NET WEIGHT<br>
            C.M<br>
            MEASUREMENT
            @elseif($export['export']->country_id == 223)
            MARKS &amp; NUMBER<br>
            MAIN MARK<br>
            STYLE NO. {{ $stl_no }}<br>
            TO: 1018-LS ISTANBUL<br>
            CARTON NO:<br>
            MADE IN BANGLADESH<br>
            SIDE MARK<br>
            GROSS WEIGHT<br>
            NET WEIGHT<br>
            C.M<br>
            MEASUREMENT
            @endif
        </td>
        <td style="border:1px solid white;border-right:1px solid black;" colspan="4">PO NO. {{ $export['export']->po_no}}</td>
        <td style="border:1px solid white;border-right:1px solid black;" colspan="2"></td>
        <td style="border:1px solid white;border-right:1px solid black;" colspan="2"></td>
    </tr>
    <tr>
        <td style="border:1px solid white;border-right:1px solid black;" colspan="4">STYLE NO. {{ $stl_no }}</td>
        <td style="border:1px solid white;border-right:1px solid black;" colspan="2"></td>
        <td style="border:1px solid white;border-right:1px solid black;" colspan="2"></td>
    </tr>
    <tr>
        <td style="border:1px solid white;border-right:1px solid black;" colspan="4">HS CODE: {{ $export['export']->hs_code}}</td>
        <td style="border:1px solid white;border-right:1px solid black;" colspan="2"></td>
        <td style="border:1px solid white;border-right:1px solid black;" colspan="2"></td>
    </tr>
    <tr>
        <td style="border:1px solid white;border-right:1px solid black;height: 100px;" colspan="4"></td>
        <td style="border:1px solid white;border-right:1px solid black;" colspan="2"></td>
        <td style="border:1px solid white;border-right:1px solid black;" colspan="2"></td>
    </tr>
    <tr>
        <td style="border:1px solid white;border-right:1px solid black;" colspan="4">INVOICE NO: {{ $export['export']->invoice_no}} DATED: {{$export['export']->invoice_date}}</td>
        <td style="border:1px solid white;border-right:1px solid black;" colspan="2"></td>
        <td style="border:1px solid white;border-right:1px solid black;" colspan="2"></td>
    </tr>
    <tr>
        <td style="border:1px solid white;border-right:1px solid black;" colspan="4">EXP NO: {{ $export['export']->exp_no}} DATED: {{$export['export']->exp_date}}</td>
        <td style="border:1px solid white;border-right:1px solid black;" colspan="2"></td>
        <td style="border:1px solid white;border-right:1px solid black;" colspan="2"></td>
    </tr>
    <tr>
        <td style="border:1px solid white;border-right:1px solid black;" colspan="4">CONTRACT NO: {{ $export['export']->lc_contract_no}} DATED: {{$export['export']->contract_issue_date}}</td>
        <td style="border:1px solid white;border-right:1px solid black;" colspan="2"></td>
        <td style="border:1px solid white;border-right:1px solid black;" colspan="2"></td>
    </tr>
    <tr>
        <td style="border:1px solid white;border-right:1px solid black;" colspan="4">TOTAL: {{ $export['export']->total_carton}} CTN /  {{$export['export']->total_po_qty}} PCS</td>
        <td style="border:1px solid white;border-right:1px solid black;" colspan="2"></td>
        <td style="border:1px solid white;border-right:1px solid black;" colspan="2"></td>
    </tr>
    <tr>
        <td style="border:1px solid white;border-right:1px solid black;" colspan="4">STUFFING LOCATION:  {{$export['export']->staffing_location}}</td>
        <td style="border:1px solid white;border-right:1px solid black;" colspan="2"></td>
        <td style="border:1px solid white;border-right:1px solid black;" colspan="2"></td>
    </tr>
    <tr>
        <td style="border:1px solid white;border-right:1px solid black;" colspan="4">SHIPPING BILL NO. {{$export['export']->shipping_bill_no}} DATE: {{$export['export']->shipping_bill_date}}</td>
        <td style="border:1px solid white;border-right:1px solid black;" colspan="2"></td>
        <td style="border:1px solid white;border-right:1px solid black;" colspan="2"></td>
    </tr>
    <tr>
        <td style="border-left:1px solid black;border-bottom:1px solid black;"></td>
        <td style="border:1px solid black;vertical-align: top;"><strong>Total No of Pkgs.</strong></td>
        <td colspan="2" style="border:1px solid black;border-right:1px solid white;height:40px;vertical-align: top;"><strong>Temperature Control Instructions:</strong></td>
        <td colspan="2" style="border:1px solid black;border-left:1px solid white;border-right:1px solid white;text-align:right;vertical-align: top;"><strong>COPY NON-NEGOTIABLE</strong></td>
        <td colspan="4" style="border:1px solid black;border-left:1px solid white;border-right:1px solid white;border-right:1px solid black;"></td>
    </tr>
    <tr>
        <td colspan="4" style="vertical-align:top;height:40px;border:1px solid black;">Freight Payable at</td>
        <td colspan="6" style="vertical-align:top;height:40px;border-right:1px solid black;">Special Clauses / Export references</td>
    </tr>
    <tr>
        <td colspan="4" style="vertical-align:top;border:1px solid black;">Freight Details, Charges Etc.</td>
        <td colspan="6" style="height: 50px;border:1px solid black;border-top:1px solid white;"></td>
    </tr>
    <tr>
        <td colspan="4" style="border:1px solid black;"></td>
        <td rowspan="3" colspan="6" style="height: 130px;font-size:8px;vertical-align:top;border:1px solid black;border-bottom:1px solid white;">
            RECEIVED by the carrier the Goods as specified above in apparent goods order and conditions unless otherwise stated,
            to be transported to such place as agreed, aothorized or permitted herein and subject to all terms and conditions appearing
            on the front and reverse of this Bill of Lading to which the Merchant agrees by accepting this Bill of Lading, any local privileges
            and custom notwithstanding.
            <br>
            <br>
            The particulars given above as stated by the shipper and the weight, measure, quantity, condition, contents and value of the Goods are un known to the Carrier.
            <br>
            <br>
            One of the original bills of lading shall be presented to the Carrier or his agent, duly endorsed, before the cargo shall be released, and the other(s) can be void.
            <br>
            <br>
            Place and Date of Issue
            <br>
            <br>
            <br>
            Signed on behalf of the carrier: PELORUS OCEAN LINE
        </td>
    </tr>
    <tr>
        <td colspan="4" style="height: 40px;vertical-align:top;border:1px solid black;border-bottom:1px solid white;">Shipped On Board The Vessel</td>
    </tr>
    <tr>
        <td colspan="2" style="height: 60px;vertical-align:top;border:1px solid black;border-top:1px solid white;border-right:1px solid white;">At</td>
        <td colspan="2" style="height: 60px;vertical-align:top;border:1px solid black;border-top:1px solid white;border-left:1px solid white;">On (date)</td>
    </tr>
    <tr>
        <td colspan="4" style="text-align: center;border:1px solid black;">As Agents for carrier</td>
        <td colspan="6" style="border:1px solid black;border-top:1px solid white;">By</td>
    </tr>
</table>
