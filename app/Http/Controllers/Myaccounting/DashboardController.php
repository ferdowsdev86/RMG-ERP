<?php

namespace App\Http\Controllers\Myaccounting;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use \App\Models\PmsModels\Accounts\FiscalYear;
use \App\Models\PmsModels\Accounts\EntryType;
use \App\Models\PmsModels\Accounts\Tag;
use \App\Models\PmsModels\Accounts\ChartOfAccount;
use \App\Models\PmsModels\Accounts\Entry;
use \App\Models\PmsModels\Accounts\EntryItem;

use App,DB;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $title = 'Accounting Dashboard';
        $fiscalYear = FiscalYear::where('closed', 0)->first();
        $all = getAllGroupAndLedgers();
        $types = EntryType::all();
        try {
            $data = [
                'title' => $title,
                'typeWiseEntries' => [
                    'overall' => typeWiseEntries(false, false, $types),
                    'this-month' => typeWiseEntries(date('Y-m-01'), date('Y-m-t'), $types),
                    'current-fiscal-year' => typeWiseEntries(date('Y-m-d', strtotime($fiscalYear->start)), date('Y-m-d', strtotime($fiscalYear->end)), $types),
                ],
                'entryTypes' => $types,
                'incomes' => classWiseBalance(date('Y-m-01'), date('Y-m-t'), 3, $all),
                'expenses' => classWiseBalance(date('Y-m-01'), date('Y-m-t'), 4, $all),
                'balances' => balances($all),
            ];

            return view('accounting.backend.pages.dashboard', $data);
        }catch (\Throwable $th){
            return $this->backWithError($th->getMessage());
        }
    }

    public function approval(Request $request)
    {
        DB::beginTransaction();
        try{
            if($request->table == "account_groups"){
                $object = \App\Models\PmsModels\Accounts\AccountGroup::findOrFail($request->id);
            }elseif($request->table == "chart_of_accounts"){
                $object = \App\Models\PmsModels\Accounts\ChartOfAccount::findOrFail($request->id);
            }elseif($request->table == "bank_accounts"){
                $object = \App\Models\PmsModels\Accounts\BankAccount::findOrFail($request->id);
            }elseif($request->table == "entries"){
                $object = \App\Models\PmsModels\Accounts\Entry::findOrFail($request->id);
            }

            if(isset($object->id)){
                $field = $request->field;
                $object->$field = $request->value;
                $object->save();

                if($object){
                    $this->approvalNotification($request, $object);
                    DB::commit();
                    return response()->json([
                        'success' => true,
                    ]);
                }
            }

            return response()->json([
                'success' => false,
                'message' => "Data not found!"
            ]);
        }catch (\Throwable $th){
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => $th->getMessage()
            ]);
        }
    }

    public function approvalNotification($request, $object)
    {
        if($request->field == 'is_reviewed'){
            $previous = \App\User::role('Accounts-Requester')->first();
            if(isset($previous->id)){
                $message = '<span class="notification-links" data-title="Reviewed">A '.$this->getNotifyModule($request, $object).' with code #'.$object->code.' has been '.ucwords($request->value).' in Review</span>';
                CreateOrUpdateNotification('', $previous->id, $message, 'unread', 'accounting-review');
            }

            if($request->value == 'approved'){
                $next = \App\User::role('Accounts-Assessment')->first();
                if(isset($next->id)){
                    $message = '<span class="notification-links" data-title="Waiting for Assessment">A New '.$this->getNotifyModule($request, $object).' with code #'.$object->code.' has been reviewed and waiting for assessment</span>';
                    CreateOrUpdateNotification('', $next->id, $message, 'unread', 'accounting-assessment');
                }
            }
        }elseif($request->field == 'is_assessed'){
            $previous = \App\User::role('Accounts-Reviewer')->first();
            if(isset($previous->id)){
                $message = '<span class="notification-links" data-title="Assessed">A '.$this->getNotifyModule($request, $object).' with code #'.$object->code.' has been '.ucwords($request->value).' in assessment</span>';
                CreateOrUpdateNotification('', $previous->id, $message, 'unread', 'accounting-assessment');
            }

            if($request->value == 'approved'){
                $next = \App\User::role('Accounts')->first();
                if(isset($next->id)){
                    $message = '<span class="notification-links" data-title="Waiting for Approval">A New '.$this->getNotifyModule($request, $object).' with code #'.$object->code.' has been assessed and waiting for approval</span>';
                    CreateOrUpdateNotification('', $next->id, $message, 'unread', 'accounting-approval');
                }
            }
        }elseif($request->field == 'is_approved'){
            $previous = \App\User::role('Accounts-Assessment')->first();
            if(isset($previous->id)){
                $message = '<span class="notification-links" data-title="Approval Completed">A '.$this->getNotifyModule($request, $object).' with code #'.$object->code.' has been '.ucwords($request->value).' in Approval</span>';
                CreateOrUpdateNotification('', $previous->id, $message, 'unread', 'accounting-approval');
            }
        }
    }

    public function getNotifyModule($request, $object)
    {
        if($request->table == "account_groups"){
            return "Account Group";
        }elseif($request->table == "chart_of_accounts"){
            return "Chart of Account";
        }elseif($request->table == "bank_accounts"){
            return "Bank Account";
        }elseif($request->table == "entries"){
            return ($object->entryType->name.' Entry');
        }
    }
}
