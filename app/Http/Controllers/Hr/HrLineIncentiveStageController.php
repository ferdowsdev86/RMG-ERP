<?php

namespace App\Http\Controllers\Hr;

use App\Http\Controllers\Controller;
use App\Models\HrLineIncentiveListStageHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HrLineIncentiveStageController extends Controller
{

    public function saveStageHistory(Request $request)
    {
        $validated = $request->validate([
            'line_incentive_list_id' => 'required|integer|exists:hr_line_incentive_list,id',
            'is_hr_confirm' => 'nullable|in:pending,confirmed,rejected',
            'hr_confirm_comment' => 'nullable|string',
            'hr_confirm_date' => 'nullable|date',
            'is_audit_confirm' => 'nullable|in:pending,confirmed,rejected',
            'audit_confirm_comment' => 'nullable|string',
            'audit_confirm_date' => 'nullable|date',
        ]);

        DB::beginTransaction();

        try {
            // Get the current stage ID from the incentive list
            $incentiveList = DB::table('hr_line_incentive_list')
                ->where('id', $validated['line_incentive_list_id'])
                ->first();
            
            $existing = null;
            if ($incentiveList && $incentiveList->stage_id) {
                $existing = HrLineIncentiveListStageHistory::find($incentiveList->stage_id);
            }

            $shouldCreateNew = false;

            // Check if both HR and Audit are confirmed/rejected - this creates a new cycle
            if (
                ($validated['is_hr_confirm'] ?? null) &&
                ($validated['is_audit_confirm'] ?? null) &&
                in_array($validated['is_hr_confirm'], ['confirmed', 'rejected']) &&
                in_array($validated['is_audit_confirm'], ['confirmed', 'rejected'])
            ) {
                $shouldCreateNew = true;
            }

            if (!$existing || $shouldCreateNew) {
                // Create new stage history record
                $dataToCreate = [
                    'is_hr_confirm' => $validated['is_hr_confirm'] ?? 'pending',
                    'hr_confirm_comment' => $validated['hr_confirm_comment'] ?? null,
                    'hr_confirm_date' => $validated['hr_confirm_date'] ?? ($validated['is_hr_confirm'] && $validated['is_hr_confirm'] != 'pending' ? now() : null),
                    'is_audit_confirm' => $validated['is_audit_confirm'] ?? 'pending',
                    'audit_confirm_comment' => $validated['audit_confirm_comment'] ?? null,
                    'audit_confirm_date' => $validated['audit_confirm_date'] ?? ($validated['is_audit_confirm'] && $validated['is_audit_confirm'] != 'pending' ? now() : null),
                ];
                
                // Set parent_id if this is a new cycle
                if ($shouldCreateNew && $existing) {
                    $dataToCreate['parent_id'] = $existing->id;
                }
                
                // Set user IDs based on which action is being taken
                if (isset($validated['is_hr_confirm']) && $validated['is_hr_confirm'] != 'pending') {
                    $dataToCreate['hr_by'] = auth()->user()->id;
                }
                
                if (isset($validated['is_audit_confirm']) && $validated['is_audit_confirm'] != 'pending') {
                    $dataToCreate['audit_by'] = auth()->user()->id;
                }
                
                $stageHistory = HrLineIncentiveListStageHistory::create($dataToCreate);
            } else {
                // Update existing stage history
                $dataToUpdate = [];

                if ($request->has('is_hr_confirm')) {
                    $dataToUpdate['is_hr_confirm'] = $validated['is_hr_confirm'];
                    $dataToUpdate['hr_confirm_comment'] = $validated['hr_confirm_comment'] ?? null;
                    $dataToUpdate['hr_confirm_date'] = $validated['hr_confirm_date'] ?? now();
                    $dataToUpdate['hr_by'] = auth()->user()->id;
                    
                    // Only set parent_id if this is a status change from pending to confirmed/rejected
                    if ($existing->is_hr_confirm == 'pending' && in_array($validated['is_hr_confirm'], ['confirmed', 'rejected'])) {
                        $dataToUpdate['parent_id'] = $existing->id;
                    }
                }

                if ($request->has('is_audit_confirm')) {
                    $dataToUpdate['is_audit_confirm'] = $validated['is_audit_confirm'];
                    $dataToUpdate['audit_confirm_comment'] = $validated['audit_confirm_comment'] ?? null;
                    $dataToUpdate['audit_confirm_date'] = $validated['audit_confirm_date'] ?? now();
                    $dataToUpdate['audit_by'] = auth()->user()->id;
                    
                    // Only set parent_id if this is a status change from pending to confirmed/rejected
                    if ($existing->is_audit_confirm == 'pending' && in_array($validated['is_audit_confirm'], ['confirmed', 'rejected'])) {
                        $dataToUpdate['parent_id'] = $existing->id;
                    }
                }

                $existing->update($dataToUpdate);
                $stageHistory = $existing;
            }

            // Update the incentive list with the new stage_id
            DB::table('hr_line_incentive_list')
            ->where('id', $validated['line_incentive_list_id'])
            ->update([
                'stage_id' => $stageHistory->id,
                'status' => DB::raw("
                    CASE
                        WHEN status = 1 THEN 2
                        WHEN status = 2 THEN 3
                        ELSE status
                    END
                ")
            ]);

            DB::commit();

            return response()->json([
                'message' => (!$existing || $shouldCreateNew)
                    ? 'New stage history created successfully.'
                    : 'Stage history updated successfully.',
                'data' => $stageHistory->load(['hrUser', 'auditUser']),
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'message' => 'Failed to save stage history.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

}