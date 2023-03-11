<table class="table table-bordered mt-4">
    <tbody>
        <tr>
            <td style="width: 48%">
                <h4 class="text-dark mb-2"><strong>{{ $child->name }}</strong></h4>
                <ul class="pl-3">
                    <li>From: <strong>{{ date('M jS, y', strtotime($child->initiate_time_line)) }}</strong></li>
                    <li>To <strong>{{ date('M jS, y', strtotime($child->end_time_line)) }}</strong></li>
                    <li>Budget: <strong>{{ systemMoneyFormat($child->budget) }}</strong></li>
                    <li>Assigned to: <strong>{{ $child->user->name }}</strong></li>
                    <li>Status: <strong>{{ $child->status }}</strong></li>
                </ul>
            </td>
            <td style="width: 4%"  class="text-center"><strong><i class="las la-exchange-alt" style="transform: scale(2,2)"></i></strong></td>
            <td style="width: 48%">
                <h4 class="text-dark mb-2"><strong>{{ $parent->name }}</strong></h4>
                <ul class="pl-3">
                    <li>From: <strong>{{ date('M jS, y', strtotime($parent->initiate_time_line)) }}</strong></li>
                    <li>To <strong>{{ date('M jS, y', strtotime($parent->end_time_line)) }}</strong></li>
                    <li>Budget: <strong>{{ systemMoneyFormat($parent->budget) }}</strong></li>
                    <li>Assigned to: <strong>{{ $parent->user->name }}</strong></li>
                    <li>Status: <strong>{{ $parent->status }}</strong></li>
                </ul>
            </td>
        </tr>
    </tbody>
</table>