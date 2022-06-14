{{-- <div class="row">
  <div class="col-12">
      <div class="panel panel-warning">
          <div class="panel-body">
              <div class="row">
                  <div class="col-sm-6 text-center" style="background-color: rgb(218 240 243); color: rgb(0 0 0); border-right: 1px solid #ccc;">
                      <p style="padding-top: 2px;">Selected Employee: <span id="selectEmp" style="font-weight: bold;">0</span></p>
                  </div>
                  <div class="col-sm-6 text-center" style="background-color: rgb(218 240 243); color: rgb(0 0 0);">
                      <p style="padding-top: 2px;">Total Employee: <span id="totalEmp" style="font-weight: bold;">0</span></p>
                  </div>
              </div>
              <div class="row" style="height: 346px; overflow: auto;">
                  <div class="col p-0">
                      <table id="AssociateTable" class="table header-fixed1 table-compact table-bordered">
                          <thead>
                              <tr>
                                  <th style='position: sticky; top: -1px; background:#fff;z-index: 1;'><input type="hidden" id="checkAll"/></th>
                                  <th class="sticky-th">Order NO</th>
                                  <th class="sticky-th">Style</th>
                                  <th class="sticky-th">Order Quantity</th>
                                  <th class="sticky-th">Delivery Date</th>
                              </tr>
                              <tr>
                                  <th colspan="5" id="user_filter" style='position: sticky; top: -1px;'></th>
                              </tr>
                          </thead>
                          <tbody id="user_info">
                            @foreach ($orderList as $value) 

<tr>
  <td>
    <input name="selected_item[]" class="lbl" type="checkbox" value="{{$value->order_id}}" class="ace col-sm-2 checkbox-input  select_data">
    <input type="hidden" class="qty" value="{{$value->order_qty}}">
    <input type="hidden" class="fob" value=" {{$value->agent_fob}} ">
    <input type="hidden" class="ord_del_date" value=" {{$value->order_delivery_date}} ">
  </td>
        <td>
          
          <span class="lbl">&nbsp;&nbsp;{{$value->order_code}}</span>


        </td>
        <td>
          <span class="lbl"> {{$value->style_no}} </span>
        </td>
        <td>
          <span class="lbl">{{$value->order_qty}}  </span>
        </td>
        <td>
           <span class="lbl">{{$value->order_delivery_date}}  </span>
        </td>

      </tr>

@endforeach
                          </tbody>
                      </table>
                  </div>
              </div>
          </div>
      </div>
  </div>
  <!-- /.col -->
</div> --}}

<table class="table table-responsive table-bordered table-striped " id="orderListTable" style= "width:100%;">
    <thead>
        
      <th width="30%" class="">
        <div class="custom-control custom-checkbox custom-checkbox-color-check">
            <input type="checkbox" class="custom-control-input bg-success" id="select_all" onchange="check_all()">
            <label class="custom-control-label" for="select_all">Check All</label>
        </div>
         Order No 
      </th>
      <th width="30%" class="">Style</th>
      <th width="30%" class="">Order Qty</th>
      <th width="30%" class="">Order Delivary Date</th>
    </thead>
    <tbody id="order_info">

      @foreach ($orderList as $value) 

      <tr>
              <td>
                <input name="selected_item[]" type="checkbox" value="{{$value->order_id}}" class="ace col-sm-2 checkbox-input select_data" @if(in_array($value->order_id,$amendOderList)) checked @endif>
                <span class="lbl">&nbsp;&nbsp;{{$value->order_code}}</span>
                <input type="hidden" class="qty" value="{{$value->order_qty}}">
                <input type="hidden" class="fob" value=" {{$value->agent_fob}} ">
                <input type="hidden" class="ord_del_date" value=" {{$value->order_delivery_date}} ">
                
              </td>
              <td>
                <span class="lbl"> {{$value->style_no}} </span>
              </td>
              <td>
                <span class="lbl">{{$value->order_qty}}  </span>
              </td>
              <td>
                <span class="lbl">{{$value->order_delivery_date}}  </span>
              </td>

            </tr>

      @endforeach
    </tbody>
</table>