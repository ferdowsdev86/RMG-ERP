<table class="table table-borderless "  style= "width:100%;">
  <tr>
    <td>
      <div class="form-group has-float-label select-search-group " style="margin-bottom:0 !important;">
        <input id="orderSearch" type="text" class="text form-control " placeholder="Search Order">
        <label for="orderSearch" >Search Order: </label>
      </div>
    </td>
    <td>
      <div class="form-group has-float-label select-search-group " style="margin-bottom:0 !important;">
        <input id="styleSearch" type="text" class="text form-control " placeholder="Search Style">
        <label for="styleSearch" >Search Style: </label>
      </div>
    </td>
    <td>
      <div class="form-group has-float-label select-search-group " style="margin-bottom:0 !important;">
        <input id="brandSearch" type="text" class="text form-control " placeholder="Search Brand">
        <label for="brandSearch" >Search Brand: </label>
      </div>
    </td>
    <td>
      <div class="form-group has-float-label select-search-group " style="margin-bottom:0 !important;">
        <input id="seasonSearch" type="text" class="text form-control" placeholder="Search Season">
        <label for="seasonSearch" >Search Season: </label>
      </div>
    </td>
    <td>
      <div class="form-group has-float-label select-search-group " style="margin-bottom:0 !important;">
        <input id="deliverySearch" type="text" class="text form-control" placeholder="Search Delivery Date">
        <label for="deliverySearch" >Search Delivery Date: </label>
      </div>
    </td>
    <td>
      <div class="form-group has-float-label select-search-group " style="margin-bottom:0 !important;">
        <input id="orderTypeSearch" type="text" class="text form-control" placeholder="Search Order Type">
        <label for="orderTypeSearch" >Search Order Type: </label>
      </div>
    </td>
    @if($orderList[0]->mr_buyer_b_id == '68')
    <td>
      <div class="form-group has-float-label select-search-group " style="margin-bottom:0 !important;">
        <input id="lsa_status" type="text" class="text form-control" placeholder="Search Order Type">
        <label for="lsa_status" >LSA Status: </label>
      </div>
    </td>
    @endif
    <td>
      <div class="form-group has-float-label select-search-group " style="margin-bottom:0 !important;">
        <input id="createdBySearch" type="text" class="text form-control" placeholder="Search Created By">
        <label for="createdBySearch" >Search Created By: </label>
      </div>
    </td>
    <td>
      <div class="form-group has-float-label select-search-group" style="margin-bottom:0 !important;">
        <button type="button" class="btn btn-primary" id="searchFilter"><i class="fa fa-search"></i></button>
      </div>
    </td>
  </tr>
</table>
<table class="table table-responsive table-bordered  " id="orderListTable" style= "width:100%;">
    <thead>

      <th width="30%" class="">

      <div class="custom-control custom-checkbox custom-checkbox-color-check">
            {{-- <input type="checkbox" class="custom-control-input bg-success" id="select_all" onchange="check_all()"> --}}
            <input type="checkbox" class="custom-control-input bg-success" id="checkAll" onchange="check_all()">
            <label class="custom-control-label" for="checkAll">Check All</label>
        </div>   Order No
      </th>
      <th width="10%" class="">Style</        th>
      <th width ="10%" class="">
        Brand
      </th>
      <th width=10%" class="">
        Season
      </th>
      <th width="10%" class="">Order Qty</th>
      <th width="10%" class="">Order Delivary Date</th>
      <th width=10%" class="">
        Order Type
        </th>
      @if($orderList[0]->mr_buyer_b_id == '68')
      <th width="10%" class="">LSA Status</th>
      @endif
      <th width=10%" class="">
        Created By
        </th>
    </thead>
    <tbody id="order_info">



      @foreach ($orderList as $value)

      <tr class="add">

              <td>

              <input name="selected_item[]" type="checkbox" value="{{$value->order_id}}" class="ace col-sm-2 checkbox-input select_data" @if(in_array($value->order_id,$amendOderList)) checked @endif>  <span class="lbl">&nbsp;&nbsp;{{$value->order_code}}</span>
                <input type="hidden" class="qty" value="{{$value->order_qty}}">
                <input type="hidden" class="destination" value="{{!empty($value->destination)?$value->destination:$common_destination}}">
                <input type="hidden" class="additional_cost" value="{{$value->additional_cost}}">
                <input type="hidden" class="fob" value="{{$value->agent_fob}}">
                <input type="hidden" class="ord_del_date" value="{{$value->order_delivery_date}}">
                <input type="hidden" class="sales_order_id" value="{{$value->sales_order_id}}">
                <input type="hidden" class="ord_style" value="{{$value->style_no}}">
                <input type="hidden" class="ord_code" value="{{$value->order_code}}">
                <input type="hidden" class="ord_style_id" value="{{$value->mr_style_stl_id}}">
                <input type="hidden" class="ord_style_gmt_desc" value="{{$value->stl_garment_description}}">
                <input type="hidden" class="ord_fabric_sup_id" value="{{$value->fabric_sup_id}}">
                <input type="hidden" class="ord_fabric_sup_name" value="{{$value->fabric_sup_name}}">
                <input type="hidden" class="ord_fabric_art_id" value="{{$value->fabric_art_id}}">
                <input type="hidden" class="ord_fabric_art_name" value="{{$value->fabric_art_name}}">
                <input type="hidden" class="ord_type" value="{{$value->order_type}}">
                <input type="hidden" class="order_type_text" value="{{$value->order_type_text}}">
                <input type="hidden" class="lsa_status_text" value="{{$value->lsa_status==null?'NON LSA':$value->lsa_status}}">

              </td>
              <td>
                <span class="lbl"> {{$value->style_no}} </span>
              </td>
              <td>
                <span class="lbl"> {{$value->br_name}} </span>
              </td>
              <td>
                <span class="lbl"> {{$value->se_name.' '.$value->stl_year}} </span>
              </td>
              <td>
                <span class="lbl">{{$value->order_qty}}  </span>
              </td>
              <td>
                <span class="lbl">{{$value->order_delivery_date}}  </span>
              </td>
              <td>
                <span class="lbl">{{$value->order_type_text}}  </span>
             </td>
             @if($orderList[0]->mr_buyer_b_id == '68')
             <td>
                <span class="lbl">{{$value->lsa_status == null?'NON LSA':$value->lsa_status}}  </span>
             </td>
             @endif
              <td>
                <span class="lbl">{{$value->creator_name}}  </span>
             </td>

            </tr>

      @endforeach
    </tbody>
</table>
