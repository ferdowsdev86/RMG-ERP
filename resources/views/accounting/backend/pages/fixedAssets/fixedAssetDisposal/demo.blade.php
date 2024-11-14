<div class="row">
	<div class="col-md-12">
		<table class="table table-bordered table-striped">
			<thead>
				<tr>
					<th style="width: 3.5%" class="text-center"><i class="fa fa-check"></i></th>
					<th style="width: 22.5%">Asset</th>
					<th style="width: 10%">Purchase Price</th>
					<th style="width: 10%">Depreciated</th>
					<th style="width: 10%">Book Value</th>
					<th style="width: 40%">Disposal Infomartion</th>
				</tr>
			</thead>
			<tbody>
                @foreach($items as $k => $item)
                <tr>
					<td class="text-center">{{ $k+1 }}</td>
					<td>{{ $item->asset_code}}</td>
					<td class="text-right">{{ $item->asset_value }}</td>
					<td class="text-right">{{ $item->depreciations->sum('amount') }}</td>
					<td class="text-right">{{ $item->asset_value - $item->depreciations->sum('amount') }}</td>
					<td>
                        <div class="form-group row">
                            <div class="col-md-4">
                                <label class="mb-0 pb-0" for="disposal_type_{{ $item->asset_code }}"><strong>Type</strong></label>
                                <select name="disposal_type[{{ $item->asset_code }}]" id="disposal_type_{{ $item->asset_code }}" class="form-control">
                                    <option value="disposed">Disposal</option>
                                    <option value="sold">Sale</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="mb-0 pb-0" for="disposed_at_{{ $item->asset_code }}"><strong>Date</strong></label>
                                <input type="date" name="disposed_at[{{ $item->asset_code }}]" id="disposed_at_{{ $item->asset_code }}" value="{{ date('Y-m-d') }}" class="form-control">
                            </div>
                            <div class="col-md-4">
                                <label class="mb-0 pb-0" for="disposal_amount_{{ $item->asset_code }}"><strong>Amount</strong></label>
                                <input type="number" name="disposal_amount[{{ $item->asset_code }}]" id="disposal_amount_{{ $item->asset_code }}" min="0" value="0.0000" step="0.0001" class="form-control disposal-amounts text-right" onkeyup="calculateDisposalAmount()" onchange="calculateDisposalAmount()">
                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="col-md-12">
                                <label class="mb-0 pb-0" for="remarks_{{ $item->asset_code }}"><strong>Remarks</strong></label>
                                <textarea name="remarks[{{ $item->asset_code }}]" id="remarks_{{ $item->asset_code }}" class="form-control" style="resize: none;height: 50px"></textarea>
                            </div>
                        </div>
                    </td>
				</tr>
                @endforeach
			</tbody>
		</table>
	</div>
</div>

<div class="row mt-3">
	<div class="col-md-10">
		@include('payment', [
			'currency_id' => $currency_id,
			'select2' => true
		])
	</div>
	<div class="col-md-2 pt-5 mt-2">
		<button type="submit" class="mt-5 btn btn-md btn-block btn-success pull-right"><i class="las la-dumpster-fire"></i>&nbsp;Process Disposal</button>
	</div>
</div>

<!-- {
    "id": 29310,
    "fixed_asset_batch_id": "118",
    "final_asset_id": null,
    "asset_code": "P-24-MBM-11117-100001",
    "asset_value": "304124",
    "remaining_value": null,
    "is_disposed": "0",
    "disposal_type": "pending",
    "disposal_amount": "0",
    "gain_loss": "pending",
    "disposal_remarks": null,
    "disposed_at": null,
    "disposed_by": "0",
    "created_by": "190",
    "updated_by": null,
    "created_at": null,
    "updated_at": null,
    "deleted_at": null,
    "depreciation_status": "0",
    "batch": {
        "id": 118,
        "goods_received_items_stock_in_id": "5093",
        "requisition_delivery_item_id": "0",
        "cost_centre_id": "4",
        "batch": "P-24-MBM-11117-1",
        "depreciation_method_id": "1",
        "base_rate": "0",
        "rate_multiplier": "0",
        "depreciation_rate": "5",
        "is_yearly": "0",
        "years": "0",
        "is_onetime": "0",
        "depreciation_start_date": "2023-09-04",
        "created_by": "190",
        "updated_by": null,
        "created_at": "2024-11-04T09:26:28.000000Z",
        "updated_at": "2024-11-04T09:26:28.000000Z",
        "deleted_at": null,
        "unit_id": "1",
        "product_id": "11117",
        "product_unit_id": "12",
        "cwip_account_id": "269",
        "asset_account_id": "204",
        "subject_type": "App\\Models\\Employee",
        "subject_id": "24274",
        "qty": "1",
        "value": "304124",
        "price": "304124",
        "hr_location_id": "12",
        "expense_account_id": "426",
        "accumulated_account_id": "257"
    },
    "depreciations": [
        {
            "id": 259,
            "fixed_asset_batch_id": "118",
            "fixed_asset_batch_item_id": "29310",
            "date": "2023-09-30",
            "from": "2023-09-04",
            "to": "2023-09-30",
            "per_day_rate": "41.660740740740735",
            "days": "27",
            "amount": "1124.84",
            "remarks": null,
            "created_by": "190",
            "updated_by": null,
            "created_at": null,
            "updated_at": null,
            "deleted_at": null
        },
        {
            "id": 260,
            "fixed_asset_batch_id": "118",
            "fixed_asset_batch_item_id": "29310",
            "date": "2023-10-31",
            "from": "2023-10-01",
            "to": "2023-10-31",
            "per_day_rate": "41.66096774193549",
            "days": "31",
            "amount": "1291.49",
            "remarks": null,
            "created_by": "190",
            "updated_by": null,
            "created_at": null,
            "updated_at": null,
            "deleted_at": null
        },
        {
            "id": 261,
            "fixed_asset_batch_id": "118",
            "fixed_asset_batch_item_id": "29310",
            "date": "2023-11-30",
            "from": "2023-11-01",
            "to": "2023-11-30",
            "per_day_rate": "41.660666666666664",
            "days": "30",
            "amount": "1249.82",
            "remarks": null,
            "created_by": null,
            "updated_by": null,
            "created_at": null,
            "updated_at": null,
            "deleted_at": null
        },
        {
            "id": 262,
            "fixed_asset_batch_id": "118",
            "fixed_asset_batch_item_id": "29310",
            "date": "2023-12-31",
            "from": "2023-12-01",
            "to": "2023-12-31",
            "per_day_rate": "41.66096774193549",
            "days": "31",
            "amount": "1291.49",
            "remarks": null,
            "created_by": null,
            "updated_by": null,
            "created_at": null,
            "updated_at": null,
            "deleted_at": null
        },
        {
            "id": 263,
            "fixed_asset_batch_id": "118",
            "fixed_asset_batch_item_id": "29310",
            "date": "2024-01-31",
            "from": "2024-01-01",
            "to": "2024-01-31",
            "per_day_rate": "41.66096774193549",
            "days": "31",
            "amount": "1291.49",
            "remarks": null,
            "created_by": null,
            "updated_by": null,
            "created_at": null,
            "updated_at": null,
            "deleted_at": null
        },
        {
            "id": 264,
            "fixed_asset_batch_id": "118",
            "fixed_asset_batch_item_id": "29310",
            "date": "2024-02-28",
            "from": "2024-02-01",
            "to": "2024-02-29",
            "per_day_rate": "41.66068965517242",
            "days": "29",
            "amount": "1208.16",
            "remarks": null,
            "created_by": null,
            "updated_by": null,
            "created_at": null,
            "updated_at": null,
            "deleted_at": null
        },
        {
            "id": 265,
            "fixed_asset_batch_id": "118",
            "fixed_asset_batch_item_id": "29310",
            "date": "2024-03-31",
            "from": "2024-03-01",
            "to": "2024-03-31",
            "per_day_rate": "41.66096774193549",
            "days": "31",
            "amount": "1291.49",
            "remarks": null,
            "created_by": null,
            "updated_by": null,
            "created_at": null,
            "updated_at": null,
            "deleted_at": null
        },
        {
            "id": 266,
            "fixed_asset_batch_id": "118",
            "fixed_asset_batch_item_id": "29310",
            "date": "2024-04-30",
            "from": "2024-04-01",
            "to": "2024-04-30",
            "per_day_rate": "41.660666666666664",
            "days": "30",
            "amount": "1249.82",
            "remarks": null,
            "created_by": null,
            "updated_by": null,
            "created_at": null,
            "updated_at": null,
            "deleted_at": null
        },
        {
            "id": 267,
            "fixed_asset_batch_id": "118",
            "fixed_asset_batch_item_id": "29310",
            "date": "2024-05-31",
            "from": "2024-05-01",
            "to": "2024-05-31",
            "per_day_rate": "41.66096774193549",
            "days": "31",
            "amount": "1291.49",
            "remarks": null,
            "created_by": null,
            "updated_by": null,
            "created_at": null,
            "updated_at": null,
            "deleted_at": null
        },
        {
            "id": 268,
            "fixed_asset_batch_id": "118",
            "fixed_asset_batch_item_id": "29310",
            "date": "2024-06-30",
            "from": "2024-06-01",
            "to": "2024-06-30",
            "per_day_rate": "41.660666666666664",
            "days": "30",
            "amount": "1249.82",
            "remarks": null,
            "created_by": null,
            "updated_by": null,
            "created_at": null,
            "updated_at": null,
            "deleted_at": null
        },
        {
            "id": 269,
            "fixed_asset_batch_id": "118",
            "fixed_asset_batch_item_id": "29310",
            "date": "2024-07-31",
            "from": "2024-07-01",
            "to": "2024-07-31",
            "per_day_rate": "41.66096774193549",
            "days": "31",
            "amount": "1291.49",
            "remarks": null,
            "created_by": null,
            "updated_by": null,
            "created_at": null,
            "updated_at": null,
            "deleted_at": null
        },
        {
            "id": 270,
            "fixed_asset_batch_id": "118",
            "fixed_asset_batch_item_id": "29310",
            "date": "2024-08-31",
            "from": "2024-08-01",
            "to": "2024-08-31",
            "per_day_rate": "41.66096774193549",
            "days": "31",
            "amount": "1291.49",
            "remarks": null,
            "created_by": null,
            "updated_by": null,
            "created_at": null,
            "updated_at": null,
            "deleted_at": null
        },
        {
            "id": 271,
            "fixed_asset_batch_id": "118",
            "fixed_asset_batch_item_id": "29310",
            "date": "2024-09-30",
            "from": "2024-09-01",
            "to": "2024-09-30",
            "per_day_rate": "39.589333333333336",
            "days": "30",
            "amount": "1187.68",
            "remarks": null,
            "created_by": null,
            "updated_by": null,
            "created_at": null,
            "updated_at": null,
            "deleted_at": null
        },
        {
            "id": 440,
            "fixed_asset_batch_id": "118",
            "fixed_asset_batch_item_id": "29310",
            "date": "2024-10-31",
            "from": "2024-10-01",
            "to": "2024-10-31",
            "per_day_rate": "39.589193150685",
            "days": "31",
            "amount": "1227.26",
            "remarks": null,
            "created_by": null,
            "updated_by": null,
            "created_at": null,
            "updated_at": null,
            "deleted_at": null
        }
    ]
} -->