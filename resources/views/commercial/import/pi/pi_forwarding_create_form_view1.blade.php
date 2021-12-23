<table class="table table-bordered table-responsive">
    <thead>                                          
        <tr style="text-align:center;">
            <th scope="col">Sl#</th>
            <th scope="col">Catagory</th>
            <th scope="col">Item</th>
            <th scope="col">U.Price</th>
            <th scope="col">Pi Qty</th>
            <th scope="col">Pi Value</th>
            <th scope="col">Order No.</th>
            <th scope="col">Clr Name</th>
            <th scope="col">Clr Code</th>
        </tr>
    </thead>
    <tbody>
        @php
        $sl=0;
        $total=0;
        @endphp
        @foreach($PiDetails as $PiDetails1)
        @php
        $total+=$PiDetails1->pi_value;
        @endphp
        <tr style="text-align:center; height:5px; border:1px solid whitesmoke; ">
            <th style="padding:0px;" scope="row">{{++$sl}}</th>
            <td>{{$PiDetails1->catagory_name}}</td>
            <td>{{$PiDetails1->item_name}}</td>
            <td>{{$PiDetails1->pi_unit_price}}</td>
            <td>{{$PiDetails1->pi_qty}} {{$PiDetails1->measurement_short_name}}</td>
            <td>{{$PiDetails1->pi_value}}</td>
            <td>{{$PiDetails1->order_ref_no}}</td>
            <td>{{$PiDetails1->clr_name}}</td>
            <td>{{$PiDetails1->clr_code}}</td>
        </tr>
        @endforeach
          <tr style="text-align:right; height:5px; border:1px solid whitesmoke; ">
            <td colspan="5"><b>Total :</b></td>
            <th style="padding:0px;" scope="row" >${{bn_money($total)}}</th>
            <th  hidden id="pi_total_value">{{$total}}</th>
        </tr>
    </tbody>
</table>