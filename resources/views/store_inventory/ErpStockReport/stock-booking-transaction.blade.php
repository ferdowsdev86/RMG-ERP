<style>
    table,
    th,
    td {
        border: 1px solid black;
        border-collapse: collapse;
    }
</style>
<div class="row fs-10 m-0">
    <div class="col-sm-12 table-responsive">
        <table class="table table-bordered" style="width: 100% !important;">
            <thead>
                <tr class="text-center">
                </tr>
                <tr class="text-center">
                    <td colspan="12" style="text-align: center; font-weight: bold;"><h3>{{ $attrs['title'] ?? '' }}</h3></td>
                </tr>

            </thead>
            <thead>
                <tr class="text-center">

                    <th style="vertical-align: middle; text-align: right; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Serial</th>
                    <th style="vertical-align: middle; text-align: left; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Buyer</th>
                    <th style="vertical-align: middle; text-align: left; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Supplier</th>
                    <th style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Unit</th>
                    <th style="vertical-align: middle; text-align: left; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Order Code</th>
                    <th style="vertical-align: middle; text-align: left; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Booking ID</th>
                    <th style="vertical-align: middle; text-align: left; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Order QTY</th>
                    <th style="vertical-align: middle; text-align: left; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Style</th>
                    <th style="vertical-align: middle; text-align: left; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Article</th>
                    <th style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Item Name</th>
                    <th style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Description</th>

                    <th style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">UOM</th>
                    <th style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Status</th>
                    <th style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Booking Qty</th>
                    <th style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Delivered Qty</th>
                    <th style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Created By</th>
                    <th style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Created At
                    </th>
                </tr>
            </thead>

            <tbody>
                <?php $serial = 0; ?>
                @foreach ($data['data'] as $key => $row)

                <?php $serial += 1; ?>
                    <tr data-key="{{ $key }}">
                        <td style="border: 1px solid black; vertical-align: middle; text-align: right; background-color: #fde9d9;">{{ $serial }}</td>
                        <td style="border: 1px solid black; vertical-align: middle; text-align: left; background-color: #fde9d9;">{{ $row->buyer ?? '' }}</td>
                        <td style="border: 1px solid black; vertical-align: middle; text-align: center; background-color: #fde9d9;">{{ $row->mr_supplier_sup_id ?? '' }}</td>
                        <td style="border: 1px solid black; vertical-align: middle; text-align: left; background-color: #fde9d9;">{{ $row->unit ?? '' }}</td>
                        <td style="border: 1px solid black; vertical-align: middle; text-align: center; background-color: #fde9d9;">{{ $row->order_code ?? '' }}</td>
                        <td style="border: 1px solid black; vertical-align: middle; text-align: center; background-color: #fde9d9;">{{ $row->mr_booking_id ?? '' }}</td>
                        <td style="border: 1px solid black; vertical-align: middle; text-align: center; background-color: #fde9d9;">{{ $row->order_qty ?? 0 }}</td>
                        <td style="border: 1px solid black; vertical-align: middle; text-align: center; background-color: #fde9d9;">{{ $row->style_no ?? '' }}</td>
                        <td style="border: 1px solid black; vertical-align: middle; text-align: center; background-color: #fde9d9;">{{ $row->article ?? '' }}</td>
                        <td style="border: 1px solid black; vertical-align: middle; text-align: center; background-color: #fde9d9;">{{ $row->item_name ?? '' }}</td>
                        <td style="border: 1px solid black; vertical-align: middle; text-align: left; background-color: #fde9d9;">
                            @foreach ($row->description as $rows)
                            <p>  {{ strip_tags($rows) }} </p>
                            @endforeach
                        </td>

                        <td style="border: 1px solid black; vertical-align: middle; text-align: center; background-color: #fde9d9;">{{ $row->uom ?? '' }}</td>
                        <td style="border: 1px solid black; vertical-align: middle; text-align: center; background-color: #fde9d9;">{{ $row->delivery_status ?? '' }}</td>
                        <td style="border: 1px solid black; vertical-align: middle; text-align: center; background-color: #fde9d9;">{{ $row->booking_qty ?? 0 }}</td>
                        <td style="border: 1px solid black; vertical-align: middle; text-align: center; background-color: #fde9d9;">{{ $row->delivered_qty ?? 0 }}</td>
                        <td style="border: 1px solid black; vertical-align: middle; text-align: center; background-color: #fde9d9;">{{ $row->created_by ?? '' }}</td>
                        <td style="border: 1px solid black; vertical-align: middle; text-align: center; background-color: #fde9d9;">{{ $row->created_at ?? '' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
