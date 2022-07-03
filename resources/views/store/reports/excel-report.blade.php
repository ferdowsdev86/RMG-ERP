
<table class="table table-bordered table-responsive" border="1">

    <thead>
        <tr>
          <th class="center">Item</th>
          <th class="center" width="20%">UOM</th>
          <th class="center" width="20%">Rate</th>
          <th class="center" width="20%">Value</th>                                    
        </tr>
    </thead>
    <tbody> 
        @foreach ($data['summery'] as $item)
        <tr>
            <td class="center" >{{$item->item_name}}</td>
            <td class="center" >{{$item->uom_name}}</td>
            <td class="center" >{{$item->item_price}} </td>
            <td class="center" >{{number_format($item->total_price,2)}}</td>
        </tr>
            
        @endforeach 
        
    </tbody>

</table>
