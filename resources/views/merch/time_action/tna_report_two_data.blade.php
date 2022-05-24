<table id="dataTables" class="table table-striped table-bordered">
    <thead>
        <th width="5%">SL</th>
        <th class="text-center" width="10%">Style No.</th>
        <th class="text-center" width="10%">Buyer</th>
        <th class="text-center" width="10%">Order</th>
        <th class="text-center" width="65%">TNA</th>
    </thead>
    <tbody>
        @if (!$order_tnas->isEmpty())
            @foreach ($order_tnas as $key => $tna)
            <tr>
                <td>{{ $key+1 }}</td>
                <td>{{ $tna->stl_no }}</td>
                <td>{{ $tna->b_name }}</td>
                <td>{{ $tna->order_code }}</td>
                <td>
                    <div>
                        @if (!$tna->libraries->isEmpty())
                            @foreach ($tna->libraries as $library)
                            <button class="btn btn-{{ $library->status }} m-3 btn-sm"
                                 onClick="showTnaActionModal('{{ json_encode($tna) }}','{{ json_encode($library) }}')" data-toggle="tooltip" data-placement="top"
                                  title="{{ ($library->action_status == 1 && $library->late_status == 2) ? 'Click to see details' : 'Click to complete action' }}" 
                            >{{ $library->tna_lib_action }}</button>
                            @endforeach
                        @endif
                    </div>
                </td>
            </tr>
            @endforeach
        @else   
        <tr><td colspan="5" class="text-center text-danger">No Data Found</td></tr>
        @endif
    </tbody>
</table>