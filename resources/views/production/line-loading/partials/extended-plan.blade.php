<div class="table-responsive" style="height: 80vh; overflow-y: auto; overflow-x: auto;">
    <table id="app-table" class="table table-bordered" style="min-width: 100%; border-collapse: collapse;">
        <thead style="position: sticky; top: 0; background-color: white; z-index: 2; box-shadow: 0px 2px 5px rgba(0, 0, 0, 0.1);">
            <tr>
                <th>Line</th>
                <th>Order</th>
                <th>Style</th>
                <th>PO</th>
                <th>Color</th>
                @if (isset($uniqueDates) && count($uniqueDates) > 0)
                    @foreach ($uniqueDates as $date)
                        <th nowrap>{{ $date }}</th>
                    @endforeach
                @endif
            </tr>
        </thead>
        <tbody>
            @if (isset($extendedPlan) && count($extendedPlan) > 0)
                @foreach ($extendedPlan as $plan)
                    <tr>
                        <td nowrap>{{ $plan['line'] }}</td>
                        <td nowrap>{{ $plan['order_no'] }}</td>
                        <td nowrap>{{ $plan['style_no'] }}</td>
                        <td nowrap>{{ $plan['po_no'] }}</td>
                        <td nowrap>{{ $plan['color'] }}</td>
                        @if (isset($uniqueDates) && count($uniqueDates) > 0)
                            @foreach ($uniqueDates as $date)
                                <td nowrap style="text-align: right; {{ (int)$plan[$date] > 0 ? 'color: green; font-weight: 700' : 'color: gray;' }}">
                                    {{ number_format($plan[$date], 0, '.', ',') }}
                                </td>
                            @endforeach
                        @endif
                    </tr>
                @endforeach
            @else
                <tr>
                    <td colspan="{{ 5 + count($uniqueDates ?? []) }}" style="text-align: center;">No Records Found</td>
                </tr>
            @endif
        </tbody>
    </table>
</div>
