<table class="table table-responsive table-bordered table-striped" style= "width:100%;">
    <thead>
        
      <th width="30%" class="">
        <div class="custom-control custom-checkbox custom-checkbox-color-check">
            <input type="checkbox" class="custom-control-input bg-success" id="select_all" onchange="check_all()">
            <label class="custom-control-label" for="select_all">Check All</label>
        </div>
         Order No 
      </th>
      <th width="30%" class="">
        Style
      </th>
      <th width="30%" class="">
        Order Qty
      </th>
      <th width="30%" class="">
      Order Delivary Date
      </th>
    </thead>
    <tbody>

@foreach ($orderList as $value) 
@php
$po_last_date = DB::table("mr_purchase_order")
->where('mr_order_entry_order_id', $value->order_id)
->orderBy('po_ex_fty', "DESC")
->pluck('po_ex_fty')
->first();
@endphp
<tr>
        <td>
          <input name="selected_item[]" type="checkbox" value="{{$value->order_id}}" class="ace col-sm-2 checkbox-input  select_data">
          <span class="lbl">&nbsp;&nbsp;{{$value->order_code}}</span>
          <input type="hidden" class="qty" value="{{$value->order_qty}}">
          <input type="hidden" class="fob" value=" {{$value->agent_fob}} ">
          <input type="hidden" class="ord_del_date" value=" {{$value->order_delivery_date}} ">
          <input type="hidden" class="po_del_date" value=" {{$po_last_date}} ">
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