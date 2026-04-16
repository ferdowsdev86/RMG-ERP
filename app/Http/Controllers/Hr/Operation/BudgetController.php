<?php

namespace App\Http\Controllers\Hr\Operation;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BudgetController extends Controller
{
    public function index()
    {
        $data['unitList']  = collect(unit_by_id())->whereNotIn('hr_unit_id', [4,5,9,16])->whereIn('hr_unit_id', auth()->user()->unit_permissions())->sortBy('hr_unit_id')->values();
        $data['budget_modify_flag'] = auth()->user()->can('HR Budget Modify');
        return view('hr/operation/budget/index', compact('data'));
    }
}
