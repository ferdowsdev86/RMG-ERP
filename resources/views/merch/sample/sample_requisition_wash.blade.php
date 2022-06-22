<table class="table table-bordered" style="margin-bottom:0px;  display: table;">
    @foreach ($data->wash_names->chunk(6) as $washChunk)
        <tr>
            @foreach ($washChunk as $key => $washName)
                @if ($washName)
                    <td style="border-bottom: 1px solid lightgray;">
                        {{ $washName }}
                        <input class="washType" type="hidden" name="wash[]" value="{{ $key }}" >
                    </td>
                @endif
            @endforeach
        </tr>
    @endforeach
</table>
