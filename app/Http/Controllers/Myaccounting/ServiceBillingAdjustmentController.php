<?php
namespace App\Http\Controllers\Myaccounting;

use App\Http\Controllers\BaseController;

use DB;
use App\User;
use App\Models\Hr\Unit;
use App\Models\PmsModels\HrDepartment;
use App\Models\BillTracking\Setup\BillType;

class ServiceBillingAdjustmentController extends BaseController{

	public function index(){
		$data['billType'] = BillType::select('id', 'bill_type', 'supplier_type','coa_id','section_type')->get();
                $getAllGroupAndLedgers = getAllGroupAndLedgers();
                $data['chart_of_accounts'] = chartOfAccountsWithGroup([], 0, $getAllGroupAndLedgers, []);
                $data['units'] = Unit::get();
                $data['departments'] = HrDepartment::get();
                $data['users'] = User::selectRaw("id,CONCAT(name,' | ',associate_id) as name")->get();
                $data['finance_reviewer'] = auth()->user()->canany(['Cost and Freight Bill Finance Reviewer','Bill Approval Finance Reviewer']) ?? false;
                $data['finance_admin'] = auth()->user()->canany(['Cost and Freight Bill Finance','Bill Approval Finance']) ?? false;
                $data['finance_user'] = auth()->user()->canany(['Cost and Freight Bill Settlement','Bill Approval Settlement']) ?? false;
                $data['banks'] = DB::table('pms.bank_accounts as b')
                ->leftJoin('hr_unit as u','b.unit_id','u.hr_unit_id')
                ->selectRaw("b.*,CONCAT(CONCAT(CONCAT(b.bank_name,' (',b.number),') [', u.hr_unit_short_name),']') as bank")
                ->get();
		return view('accounting.backend.pages.service-bill-adjustment.index', compact('data'));
	}
}