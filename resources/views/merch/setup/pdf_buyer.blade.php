<style type="text/css">
    body {
        font-family: 'SolaimanLipi', sans-serif;
    }
    p.break-page { page-break-after: always; }
    @page {
        header: page-header;
        footer: page-footer;
    }
    @media print {
        body {
        font-family: 'SolaimanLipi', sans-serif;
    }
    table tr td{
        font-size: 10pt;
    }
    .profile-user-info {
        display: table;
        width: 100%;
        margin: 0;
    }
    .profile-info-row {
        display: block;
        width: 100%;
    }
    .profile-info-name {
        text-align: left;
        width: 35%;
        padding: 6px 10px 6px 4px;
        font-weight: 400;
        color: #667E99;
        background-color: transparent;
        vertical-align: middle;
        float: left;
    }
    .profile-info-value {
        padding: 6px 4px 6px 6px;
        width: 45%;
        float:right;
    
    }
    .profile-info-name, .profile-info-value {
        display: table-cell;
        border-top: 1px dotted #D5E4F1;
    }
    
        p.break-page { page-break-after: always; }
        page[size="A4"] {  
          width: 21cm;
          height: 29.7cm; 
        }
        .col-sm-6{
            width:49%;
            float: left;
        }
        .odd{margin-right: 1%}
        .even{margin-left: 1%}
        .col-sm-12{
            width: 100%;
        }
        .row{
            display: block;
            width:100%;
        }
    
    
    table{
      border-collapse: collapse;
      width: 100%;
      font-family: 'SolaimanLipi', sans-serif;
    }
    
    table td, table th {
      border: 1px solid #ffebbb;
      padding: 6px;
      text-align: center;
    }
    
    table tr:nth-child(even){background-color: #f2f2f2;}
    
    
    
    table th {
      padding-top: 8px;
      padding-bottom: 8px;
      background-color: #ffebbb;
      color: #393939;
    }
    }
</style>
    <!-- page 1 -->
    <!-- <htmlpageheader name="page-header">
        Employee Profile, MBM Group 
    </htmlpageheader>
    
    <htmlpagefooter name="page-footer">
        Your Footer Content
    </htmlpagefooter> -->
<div style="text-align: center;">
    <br><br> <br><br><br> <br><br><br><br> <br><br><br> <br><br><br><br><br><br><br>
    <h3>{{ $buyer->b_name }}</h3>
    <span >{{ $buyer->b_address ? $buyer->b_address : '' }} {{ $buyer->b_country ? ', '.$buyer->b_country : '' }}</span>
    <p style="text-align: center;"></p>
</div>

<p class="break-page"></p>

@if (!$buyer->brands->isEmpty())
<div class="row">
    <div class="col-12">
        <div class="profile-user-info adv-info">
            <div class="profile-info-row">
                <div class="profile-info-name"> Local Agent </div>
                <div class="profile-info-value"><span> {{ $buyer->local_agent }} </span></div>
            </div>
        </div>
    </div>
    <br><br>
    <h3 style="margin:0;">Contacts</h3>
    <hr>
    <div class="profile-user-info">
        <table border="1">
            <thead>
                <tr>
                    <th style="padding:4px">SL.</th>
                    <th style="padding:4px">Contact Person</th>
                </tr>   
            </thead>	 
            <tbody> 
                @if (!$buyer->buyer_contacts->isEmpty())
                @foreach ($buyer->buyer_contacts as $key => $contact)
                <tr>
                    <td style="padding:4px">{{ $key + 1 }}</td>
                    <td style="padding:4px">{{ $contact->bcontact_person }}</td>
                </tr>
                @endforeach
              @else   
              <tr><td colspan="2" class="text-danger text-center">No Data Available</td></tr>
              @endif
            </tbody> 
        </table>
    </div>
</div>
<br><br>
@endif
@if (!$buyer->brands->isEmpty())
<div class="row">
    <h3 style="margin:0;">Brands</h3>
    <hr>
    <div class="profile-user-info">
        <table border="1">
            <thead>
                <tr>
                    <th style="padding:4px">SL.</th>
                    <th style="padding:4px">Brand Name</th>
                    <th style="padding:4px">Brand Short Name</th>
                    <th style="padding:4px">Country</th>
                </tr>   
            </thead>	 
            <tbody> 
                        @foreach ($buyer->brands as $key => $item)
                        <tr>
                            <td style="padding:4px">{{ $key + 1 }}</td>
                            <td style="padding:4px">{{ $item->br_name }}</td>
                            <td style="padding:4px">{{ $item->br_shortname }}</td>
                            <td style="padding:4px">{{ $item->br_country }}</td>
                        </tr>
                        @endforeach
            </tbody> 
        </table>
    </div>
</div>
<br><br>
@endif

@if (!$buyer->agents->isEmpty())
<div class="row">
    <h3 style="margin:0;">Agents</h3>
    <hr>
    <div class="profile-user-info">
        <table border="1">
            <thead>
                <tr>
                    <th style="padding:4px">SL.</th>
                    <th style="padding:4px">Name</th>
                    <th style="padding:4px">Address</th>
                </tr>   
            </thead>	 
            <tbody> 
                    @foreach ($buyer->agents as $key => $item)
                    <tr>
                        <td style="padding:4px">{{ $key + 1 }}</td>
                        <td style="padding:4px">{{ $item->agent_name }}</td>
                        <td style="padding:4px">{{ $item->agent_address }}</td>
                    </tr>
                    @endforeach
            </tbody> 
        </table>
    </div>
</div>
<br><br>
@endif

@if (!$buyer->seasons->isEmpty())
<div class="row">
    <h3 style="margin:0;">Seasons</h3>
    <hr>
    <div class="profile-user-info">
        <table border="1">
            <thead>
                <tr>
                    <th style="padding:4px">SL.</th>
                    <th style="padding:4px">Season Name</th>
                    <th style="padding:4px">Start Month</th>
                    <th style="padding:4px">End Month</th>
                </tr>   
            </thead>	 
            <tbody> 
                    @foreach ($buyer->seasons as $key => $item)
                    <tr>
                        <td style="padding:4px">{{ $key + 1 }}</td>
                        <td style="padding:4px">{{ $item->se_name }}</td>
                        <td style="padding:4px">{{ numberToMonth($item->se_start) }}</td>
                        <td style="padding:4px">{{ numberToMonth($item->se_end) }}</td>
                    </tr>
                    @endforeach
            </tbody> 
        </table>
    </div>
</div>
<br><br>
@endif

@if (!$styles->isEmpty())
<div class="row">
    <h3 style="margin:0;">Styles</h3>
    <hr>
    <div class="profile-user-info">
        <table border="1">
            <thead>
                <tr>
                    <th style="padding:4px">SL</th>
                    {{-- <th style="padding:4px">Image</th> --}}
                    <th style="padding:4px">Product</th>
                    <th style="padding:4px">Style Reference</th>
                    <th style="padding:4px">Season</th>
                    <th style="padding:4px">Brand</th>
                    <th style="padding:4px">Style Reference2</th>
                    <th style="padding:4px">SMV</th>
                    <th style="padding:4px">FOB</th>
                    <th style="padding:4px">Local Agent</th>
                    <th style="padding:4px">Style Status</th>
                </tr>   
            </thead>	 
            <tbody> 
                    @foreach ($styles as $style)
                        @foreach ($style as $key => $value)
                            <tr>
                                <td style="padding:4px">{{ $key + 1 }}</td>
                                {{-- <td style="padding:4px">{!! $img !!}</td> --}}
                                <td style="padding:4px">{{ $value->prd_type_name }}</td>
                                <td style="padding:4px">{{ $value->stl_no }}</td>
                                <td style="padding:4px">{{ $value->se_name. '-' . $value->stl_year ?? '' }}</td>
                                <td style="padding:4px">{{ $value->br_name }}</td>
                                <td style="padding:4px">{{ $value->stl_product_name }}</td>
                                <td style="padding:4px">{{ $value->stl_smv }}</td>
                                <td style="padding:4px">{{ $value->agent_fob }}</td>
                                <td style="padding:4px">{{ $value->agent_name }}</td>
                                <td style="padding:4px" class="{{ $value->bg_color }}">{{ $value->style_status }}</td>
                            </tr>
                            
                        @endforeach
                    @endforeach
            </tbody> 
        </table>
    </div>
</div>
<br><br>
@endif

@if (!$samples->isEmpty())
<div class="row">
    <h3 style="margin:0;">Samples</h3>
    <hr>
    <div class="profile-user-info">
        <table border="1">
            <thead>
                <tr>
                    <th>SL</th>
                    <th>Unit</th>
                    <th>Style</th>
                    <th>Sample Type</th>
                    <th>Product</th>
                    <th>Description</th>
                    <th>Session</th>
                    <th>Color</th>
                    <th>Size</th>
                    <th>Supplier</th>
                    <th>Quantity</th>
                    <th>Requisition Date</th>
                    <th>Sample Delivery Date</th>
                    <th>Test Send Date</th>
                    <th>Test Status</th>
                </tr>   
            </thead>	 
            <tbody> 
                    @foreach ($samples as $sample)
                        @foreach ($sample as $key => $value)
                            <tr>
                                <td style="padding:4px">{{ $key + 1 }}</td>
                                <td style="padding:4px">{{ $value->hr_unit_name }}</td>
                                <td style="padding:4px">{{ $value->stl_no }}</td>
                                <td style="padding:4px">{{ $value->sample_name }}</td>
                                <td style="padding:4px">{{ $value->prd_type_name }}</td>
                                <td style="padding:4px">{{ $value->gmt_name }}</td>
                                <td style="padding:4px">{{ $value->session }}</td>
                                <td style="padding:4px">{{ $value->color}}</td>
                                <td style="padding:4px">{{ $value->size }}</td>
                                <td style="padding:4px">{{ $value->supplier }}</td>
                                <td style="padding:4px">{{ $value->quantity }}</td>
                                <td style="padding:4px">{{ $value->requisition_date }}</td>
                                <td style="padding:4px">{{ $value->send_date }}</td>
                                <td style="padding:4px">{{ $value->test_send_date }}</td>
                                <td style="padding:4px">{{ $value->test_status }}</td>
                            </tr>
                            
                        @endforeach
                    @endforeach
            </tbody> 
        </table>
    </div>
</div>
<br><br>
@endif

@if (!$orders->isEmpty())
<div class="row">
    <h3 style="margin:0;">Orders</h3>
    <hr>
    <div class="profile-user-info">
        <table border="1">
            <thead>
                <tr>
                    <th style="padding:4px">SL</th>
                    <th style="padding:4px">Order No.</th>
                    <th style="padding:4px">Order Ref. No.</th>
                    <th style="padding:4px">Unit</th>
                    <th style="padding:4px">Brand</th>
                    <th style="padding:4px">Season</th>
                    <th style="padding:4px">Style No.</th>
                    <th style="padding:4px">Quantity</th>
                    <th style="padding:4px">Delivery Date</th>
                    <th style="padding:4px">FOB</th>
                    <th style="padding:4px">Status</th>
                </tr>   
            </thead>	 
            <tbody> 
                    @foreach ($orders as $order)
                        @foreach ($order as $key => $value)
                            <tr>
                                <td style="padding:4px">{{ $key + 1 }}</td>
                                <td style="padding:4px">{{ $value->order_code }}</td>
                                <td style="padding:4px">{{ $value->order_ref_no }}</td>
                                <td style="padding:4px">{{ $value->hr_unit_name }}</td>
                                <td style="padding:4px">{{ $value->brand }}</td>
                                <td style="padding:4px">{{ $value->session }}</td>
                                <td style="padding:4px">{{ $value->stl_no }}</td>
                                <td style="padding:4px">{{ $value->order_qty }}</td>
                                <td style="padding:4px">{{ $value->order_delivery_date }}</td>
                                <td style="padding:4px">{{ $value->fob }}</td>
                                <td style="padding:4px" class="{{ $value->bg_color }}">{{ $value->change_status }}</td>
                            </tr>
                        @endforeach
                    @endforeach
            </tbody> 
        </table>
    </div>
</div>
<br><br>
@endif