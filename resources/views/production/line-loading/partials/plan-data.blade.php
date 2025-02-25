<table id="app-table" class="table table-bordered table-sm">
    <thead>
        <tr>
            <th class="text-center table-title">Serial</th>
            <th class="text-center table-title">Plan Month</th>
            <th class="text-center table-title">Unit</th>
            <th class="text-center table-title">Date</th>
            <th class="text-center table-title">Line</th>
            <th class="text-center table-title">Order</th>
            <th class="text-center table-title">Style</th>
            <th class="text-center table-title">PO</th>
            <th class="text-center table-title">Color</th>
            <th class="text-center table-title">Target</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($planData as $key => $data)
            <tr>
                <td class="text-center">{{ $planData->firstItem() + $key }}</td>
                <td class="text-center">{{ $data->plan_month_year }}</td>
                <td class="text-center">{{ $data->unit }}</td>
                <td class="text-center">{{ $data->plan_date }}</td>
                <td class="text-center">{{ $data->line }}</td>
                <td class="text-center">{{ $data->order_no }}</td>
                <td class="text-center">{{ $data->style_no }}</td>
                <td class="text-center">{{ $data->po_no }}</td>
                <td class="text-center">{{ $data->color_name }}</td>
                <td class="text-center">{{ $data->plan_target }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="10" class="text-center">No records found.</td>
            </tr>
        @endforelse
    </tbody>
</table>

<!-- Pagination Links -->
<div class="d-flex justify-content-center mt-3">
    {{ $planData->links('pagination::bootstrap-4') }}
</div>