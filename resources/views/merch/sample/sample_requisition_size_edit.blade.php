

<table class="table table-bordered" style="margin-bottom:0px; display: table;">
    @foreach ($allsz->chunk(8) as $productChunk)
        <tr>
            @foreach ($productChunk as $key => $size)
                @if ($size)
                    <td style="border-bottom: 1px solid lightgray;border-right: none;">
                        {{ $size }}
                    </td>
                    <td style="border-bottom: 1px solid lightgray;border-left: none;">
                        <input class="size" size="2" type="number" value="{{(isset($sz[$key])?$sz[$key]:'')}}"
                            name="size_val[{{ $key }}]" style="width: 35px;">
                    </td>
                @endif
            @endforeach
        </tr>
    @endforeach
</table>
