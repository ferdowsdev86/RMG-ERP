<table>
    <thead>
        <tr>
            @foreach($columns as $key => $column)
                @if($column->isVisible == true)
                    <td>{{ $column->title }}</td>
                @endif
            @endforeach
        </tr>
    </thead>
    <tbody>
        @foreach($data as $key => $exportData)
            <tr>
                @foreach($columns as $column)
                    @if($column->isVisible == true)
                        @if($column->type != 'sl')
                            <td>{{ $exportData[$column->key] ?? '' }}</td>
                        @else
                            <td>{{ ($key+1) }}</td>
                        @endif
                    @endif
                @endforeach
            </tr>
        @endforeach
    </tbody>
</table>
