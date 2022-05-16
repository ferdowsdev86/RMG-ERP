{{-- <table class="table table-bordered" style="margin-bottom:0px;">
    @foreach ($allsz->chunk(4) as $productChunk)
        <tr>
            @foreach ($productChunk as $key => $size)
                @if ($size)

                    <td style="border-bottom: 1px solid lightgray;">
                        {{ $size }}
                        <input class="size" size="2" type="text" value=" {{ $sz[$key] ?? '' }}"
                            name="size_val[{{ $key }}]">
                    </td>

                @endif
            @endforeach
        </tr>
    @endforeach
</table> --}}

<table class="table table-bordered" style="margin-bottom:0px;">
    @foreach ($allsz->chunk(3) as $productChunk)
        <tr>
            @foreach ($productChunk as $key => $size)
                @if ($size)
                    {{-- @foreach ($sz as $vsz) --}}
                    <td style="border-bottom: 1px solid lightgray;border-right: none;">
                        {{ $size }}
                    </td>
                    <td style="border-bottom: 1px solid lightgray;border-left: none;">
                        <input class="size" size="2" type="text" value=" {{ $sz[$key] ?? '' }}"
                            name="size_val[{{ $key }}]">
                    </td>
                    {{-- @endforeach --}}
                @endif
            @endforeach
        </tr>
    @endforeach
</table>
