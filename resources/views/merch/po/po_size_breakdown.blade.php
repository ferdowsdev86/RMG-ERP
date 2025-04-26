<div class="panel panel-success">
  
  <div class="panel-body pt-0 bt-1">
    {{-- <h4 class="text-center">PO No: {{ $input['po_no'] }}</h4> --}}
    {{-- <h4 class="text-center">Total Qty: {{ $input['po_qty'] }}</h4> --}}
    <table class="table table-striped table-bordered table-head">
      @php $flag = 0; @endphp
      @if(isset($getPoSizeQty))
      @foreach($getPoSizeQty->chunk(2) as $getSize)
      <thead>
        @if($flag == 0)
          @php $flag = 1; @endphp
          <tr>
          @foreach($getSize as $size)
            <th>Size</th>
            <th>Quantity</th>
          @endforeach
          </tr>
        @endif
      </thead>
      <tbody>
        <tr>
          @foreach($getSize as $k => $qty)
          <td>{{ $productSize[$k]->mr_product_pallete_name??null }}</td>
          <td>
            {{ $qty }}
          </td>
          @endforeach
      </tr>
      </tbody>
      @endforeach
      @endif
    </table>
  </div>
</div>

