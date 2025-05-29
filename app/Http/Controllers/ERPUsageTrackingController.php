<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class ERPUsageTrackingController extends Controller
{
    protected $total_erp_records = 0;
    public function index()
    {
        $departments = DB::table('hr_department')->pluck('hr_department_name','hr_department_id')->toArray();
        $designations = DB::table('hr_designation')->pluck('hr_designation_name','hr_designation_id')->toArray();
        $units = DB::table('hr_unit')->whereIn('hr_unit_id',[1,2,3,8,9,10,17])->select('hr_unit_id','hr_unit_name','hr_unit_short_name')->orderBy('hr_unit_id','asc')->get();
        return view('general_setting.erp-usage-tracking',compact('departments','designations','units'));
    }

    public function dashboardData(Request $request)
    {
        $from_date = $request->from_date;
        $to_date = $request->to_date;
        $dateRange = [$from_date.' 00:00:01',$to_date.' 23:59:59'];

        $hr = $this->hr_data($dateRange);
        $merchandising = $this->merchandising_data($dateRange);
        $commercial = $this->commercial_data($dateRange);
        $production = $this->production_data($dateRange);
        $store = $this->store_data($dateRange);
        $purchase = $this->purchase_data($dateRange);
        $finance = $this->finance_data($dateRange);
        $ie = $this->ie_data($dateRange);

        // dd($hr,$merchandising,$commercial,$store,$finance);

        $hr['usage_pct'] = number_format(($hr['total_records']/$this->total_erp_records)*100,2,'.','');
        $merchandising['usage_pct'] = number_format(($merchandising['total_records']/$this->total_erp_records)*100,2,'.','');
        $commercial['usage_pct'] = number_format(($commercial['total_records']/$this->total_erp_records)*100,2,'.','');
        $production['usage_pct'] = number_format(($production['total_records']/$this->total_erp_records)*100,2,'.','');
        $store['usage_pct'] = number_format(($store['total_records']/$this->total_erp_records)*100,2,'.','');
        $purchase['usage_pct'] = number_format(($purchase['total_records']/$this->total_erp_records)*100,2,'.','');
        $finance['usage_pct'] = number_format(($finance['total_records']/$this->total_erp_records)*100,2,'.','');
        $ie['usage_pct'] = number_format(($ie['total_records']/$this->total_erp_records)*100,2,'.','');


        $data['modules'] = compact('hr','merchandising','commercial','production','store','purchase','finance','ie');
        $data['total_operation'] = $hr['total_operation'] + $merchandising['total_operation'] + $commercial['total_operation'] + $production['total_operation'] + $store['total_operation'] + $purchase['total_operation'] + $finance['total_operation'] + $ie['total_operation'];
        $data['total_unused_operation'] = $hr['total_unused_operation'] + $merchandising['total_unused_operation'] + $commercial['total_unused_operation'] + $production['total_unused_operation'] + $store['total_unused_operation'] + $purchase['total_unused_operation'] + $finance['total_unused_operation'] + $ie['total_unused_operation'];
        $data['total_core_operation'] = $hr['total_core_operation'] + $merchandising['total_core_operation'] + $commercial['total_core_operation'] + $production['total_core_operation'] + $store['total_core_operation'] + $purchase['total_core_operation'] + $finance['total_core_operation'] + $ie['total_core_operation'];
        $data['total_advance_operation'] = $hr['total_advance_operation'] + $merchandising['total_advance_operation'] + $commercial['total_advance_operation'] + $production['total_advance_operation'] + $store['total_advance_operation'] + $purchase['total_advance_operation'] + $finance['total_advance_operation'] + $ie['total_advance_operation'];
        $data['total_erp_records'] = $this->total_erp_records;
        $data['pie_chart'] = [
            'hr' => $hr['usage_pct'],
            'merchandising' => $merchandising['usage_pct'],
            'commercial' => $commercial['usage_pct'],
            'production' => $production['usage_pct'],
            'store' => $store['usage_pct'],
            'purchase' => $purchase['usage_pct'],
            'finance' => $finance['usage_pct'],
            'ie' => $ie['usage_pct'],
        ];
        $data['usage_breakdown_pi_chart'] = [
            'core' => $data['total_operation'] > 0 ? (int) round(number_format((($data['total_core_operation']-$data['total_unused_operation'])/$data['total_operation'])*100,2,'.','')) : 0,
            'advance' => $data['total_operation'] > 0 ? (int) round(number_format(($data['total_advance_operation']/$data['total_operation'])*100,2,'.','')) : 0,
            'unused' => $data['total_operation'] > 0 ? (int) round(number_format(($data['total_unused_operation']/$data['total_operation'])*100,2,'.','')) : 0
        ];
        $data['active_users'] = count(array_unique(array_merge(
        array_keys($merchandising['user_records']),array_keys($commercial['user_records']),
        array_keys($production['user_records']),array_keys($store['user_records']))));
        $data['all_users'] = $this->erp_users();
        // dd($data);
        return response()->json($data);
    }

    protected function hr_data($dateRange)
    {
        $data = [
            'recruitment' => DB::table('hr_worker_recruitment')->whereBetween('created_at',$dateRange)->whereNotNull('worker_created_by')->select('worker_id as id','worker_created_by as created_by')->get(),
            'benefits' => DB::table('hr_benefits')->whereBetween('created_at',$dateRange)->whereNotNull('created_by')->select('ben_id as id','created_by')->get(),
            'increments' => DB::table('hr_increment as i')
            ->join('users as u','i.created_by','u.id')
            ->whereBetween('i.created_at',$dateRange)->whereNotNull('i.created_by')->select('i.id','u.id as created_by')->get(),
            'end_of_jobs' => DB::table('hr_all_given_benefits')->whereBetween('created_at',$dateRange)->whereNotNull('created_by')->select('id','created_by')->get(),
            'hr_shift' => DB::table('hr_shift')->whereBetween('created_at',$dateRange)->whereNotNull('created_by')->select('hr_shift_id as id','created_by')->get(),
            'holiday_roaster' => DB::table('holiday_roaster')->whereBetween('created_at',$dateRange)->whereNotNull('created_by')->select('id','created_by')->get(),
            'holiday_planner' => DB::table('hr_yearly_holiday_planner')->whereBetween('created_at',$dateRange)->whereNotNull('created_by')->select('hr_yhp_id as id','created_by')->get(),
            'line_change' => DB::table('hr_station')->whereBetween('created_at',$dateRange)->whereNotNull('created_by')->select('station_id as id','created_by')->get(),
            'bill' => DB::table('mbm_bt.bill_receive')->where('department_id',52)->whereBetween('created_at',$dateRange)->whereNotNull('created_by')->select('id','created_by')->get(),
        ];

        $TotalRecords = $TotalOperation = $TotalCoreOperation = $TotalAdvanceOperation = $TotalUnusedOperation =  0;
        $operations = [
            'core_operation' => [],
            'advance_operation' => [],
            'unused_operation' => [],
        ];
        // $UserWiseRecords = [];
        $operationUserWiseRecords = [];

        foreach ($data as $key => $query) {
            $TotalOperation++;
            $TotalCoreOperation++;
            $TotalRecords += $query->count();
            if($query->count() == 0)
            {
                $TotalUnusedOperation++;
                $operations['unused_operation'][] = strtoupper(str_replace('_',' ',$key));
            }
            $operations['core_operation'][] = strtoupper(str_replace('_',' ',$key));
            
            // $TotalUnusedOperation = $TotalUnusedOperation + ($query->count() > 0 ? 0 : 1);
            // foreach ($query as $record) {
            //     $createdBy = $record->created_by;
            //     if (!isset($UserWiseRecords[$createdBy])) {
            //         $UserWiseRecords[$createdBy] = 0;
            //     }
            //     $UserWiseRecords[$createdBy]++;
            // }
            if(!isset($operationUserWiseRecords[$key]))
            {
                $opr_total_records = count($query);
                $operationUserWiseRecords[$key]['total_records'] = count($query);
                $operationUserWiseRecords[$key]['user_records'] = $query->groupBy('created_by')->map(function($item) use ($opr_total_records){
                    return $opr_total_records > 0 ? number_format(($item->count()/$opr_total_records)*100,2,'.','') : 0;
                })->all();
            }
        }

        // arsort($UserWiseRecords);

        $this->total_erp_records += $TotalRecords;
        return [
            'total_operation' => $TotalOperation,
            'total_unused_operation' => $TotalUnusedOperation,
            'total_core_operation' => $TotalCoreOperation,
            'total_advance_operation' => $TotalAdvanceOperation,
            'total_records' => $TotalRecords,
            'operations' => $operations,
            // 'user_records' => $UserWiseRecords,
            'user_records' => $operationUserWiseRecords,
            'usage_pct'    => 0,
            'bg' => '#5470c6'
        ];
    }

    protected function merchandising_data($dateRange)
    {
        $style = DB::table('mr_style')->whereBetween('created_at',$dateRange)->whereNotNull('created_by')->select('stl_id','created_by','costing_status')->get();
        $order = DB::table('mr_order_entry')->whereBetween('created_at',$dateRange)->whereNotNull('created_by')->select('order_id','created_by','costing_status')->get();
        $data = [
            'style' => $style,
            'style_costing' => collect($style)->where('costing_status',1),
            'order' => $order,
            'order_costing' => collect($order)->where('costing_status',1),
            'po' => DB::table('mr_purchase_order')->whereBetween('created_at',$dateRange)->whereNotNull('created_by')->select('po_id as id','created_by')->get(),
            'shipment_schedule' => DB::table('mr_purchase_order')->whereBetween('sent_date',$dateRange)->whereNotNull('sent_by')->select('po_id as id','sent_by as created_by')->get(),
            'booking' => DB::table('mr_booking_masters')->whereBetween('created_at',$dateRange)->whereNotNull('created_by')->select('id','created_by')->get(),
            'pi' => DB::table('cm_pi_master')->whereBetween('created_at',$dateRange)->whereNotNull('created_by')->select('id','created_by')->get(),
            'pi_sent' => DB::table('cm_pi_master')->whereBetween('sent_date',$dateRange)->whereNotNull('sent_by')->select('id','sent_by as created_by')->get(),
            'sales_contract' => DB::table('cm_sales_contract')->whereBetween('created_at',$dateRange)->whereNotNull('created_by')->select('id','created_by')->get(),
            'sales_contract_amend' => DB::table('cm_sales_contract_amend')->whereBetween('created_at',$dateRange)->whereNotNull('created_by')->select('id','created_by')->get(),
            'foc' => DB::table('mr_foc')->whereBetween('created_at',$dateRange)->whereNotNull('created_by')->select('id','created_by')->get(),
            'po_closed' => DB::table('mr_purchase_order')->whereBetween('closing_date',$dateRange)->where('close_type',1)->whereNotNull('closed_by')->select('po_id as id','closed_by as created_by')->get(),
            'order_closed' => DB::table('mr_order_entry')->whereBetween('closing_date',$dateRange)->whereNotNull('closed_by')->select('order_id as id','closed_by as created_by')->get(),
            'courier' => DB::table('mr_sample_courier')->whereBetween('created_at',$dateRange)->whereNotNull('created_by')->select('id','created_by')->get(),
            'bill' => DB::table('mbm_bt.bill_receive')->whereIn('department_id',[53,71])->whereBetween('created_at',$dateRange)->whereNotNull('created_by')->select('id','created_by')->get(),
        ];

        $TotalRecords = $TotalOperation = $TotalCoreOperation = $TotalAdvanceOperation =  $TotalUnusedOperation = 0;
        $operations = [
            'core_operation' => [],
            'advance_operation' => [],
            'unused_operation' => [],
        ];
        // $UserWiseRecords = [];
        $operationUserWiseRecords = [];
        foreach ($data as $key => $query) {
            $TotalOperation++;
            $TotalRecords += $query->count();
            // $TotalUnusedOperation = $TotalUnusedOperation + ($query->count() > 0 ? 0 : 1);

            if(in_array($key,['style_costing','order_costing']))
            {
                $TotalAdvanceOperation++;
                $operations['advance_operation'][] = strtoupper(str_replace('_',' ',$key));
            }else{
                $TotalCoreOperation++;
                
                $operations['core_operation'][] = strtoupper(str_replace('_',' ',$key));
                
            }
            if($query->count() == 0)
                {
                    $TotalUnusedOperation++;
                    $operations['unused_operation'][] = strtoupper(str_replace('_',' ',$key));
                }
            // foreach ($query as $record) {
            //     $createdBy = $record->created_by;
            //     if (!isset($UserWiseRecords[$createdBy])) {
            //         $UserWiseRecords[$createdBy] = 0;
            //     }
            //     $UserWiseRecords[$createdBy]++;
            // }
            if(!isset($operationUserWiseRecords[$key]))
            {
                $opr_total_records = count($query);
                $operationUserWiseRecords[$key]['total_records'] = count($query);
                $operationUserWiseRecords[$key]['user_records'] = $query->groupBy('created_by')->map(function($item) use ($opr_total_records){
                    return $opr_total_records > 0 ? number_format(($item->count()/$opr_total_records)*100,2,'.','') : 0;
                })->all();
            }
        }
        // arsort($UserWiseRecords);

        $this->total_erp_records += $TotalRecords;
        return [
            'total_operation' => $TotalOperation,
            'total_unused_operation' => $TotalUnusedOperation,
            'total_core_operation' => $TotalCoreOperation,
            'total_advance_operation' => $TotalAdvanceOperation,
            'total_records' => $TotalRecords,
            'operations' => $operations,
            // 'user_records' => $UserWiseRecords,
            'user_records' => $operationUserWiseRecords,
            'usage_pct'    => 0,
            'bg' => '#00ACC1'
        ];
    }

    protected function commercial_data($dateRange)
    {
        $data = [
            'btb' => DB::table('mbmcomm.btb_master')->whereBetween('created_at',$dateRange)->whereNotNull('created_by')->select('id','created_by')->get(),
            'btb_amend' => DB::table('mbmcomm.btb_child')->where('amend_no','<>',0)->whereNotNull('created_by')->whereBetween('created_at',$dateRange)->select('id','created_by')->get(),
            'consignment' => DB::table('mbmcomm.import_master')->whereNotNull('created_by')->whereBetween('created_at',$dateRange)->select('id','created_by')->get(),
            'foc' => DB::table('mbmcomm.import_foc')->whereNotNull('created_by')->whereBetween('created_at',$dateRange)->select('id','created_by')->get(),
            'bill_of_entry' => DB::table('mbmcomm.bill_of_entries')->whereNotNull('created_by')->whereBetween('created_at',$dateRange)->select('id','created_by')->get(),
            'bank_acceptance' => DB::table('mbmcomm.cm_bank_acceptance_imp')->whereNotNull('created_by')->whereBetween('created_at',$dateRange)->select('id','created_by')->get(),
            'tt_rtgs' => DB::table('mbmcomm.cm_erq')->whereNotNull('created_by')->whereBetween('created_at',$dateRange)->select('id','created_by')->get(),
            'ud' => DB::table('mbmcomm.ud_master')->whereNotNull('created_by')->whereBetween('created_at',$dateRange)->select('id','created_by')->get(),
            'ud_amend' => DB::table('mbmcomm.ud_amend as ua')->join('mbmcomm.ud_master as um','ua.ud_master_id','um.id')->whereNotNull('created_by')->where('ua.amend_no','<>',0)->whereBetween('ua.created_at',$dateRange)->select('ua.id','um.created_by')->get(),
            'elc' => DB::table('mbmcomm.elc')->whereBetween('created_at',$dateRange)->whereNotNull('created_by')->select('id','created_by')->get(),
            'elc_amend' => DB::table('mbmcomm.elc_amends as ea')->join('mbmcomm.elc as e','ea.elc_id','e.id')->whereNotNull('created_by')->where('ea.amend_no','<>',0)->whereBetween('ea.created_at',$dateRange)->select('ea.id','e.created_by')->get(),
            'export_invoice' => DB::table('mbmcomm.export_master')->whereBetween('created_at',$dateRange)->whereNotNull('created_by')->select('id','created_by')->get(),
            'cif_cpt_certificate' => DB::table('mbmcomm.cif_cpt_master')->whereBetween('created_at',$dateRange)->whereNotNull('created_by')->select('id','created_by')->get(),
            'cnf_forwarding' => DB::table('mbmcomm.cf_forwarding')->whereBetween('created_at',$dateRange)->whereNotNull('created_by')->select('id','created_by')->get(),
            'shipping_documents' => DB::table('mbmcomm.export_shipping_documents')->whereBetween('created_at',$dateRange)->whereNotNull('created_by')->select('id','created_by')->get(),
            'bank_doc_submission' => DB::table('mbmcomm.bank_doc_submission')->whereBetween('created_at',$dateRange)->whereNotNull('created_by')->select('id','created_by')->get(),
            'vessel_booking' => DB::table('mbmcomm.cm_vessel_bookings')->whereBetween('created_at',$dateRange)->whereNotNull('created_by')->select('id','created_by')->get(),
            'payment_planning' => DB::table('mbmcomm.cm_export_payment_planning_master')->whereBetween('created_at',$dateRange)->whereNotNull('created_by')->select('id','created_by')->get(),
            'rtgs' => DB::table('mbmcomm.rtgs_master')->whereBetween('created_at',$dateRange)->whereNotNull('created_by')->select('id','created_by')->get(),
            'discounting' => DB::table('mbmcomm.cm_export_discounting_master')->whereBetween('created_at',$dateRange)->whereNotNull('created_by')->select('id','created_by')->get(),
            'apparel_payment_receive' => DB::table('mbmcomm.apparel_invoice_tracking')->whereNotNull('created_by')->whereBetween('created_at',$dateRange)->select('id','created_by')->get(),
            'apparel_payment_release' => DB::table('mbmcomm.apparel_payment_release')->whereNotNull('created_by')->whereBetween('created_at',$dateRange)->select('id','created_by')->get(),
            'bank_advice' => DB::table('mbmcomm.cm_bank_advice_master')->whereNotNull('created_by')->whereBetween('created_at',$dateRange)->select('id','created_by')->get(),
            'cash_incentive' => DB::table('mbmcomm.cm_cash_incentive_master')->whereNotNull('created_by')->whereBetween('created_at',$dateRange)->select('id','created_by')->get(),
            'bill' => DB::table('mbm_bt.bill_receive')->where('department_id',56)->whereBetween('created_at',$dateRange)->whereNotNull('created_by')->select('id','created_by')->get(),
        ];

        $TotalRecords = $TotalOperation = $TotalCoreOperation = $TotalAdvanceOperation = $TotalUnusedOperation = 0;
        $operations = [
            'core_operation' => [],
            'advance_operation' => [],
            'unused_operation' => [],
        ];
        // $UserWiseRecords = [];
        $operationUserWiseRecords = [];


        foreach ($data as $key => $query) {
            $TotalOperation++;
            $TotalCoreOperation++;
            $TotalRecords += $query->count();
            if($query->count() == 0)
            {
                $TotalUnusedOperation++;
                $operations['unused_operation'][] = strtoupper(str_replace('_',' ',$key));
            }
                
            $operations['core_operation'][] = strtoupper(str_replace('_',' ',$key));
            
            // $TotalUnusedOperation = $TotalUnusedOperation + ($query->count() > 0 ? 0 : 1);

            if(!isset($operationUserWiseRecords[$key]))
            {
                $opr_total_records = count($query);
                $operationUserWiseRecords[$key]['total_records'] = count($query);
                $operationUserWiseRecords[$key]['user_records'] = $query->groupBy('created_by')->map(function($item) use ($opr_total_records){
                    return $opr_total_records > 0 ? number_format(($item->count()/$opr_total_records)*100,2,'.','') : 0;
                })->all();
            }
        }
        // arsort($UserWiseRecords);

        $this->total_erp_records += $TotalRecords;
        return [
            'total_operation' => $TotalOperation,
            'total_unused_operation' => $TotalUnusedOperation,
            'total_core_operation' => $TotalCoreOperation,
            'total_advance_operation' => $TotalAdvanceOperation,
            'total_records' => $TotalRecords,
            'operations' => $operations,
            // 'user_records' => $UserWiseRecords,
            'user_records' => $operationUserWiseRecords,
            'usage_pct'    => 0,
            'bg' => '#91cc75'
        ];
    }

    protected function production_data($dateRange)
    {
        $data = [
            'cut_plan' => DB::table('mbm_production.cut_plan_master')->whereBetween('created_at',$dateRange)->whereNotNull('created_by')->select('id','created_by')->get(),
            'bundle_slips' => DB::table('mbm_production.bundle_cut_master')->whereBetween('created_at',$dateRange)->whereNotNull('created_by')->select('id','created_by')->get(),
            'laysheet' => DB::table('mbm_production.laysheet')->whereBetween('created_at',$dateRange)->whereNotNull('created_by')->select('id','created_by','status')->get(),
            'cut_complete' => DB::table('mbm_production.cut_complete')->whereBetween('created_at',$dateRange)->whereNotNull('created_by')->select('id','created_by')->get(),
            'requisition' => DB::table('mbm_store_inventory.st_requisition')->whereBetween('created_at',$dateRange)->whereNotNull('created_by')->select('id','created_by')->get(),
            'bulk_consumption' => DB::table('order_color_consumption')->whereBetween('created_at',$dateRange)->whereNotNull('created_by')->select('id','created_by')->get(),
            'challan' => DB::table('mbm_production.pr_challan_master')->whereBetween('created_at',$dateRange)->whereNotNull('created_by')->select('id','created_by')->get(),
            'line_target' => DB::table('pt_sewing_daily_line_targets')->whereBetween('created_at',$dateRange)->whereNotNull('created_by')->select('id','created_by')->get(),
        ];

        $TotalRecords = $TotalOperation = $TotalCoreOperation = $TotalAdvanceOperation = $TotalUnusedOperation =  0;
        $operations = [
            'core_operation' => [],
            'advance_operation' => [],
            'unused_operation' => [],
        ];
        // $UserWiseRecords = [];
        $operationUserWiseRecords = [];

        foreach ($data as $key => $query) {
            $TotalOperation++;
            $TotalRecords += $query->count();
            // $TotalUnusedOperation = $TotalUnusedOperation + ($query->count() > 0 ? 0 : 1);
            if(in_array($key,['bundle_slips','laysheet']))
            {
                $TotalAdvanceOperation++;
                $operations['advance_operation'][] = strtoupper(str_replace('_',' ',$key));
            }else{

                $TotalCoreOperation++;
                $operations['core_operation'][] = strtoupper(str_replace('_',' ',$key));
                
            }
             if($query->count() == 0)
                {
                    $TotalUnusedOperation++;
                    $operations['unused_operation'][] = strtoupper(str_replace('_',' ',$key));
                }
            // foreach ($query as $record) {
            //     $createdBy = $record->created_by;
            //     if (!isset($UserWiseRecords[$createdBy])) {
            //         $UserWiseRecords[$createdBy] = 0;
            //     }
            //     $UserWiseRecords[$createdBy]++;
            // }
            if(!isset($operationUserWiseRecords[$key]))
            {
                $opr_total_records = count($query);
                $operationUserWiseRecords[$key]['total_records'] = count($query);
                $operationUserWiseRecords[$key]['user_records'] = $query->groupBy('created_by')->map(function($item) use ($opr_total_records){
                    return $opr_total_records > 0 ? number_format(($item->count()/$opr_total_records)*100,2,'.','') : 0;
                })->all();
            }
        }
        // arsort($UserWiseRecords);

        $this->total_erp_records += $TotalRecords;
        return [
            'total_operation' => $TotalOperation,
            'total_unused_operation' => $TotalUnusedOperation,
            'total_core_operation' => $TotalCoreOperation,
            'total_advance_operation' => $TotalAdvanceOperation,
            'total_records' => $TotalRecords,
            'operations' => $operations,
            // 'user_records' => $UserWiseRecords,
            'user_records' => $operationUserWiseRecords,
            'usage_pct'    => 0,
            'bg' => '#fac858'
        ];
    }

    protected function store_data($dateRange)
    {
        $data = [
            'gate_in' => DB::table('mbm_store_inventory.gate_in')->whereBetween('created_at',$dateRange)->whereNotNull('received_by')->select('id','received_by as created_by')->get(),
            'inventory' => DB::table('mbm_store_inventory.st_inventory')->whereBetween('created_at',$dateRange)->whereNotNull('created_by')->select('id','created_by')->groupBy('inspection_id','created_by')->get(),
            'transfer_challan' => DB::table('mbm_store_inventory.transfer_challans')->whereBetween('created_at',$dateRange)->whereNotNull('created_by')->select('id','created_by')->get(),
            'fabric_inspection' => DB::table('mbm_store_inventory.inspection_results')
            ->whereBetween('created_at', $dateRange)->whereNotNull('created_by')
            ->select(DB::raw("DATE_FORMAT(created_at,'%Y-%m-%d') as date"),'created_by')
            ->groupByRaw("DATE_FORMAT(created_at,'%Y-%m-%d'), created_by")
            ->get(),
            'accessories_inspection' => DB::table('mbm_store_inventory.st_accessories_inspection')->whereBetween('inspection_date',$dateRange)->whereNotNull('inspected_by')->select('id','inspected_by')->groupBy('inspection_id','created_by')->get(),
            'issue' => DB::table('mbm_store_inventory.st_issue')->whereBetween('created_at',$dateRange)->whereNotNull('created_by')->select('id','created_by')->get(),
            'return' => DB::table('mbm_store_inventory.st_return')->whereBetween('created_at',$dateRange)->whereNotNull('created_by')->select('id','created_by')->get(),
            'bill' => DB::table('mbm_bt.bill_receive')->where('department_id',62)->whereBetween('created_at',$dateRange)->whereNotNull('created_by')->select('id','created_by')->get(),
        ];

        $TotalRecords = $TotalOperation = $TotalCoreOperation = $TotalAdvanceOperation = $TotalUnusedOperation = 0;
        $operations = [
            'core_operation' => [],
            'advance_operation' => [],
            'unused_operation' => [],
        ];
        // $UserWiseRecords = [];
        $operationUserWiseRecords = [];

        foreach ($data as $key => $query) {
            $TotalOperation++;
            $TotalRecords += $query->count();
            // $TotalUnusedOperation = $TotalUnusedOperation + ($query->count() > 0 ? 0 : 1);
            if(in_array($key,['fabric_inspection','accessories_inspection']))
            {
                $TotalAdvanceOperation++;
                $operations['advance_operation'][] = strtoupper(str_replace('_',' ',$key));
            }else{
                $TotalCoreOperation++;
                $operations['core_operation'][] = strtoupper(str_replace('_',' ',$key));
            }
            if($query->count() == 0)
            {
                $TotalUnusedOperation++;
                $operations['unused_operation'][] = strtoupper(str_replace('_',' ',$key));
            }
            // foreach ($query as $record) {
            //     $createdBy = $record->created_by;
            //     if (!isset($UserWiseRecords[$createdBy])) {
            //         $UserWiseRecords[$createdBy] = 0;
            //     }
            //     $UserWiseRecords[$createdBy]++;
            // }
            if(!isset($operationUserWiseRecords[$key]))
            {
                $opr_total_records = count($query);
                $operationUserWiseRecords[$key]['total_records'] = count($query);
                $operationUserWiseRecords[$key]['user_records'] = $query->groupBy('created_by')->map(function($item) use ($opr_total_records){
                    return $opr_total_records > 0 ? number_format(($item->count()/$opr_total_records)*100,2,'.','') : 0;
                })->all();
            }
        }
        // arsort($UserWiseRecords);

        $this->total_erp_records += $TotalRecords;
        return [
            'total_operation' => $TotalOperation,
            'total_unused_operation' => $TotalUnusedOperation,
            'total_core_operation' => $TotalCoreOperation,
            'total_advance_operation' => $TotalAdvanceOperation,
            'total_records' => $TotalRecords,
            'operations' => $operations,
            // 'user_records' => $UserWiseRecords,
            'user_records' => $operationUserWiseRecords,
            'usage_pct'    => 0,
            'bg' => '#ee6666'
        ];
    }

    protected function purchase_data($dateRange)
    {
        $data = [
            'requistion' => DB::table('pms.requisitions')->whereBetween('created_at',$dateRange)->whereNotNull('created_by')->select('id','created_by')->get(),
            'rfp' => DB::table('pms.request_proposals')->whereBetween('created_at',$dateRange)->whereNotNull('created_by')->select('id','created_by')->get(),
            'quotation' => DB::table('pms.quotations')->whereBetween('created_at',$dateRange)->whereNotNull('created_by')->select('id','created_by')->get(),
            'po' => DB::table('pms.purchase_orders')->whereBetween('created_at',$dateRange)->whereNotNull('created_by')->select('id','created_by')->get(),
            'po_amend' => DB::table('pms.purchase_order_amends')->whereBetween('created_at',$dateRange)->whereNotNull('created_by')->select('id','created_by')->get(),
            'gate_in' => DB::table('pms.goods_received_notes')->whereBetween('created_at',$dateRange)->whereNotNull('created_by')->select('id','created_by')->get(),
            'grn' => DB::table('pms.goods_received_notes')->whereBetween('grn_date',$dateRange)->whereNotNull('grn_by')->select('id','grn_by as created_by')->get(),
            'purchase_bill' => DB::table('pms.billing_master')->whereBetween('created_at',$dateRange)->whereNotNull('created_by')->select('id','created_by')->get(),
            'service_bill' => DB::table('mbm_bt.bill_receive')->where('department_id',72)->whereBetween('created_at',$dateRange)->whereNotNull('created_by')->select('id','created_by')->get(),
            'product' =>  DB::table('pms.products')->whereBetween('created_at',$dateRange)->whereNotNull('created_by')->select('id','created_by')->get(),
            'iou' =>  DB::table('pms.iou')->whereBetween('created_at',$dateRange)->whereNotNull('created_by')->select('id','created_by')->get(),
        ];

        $TotalRecords = $TotalOperation = $TotalCoreOperation = $TotalAdvanceOperation = $TotalUnusedOperation = 0;
        $operations = [
            'core_operation' => [],
            'advance_operation' => [],
            'unused_operation' => [],
        ];
        // $UserWiseRecords = [];
        $operationUserWiseRecords = [];

        foreach ($data as $key => $query) {
            $TotalOperation++;
            $TotalCoreOperation++;
            $TotalRecords += $query->count();
            // $TotalUnusedOperation = $TotalUnusedOperation + ($query->count() > 0 ? 0 : 1);
            if($query->count() == 0)
            {
                $TotalUnusedOperation++;
                $operations['unused_operation'][] = strtoupper(str_replace('_',' ',$key));
            }
            $operations['core_operation'][] = strtoupper(str_replace('_',' ',$key));
            
            // foreach ($query as $record) {
            //     $createdBy = $record->created_by;
            //     if (!isset($UserWiseRecords[$createdBy])) {
            //         $UserWiseRecords[$createdBy] = 0;
            //     }
            //     $UserWiseRecords[$createdBy]++;
            // }
            if(!isset($operationUserWiseRecords[$key]))
            {
                $opr_total_records = count($query);
                $operationUserWiseRecords[$key]['total_records'] = count($query);
                $operationUserWiseRecords[$key]['user_records'] = $query->groupBy('created_by')->map(function($item) use ($opr_total_records){
                    return $opr_total_records > 0 ? number_format(($item->count()/$opr_total_records)*100,2,'.','') : 0;
                })->all();
            }
        }
        // arsort($UserWiseRecords);

        $this->total_erp_records += $TotalRecords;
        return [
            'total_operation' => $TotalOperation,
            'total_unused_operation' => $TotalUnusedOperation,
            'total_core_operation' => $TotalCoreOperation,
            'total_advance_operation' => $TotalAdvanceOperation,
            'total_records' => $TotalRecords,
            'operations' => $operations,
            // 'user_records' => $UserWiseRecords,
            'user_records' => $operationUserWiseRecords,
            'usage_pct'    => 0,
            'bg' => '#73c0de'
        ];
    }

    protected function finance_data($dateRange)
    {
        $data = [
            'entries' => DB::table('pms.entries')->whereBetween('created_at',$dateRange)->whereNotNull('created_by')->select('id','created_by')->get(),
            'lease' => DB::table('pms.lease')->whereBetween('created_at',$dateRange)->whereNotNull('created_by')->select('id','created_by')->get(),
            'fdr' => DB::table('pms.fdr')->whereBetween('created_at',$dateRange)->whereNotNull('created_by')->select('id','created_by')->get(),
            'loan' => DB::table('pms.loans')->whereBetween('created_at',$dateRange)->whereNotNull('created_by')->select('id','created_by')->get(),
            'bank_accounts' => DB::table('pms.bank_accounts')->whereBetween('created_at',$dateRange)->whereNotNull('created_by')->select('id','created_by')->get(),
            'cheque_register' => DB::table('pms.cheque_registers')->whereBetween('created_at',$dateRange)->whereNotNull('created_by')->select('id','created_by')->get(),
            'cheque_books' => DB::table('pms.cheque_books')->whereBetween('created_at',$dateRange)->whereNotNull('created_by')->select('id','created_by')->get(),
            'service_bill' => DB::table('mr_common_approval')->whereIn('permission',['Cost and Freight Bill Finance Reviewer','Bill Approval Finance Reviewer','Cost and Freight Bill Finance','Bill Approval Finance','Cost and Freight Bill Settlement','Bill Approval Settlement','Courier Document Finance Settlement','Sub Contract Bill Finance Head'])->whereBetween('updated_at',$dateRange)->whereNotNull('causer_id')->select('id','causer_id as created_by')->get(),
            'purchase_bill' => DB::table('pms.billing_master')->whereBetween('updated_at',$dateRange)->whereNotNull('settled_by')->select('id','settled_by as created_by')->get(),
            'service_bill_audit' => DB::table('mr_common_approval')->whereIn('permission',['Cost and Freight Bill Audit','Bill Approval Audit','Cost and Freight Bill Audit Head',
                                'Bill Approval Audit Head','TT RTGS Audit Head','TT RTGS Audit','Courier Document Audit'])->whereBetween('updated_at',$dateRange)->whereNotNull('causer_id')->select('id','causer_id as created_by')->get(),
            'purchase_bill_audit' => DB::table('pms.billing_master')->whereBetween('audit_date',$dateRange)->whereNotNull('audited_by')->select('id','audited_by as created_by')->get(),
            'iou_approve' => DB::table('pms.iou')->whereBetween('approved_date',$dateRange)->whereNotNull('approved_by')->select('id','approved_by as created_by')->get(),
            'iou_paid' => DB::table('pms.iou')->whereBetween('paid_date',$dateRange)->whereNotNull('paid_by')->select('id','paid_by as created_by')->get(),
        ];

        $TotalRecords = $TotalOperation = $TotalCoreOperation = $TotalAdvanceOperation = $TotalUnusedOperation = 0;
        $operations = [
            'core_operation' => [],
            'advance_operation' => [],
            'unused_operation' => [],
        ];
        // $UserWiseRecords = [];
        $operationUserWiseRecords = [];

        foreach ($data as $key => $query) {
            if(!in_array($key,['service_bill_audit','purchase_bill_audit','iou_paid']))
            {
                $TotalOperation++;
                $TotalCoreOperation++;
                // $TotalUnusedOperation = $TotalUnusedOperation + ($query->count() > 0 ? 0 : 1);
                 if($query->count() == 0)
                {
                    $TotalUnusedOperation++;
                    $operations['unused_operation'][] = strtoupper(str_replace('_',' ',$key));
                }
                $operations['core_operation'][] = strtoupper(str_replace('_',' ',$key));
                
                
            }
            $TotalRecords += $query->count();
            // foreach ($query as $record) {
            //     $createdBy = $record->created_by;
            //     if (!isset($UserWiseRecords[$createdBy])) {
            //         $UserWiseRecords[$createdBy] = 0;
            //     }
            //     $UserWiseRecords[$createdBy]++;
            // }
            if(!isset($operationUserWiseRecords[$key]))
            {
                $opr_total_records = count($query);
                $operationUserWiseRecords[$key]['total_records'] = count($query);
                $operationUserWiseRecords[$key]['user_records'] = $query->groupBy('created_by')->map(function($item) use ($opr_total_records){
                    return $opr_total_records > 0 ? number_format(($item->count()/$opr_total_records)*100,2,'.','') : 0;
                })->all();
            }
        }
        // arsort($UserWiseRecords);

        $this->total_erp_records += $TotalRecords;
        return [
            'total_operation' => $TotalOperation,
            'total_unused_operation' => $TotalUnusedOperation,
            'total_core_operation' => $TotalCoreOperation,
            'total_advance_operation' => $TotalAdvanceOperation,
            'total_records' => $TotalRecords,
            'operations' => $operations,
            // 'user_records' => $UserWiseRecords,
            'user_records' => $operationUserWiseRecords,
            'usage_pct'    => 0,
            'bg' => '#9a60b4'
        ];
    }

    protected function ie_data($dateRange)
    {
        $data = [
            'skill_matrix' => DB::table('mbm_ie.skill_matrix_master')->whereBetween('created_at',$dateRange)->whereNotNull('created_by')->select('id','created_by')->get(),
            'machine_library' => DB::table('mbm_ie.machine_library')->whereBetween('created_at',$dateRange)->whereNotNull('created_by')->select('id','created_by')->get(),
            'operation_library' => DB::table('mbm_ie.operation_list')->whereBetween('created_at',$dateRange)->whereNotNull('created_by')->select('id','created_by')->get(),
            'man_power_requirements' => DB::table('mbm_ie.man_power_requirements')->whereBetween('created_at',$dateRange)->whereNotNull('created_by')->select('id','created_by')->get(),
            'thread_consumption' => DB::table('thread_style_wise_suppliers')->whereBetween('created_at',$dateRange)->whereNotNull('created_by')->select('id','created_by')->get(),
        ];

        $TotalRecords = $TotalOperation = $TotalCoreOperation = $TotalAdvanceOperation = $TotalUnusedOperation =  0;
        $operations = [
            'core_operation' => [],
            'advance_operation' => [],
            'unused_operation' => [],
        ];
        // $UserWiseRecords = [];
        $operationUserWiseRecords = [];

        foreach ($data as $key => $query) {
            $TotalOperation++;
            $TotalCoreOperation++;
            $TotalRecords += $query->count();
            // $TotalUnusedOperation = $TotalUnusedOperation + ($query->count() > 0 ? 0 : 1);
             if($query->count() == 0)
            {
                $TotalUnusedOperation++;
                $operations['unused_operation'][] = strtoupper(str_replace('_',' ',$key));
            }
            $operations['core_operation'][] = strtoupper(str_replace('_',' ',$key));
            
            // foreach ($query as $record) {
            //     $createdBy = $record->created_by;
            //     if (!isset($UserWiseRecords[$createdBy])) {
            //         $UserWiseRecords[$createdBy] = 0;
            //     }
            //     $UserWiseRecords[$createdBy]++;
            // }
            if(!isset($operationUserWiseRecords[$key]))
            {
                $opr_total_records = count($query);
                $operationUserWiseRecords[$key]['total_records'] = count($query);
                $operationUserWiseRecords[$key]['user_records'] = $query->groupBy('created_by')->map(function($item) use ($opr_total_records){
                    return $opr_total_records > 0 ? number_format(($item->count()/$opr_total_records)*100,2,'.','') : 0;
                })->all();
            }
        }
        // arsort($UserWiseRecords);

        $this->total_erp_records += $TotalRecords;
        return [
            'total_operation' => $TotalOperation,
            'total_unused_operation' => $TotalUnusedOperation,
            'total_core_operation' => $TotalCoreOperation,
            'total_advance_operation' => $TotalAdvanceOperation,
            'total_records' => $TotalRecords,
            'operations' => $operations,
            // 'user_records' => $UserWiseRecords,
            'user_records' => $operationUserWiseRecords,
            'usage_pct'    => 0,
            'bg' => '#fc8452'
        ];
    }

    private function erp_users()
    {
        return DB::table('users as u')
        ->join('hr_as_basic_info as b','u.associate_id','b.associate_id')
        ->join('hr_unit as h','b.as_unit_id','h.hr_unit_id')
        ->select('u.id','u.name','u.associate_id','b.as_department_id','b.as_designation_id','b.as_pic','h.hr_unit_short_name as unit','h.hr_unit_id as unit_id')
        // ->where('b.as_status',1)
        ->orderBy('u.id','asc')
        ->get()->keyBy('id');

    }
}
