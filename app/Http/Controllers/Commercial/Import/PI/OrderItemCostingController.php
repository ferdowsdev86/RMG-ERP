<?php

namespace App\Http\Controllers\Commercial\Import\PI;

use Exception;
use App\Models\Merch\CmPiDetail;
use App\Http\Controllers\Controller;
use App\Exceptions\UserDisplayableException;

class OrderItemCostingController extends Controller
{
	public function index()
	{
		try {
			if (!request()->has('pi_details_id')) {
				throw new UserDisplayableException("PI information required");
			}

			$data = [];

			$detail = CmPiDetail::find(request()->pi_details_id);
			$itemId = $detail->mr_cat_item_id;
			$bomId = $detail->mr_order_bom_costing_booking_id;
			$data = $detail->load(['order', 'costings' => function ($q) use ($itemId) {
				return $q->where('mr_cat_item_id', $itemId);
			}, 'item', '_uom']);

			$netConsumption = $data->costings->first()->consumption ?? 0;
			$extraPer = $data->costings->first()->extra_percent ?? 0;
			$extraQty = ($netConsumption > 0 && $extraPer > 0)?(($netConsumption * $extraPer)/100):0;
            $unitConsumption = number_format((float)$extraQty + $netConsumption, 4, '.', '');

			$_data = [
				'order' => $data->order->order_code ?? 'N/A',
				'item' => $data->item->item_name ?? 'N/A',
				'pi_no' => $data->pi_master->pi_no ?? 'N/A',
				'pi_qty' => $data->pi_qty ?? 0,
				'pi_uom' => $data->_uom->measurement_name ?? 'N/A',
				'pi_unit_price' => $data->pi_unit_price ?? 0,
				'costing_qty' => $data->costings->first()->precost_req_qty ?? 0,
				'costing_uom' => $data->costings->first()->uom ?? 'N/A',
				'costing_price' => $data->costings->first()->precost_unit_price ?? 0,
				'order_qty' => $data->costings->first()->garments_qty ?? 0,
				'unit_consumption' => $unitConsumption,
				'booking_qty' => $data->booking_qty ?? 0,
				'booking_consumption' => $data->bk_consumption ?? 0,
				'booking_unit_price' => $data->bk_unit_price ?? 0,
			];

			return response()->json(['message' => 'Costing information retrieve successfully!', 'data' => $_data, 'status' => 'success'], 200);
		} catch (Exception $ex) {
			return response()->json(['message' => $ex->getMessage(), 'status' => 'error'], 400);
		}

	}
}
