<div class="row1">
    <div class="col">
        <div class="panel panel-info">
            <div class="col-lg-12 invoiceBody mt-0" style="background: #eee; padding: 10px;">
                <div class="invoice-details mt25 row">
                    <div class="well col-6 pb-0">
                        <ul class="list-unstyled mb0">
                            <li><strong>Unit :</strong> {{ $unitList[$issue->unit_id]['hr_unit_name']??'' }}</li>
                            <li><strong>Floor :</strong> {{ $issue->hr_floor_name ?? '' }}</li>
                            <li><strong>Line :</strong> {{ $issue->hr_line_name ?? '' }}</li>
                            <li><strong>Buyer :</strong> {{ $buyer_list[$issue->buyer_id]->b_name??'' }}</li>
                            <li><strong>Style :</strong> {{ $issue->style_no??'' }}</li>
                            <li><strong>Order No:</strong> {{ $issue->order_code??'' }}</li>
                            <li><strong>PO No:</strong> {{ $issue->po_no??'' }}</li>
                        </ul>
                    </div>
                    <div class="col-6 pb-0">
                        <ul class="list-unstyled mb0 pull-right issue-right">
                            <li><strong>Employee Name :</strong> {{ $issue->as_name }}</li>
                            <li><strong>Employee ID :</strong> {{ $issue->associate_id }}</li>
                            <li><strong>Issue Date :</strong> {{ $issue->issue_date }}</li>
                            <li><strong>Issue No:</strong> {{ $issue->issue_no }}</li>
                            <li><strong>Issue By:</strong> {{ $user[$issue->created_by]??'' }}</li>
                            <li><strong>Requisition No:</strong> {{ $issue->requisition_no }}</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="table-responsive">

                <table class="table table-bordered table-hover">
                    <thead>
                        <tr class="text-center">
                            <th>SL</th>
                            <th>Item Description</th>
                            <th>UOM</th>
                            <th>Available Qty</th>
                            <th>Issue Qty</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $i = 0; @endphp
                        @foreach($issue_details as $details)
                        <tr>
                            <td>{{ ++$i }}</td>
                            <td>{{ $details->item_description }}</td>
                            <td>{{ $details->uom }}</td>
                            <td class="text-right stock-qty">{{ $details->stock_qty }}</td>
                            <td class="text-right issue-qty">{{ $details->issue_qty }}</td>
                        </tr>
                        @endforeach
                        <tr>
                            <td colspan="4" class="text-right total-quantity" ><strong>Total Quantity</strong></td>
                            <td class="text-right total-quantity-number"><strong> {{ $total_qty }}</strong></td>
                        </tr>
                    </tbody>
                </table>

            </div>
            <div class="form-group">
                <label for="remarks"><strong>Notes</strong>:</label>

                <span>{{ $issue->remarks }}</span>

            </div>
        </div>
    </div>
</div>
