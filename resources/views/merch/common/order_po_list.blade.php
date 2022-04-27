<div class="panel">
    <div class="panel-body">
        <table class="table table-striped table-bordered table-head">
            <thead>
            <tr>
                <th>SL</th>
                <th>PO</th>
                <th>Color</th>
                <th>Country</th>
                <th>Port</th>
                <th>Country Address</th>
                <th>Quantity</th>
                <th>Ex-factory Date</th>
                <th>Action</th>
            </tr>
            </thead>

            <tbody>
                @php $i = 0; @endphp
                @if(count($polist) > 0)
                @foreach($polist as $po)
                    <tr>
                        <td>{{ ++$i }}</td>
                        <td>{{ $po->po_no }}</td>
                        <td>
                            {{ $getColor[$po->clr_id]??'' }}
                        </td>
                        <td>
                            {{ $getCountry[$po->country_id]??'' }}
                        </td>
                        <td>
                            {{ $getPort[$po->port_id]->port_name??'' }}
                        </td>
                        <td>{{ $po->country_address }}</td>
                        <td>{{ $po->po_qty }}</td>
                        <td>{{ $po->po_ex_fty }}</td>
                        <td>
                            <a href="{{url('merch/po/').'/'.$po->id.'/edit'}}" class="btn btn-sm btn-success text-white"  style=""  data-toggle="tooltip" data-placement="top" title="Edit PO"><i class="fa fa-pencil"></i></a>
                            @if(auth()->user()->hasRole('Super Admin'))
                            <a class="btn btn-sm btn-danger" data-toggle="tooltip" data-placement="top" title="Delete PO"onclick="event.preventDefault();
                               if(confirm('Are you really want to delete?')){
                               document.getElementById('form-delete-{{$po->id}}')
                               .submit()
                               }"><i class="fa fa-trash" ></i></a>
                            <form style="display:none" id="{{'form-delete-'.$po->id}}" method="post" action="{{route('po.destroy',$po->id)}}">
                                @csrf
                                @method('delete')
                            </form>
                            @endif
                            
                        </td>
                    </tr>
                @endforeach
                @else
                <tr>
                    <td colspan="8" class="text-center">No Data Found!</td>
                </tr>
                @endif
            </tbody>
        </table>

    </div>
</div>
