<?php

namespace App\Packages\PoClosing;

use App\User;
use Exception;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use App\Models\Merch\MrPurchaseOrder;
use App\Exceptions\UserDisplayableException;

class PoClose
{
    protected $baseNamespace = 'App\\Packages\\PoClosing\\';

    const PO_CUTTING_CLOSE = 1;
    const PO_CUTTING_OPEN = 0;

    /**
     * Summary of getPoClosingRecord
     * @param mixed $poId
     */
    public function getPoClosingRecord($poId)
    {
        $model = $this->baseNamespace . 'PoOperationClose';
        return $model::where('po_id', $poId)->first();
    }

    /**
     * Summary of getPoClosingRecords
     * @param mixed $poId
     * @param mixed $keyBy
     */
    public function getPoClosingRecords($poId = [], $keyBy = null)
    {
        $model = $this->baseNamespace . 'PoOperationClose';
        $records = $model::when(count($poId) > 0, function ($query) use ($poId) {
            $query->whereIn('po_id', $poId);
        })->get();

        if ($keyBy) {
            return $records->keyBy($keyBy);
        }

        return $records;
    }

    /**
     * Summary of closeOperation
     * @param string $operation
     * @param int $poId
     * @param bool $wantsReturn
     */
    protected function closeOperation(string $operation, int $poId, bool $wantsReturn = false)
    {
        $model = $this->baseNamespace . 'PoOperationClose';
        $record = $this->getPoClosingRecord($poId);

        $flagField = "is_{$operation}_close";
        $timeField = "{$operation}_close_at";
        $userField = "{$operation}_closed_by";

        if (!$record) {
            $record = $model::create([
                'po_id' => $poId,
                $flagField => true,
                $timeField => Carbon::now(),
                $userField => auth()->user()->id,
            ]);

            if ($wantsReturn) return $record;
        } else {
            if (!$record->$flagField) {
                $record->$flagField = true;
                $record->$timeField = Carbon::now();
                $record->$userField = auth()->user()->id;
                $record->save();

                if ($wantsReturn) return $record;
            }
        }

        // Additional function for cutting operation
        if ($operation == 'cutting') {
            MrPurchaseOrder::where('po_id',$poId)->update(['cutting_close_status' => PoClose::PO_CUTTING_CLOSE]);
        }
    }

    /**
     * Summary of openOperation
     * @param string $operation
     * @param int $poId
     * @param bool $wantsReturn
     */
    protected function openOperation(string $operation, int $poId, bool $wantsReturn = false)
    {
        $model = $this->baseNamespace . 'PoOperationClose';
        $record = $this->getPoClosingRecord($poId);

        $flagField = "is_{$operation}_close";
        $timeField = "{$operation}_close_at";
        $userField = "{$operation}_closed_by";

        if ($record && $record->$flagField) {
            $record->$flagField = false;
            $record->$timeField = Carbon::now();
            $record->$userField = auth()->user()->id;
            $record->save();

            if ($wantsReturn) return $record;
        }

        // Additional function for cutting operation
        if ($operation == 'cutting') {
            MrPurchaseOrder::where('po_id',$poId)->update(['cutting_close_status' => PoClose::PO_CUTTING_OPEN]);
        }
    }

    /**
     * Summary of closeCutting
     * @param array $poIds
     * @throws \App\Exceptions\UserDisplayableException
     * @return void
     */
    public function closeCutting(array $poIds)    
    { 
        DB::beginTransaction();
        try {
            foreach($poIds as $poId) {
                if ($poId['is_close']) {
                    $this->closeOperation('cutting', (int)$poId['po_id']); 
                } else {
                    $this->openOperation('cutting', (int)$poId['po_id']); 
                }
            }
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();

            throw new UserDisplayableException($exception->getMessage());
        }
        
    }

    /**
     * Summary of closeSewing
     * @param array $poIds
     * @throws \App\Exceptions\UserDisplayableException
     * @return void
     */
    public function closeSewing(array $poIds)    
    { 
        DB::beginTransaction();
        try {
            foreach($poIds as $poId) {
                if ($poId['is_close']) {
                    $this->closeOperation('sewing', (int)$poId['po_id']); 
                } else {
                    $this->openOperation('sewing', (int)$poId['po_id']); 
                }
            }
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();

            throw new UserDisplayableException($exception->getMessage());
        }
        
    }
    /**
     * Summary of closeWashing
     * @param array $poIds
     * @throws \App\Exceptions\UserDisplayableException
     * @return void
     */
    public function closeWashing(array $poIds)    
    { 
        DB::beginTransaction();
        try {
            foreach($poIds as $poId) {
                if ($poId['is_close']) {
                    $this->closeOperation('washing', (int)$poId['po_id']); 
                } else {
                    $this->openOperation('washing', (int)$poId['po_id']); 
                }
            }
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();

            throw new UserDisplayableException($exception->getMessage());
        }
        
    }

    /**
     * Summary of closeFinishing
     * @param array $poIds
     * @throws \App\Exceptions\UserDisplayableException
     * @return void
     */
    public function closeFinishing(array $poIds)    
    { 
        DB::beginTransaction();
        try {
            foreach($poIds as $poId) {
                if ($poId['is_close']) {
                    $this->closeOperation('finishing', (int)$poId['po_id']); 
                } else {
                    $this->openOperation('finishing', (int)$poId['po_id']); 
                }
            }
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();

            throw new UserDisplayableException($exception->getMessage());
        }
        
    }

    /**
     * Summary of closePacking
     * @param array $poIds
     * @throws \App\Exceptions\UserDisplayableException
     * @return void
     */
    public function closePacking(array $poIds)    
    { 
        DB::beginTransaction();
        try {
            foreach($poIds as $poId) {
                if ($poId['is_close']) {
                    $this->closeOperation('packing', (int)$poId['po_id']); 
                } else {
                    $this->openOperation('packing', (int)$poId['po_id']); 
                }
            }
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();

            throw new UserDisplayableException($exception->getMessage());
        }
        
    }

    public function close(array $data, string $operation, bool $wantsReturn = false) 
    {
        $statusCol = 'is_'.$operation.'_close';
        if ($data[$statusCol]) {
            $this->closeOperation($operation, (int)$data['po_id'], $wantsReturn);
        } else {
            $this->openOperation($operation, (int)$data['po_id'], $wantsReturn);
        }
    }

    public function save($data)
    {
        $model = $this->baseNamespace . 'PoOperationClose';
        return $model::create([
            'po_id' => $data['po_id'],
            'is_cutting_close' => $data['is_cutting_close'], 
            'cutting_close_at' => $data['is_cutting_close'] ? Carbon::now() : null, 
            'cutting_closed_by' => $data['is_cutting_close'] ? auth()->user()->id : null, 

            'is_sewing_close' => $data['is_sewing_close'], 
            'sewing_close_at' => $data['is_sewing_close'] ? Carbon::now() : null, 
            'sewing_closed_by' => $data['is_sewing_close'] ? auth()->user()->id : null, 

            'is_washing_close' => $data['is_washing_close'], 
            'washing_close_at' => $data['is_washing_close'] ? Carbon::now() : null, 
            'washing_closed_by' => $data['is_washing_close'] ? auth()->user()->id : null,  

            'is_finishing_close' => $data['is_finishing_close'],
            'finishing_close_at' => $data['is_finishing_close'] ? Carbon::now() : null, 
            'finishing_closed_by' => $data['is_finishing_close'] ? auth()->user()->id : null,  

            'is_packing_close' => $data['is_packing_close'],
            'packing_close_at' => $data['is_packing_close'] ? Carbon::now() : null, 
            'packing_closed_by' => $data['is_packing_close'] ? auth()->user()->id : null,  
        ]);
    }
}
