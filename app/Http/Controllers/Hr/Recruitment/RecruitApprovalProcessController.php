<?php

namespace App\Http\Controllers\Hr\Recruitment;

use App\Http\Controllers\Controller;
use App\Models\Hr\WorkerRecruitment;
use Illuminate\Http\Request;

class RecruitApprovalProcessController extends Controller
{
    public function migrate(Request $request, $id)
    {
        try {
            $recruit = WorkerRecruitment::findOrFail($id);
            return $recruit;
        } catch (\Exception $e) {
            $bug = $e->getMessage();
            toastr()->error($bug);
            return back();
        }
    }
}
