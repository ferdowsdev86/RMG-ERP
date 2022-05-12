<table class="table table-bordered" style="margin-bottom:0px;">
    @foreach ($data->product_size->chunk(4) as $productChunk)
        <tr>
            @foreach ($productChunk as $key => $size)
                @if ($size)
                    <td style="border-bottom: 1px solid lightgray;">
                        {{ $size }}
                        <input class="size" size="2" type="text" name="size_val[{{ $key }}][]">
                    </td>
                @endif
            @endforeach
        </tr>
    @endforeach
</table>
