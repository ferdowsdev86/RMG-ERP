<table class="table table-bordered mb-0">
    <thead>
        <tr>
            <th>Sl</th>
            <th>Journal</th>
            <th>Group</th>
            <th>ledger</th>
            <th>Debit</th>
            <th>Credit</th>
        </tr>
    </thead>
    <tbody>
        @foreach($data as $k => $ftc)
        <tr>
            <td class="text-center">{{ $k+1 }}</td>
            <td class="text-center">{{ $ftc->journal }}</td>
            <td>[{{ $ftc->group_code }}] {{ $ftc->group_name }}</td>
            <td>[{{ $ftc->coa_code }}] {{ $ftc->coa_name }}</td>
            <td class="text-right">{{ $ftc->debit_credit == 'D' ? $ftc->amount : '' }}</td>
            <td class="text-right">{{ $ftc->debit_credit == 'C' ? $ftc->amount : '' }}</td>
        </tr>
        @endforeach
    </tbody>
</table>