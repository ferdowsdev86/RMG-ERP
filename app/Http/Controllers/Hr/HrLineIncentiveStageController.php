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
        $existing = HrLineIncentiveListStageHistory::where('id', function ($query) use ($validated) {
            $query->select('stage_id')
                ->from('hr_line_incentive_list')
                ->where('id', $validated['line_incentive_list_id']);
        })->first();

        $shouldCreateNew = false;

        if (
            ($validated['is_hr_confirm'] ?? null) &&
            ($validated['is_audit_confirm'] ?? null) &&
            in_array($validated['is_hr_confirm'], ['confirmed', 'rejected']) &&
            in_array($validated['is_audit_confirm'], ['confirmed', 'rejected'])
        ) {
            $shouldCreateNew = true;
        }

        if (!$existing || $shouldCreateNew) {
            $stageHistory = HrLineIncentiveListStageHistory::create($validated);
        } else {
            $dataToUpdate = [];

            if ($request->has('is_hr_confirm')) {
                $dataToUpdate['is_hr_confirm'] = $validated['is_hr_confirm'];
                $dataToUpdate['hr_confirm_comment'] = $validated['hr_confirm_comment'] ?? null;
                $dataToUpdate['hr_confirm_date'] = $validated['hr_confirm_date'] ?? now();
            }

            if ($request->has('is_audit_confirm')) {
                $dataToUpdate['is_audit_confirm'] = $validated['is_audit_confirm'];
                $dataToUpdate['audit_confirm_comment'] = $validated['audit_confirm_comment'] ?? null;
                $dataToUpdate['audit_confirm_date'] = $validated['audit_confirm_date'] ?? now();
            }

            $existing->update($dataToUpdate);
            $stageHistory = $existing;
        }

        DB::table('hr_line_incentive_list')
            ->where('id', $validated['line_incentive_list_id'])
            ->update(['stage_id' => $stageHistory->id]);

        DB::commit();

        return response()->json([
            'message' => !$existing || $shouldCreateNew
                ? 'New stage history created successfully.'
                : 'Stage history updated successfully.',
            'data' => $stageHistory,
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
