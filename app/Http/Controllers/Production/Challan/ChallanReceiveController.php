<?php

namespace App\Http\Controllers\Production\Challan;

use Validator;
use App\Models\Hr\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Rap2hpoutre\FastExcel\FastExcel;
use App\Services\Finance\FinanceService;
use App\Models\Production\DailyProduction;
use App\Exceptions\UserDisplayableException;
use App\Models\BillTracking\TrackingBooking;
use App\Models\Production\PrChallanWashColor;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
use App\Models\Merch\OrderEntry;

class ChallanReceiveController extends Controller
{

    public function index()
    {
        if(auth()->user()->hasRole('Super Admin') || auth()->user()->hasRole('Developer') || auth()->user()->canany(['Challan Receive Edit']))
        {
            $data['edit'] = true;
        }
        if(auth()->user()->hasRole('Super Admin') || auth()->user()->hasRole('Developer') || auth()->user()->canany(['Challan Receive View']))
        {
            $data['view'] = true;
        }
        $data['units'] = Unit::where('hr_unit_id','<>',5)->select('hr_unit_short_name','hr_unit_id')->get();
        return view('production.challan.receive-list', compact('data'));
    }

    public function dataTable(Request $request)
    {
        $query = DB::table('mbm_production.pr_challan_master as pcm')
            ->leftJoin('hr_unit as u','pcm.unit_id','u.hr_unit_id')
            ->leftJoin('hr_unit as h','pcm.to_unit_id','h.hr_unit_id')
            ->leftJoin('users as us','pcm.created_by','us.id')
            ->select('pcm.*','u.hr_unit_short_name as from_name','h.hr_unit_short_name as to_unit','us.name as sender',
            DB::raw('(SELECT SUM(cg.shift_qty) FROM mbm_production.pr_challan_child_general as cg WHERE cg.pr_challan_master_id=pcm.id) as shift_qty'))
            ->when($request->filled('challan_no'), function ($q) use ($request) {
                $q->where('pcm.challan_no', 'like', "%{$request->challan_no}%");
            })
            ->when($request->filled('from_unit'), function ($q) use ($request) {
                $q->where('pcm.unit_id',$request->from_unit);
            })
            ->when($request->filled('to_unit'), function ($q) use ($request) {
                $q->where('pcm.to_unit_id', $request->to_unit);
            })
            ->when($request->filled('challan_type_name'), function ($q) use ($request) {
                $q->where('pcm.challan_type', $request->challan_type_name);
            })
            ->when($request->filled('from_date') && $request->filled('to_date'), function ($q) use ($request) {
                $q->whereBetween('pcm.challan_date', [$request->from_date,$request->to_date]);
            })
            ->when($request->filled('search'), function ($q) use ($request) {
                $q->where(function ($o) use ($request) {
                    $o->where('pcm.challan_no', 'like', "%{$request->search}%")
                    ->orWhere('u.hr_unit_short_name', 'like', "%{$request->search}%")
                    ->orWhere('h.hr_unit_short_name', 'like', "%{$request->search}%");
                });
            })
            ->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request) {
                $q->orderBy($request->get('orderBy'), $request->get('orderDir'));
            })
            ->when(!$request->filled('orderBy') && !$request->filled('orderDir'), function ($q) use ($request) {
                $q->orderByDesc('id');
            })
            ->whereIn('pcm.challan_type',[2,4,5])
            ->whereIn('pcm.to_unit_id',collect(unit_by_id())->pluck('hr_unit_id')->all());

        if($request->excel == true || $request->csv == true){
            if($request->excel == 'true'){
                $filename = 'challan-receive-report.xlsx';
            }else if($request->csv == 'true'){
                $filename = 'challan-receive-report.csv';
            }
            $exportedFilePath = (new FastExcel($query->get()))->export($filename, function($row) {
                return [
                    'Challan No.' => $row->challan_no,
                    'Challan Date' => $row->challan_date,
                    'From Unit' => $row->from_name,
                    'To Unit' => $row->to_unit,
                    'Total Qty' => $row->shift_qty,
                    'Challan Type' => $row->challan_type == 2 ? 'Wash' : ($row->challan_type == 4 ? 'Rewash' : 'GSL Production'),
                    'Send By' => $row->sender,

                ];
            });
            $explodedPath = explode('/', $exportedFilePath);
            $fileName = $explodedPath[count($explodedPath) - 1];
            return response()->json(['download' => config('app.url').$fileName]);
        }

        if ($request->per_page == 'All' && $query->count() > 0) {
            $per_page = $query->count();
        } else if ($request->per_page == 'All' && $query->count() == 0) {
            $per_page = 1;
        } else {
            $per_page = $request->per_page;
        }

        $query = $query->paginate($per_page);

        return new QueryBuilderBaseDataTableCollection($query);
    }

    public function store(Request $request)
    {
        $data['status'] = 'error';
        try {
            $update = DB::table('mbm_production.pr_challan_master')->where('id',$request->master_data['id'])
            ->update(['receive_status'=>1,'received_by' => auth()->user()->id,
            'received_time'=>date('Y-m-d H:i:s')]);
            $challanMaster = DB::table('mbm_production.pr_challan_master')->where('id',$request->master_data['id'])->first();
            if(count($request->wash_colors) > 0)
            {
                foreach ($request->wash_colors as $value) {
                    $wc = PrChallanWashColor::findOrFail($value['id']);
                    $wc->received_qty = $value['received_qty'];
                    $wc->save();

                    $order = OrderEntry::where('order_id',$wc->order_id)->first();
                    $order->wash_receive_qty = ($order->wash_receive_qty ?? 0) + $value['received_qty'];
                    $order->save();
                }
            }
            $line_target = DB::table('pt_sewing_daily_line_targets')->where([
                'hr_unit_id' => $request->master_data['to_unit_id'],
                'production_date' => $challanMaster->challan_date,
                'opr_id' => 9 //9=Wash
            ])->first();

            if(!$line_target)
            {
                $line_floor = unit_wise_wash_line_floor();
                $line_target_id = DB::table('pt_sewing_daily_line_targets')->insertGetId([
                    'hr_unit_id' => $request->master_data['to_unit_id'],
                    'hr_floor_id' => $line_floor[$request->master_data['to_unit_id']]['hr_line_floor_id'],
                    'hr_line_id' => $line_floor[$request->master_data['to_unit_id']]['hr_line_id'],
                    'production_date' => $challanMaster->challan_date,
                    'hour' => 0,
                    'target_qty' => 0,
                    'number_worker' => 0,
                    'plan_target' => 0,
                    'monthly_target' => 0,
                    'created_by' => auth()->user()->id,
                    'updated_by' => auth()->user()->id,
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s'),
                    'opr_id' => 9,
                    'act_hour' => 0,
                    'act_worker' => 0,
                    'line_Style_smv' => 0,
                    'allocated_qty' => 0,
                     'temp_target_qty' => 0,
                     'total_man_hrs' => 0,
                ]);
            }else{
                $line_target_id = $line_target->id;
            }
            $total_challan_qty = 0;
            $total_production_qty = 0;

            foreach ($request->child_general_data as $item) {
                $total_challan_qty += $item['shift_qty'] ?? 0;
                // if($challanMaster->challan_type == 4)
                // {
                //     $dproduction = DailyProduction::where([
                //         'pt_daily_line_target_id' => $line_target_id,
                //         'prod_unit_id' => $request->master_data['to_unit_id'],
                //         'stl_id' => $item['stl_id'],
                //         'order_id' => $item['order_id'],
                //         'mr_operation_type_id' => 9,
                //         'po_id' => $item['po_id'],
                //         'clr_id' => $item['clr_id'],
                //         'status' => in_array($request->master_data['to_unit_id'],[8,17]) ? 'In' : 'Out',
                //         'prod_date' => $challanMaster->challan_date,
                //         'rewash_status' => 1,
                //     ])->first();
                // }else{
                    $dproduction = DailyProduction::where([
                        'pt_daily_line_target_id' => $line_target_id,
                        'prod_unit_id' => $request->master_data['to_unit_id'],
                        'stl_id' => $item['stl_id'],
                        'order_id' => $item['order_id'],
                        'mr_operation_type_id' => 9,
                        'po_id' => $item['po_id'],
                        'clr_id' => $item['clr_id'],
                        'status' => in_array($request->master_data['to_unit_id'],[8,17]) ? 'In' : 'Out',
                        'prod_date' => $challanMaster->challan_date
                    ])->first();
                // }


                if($dproduction)
                {
                    $newProdQty = $dproduction->prod_qty + ($item['shift_qty'] ?? 0);
                    $newRewashQty = $challanMaster->challan_type == 4 ? (($dproduction->rewash_qty ?? 0) + ($item['shift_qty'] ?? 0)) : ($dproduction->rewash_qty ?? 0);
                    $result = $dproduction->update(['prod_qty' => $newProdQty,'rewash_qty' => $newRewashQty]);
                    if($result)
                    {
                        $total_production_qty += $item['shift_qty'] ?? 0;
                    }
                }else{
                    $clr = explode(' | ',$item['clr_name']);
                    $clr_name = count($clr) > 0 ? $clr[0] : null;
                    $daily_production = [
                        'pt_daily_line_target_id' => $line_target_id,
                        'hr_unit_id' => $item['unit_id'],
                        'wash_send_unit_id' => $request->master_data['unit_id'],
                        'stl_id' => $item['stl_id'],
                        'order_id' => $item['order_id'],
                        'mr_operation_type_id' => 9,
                        'po_id' => $item['po_id'],
                        'clr_id' => $item['clr_id'],
                        'clr_qty' => $item['po_qty'],
                        'prod_qty' => $item['shift_qty'],
                        'defect_qty' => 0,
                        'reject_qty' => 0,
                        'status' => in_array($request->master_data['to_unit_id'],[8,17]) ? 'In' : 'Out',
                        'created_by' => auth()->user()->id,
                        'created_at' => date('Y-m-d H:i:s'),
                        'prod_date' => $challanMaster->challan_date,
                        'prod_unit_id' => $request->master_data['to_unit_id'],
                        'total_plan_target' => 0,
                        'rewash_status' => $challanMaster->challan_type == 4 ? 1 : 0,
                        'rewash_qty' => $challanMaster->challan_type == 4 ? $item['shift_qty'] : 0,
                        'e_stl_no' => $item['stl_no'],
                        'e_order_code' => $item['order_code'],
                        'e_po_no' => $item['po_no'],
                        'e_clr_name' => $clr_name
                    ];

                    $result = DB::table('daily_productions')->insert($daily_production);
                    if($result)
                    {
                        $total_production_qty += $item['shift_qty'] ?? 0;
                    }
                }
                DB::table('mbm_production.pr_challan_child_general')->where('id',$item['id'])->update(['received_qty'=>$item['shift_qty']]);
            }
            if($total_challan_qty != $total_production_qty)
            {
                DB::rollback();
                $data['message'] = 'Challan received qty and production qty mismatch!';
                return response()->json($data);
            }
            if ($update) {

                $data['status'] = 'success';
                $data['message'] = 'Received successfully';
            }else{
                $data['message'] = "Failed to receive";
            }

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

}
