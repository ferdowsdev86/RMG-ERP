<div class="pl-4">
    <table class="table table-bordered">
        <tbody>
            @foreach ($model->entry->json_details as $value)
            <tr>
                <td style="width: 35%;font-weight:bold;border-right:1px solid white;">{{$value['key']}}</td>
                <td style="width: 5%;font-weight:bold;border-left:1px solid white;border-right:1px solid white;" class="text-center">:</td>
                <td style="width:60%;border-left:1px solid white;" class="{{ (is_numeric($value['value'])) ? 'text-right' : 'text-left' }}">{{ $value['value'] }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
