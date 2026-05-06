<?php

namespace App\Http\Controllers\Merch\Sample;

use App\Http\Controllers\Controller;
use App\Models\Merch\SampleRequisition;
use DB;
use Illuminate\Http\Request;

class ProductionController extends Controller
{
    public function index($value='')
    {
        return view('merch.index');
    }

    public function attributes($value='')
    {
        $data['defect_process'] = DB::table('pt_defect')->select('id', 'name')->where('status', 1)->orderBy('sl', 'asc')->get();
        $data['defect_parts'] = DB::table('mbm_production.defect_parts')->select('id', 'name')->where('status', 1)->orderBy('sl', 'asc')->get();
        return response()->json($data);
    }

    public function srfScan(Request $request)
    {
        if (empty($request->data)) {
            return [
                'type' => 'error',
                'message' => 'No data found!'
            ];
        }
        // dd($request->all());
        try {
            $prodDate = now()->toDateString();
            $userId = auth()->id();
            $stage = $request->stage;

            /*$data = json_decode($request->data);
            if (!$data || empty($data->id) || empty($data->s) || empty($stage)) {
                return [
                    'type' => 'error',
                    'message' => 'Invalid QR data!'
                ];
            }*/
            $qrData = explode('-', $request->data);
            if(count($qrData) != 2) {
                return [
                    'type' => 'error',
                    'message' => 'Invalid QR data!'
                ];
            }
            $data = (object)[];
            $data->id = $qrData[0];
            $data->s = $qrData[1];

            

            $groupKey = $data->id . '-' . $data->s;

            $requisition = SampleRequisition::where('req_id', $data->id)->first();

            if (!$requisition) {
                return [
                    'type' => 'error',
                    'message' => 'No requisition found!'
                ];
            }

            $duplicate = DB::table('sample_production_output')
                ->where('group_key', $groupKey)
                ->where('stage', $stage)
                ->whereIn('type', [1, 3])
                ->orderByRaw("FIELD(type, 3, 1)")
                ->value('type');

            if ($duplicate) {
                return [
                    'type' => 'error',
                    'message' => $duplicate == 3
                        ? 'This garment already rejected!'
                        : 'This garment already pass!'
                ];
            }
            
            return [
                'type' => 'success',
                'message' => 'Successfully detected',
                'values' => [
                    'info' => [
                        'req_id' => $requisition->req_id,
                        'style_code' => $requisition->style_code,
                        'order_code' => $requisition->order_code,
                        'color_name' => $requisition->color_name,
                        'req_no' => $requisition->req_no,
                        'serial' => $data->s
                    ],
                    'data' => null
                ]
            ];

            
        } catch (\Throwable $e) {
            return [
                'type' => 'error',
                'message' => $e->getMessage()
            ];
        }
    }

    public function dailyProdEntry(Request $request)
    {
        // dd($request->all());
        DB::beginTransaction();

        try {
            $prodDate = now()->toDateString();
            $userId = auth()->id();
            $stage = $request->stage;
            $groupKey = $request->req_id . '-' . $request->serial;

            $requisition = SampleRequisition::where('req_id', $request->req_id)->first();

            if (!$requisition) {
                DB::rollBack();
                return [
                    'type' => 'error',
                    'message' => 'No requisition found!'
                ];
            }

            $duplicate = DB::table('sample_production_output')
                ->where('group_key', $groupKey)
                ->where('stage', $stage)
                ->whereIn('type', [1, 3])
                ->orderByRaw("FIELD(type, 3, 1)")
                ->value('type');

            if ($duplicate) {
                DB::rollBack();

                return [
                    'type' => 'error',
                    'message' => $duplicate == 3
                        ? 'This garment already rejected!'
                        : 'This garment already pass!'
                ];
            }

            $type = (int) $request->type;

            // map type → column
            $columnMap = [
                1 => 'qty',
                2 => 'defect_qty',
                3 => 'reject_qty'
            ];
            $column = $columnMap[$type] ?? 'qty';

            $stageRow = DB::table('mr_sample_requisition_stage')
                ->where('requisition_id', $requisition->req_id)
                ->where('stage', $stage)
                ->where('action_date', $prodDate)
                ->lockForUpdate()
                ->first();

            if ($stageRow) {

                $newQty = (float) $stageRow->$column + 1;

                $updateData = [
                    $column => $newQty,
                    'updated_by' => $userId,
                    'updated_at' => now(),
                ];

                // only for pass qty → update delivery_status
                if ($column === 'qty') {
                    $updateData['delivery_status'] =
                        $newQty >= (float) $requisition->quantity ? 1 : 0;
                }

                DB::table('mr_sample_requisition_stage')
                    ->where('id', $stageRow->id)
                    ->update($updateData);

                $stageId = $stageRow->id;

            } else {

                $insertData = [
                    'requisition_id' => $requisition->req_id,
                    'stage' => $stage,
                    'action_date' => $prodDate,
                    'qty' => 0,
                    'defect_qty' => 0,
                    'reject_qty' => 0,
                    'delivery_status' => 0,
                    'created_by' => $userId,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];

                // set dynamic field = 1
                $insertData[$column] = 1;

                // only if pass
                if ($column === 'qty') {
                    $insertData['delivery_status'] =
                        1 >= (float) $requisition->quantity ? 1 : 0;
                }

                $stageId = DB::table('mr_sample_requisition_stage')
                    ->insertGetId($insertData);
            }

            DB::table('sample_production_output')->insert([
                'production_date' => $prodDate,
                'stage_id' => $stageId,
                'action' => 'increment',
                'req_id' => $requisition->id,
                'group_key' => $groupKey,
                'stage' => $stage,
                'type' => $type,
                'created_by' => $userId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            if ($stage === 'Buyer Submission') {
                $totalSubQty = DB::table('mr_sample_requisition_stage')
                    ->where('requisition_id', $requisition->req_id)
                    ->where('stage', 'Buyer Submission')
                    ->sum('qty');

                $updateData = [
                    'delivery_qty' => $totalSubQty,
                    'sample_delevary_date' => $totalSubQty >= (float) $requisition->quantity ? $prodDate : null,
                    'tracking_status' => $totalSubQty >= (float) $requisition->quantity ? 1 : 0,
                    'updated_at' => now(),
                ];

                $requisition->update($updateData);
            }

            $stageData = DB::table('mr_sample_requisition_stage')
                ->where('requisition_id', $requisition->req_id)
                ->where('stage', $stage)
                ->selectRaw("
                    SUM(CASE WHEN action_date = ? THEN COALESCE(qty, 0) ELSE 0 END) as today_prod,
                    SUM(COALESCE(qty, 0)) as total_prod,
                    SUM(CASE WHEN action_date = ? THEN COALESCE(reject_qty, 0) ELSE 0 END) as today_reject,
                    SUM(COALESCE(reject_qty, 0)) as total_reject,
                    SUM(CASE WHEN action_date = ? THEN COALESCE(defect_qty, 0) ELSE 0 END) as today_defect,
                    SUM(COALESCE(defect_qty, 0)) as total_defect
                ", [$prodDate, $prodDate, $prodDate])
                ->first();

            DB::commit();

            return [
                'type' => 'success',
                'message' => 'Successfully updated',
                'values' => [
                    'info' => [
                        'req_id' => $requisition->req_id,
                        'style_code' => $requisition->style_code,
                        'order_code' => $requisition->order_code,
                        'color_name' => $requisition->color_name,
                        'req_no' => $requisition->req_no,
                    ],
                    'data' => $stageData
                ]
            ];
        } catch (\Throwable $e) {
            DB::rollBack();

            return [
                'type' => 'error',
                'message' => $e->getMessage()
            ];
        }
    }
}
