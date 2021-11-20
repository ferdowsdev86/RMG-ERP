@php 
$rowCounts= 0; $icount=0; 
foreach($booking As $key => $item){
    $shippedInv = Custom::getInvShippedQtyBy($btb,$item->mcat_id,$item->item_id,$item->mr_construction_id,$item->clr_id,$item->size,'');
    $thisShipped = Custom::getInvShippedQtyBy($btb,$item->mcat_id,$item->item_id,$item->mr_construction_id,$item->clr_id,$item->size,$invoice_id);
    $rem_qty = round(($item->pi_qty)-($shippedInv)+($thisShipped),3);
    if($rem_qty>0){
        $rowCounts++;
    }
}
@endphp
@foreach($booking As $key => $item) 
    @php
        $shippedInv = Custom::getInvShippedQtyBy($btb,$item->mcat_id,$item->item_id,$item->mr_construction_id,$item->clr_id,$item->size,'');
        $thisShipped = Custom::getInvShippedQtyBy($btb,$item->mcat_id,$item->item_id,$item->mr_construction_id,$item->clr_id,$item->size,$invoice_id);
        $rem_qty = round(($item->pi_qty)-($shippedInv)+($thisShipped),3);
        if($item->mcat_name=='Fabric'){
            $classStart= 'fab';
        }else if($item->mcat_name=='Sewing Accessories'){
            $classStart= 'sw';
        }else{
            $classStart= 'fa';
        }
    @endphp
    @if($rem_qty>0)
        @php $icount++; @endphp
        @if($icount==1 )
        <tr class="row-t">
            <td rowspan="{{$rowCounts}}" class="vertical-align-center "> {{$item->mcat_name}}</td>
            <td rowspan="{{$rowCounts}}" class="vertical-align-center">
                {{$item->item_name}}</td>
            
            <td rowspan="{{$rowCounts}}" class="vertical-align-center">
                {{$item->art_name}}
            </td>
            <td rowspan="{{$rowCounts}}" class="vertical-align-center">
                {{$item->construction_name}}
            </td>
            <td rowspan="{{$rowCounts}}" class="vertical-align-center">
                {{($item->consumption)+(($item->consumption)*($item->extra_percent)/100)}}
            </td>
            <td rowspan="{{$rowCounts}}" class="vertical-align-center">
                {{$item->uom}}
            </td>
            <!-- <td rowspan="{{$rowCounts}}" class="vertical-align-center">
                {{$item->precost_unit_price}}
            </td> -->
            <td> {{$item->clr_name}}</td>
            <td> {{$item->mr_product_pallete_name}}</td>
            <td>
                {{$item->currency}}
            </td>
            <td style="text-align: right;">
                <input type="hidden"  class="_pi_qty" value="{{ $rem_qty }}"  readonly="readonly">
                {{ $rem_qty }}
            </td>
            
            <td>
                <input type="text"  name="total_shipped[{{$item->cm_pi_bom_id}}][shipped_qty]"  class="total_shipped_qty" data-price="{{$item->precost_unit_price}}"  data-pi="{{$rem_qty}}" value="{{ $thisShipped }}">
                @php
                $cpbItems = Custom::getCmPiBomInfoEditBy($btb,$item->mcat_id,$item->item_id,$item->mr_construction_id,$item->clr_id,$item->size,$invoice_id);
                $this_price = 0;
                @endphp
                @foreach($cpbItems as $cpb)
                    @php 
                        $shipped = Custom::getShippedQtyBy($cpb->cm_pi_master_id,$cpb->cm_pi_bom_id,'')??0;
                        $itemShipped = Custom::getShippedQtyBy($cpb->cm_pi_master_id,$cpb->cm_pi_bom_id,$invoice_id)??0;
                        $this_pi =  round($cpb->pi_qty-$shipped+$itemShipped,3);
                        $this_price += ($cpb->unit_price*$itemShipped);
                    @endphp
                    <input type="hidden"  name="shipped[{{$cpb->inv_id}}]"   data-date="{{$cpb->order_delivery_date}}" data-price="{{$cpb->unit_price}}" class="shipped_qty" data-pi="{{$this_pi}}" value="{{$itemShipped}}">

                @endforeach


            </td>
            <td style="text-align: right;">
                <input type="text" class="pi_value" value="{{round($this_price,6)}}"  readonly="readonly">                        
            </td>
        </tr>
        @else
        <tr>
            <td> {{$item->clr_name}} </td>
            <td> {{$item->mr_product_pallete_name}}</td>
            <td>
                {{$item->currency}}
            </td>
            <td style="text-align: right;">
                <input type="hidden"  class="_pi_qty" value="{{ $rem_qty }}"  readonly="readonly">
                {{ $rem_qty }}
            </td>
            <td>
                <input type="text"  name="total_shipped[{{$item->cm_pi_bom_id}}][shipped_qty]"  class="total_shipped_qty" data-price="{{$item->precost_unit_price}}"  data-pi="{{$rem_qty}}" value="{{ $thisShipped }}">
                @php
                $cpbItems = Custom::getCmPiBomInfoEditBy($btb,$item->mcat_id,$item->item_id,$item->mr_construction_id,$item->clr_id,$item->size,$invoice_id);
                $this_price = 0;
                @endphp
                @foreach($cpbItems as $cpb)
                    @php 
                        $shipped = Custom::getShippedQtyBy($cpb->cm_pi_master_id,$cpb->cm_pi_bom_id,'')??0;
                        $itemShipped = Custom::getShippedQtyBy($cpb->cm_pi_master_id,$cpb->cm_pi_bom_id,$invoice_id)??0;
                        $this_pi =  round($cpb->pi_qty-$shipped+$itemShipped,3);
                        $this_price += ($cpb->unit_price*$itemShipped);
                    @endphp
                    <input type="hidden"  name="shipped[{{$cpb->inv_id}}]"   data-date="{{$cpb->order_delivery_date}}" data-price="{{$cpb->unit_price}}" class="shipped_qty" data-pi="{{$this_pi}}" value="{{$itemShipped}}">

                @endforeach


            </td>
            <td style="text-align: right;">
                <input type="text" class="pi_value" value="{{round($this_price,6)}}"  readonly="readonly">                        
            </td>
        </tr>
        @endif
    @endif
    
@endforeach

            
    
