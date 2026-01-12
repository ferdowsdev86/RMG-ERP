<?php

namespace App\Packages\ActivityLog;

use Exception;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Ramsey\Uuid\Lazy\LazyUuidFromString;
use App\Exceptions\UserDisplayableException;

class RollTracker
{
    protected $data; // store the data to perform handle operation

    
    public function orderChange(LazyUuidFromString $operationId, array $initialDataSet, array $mutateDataset, ?callable $rollCreationCallback = null)
    {
        // Detect changes
        $changes = [];
        foreach ($initialDataSet as $key => $initial) {
            if (!isset($mutateDataset[$key])) continue;

            $mutated = $mutateDataset[$key];
            foreach ((array)$initial as $field => $value) {
                if ($value !== $mutated->$field) {
                    $changes[$key][$field] = [
                        'prev' => $value,
                        'next' => $mutated->$field
                    ];
                }
            }
        }
        // dd($changes);
        \Log::debug(print_r($changes, true));

        // Build common base for all events
        $dataSet = [];
        foreach ($changes as $key => $fieldChanges) {
            $initial = $initialDataSet[$key];
            $mutated = $mutateDataset[$key];

            $base = [
                'key' => $operationId,
                'prev_stage' => $initial->is_liability == 0 
                    ? $this->_gateStage($initial) 
                    : RollTracking::STAGE_LIABILITY,
                'next_stage' => $initial->is_liability == 0 
                    ? $this->_gateStage($mutated) 
                    : RollTracking::STAGE_LIABILITY,
                'prev_unit_id' => $initial->unit_id,
                'next_unit_id' => $initial->unit_id,
                'prev_roll' => $initial->roll_no,
                'next_roll' => $initial->roll_no,
                'prev_order_id' => $initial->order_id,
                'next_order_id' => $initial->order_id,
                'prev_art_id' => $initial->art_id,
                'next_art_id' => $initial->art_id,
                'prev_yds' => $initial->inv_yds,
                'next_yds' => $initial->inv_yds,
                'prev_shade' => $initial->shade,
                'new_shade' => $initial->shade,
                'prev_shrinkage' => $initial->shrinkage_group,
                'new_shrinkage' => $initial->shrinkage_group,
                'notes' => '',
                'created_at' => Carbon::now(),
                'created_by' => auth()->user()->id,
            ];

            // Color Change
            if (isset($fieldChanges['aw_clr_id'])) {
                $dataSet[] = array_merge($base, [
                    'event_type' => RollTracking::EVENT_TYPE_COLOR_CHANGE,
                    'reportability' => RollTracking::$eventReportableMap[RollTracking::EVENT_TYPE_COLOR_CHANGE],
                    'prev_clr_id' => $fieldChanges['aw_clr_id']['prev'],
                    'next_clr_id' => $fieldChanges['aw_clr_id']['next'],
                ]);
            }

            // Order Change
            if (isset($fieldChanges['order_id'])) {
                $dataSet[] = array_merge($base, [
                    'event_type' => RollTracking::EVENT_TYPE_ORDER_CHANGE,
                    'reportability' => RollTracking::$eventReportableMap[RollTracking::EVENT_TYPE_ORDER_CHANGE],
                    'prev_order_id' => $fieldChanges['order_id']['prev'],
                    'next_order_id' => $fieldChanges['order_id']['next'],
                    'prev_clr_id' => $initial->aw_clr_id,
                    'next_clr_id' => $initial->aw_clr_id,
                ]);
            }

            // Order Change
            /*if (isset($fieldChanges['mr_buyer_b_id'])) {
                $rollCreationCallback($initial, $mutated); // calling callback function
            }*/
            if (
                isset($fieldChanges['mr_buyer_b_id']) &&
                is_callable($rollCreationCallback)
            ) {
                call_user_func($rollCreationCallback, $initial, $mutated);
            }

            // Shrinkage Change
            if (isset($fieldChanges['shrinkage_group'])) {
                $dataSet[] = array_merge($base, [
                    'event_type' => RollTracking::EVENT_TYPE_SHADE_SHRINKAGE,
                    'reportability' => RollTracking::$eventReportableMap[RollTracking::EVENT_TYPE_SHADE_SHRINKAGE],
                    'prev_shrinkage' => $fieldChanges['shrinkage_group']['prev'],
                    'new_shrinkage' => $fieldChanges['shrinkage_group']['next'],
                    'prev_clr_id' => $initial->aw_clr_id,
                    'next_clr_id' => $initial->aw_clr_id,
                ]);
            }

            // Shade Change
            if (isset($fieldChanges['shade'])) {
                $dataSet[] = array_merge($base, [
                    'event_type' => RollTracking::EVENT_TYPE_SHADE_SHRINKAGE,
                    'reportability' => RollTracking::$eventReportableMap[RollTracking::EVENT_TYPE_SHADE_SHRINKAGE],
                    'prev_shade' => $fieldChanges['shade']['prev'],
                    'new_shade' => $fieldChanges['shade']['next'],
                    'prev_clr_id' => $initial->aw_clr_id,
                    'next_clr_id' => $initial->aw_clr_id,
                ]);
            }

            if (isset($fieldChanges['unit_id'])) {
                $dataSet[] = array_merge($base, [
                    'event_type' => RollTracking::EVENT_TYPE_TRANSFER_RECEIVE,
                    'reportability' => RollTracking::$eventReportableMap[RollTracking::EVENT_TYPE_TRANSFER_RECEIVE],
                    'prev_unit_id' => $fieldChanges['unit_id']['prev'],
                    'next_unit_id' => $fieldChanges['unit_id']['next'],
                    'prev_clr_id' => $initial->aw_clr_id,
                    'next_clr_id' => $initial->aw_clr_id,
                ]);
            }

            if (isset($fieldChanges['art_id'])) {
                $dataSet[] = array_merge($base, [
                    'event_type' => RollTracking::EVENT_TYPE_TRANSFER_RECEIVE,
                    'reportability' => RollTracking::$eventReportableMap[RollTracking::EVENT_TYPE_TRANSFER_RECEIVE],
                    'prev_art_id' => $fieldChanges['art_id']['prev'],
                    'next_art_id' => $fieldChanges['art_id']['next'],
                    'prev_clr_id' => $initial->aw_clr_id,
                    'next_clr_id' => $initial->aw_clr_id,
                ]);
            }
        }
        \Log::debug(print_r($dataSet, true));
        // dd($dataSet);

        // Bulk insert for efficiency
        if (!empty($dataSet)) {
            try {
                // Assuming RollTracking model has fillable fields
                RollTracking::insert($dataSet);  // Bulk insert

                // Or if you need $this->handle() per row (e.g., side effects)
                // foreach ($dataSet as $data) {
                //     $this->data = $data;
                //     $this->handle();
                // }

                // DB::commit();
                return true;
            } catch (Exception $e) {
                // DB::rollback();
                throw new UserDisplayableException($e->getMessage());
            }
        }

        return true; // No changes → success
    }

    private function _gateStage($data)
    {
        $type = $data->roll ? 'inventory' : 'inprocess';

        if ($type == 'inprocess') {
            if ($data->roll_type == 1) {
                return RollTracking::STAGE_INPROCESS;
            } 

            if ($data->roll_type == 2) {
                return RollTracking::STAGE_CLAIM;
            } 

            if ($data->roll_type == 4) {
                return RollTracking::STAGE_DELETE;
            }
        }

        if ($type == 'inventory') {
            if ($data->roll_stage == 1) {
                return RollTracking::STAGE_INVENTORY;
            }

            if ($data->roll_stage == 2) {
                return RollTracking::STAGE_STOCK;
            }

            if ($data->roll_stage == 3) {
                return RollTracking::STAGE_LEFTOVER;
            }

            if ($data->roll_stage == 99) {
                return RollTracking::STAGE_ISSUE;
            }
        }
    }

    // public function handle()
    // {
    //     $orderChange = new RollTracking();
    //     $orderChange->fill($this->data);
    //     $orderChange->created_by = auth()->user()->id;
    //     $orderChange->save();
    // }
}