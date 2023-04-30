<?php

namespace App\Http\Controllers\Merch\Salescontract;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SalesContractApprovalController extends Controller
{
    public function index(Request $request)
    {
        $data['buyer'] = collect(buyer_by_id())->pluck('b_name', 'b_id')->toArray();
        $getProcess = OrderEntry::getCostingProcess();
        $data['layer'] = $getProcess->active_process ?? [];
        return view('merch.salescontract.approval_list',$data);
    }
}
