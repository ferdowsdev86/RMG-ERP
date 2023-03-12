<table class="table table-bordered">
    <tbody>
        <tr>
            <td style="width: 48%">
                <h4 class="text-dark mb-2"><strong>{{ $child->name }}</strong></h4>
                <ul class="pl-3">
                    <li>From: <strong>{{ date('M jS, y', strtotime($child->start_at)) }}</strong></li>
                    <li>To <strong>{{ date('M jS, y', strtotime($child->end_at)) }}</strong></li>
                    <li>Budget: <strong>{{ systemMoneyFormat($child->budget) }}</strong></li>
                    <li>Progress: <strong>{{ $child->status_at }}%</strong></li>
                </ul>
            </td>
            <td style="width: 4%" class="text-center"><strong><i class="las la-exchange-alt" style="transform: scale(2,2)"></i></strong></td>
            <td style="width: 48%">
                <h4 class="text-dark mb-2"><strong>{{ $parent->name }}</strong></h4>
                <ul class="pl-3">
                    <li>From: <strong>{{ date('M jS, y', strtotime($parent->start_at)) }}</strong></li>
                    <li>To <strong>{{ date('M jS, y', strtotime($parent->end_at)) }}</strong></li>
                    <li>Budget: <strong>{{ systemMoneyFormat($parent->budget) }}</strong></li>
                    <li>Progress: <strong>{{ $parent->status_at }}%</strong></li>
                </ul>
            </td>
        </tr>
    </tbody>
</table>