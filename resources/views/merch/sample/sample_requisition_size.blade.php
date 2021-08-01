
<table class="table table-bordered" style="margin-bottom:0px;">
  
  <tr>
    @foreach($data->product_size as $key => $size)
    <td  style="border-bottom: 1px solid lightgray;">
      {{$size}}
      <input class="size" type="text" name="size_val[{{$key}}][]"  >
    </td>
    @endforeach
  </tr>
  
</table>
