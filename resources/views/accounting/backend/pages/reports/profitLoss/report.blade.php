<table style="width: 100%">
    <tbody>
        <tr>
            <td style="width: 50%;padding: 15px;vertical-align:top !important">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th style="width: 75%">
                                <h5><strong>{{ $expenseGroups->pluck('name')->implode(', ') }}</strong></h5>
                            </th>
                            <th style="width: 25%" class="text-right">
                                <h5><strong>Amount ({{ $currency->code }})</strong></h5>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        {!! $expenses !!}
                    </tbody>
                </table>
            </td>
            <td style="width: 50%;padding: 15px;vertical-align:top !important">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th style="width: 75%">
                                <h5><strong>{{ $incomeGroups->pluck('name')->implode(', ') }}</strong></h5>
                            </th>
                            <th style="width: 25%" class="text-right">
                                <h5><strong>Amount ({{ $currency->code }})</strong></h5>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        {!! $incomes !!}
                    </tbody>
                </table>
            </td>
        </tr>
    </tbody>
</table>