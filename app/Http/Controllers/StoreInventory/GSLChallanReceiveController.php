<?php
namespace App\Http\Controllers\StoreInventory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\StoreInventory\GateIn;
use App\Models\StoreInventory\GSLChallan;
use App\Models\StoreInventory\StInventory;
use App\Models\StoreInventory\FabricColorRoll;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
use App\Models\StoreInventory\StStocks;

class GSLChallanReceiveController extends Controller
{
    public function index()
    {

        if(!auth()->user()->can("GSL Challan Receive")) {
           return $this->backWithError('Unauthorized');
        }
        return view('store_inventory.gsl-challan-receive.index');
    }

     public function dataTable(Request $request)
    {
        $user_unit_id = auth()->user()->employee->as_unit_id;
        $os_unit_id = $user_unit_id == 1 ? 19 : ($user_unit_id == 3 ? 20 : 2);
        $query = DB::table('mbm_store_inventory.gsl_challans as gc')
        ->leftJoin('mbm_os.os_units as ou','gc.os_unit_id','ou.id')
        ->leftJoin('hr_unit as unit','gc.user_unit_id','unit.hr_unit_id')
        ->leftJoin('users as u','gc.created_by','u.id')
        ->leftJoin('users as ru','gc.receive_by','ru.id')
        ->selectRaw("gc.id,gc.os_unit_id,gc.challan_no,gc.challan_date,gc.receive_date,
        DATE_FORMAT(gc.challan_date,'%d-%b-%Y %h:%i %p') as challan_datetime,
        DATE_FORMAT(gc.receive_date,'%d-%b-%Y %h:%i %p') as receive_datetime,
        gc.driver_name,gc.contact,gc.vehicle_no,gc.order_code,gc.style_no,
        gc.total_rolls,gc.total_roll_qty,gc.created_by as creator_id,ou.shortcode as receive_unit,gc.receive_status,u.name as created_by,u.associate_id,gc.receive_by,
        ru.name as receive_by_name,ru.associate_id as receive_associate_id,unit.hr_unit_short_name as transfer_unit")
        ->when(!auth()->user()->hasRole("Super Admin") && !auth()->user()->hasRole("Top Management"),function($q) use ($os_unit_id){
            $q->where('gc.os_unit_id',$os_unit_id);
        })
        ->when(auth()->user()->hasRole("Super Admin") || auth()->user()->hasRole("Top Management"),function($q){
            $q->whereIn('gc.os_unit_id',[19,20,21]);//19=MBM,20=AQL,21=GSL
        })
        ->when($request->filled('search'), function ($q) use ($request) {
            $searchValue = "%{$request->search}%";
            $q->where(function ($q) use ($searchValue) {
                $q->where('gc.challan_no', 'like', $searchValue)
                ->orWhere('gc.total_rolls', 'like', $searchValue)
                ->orWhere('gc.total_roll_qty', 'like', $searchValue);
            });
        })
        ->when(isset($request->os_unit_id) && !empty($request->os_unit_id), function ($q) use ($request) {
            $q->where('gc.os_unit_id',$request->os_unit_id);
        })
        ->when(isset($request->challan_no) && !empty($request->challan_no), function ($q) use ($request) {
            $q->where('gc.challan_no',$request->challan_no);
        })
        ->when(isset($request->receive_status) && !empty($request->receive_status), function ($q) use ($request) {
            $q->where('gc.receive_status',$request->receive_status);
        })
        ->when(isset($request->total_roll) && !empty($request->total_roll), function ($q) use ($request) {
            $q->where('gc.total_rolls', 'like', "%".$request->total_roll."%");
        })
        ->when(isset($request->total_roll_qty) && !empty($request->total_roll_qty), function ($q) use ($request) {
            $q->where('gc.total_roll_qty', 'like', "%".$request->total_roll_qty."%");
        })
        ->when(isset($request->vehicle_no) && !empty($request->vehicle_no), function ($q) use ($request) {
            $q->where('gc.vehicle_no', 'like', "%".$request->vehicle_no."%");
        })
        ->when(isset($request->from_date) && !empty($request->from_date) && isset($request->to_date) && !empty($request->to_date), function ($q) use ($request) {
            $q->whereBetween('gc.challan_date',[$request->from_date,$request->to_date]);
        })
        ->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request) {
            $q->orderBy($request->get('orderBy'), $request->get('orderDir'));
        })
        ->when(!$request->filled('orderBy') && !$request->filled('orderDir'), function ($q) {
            $q->orderByDesc('gc.id');
        });

        $per_page = ($request->per_page === 'All')
            ? max($query->count(), 1)
            : $request->per_page;

        $results = $query->paginate($per_page);

        return new QueryBuilderBaseDataTableCollection($results);
    }

    public function store(Request $request)
    {
        $data['status'] = 'error';
        $data['message'] = 'Failed to receive challan';
        DB::beginTransaction();
        try {
            list($challan_id, $receive_by, $receive_date, $receive_status) = [$request->id, auth()->user()->id, date('Y-m-d H:i:s'), 2];//2=Received
            $challanMaster = GSLChallan::findOrFail($challan_id);
            $challanMaster->receive_by = $receive_by;
            $challanMaster->receive_date = $receive_date;
            $challanMaster->receive_status = $receive_status;
            if($challanMaster->save())
            {
                $user_unit_id = auth()->user()->employee->as_unit_id;
                $gate_in_code = date('ymdHis') . substr(number_format(time() * rand(), 0, '', ''), 0, 3);
                $challaDate  =date('Y-m-d',strtotime($challanMaster->challan_date));
                $gateIn = GateIn::create([
                    'challan_no' => $challanMaster->challan_no,
                    'gate_in_code' => $gate_in_code,
                    'import_master_id' => null,
                    'mr_cat_id' => 1,
                    'direct_status' => 2,
                    'status' => 2,
                    'mr_supplier_id' => $challanMaster->user_unti_id,
                    'mr_buyer_b_id' => 186, //GSL
                    'unit_id' => $user_unit_id,
                    'receiver_unit_id' => $user_unit_id,
                    'package' => $challanMaster->total_rolls,
                    'inv_no' => $challanMaster->challan_no,
                    'inv_date' => $challaDate,
                    'delivery' => $challaDate,
                    'pkg_uom_id' => 14, //Roll
                    'total_receive_qty' => $challanMaster->total_roll_qty,
                    'total_roll_qty' => $challanMaster->total_roll_qty,
                    'receive_date' => date('Y-m-d',strtotime($receive_date)),
                    'received_by' => $receive_by,
                    'packing_status' => 2,
                    'package_status' => 2,
                    'color_source' => 2,
                    'gi_type' => 2,//Package Wise
                ]);
                $challanRolls = DB::table('mbm_store_inventory.gsl_challan_rolls as gcr')
                ->leftJoin('mbm_store_inventory.st_inventory as si', 'gcr.st_inv_id', '=', 'si.id')
                ->leftJoin('mbm_os.os_orders as os', 'gcr.os_order_id', '=', 'os.id')
                ->where('gcr.gc_id', $challan_id)
                ->selectRaw("gcr.os_order_id,gcr.fcr_id,gcr.st_inv_id,gcr.final_order_id,gcr.final_clr_id,si.roll_stage,gcr.transfer_qty,os.order_qty,CONCAT(gcr.final_order_id, '_', gcr.final_clr_id) as final_order_clr_id")
                ->get();

                $order_clr_groped = $challanRolls->where('st_inv_id','>',0)->groupBy('final_order_clr_id')->map(function ($group) {
                    return [
                        'os_order_id' => $group->first()->os_order_id,
                        'order_qty' => $group->first()->order_qty,
                        'final_order_id' => $group->first()->final_order_id,
                        'final_clr_id' => $group->first()->final_clr_id,
                        'inv_stage_qty' => $group->where('roll_stage',1)->sum('transfer_qty'),
                        'stock_stage_qty' => $group->where('roll_stage',2)->sum('transfer_qty')
                    ];
                });
                foreach ($challanRolls as $roll) {
                    FabricColorRoll::findOrFail($roll->fcr_id)->update(['gi_id'=>$gateIn->id,'unit_id' => $user_unit_id,'os_order_id' => $roll->os_order_id,'bin_id' => null]);
                    if($roll->st_inv_id)
                    {
                        $inv = StInventory::findOrFail($roll->st_inv_id);
                        if($inv){
                            $inv->update(['unit_id' => $user_unit_id,'remaining_qty' => $inv->qty,'buyer_id' => 186,'gate_in_id' => $gateIn->id,'os_order_id' => $roll->os_order_id]);
                        }
                    }
                }
                if(count($order_clr_groped) > 0)
                {
                    foreach ($order_clr_groped as $group) {
                        $oldStockData = StStocks::where([['order_id', $group['final_order_id']],['clr_id', $group['final_clr_id']]])->first();

                        if($oldStockData)
                        {
                            $oldStockData->qty -= $group['inv_stage_qty'];
                            $oldStockData->stock -= $group['stock_stage_qty'];
                            $oldStockData->save();

                            $newStockData = StStocks::where([['os_order_id', $group['os_order_id']],['clr_id', $group['final_clr_id']]])->first();
                            if($newStockData)
                            {
                                $newStockData->qty += $group['inv_stage_qty'];
                                $newStockData->stock += $group['stock_stage_qty'];
                                $newStockData->receive_qty += ($group['inv_stage_qty'] + $group['stock_stage_qty']);
                                $newStockData->save();
                            }else{
                                StStocks::create([
                                    'os_order_id' => $group['os_order_id'],
                                    'order_id' => $group['final_order_id'],
                                    'clr_id' => $group['final_clr_id'],
                                    'qty' => $group['inv_stage_qty'],
                                    'stock' => $group['stock_stage_qty'],
                                    'receive_qty' => ($group['inv_stage_qty'] + $group['stock_stage_qty']),
                                    'unit_id' => $user_unit_id,
                                    'item_id' => $oldStockData->item_id,
                                    'art_id' => $oldStockData->art_id,
                                    'garment_qty' => $oldStockData->garment_qty,
                                    'pi_consumption' => $oldStockData->pi_consumption,
                                    'uom_id' => $oldStockData->uom_id,
                                    'item_type' => $oldStockData->item_type,
                                    'bom_id' => $oldStockData->bom_id,
                                    'order_qty' => $group['order_qty'],
                                ]);
                            }
                        }
                    }
                }
                $data['status'] = 'success';
                $data['message'] = 'Challan received successfully';
            }
            DB::commit();
        }catch (\Exception $e) {
            DB::rollBack();
            $data['message'] = 'Error: ' . $e->getMessage();
        }

        return response()->json($data);

    }

}
