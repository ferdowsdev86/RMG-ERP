<?php

namespace App\Http\Controllers\StoreInventory;

use Validator;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Maatwebsite\Excel\Facades\Excel;
use App\Services\Common\CommonService;
use App\Models\StoreInventory\StStocks;
use App\Packages\QueryExtra\QueryExtra;
use App\Models\StoreInventory\StInventory;
use App\Exports\StoreInventory\CommonExport;
use App\Http\Resources\StoreInventory\FabriFinalInventoryDataTableCollection;

class FinalInventoryController extends Controller
{
    protected $commService;

    public function __construct(CommonService $commService)
    {
        $this->commService = $commService;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response | \Illuminate\Contracts\View\Factory | \Illuminate\View\View
     */
    public function index()
    {
        $data['buyer_list'] = buyer_by_id();
        $data['sup_list'] = supplier_by_id();
        $data['color_list'] = material_color_by_id();

        return view('store_inventory.final_inventory',compact('data'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $input = $request->all();
        // dd($input);
        $data['type'] = 'error';
        // dd($input);
        $validator = Validator::make($request->all(), [
            "ware_house_id" => "required",
            "bin_id" => "required",
        ]);

        if ($validator->fails()) {
             foreach ($validator->errors()->all() as $message) {
                 $data["message"][] = $message;
             }
             return $data;
        }

        DB::beginTransaction();

        try {
            $unit_id = DB::table('mbm_store_inventory.st_warehouse')->where('id', $input['ware_house_id'])->pluck('unit_id')->first();

            $articleQuery = DB::table("mbm_store_inventory.st_inspection_fabric as f")
                            ->select("gid.art_id")
                            ->leftJoin("mbm_store_inventory.gate_in_details as gid", "gid.id", "f.gi_child_id")
                            ->where('inspection_id', $input['inspection_id'])
                            ->where('roll_no', $input['roll_no'])->first();

            $articleId = isset($articleQuery->art_id) ? $articleQuery->art_id : null;

            $current_st_inventory = StInventory::where('item_inspection_id', $input['item_inspection_id'])
                                                ->where('inspection_type','Fabric')
                                                ->first();
            $prev_stock_qty = 0;

            $current_stock_data = StStocks::where('order_id',$input['order_id'])
                                            ->where('item_id',$input['item_id'])
                                            ->where('clr_id',$input['clr_id'])
                                            ->where('art_id', $articleId)
                                            ->where('unit_id', $unit_id)
                                            ->first();

            if($current_stock_data != null) {
                $prev_stock_qty = $current_stock_data['qty'];
            }

            $order_info = DB::table('mr_order_entry')->where('order_id', $input['order_id'])->first();
            $garment_qty = $order_info->order_qty;

            if($input['cm_pi_details_id'] == null) {
                $getGid = DB::table('mbm_store_inventory.gate_in_details as gd')
                            ->select('gd.id', 'gd.cm_pi_details_id', 'gd.pi_id')
                            ->where('gd.id', $input['gate_in_details_id'])
                            ->first();

                if($getGid == null || $getGid->pi_id == null) {
                    $data["message"] = "PI Info not found!, Please contact IT Team";

                    return $data;
                }

                if($getGid->cm_pi_details_id == null) {
                    $getPi = DB::table('cm_pi_details')
                                ->select('id as pi_details_id', 'pi_qty', 'pi_value')
                                ->where('pi_id', $getGid->pi_id)
                                ->first();

                    DB::table('mbm_store_inventory.gate_in_details')
                        ->where('id', $getGid->id)
                        ->update(['cm_pi_details_id'=>$getPi->pi_details_id]);

                    $input['cm_pi_details_id'] = $getPi->pi_details_id;
                } else {
                    $input['cm_pi_details_id'] = $getGid->cm_pi_details_id;
                }
            }

            $pi_details_info = DB::table('cm_pi_details')->where('id',$input['cm_pi_details_id'])->first();
            $pi_consumption= isset($pi_details_info->consumption) ? $pi_details_info->consumption : 0;
            $pi_qty = $pi_details_info->pi_qty??0;
            $pi_value = $pi_details_info->pi_value??0;
            $unitPrice = 0;

            if($pi_qty > 0 && $pi_value > 0) {
                $unitPrice = number_format((float)$pi_value / $pi_qty, 2, '.', '');
            }

            if($current_st_inventory != null) {
                $lastId = $current_st_inventory['id'];
                $storeData = StInventory::where('item_inspection_id', $input['item_inspection_id'])
                                        ->where('inspection_type','Fabric')
                                        ->update(
                                            [
                                                'ware_house_id' => $input['ware_house_id'],
                                                'bin_id' => $input['bin_id'],
                                                'pi_details_id' => $input['cm_pi_details_id'],
                                                'unit_price' => $unitPrice,
                                                'updated_by' => auth()->user()->id,
                                                'art_id' => $articleId,
                                                'unit_id' => $unit_id
                                            ]
                                        );
            } else {
                $storeData = StInventory::create(
                    [
                        'inspection_id' => $input['inspection_id'],
                        'roll' => $input['roll_no'],
                        'item_inspection_id' => $input['item_inspection_id'],
                        'ware_house_id' => $input['ware_house_id'],
                        'bin_id' => $input['bin_id'],
                        'gate_in_id' => $input['gate_in_id'],
                        'gate_in_details_id' => $input['gate_in_details_id'],
                        'pi_details_id' => $input['cm_pi_details_id'],
                        'unit_price' => $unitPrice,
                        'clr_id' => $input['clr_id'],
                        'sup_id' => $input['sup_id'],
                        'style_id' => $input['style_id'],
                        'buyer_id' => $input['buyer_id'],
                        'challan_no' => $input['challan_no'],
                        'order_id' => $input['order_id'],
                        'item_id' => $input['item_id'],
                        'uom_id' => $input['uom_id'],
                        'qty' => $input['roll_act_yds'],
                        'stock_qty' => $prev_stock_qty,
                        'remaining_qty' => $input['roll_act_yds'],
                        'inspection_type' => 'Fabric',
                        'created_by' => auth()->user()->id,
                        'art_id' => $articleId,
                        'unit_id' => $unit_id,
                    ]
                );

                $lastId = $storeData->id;

                if($current_stock_data != null) {
                    $current_stock_qty = $current_stock_data['qty'];
                    $updated_stock_qty = $current_stock_qty + $input['roll_act_yds'];

                    StStocks::where('order_id',$input['order_id'])
                            ->where('item_id',$input['item_id'])
                            ->where('article_id', $articleId)
                            ->where('clr_id',$input['clr_id'])
                            ->where('unit_id', $unit_id)
                            ->update(
                                [
                                    'qty' => $updated_stock_qty,
                                    'bin_id' => $input['bin_id'],
                                    'unit_id' => $unit_id,
                                    'updated_by' => auth()->user()->id
                                ]
                            );
                } else {

                    StStocks::create(
                        [
                            'order_id' => $input['order_id'],
                            'item_id' => $input['item_id'],
                            'clr_id' => $input['clr_id'],
                            'qty' => $input['roll_act_yds'],
                            'garment_qty' => $garment_qty,
                            'pi_consumption' => $pi_consumption,
                            'uom_id' => $input['uom_id'],
                            'bin_id' => $input['bin_id'],
                            'unit_id' => $unit_id,
                            'item_type' => 1,
                            'created_by' => auth()->user()->id,
                            'art_id' => $articleId,
                        ]
                    );
                }
            }

            $data['lastId'] = $lastId;
            $data['type'] = 'success';
            $data['message'] = 'Data Saved Successfully';

            $data["value"] = DB::table('mbm_store_inventory.st_inventory')
                                ->where('id',$lastId)->first();

            $ware_house_list = DB::table('mbm_store_inventory.st_warehouse')->get()->pluck('name','id');
            $bin_list = DB::table('mbm_store_inventory.st_bin')->get()->pluck('name','id');

            $ware_house_id = $data["value"]->ware_house_id;
            $bin_id = $data["value"]->bin_id;

            $data["value"]->ware_house_name = isset($ware_house_list[$ware_house_id]) ? $ware_house_list[$ware_house_id] : '';
            $data["value"]->bin_name =  isset($bin_list[$bin_id]) ? $bin_list[$bin_id] : '';

            DB::commit();

            return response()->json($data);
        } catch(\Exception $e) {
            $data['message'] =  $e->getMessage();

            return response()->json($data, 400);
        }
    }

    public function getArticleNGateInData(Request $request)
    {
        $x = DB::table('mbm_store_inventory.st_inspection_fabric AS f')
                ->select('f.roll_no', 'f.inv_yds', 'f.inv_mtr', 'a.art_name', 'g.receiver_unit_id', 'g.challan_no', 'g.mr_buyer_b_id', 'g.mr_supplier_id', 'g.inv_no', 'g.package', DB::raw("DATE_FORMAT(g.created_at, '%M-%Y') as monthyear"))
                ->leftJoin('mbm_store_inventory.gate_in_details AS d', 'd.id', 'f.gi_child_id')
                ->leftJoin('mbm_store_inventory.gate_in AS g', 'g.id', 'd.gate_in_id')
                ->leftJoin('mr_article AS a', 'a.id', 'd.art_id');

                $x = is_array($request->roll_no) 
                        ? $x->whereIn("f.roll_no", $request->roll_no)->get() 
                        : $x->where("f.roll_no", $request->roll_no)->get();

        // dd($x);
        // $x = is_array($request->roll_no) ? $x->get() : $x->get()->first();

        if ($x->count() > 1) {
            $data = [];
            $x->map(function($y) use (&$data) {
                $data[] = [
                    'article' => $y->art_name,
                    'buyer' => buyer_by_id()[$y->mr_buyer_b_id]->b_shortname,
                    'gate_in_data' => [
                        'roll_no' => $y->roll_no,
                        'inv_yds' => $y->inv_yds,
                        'inv_mtr' => $y->inv_mtr,
                        'challan_no' => $y->challan_no,
                        'hr_unit_short_name' => unit_by_id()[$y->receiver_unit_id]['hr_unit_short_name'],
                        'inv_no' => $y->inv_no,
                        'monthyear' => $y->monthyear,
                        'package' => $y->package,
                        'sup_name' => supplier_by_id()[$y->mr_supplier_id]->sup_name,
                    ]
                ];
            });

            return response()->json($data);
        } else {
            return response()->json([
                'article' => $x[0]->art_name,
                'buyer' => buyer_by_id()[$x[0]->mr_buyer_b_id]->b_shortname,
                'gate_in_data' => [
                    'roll_no' => $x[0]->roll_no,
                    'inv_yds' => $x[0]->inv_yds,
                    'inv_mtr' => $x[0]->inv_mtr,
                    'challan_no' => $x[0]->challan_no,
                    'hr_unit_short_name' => unit_by_id()[$x[0]->receiver_unit_id]['hr_unit_short_name'],
                    'inv_no' => $x[0]->inv_no,
                    'monthyear' => $x[0]->monthyear,
                    'package' => $x[0]->package,
                    'sup_name' => supplier_by_id()[$x[0]->mr_supplier_id]->sup_name,
                ]
            ]);
        }
        
    }

    public function rollList(Request $request)
    {
        // $query = DB::table('mbm_store_inventory.st_inspection_fabric')
        // ->select(
        //     'mbm_store_inventory.st_inspection_fabric.*',
        //     'mbm_store_inventory.st_inventory.item_inspection_id',
        //     'mbm_store_inventory.st_inventory.ware_house_id',
        //     'mbm_store_inventory.st_inventory.bin_id',
        //     'mbm_store_inventory.st_warehouse.name as warehouse_name',
        //     'mbm_store_inventory.st_bin.name as bin_name',
        //     'mbm_store_inventory.gate_in_details.gate_in_id',
        //     'mbm_store_inventory.gate_in_details.clr_id',
        //     'mbm_store_inventory.gate_in_details.cm_pi_details_id',
        //     'mbm_store_inventory.gate_in_details.pi_uom_id',
        //     'mbm_store_inventory.gate_in_details.order_id',
        //     'mbm_store_inventory.gate_in_details.mr_cat_item_id',
        //     'mbm_store_inventory.gate_in.challan_no',
        //     'mbm_store_inventory.gate_in.mr_supplier_id',
        //     'mbm_store_inventory.gate_in.mr_buyer_b_id',
        //     'mbm_store_inventory.gate_in.mr_style_stl_id',
        //     'mbm_store_inventory.gate_in.unit_id',
        //     'mr_style.stl_no',

        // )
        // ->leftJoin('mbm_store_inventory.st_inventory','mbm_store_inventory.st_inventory.item_inspection_id','mbm_store_inventory.st_inspection_fabric.id')
        // ->leftJoin('mbm_store_inventory.st_warehouse','mbm_store_inventory.st_warehouse.id','mbm_store_inventory.st_inventory.ware_house_id')
        // ->leftJoin('mbm_store_inventory.st_bin','mbm_store_inventory.st_bin.id','mbm_store_inventory.st_inventory.bin_id')
        // ->leftJoin('mbm_store_inventory.gate_in_details','mbm_store_inventory.gate_in_details.id','mbm_store_inventory.st_inspection_fabric.gi_child_id')
        // ->leftJoin('mbm_store_inventory.gate_in','mbm_store_inventory.gate_in.id','mbm_store_inventory.gate_in_details.gate_in_id')
        // ->leftJoin('mr_style','mr_style.stl_id','mbm_store_inventory.gate_in.mr_style_stl_id')
        // ->where('mbm_store_inventory.st_inventory.inspection_type','Fabric')
        // ->where('mbm_store_inventory.st_inspection_fabric.result',1);

        $color_list = material_color_by_id();
        $ware_house_list = DB::table('mbm_store_inventory.st_warehouse')->get()->pluck('name','id');
        $bin_list = DB::table('mbm_store_inventory.st_bin')->get()->pluck('name','id');


        $st_inspection_fabric_info = DB::table('mbm_store_inventory.st_inspection_fabric as f')
                                        ->select(
                                            'f.*',
                                            'mbm_store_inventory.gate_in_details.gate_in_id',
                                            'mbm_store_inventory.gate_in_details.clr_id',
                                            'mbm_store_inventory.gate_in_details.id as gate_in_details_id',
                                            'mbm_store_inventory.gate_in_details.cm_pi_details_id',
                                            'mbm_store_inventory.gate_in_details.pi_uom_id',
                                            'mbm_store_inventory.gate_in_details.order_id',
                                            'mbm_store_inventory.gate_in_details.mr_cat_item_id',
                                            'mbm_store_inventory.gate_in.challan_no',
                                            'mbm_store_inventory.gate_in.mr_supplier_id',
                                            'mbm_store_inventory.gate_in.mr_buyer_b_id',
                                            'mbm_store_inventory.gate_in.mr_style_stl_id',
                                            'mbm_store_inventory.gate_in.unit_id',
                                            'mr_style.stl_no',
                                            'mr_order_entry.order_code',
                                            // 'mr_purchase_order.po_no'
                                        )
                                            ->when($request->filled('search'), function ($q) use ($request){
                                                $q->where(function ($q) use ($request){
                                                    $q->where('f.roll_no', 'like', "%{$request->search}%")
                                                        ->orWhere('mbm_store_inventory.gate_in.challan_no', 'like', "%{$request->search}%");
                                                });
                                            })
                                            ->when($request->filled('factory_roll_no'), function ($q) use ($request){
                                                    $q->where('f.roll_no', $request->factory_roll_no);
                                            })
                                        ->leftJoin('mbm_store_inventory.gate_in_details','mbm_store_inventory.gate_in_details.id','f.gi_child_id')
                                        ->leftJoin('mbm_store_inventory.gate_in','mbm_store_inventory.gate_in.id','mbm_store_inventory.gate_in_details.gate_in_id')
                                        ->leftJoin('mr_style','mr_style.stl_id','f.stl_id')
                                        ->leftJoin('mr_order_entry','mr_order_entry.order_id','f.order_id')
                                        ->leftJoin('mbm_store_inventory.st_inspection_results as sir', 'sir.id', 'f.st_inspection_result_id')
                                        // ->leftJoin('mbm_store_inventory.po_roll as pr', 'f.id', 'pr.st_inspection_fabric_id')
                                        // ->leftJoin('mr_purchase_order', 'pr.po_id', 'mr_purchase_order.po_id')
                                        ->where('f.binable', 1)
                                        ->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request){
                                            $q->orderBy($request->orderBy, $request->orderDir);
                                        })
                                        ->orderBy('sir.id', 'desc')->get();

        $st_inventory_info = StInventory::where('inspection_type','Fabric')->get()->keyby('item_inspection_id');

        $rol_list = collect($st_inspection_fabric_info)->map(function($q) use($st_inventory_info,$color_list,$ware_house_list,$bin_list){
            // dd($color_list,$q);
            $q->bin_id = isset($st_inventory_info[$q->id]['bin_id']) ? $st_inventory_info[$q->id]['bin_id'] : '' ;
            $q->ware_house_id = isset($st_inventory_info[$q->id]['ware_house_id']) ? $st_inventory_info[$q->id]['ware_house_id'] :'';
            $q->bin_name = $q->bin_id != '' && isset($bin_list[$q->bin_id]) ? $bin_list[$q->bin_id] : '' ;
            $q->ware_house_name = $q->ware_house_id != '' ? $ware_house_list[$q->ware_house_id] :'';
            $q->color_name = isset($color_list[$q->clr_id]->clr_name) ? $color_list[$q->clr_id]->clr_name :'';
            // dd($st_inventory_info);
            return $q;
        })
            ->when($request->filled('warehouse_id'), function ($q) use ($request){
                return $q->where('ware_house_id', $request->warehouse_id);
            })
            ->when($request->filled('bin_id'), function ($q) use ($request){
                return $q->where('bin_id', $request->bin_id);
            })
            ->when($request->filled('challan_no'), function ($q) use ($request){
                return $q->where('challan_no', $request->challan_no);
            })
            ->when($request->filled('inventory_check') && $request->inventory_check != 'false', function ($q) use ($request){
                return $q->where('ware_house_id', '<>', null);
            })
            ->paginate($request->get('per_page') ? $request->per_page : 10);

        // dd($rol_list);

        return new FabriFinalInventoryDataTableCollection($rol_list, []);
        // return response()->json($rol_list);
        // return $this->commService->sortPaginate($query, $request);

    }

    public function exportCSV()
    {
        $exportRequestInfo = json_decode(request()->get('q'));
        $columns = $exportRequestInfo->columns;
        $filter = $exportRequestInfo->filter;

        $color_list = material_color_by_id();
        $ware_house_list = DB::table('mbm_store_inventory.st_warehouse')->get()->pluck('name','id');
        $bin_list = DB::table('mbm_store_inventory.st_bin')->get()->pluck('name','id');


        $st_inspection_fabric_info = DB::table('mbm_store_inventory.st_inspection_fabric')
            ->select(
                'mbm_store_inventory.st_inspection_fabric.*',
                'mbm_store_inventory.gate_in_details.gate_in_id',
                'mbm_store_inventory.gate_in_details.clr_id',
                'mbm_store_inventory.gate_in_details.id as gate_in_details_id',
                'mbm_store_inventory.gate_in_details.cm_pi_details_id',
                'mbm_store_inventory.gate_in_details.pi_uom_id',
                'mbm_store_inventory.gate_in_details.order_id',
                'mbm_store_inventory.gate_in_details.mr_cat_item_id',
                'mbm_store_inventory.gate_in.challan_no',
                'mbm_store_inventory.gate_in.mr_supplier_id',
                'mbm_store_inventory.gate_in.mr_buyer_b_id',
                'mbm_store_inventory.gate_in.mr_style_stl_id',
                'mbm_store_inventory.gate_in.unit_id',
                'mr_style.stl_no'

            )
            ->when($filter->search, function ($q) use ($filter){
                $q->where(function ($q) use ($filter){
                    $q->where('mbm_store_inventory.st_inspection_fabric.roll_no', 'like', "%{$filter->search}%")
                        ->orWhere('mbm_store_inventory.gate_in.challan_no', 'like', "%{$filter->search}%");
                });
            })
            ->leftJoin('mbm_store_inventory.gate_in_details','mbm_store_inventory.gate_in_details.id','mbm_store_inventory.st_inspection_fabric.gi_child_id')
            ->leftJoin('mbm_store_inventory.gate_in','mbm_store_inventory.gate_in.id','mbm_store_inventory.gate_in_details.gate_in_id')
            ->leftJoin('mr_style','mr_style.stl_id','mbm_store_inventory.st_inspection_fabric.stl_id')
            ->where('mbm_store_inventory.st_inspection_fabric.result',1)
            ->when($filter->orderBy && $filter->orderDir, function ($q) use ($filter){
                $q->orderBy($filter->orderBy, $filter->orderDir);
            })->get();

        $st_inventory_info = StInventory::where('inspection_type','Fabric')->get()->keyby('item_inspection_id');

        $query = collect($st_inspection_fabric_info)->map(function($q) use($st_inventory_info,$color_list,$ware_house_list,$bin_list){
            // dd($color_list,$q);
            $q->bin_id = isset($st_inventory_info[$q->id]['bin_id']) ? $st_inventory_info[$q->id]['bin_id'] : '' ;
            $q->ware_house_id = isset($st_inventory_info[$q->id]['ware_house_id']) ? $st_inventory_info[$q->id]['ware_house_id'] :'';
            $q->bin_name = $q->bin_id != '' ? $bin_list[$q->bin_id] : '' ;
            $q->ware_house_name = $q->ware_house_id != '' ? $ware_house_list[$q->ware_house_id] :'';
            $q->color_name = isset($color_list[$q->clr_id]->clr_name) ? $color_list[$q->clr_id]->clr_name :'';
            // dd($st_inventory_info);
            return $q;
        })
            ->when($filter->warehouse_id, function ($q) use ($filter){
                return $q->where('ware_house_id', $filter->warehouse_id);
            })
            ->when($filter->bin_id, function ($q) use ($filter){
                return $q->where('bin_id', $filter->bin_id);
            })
            ->when($filter->challan_no, function ($q) use ($filter){
                return $q->where('challan_no', $filter->challan_no);
            })
            ->when($filter->inventory_check && $filter->inventory_check != 'false', function ($q) use ($filter){
                return $q->where('ware_house_id', '<>', null);
            });

        return Excel::download(new CommonExport($query, $columns), 'Fabric-inventory.csv');
    }
    public function exportExcel()
    {
        $exportRequestInfo = json_decode(request()->get('q'));
        $columns = $exportRequestInfo->columns;
        $filter = $exportRequestInfo->filter;
        $color_list = material_color_by_id();
        $ware_house_list = DB::table('mbm_store_inventory.st_warehouse')->get()->pluck('name','id');
        $bin_list = DB::table('mbm_store_inventory.st_bin')->get()->pluck('name','id');


        $st_inspection_fabric_info = DB::table('mbm_store_inventory.st_inspection_fabric')
            ->select(
                'mbm_store_inventory.st_inspection_fabric.*',
                'mbm_store_inventory.gate_in_details.gate_in_id',
                'mbm_store_inventory.gate_in_details.clr_id',
                'mbm_store_inventory.gate_in_details.id as gate_in_details_id',
                'mbm_store_inventory.gate_in_details.cm_pi_details_id',
                'mbm_store_inventory.gate_in_details.pi_uom_id',
                'mbm_store_inventory.gate_in_details.order_id',
                'mbm_store_inventory.gate_in_details.mr_cat_item_id',
                'mbm_store_inventory.gate_in.challan_no',
                'mbm_store_inventory.gate_in.mr_supplier_id',
                'mbm_store_inventory.gate_in.mr_buyer_b_id',
                'mbm_store_inventory.gate_in.mr_style_stl_id',
                'mbm_store_inventory.gate_in.unit_id',
                'mr_style.stl_no'

            )
            ->when($filter->search, function ($q) use ($filter){
                $q->where(function ($q) use ($filter){
                    $q->where('mbm_store_inventory.st_inspection_fabric.roll_no', 'like', "%{$filter->search}%")
                        ->orWhere('mbm_store_inventory.gate_in.challan_no', 'like', "%{$filter->search}%");
                });
            })
            ->leftJoin('mbm_store_inventory.gate_in_details','mbm_store_inventory.gate_in_details.id','mbm_store_inventory.st_inspection_fabric.gi_child_id')
            ->leftJoin('mbm_store_inventory.gate_in','mbm_store_inventory.gate_in.id','mbm_store_inventory.gate_in_details.gate_in_id')
            ->leftJoin('mr_style','mr_style.stl_id','mbm_store_inventory.st_inspection_fabric.stl_id')
            ->where('mbm_store_inventory.st_inspection_fabric.result',1)
            ->when($filter->orderBy && $filter->orderDir, function ($q) use ($filter){
                $q->orderBy($filter->orderBy, $filter->orderDir);
            })
            ->get();

        $st_inventory_info = StInventory::where('inspection_type','Fabric')->get()->keyby('item_inspection_id');

        $query = collect($st_inspection_fabric_info)->map(function($q) use($st_inventory_info,$color_list,$ware_house_list,$bin_list){
            // dd($color_list,$q);
            $q->bin_id = isset($st_inventory_info[$q->id]['bin_id']) ? $st_inventory_info[$q->id]['bin_id'] : '' ;
            $q->ware_house_id = isset($st_inventory_info[$q->id]['ware_house_id']) ? $st_inventory_info[$q->id]['ware_house_id'] :'';
            $q->bin_name = $q->bin_id != '' ? $bin_list[$q->bin_id] : '' ;
            $q->ware_house_name = $q->ware_house_id != '' ? $ware_house_list[$q->ware_house_id] :'';
            $q->color_name = isset($color_list[$q->clr_id]->clr_name) ? $color_list[$q->clr_id]->clr_name :'';
            // dd($st_inventory_info);
            return $q;
        })
            ->when($filter->warehouse_id, function ($q) use ($filter){
                return $q->where('ware_house_id', $filter->warehouse_id);
            })
            ->when($filter->bin_id, function ($q) use ($filter){
                return $q->where('bin_id', $filter->bin_id);
            })
            ->when($filter->challan_no, function ($q) use ($filter){
                return $q->where('challan_no', $filter->challan_no);
            })
            ->when($filter->inventory_check && $filter->inventory_check != 'false', function ($q) use ($filter){
                return $q->where('ware_house_id', '<>', null);
            });

        return Excel::download(new CommonExport($query, $columns), 'Fabric-inventory.xlsx');
    }
    public function exportPDF()
    {
        $exportRequestInfo = json_decode(request()->get('q'));
        $columns = $exportRequestInfo->columns;
        $filter = $exportRequestInfo->filter;
        $color_list = material_color_by_id();
        $ware_house_list = DB::table('mbm_store_inventory.st_warehouse')->get()->pluck('name','id');
        $bin_list = DB::table('mbm_store_inventory.st_bin')->get()->pluck('name','id');


        $st_inspection_fabric_info = DB::table('mbm_store_inventory.st_inspection_fabric')
            ->select(
                'mbm_store_inventory.st_inspection_fabric.*',
                'mbm_store_inventory.gate_in_details.gate_in_id',
                'mbm_store_inventory.gate_in_details.clr_id',
                'mbm_store_inventory.gate_in_details.id as gate_in_details_id',
                'mbm_store_inventory.gate_in_details.cm_pi_details_id',
                'mbm_store_inventory.gate_in_details.pi_uom_id',
                'mbm_store_inventory.gate_in_details.order_id',
                'mbm_store_inventory.gate_in_details.mr_cat_item_id',
                'mbm_store_inventory.gate_in.challan_no',
                'mbm_store_inventory.gate_in.mr_supplier_id',
                'mbm_store_inventory.gate_in.mr_buyer_b_id',
                'mbm_store_inventory.gate_in.mr_style_stl_id',
                'mbm_store_inventory.gate_in.unit_id',
                'mr_style.stl_no'

            )
            ->when($filter->search, function ($q) use ($filter){
                $q->where(function ($q) use ($filter){
                    $q->where('mbm_store_inventory.st_inspection_fabric.roll_no', 'like', "%{$filter->search}%")
                        ->orWhere('mbm_store_inventory.gate_in.challan_no', 'like', "%{$filter->search}%");
                });
            })
            ->leftJoin('mbm_store_inventory.gate_in_details','mbm_store_inventory.gate_in_details.id','mbm_store_inventory.st_inspection_fabric.gi_child_id')
            ->leftJoin('mbm_store_inventory.gate_in','mbm_store_inventory.gate_in.id','mbm_store_inventory.gate_in_details.gate_in_id')
            ->leftJoin('mr_style','mr_style.stl_id','mbm_store_inventory.st_inspection_fabric.stl_id')
            ->where('mbm_store_inventory.st_inspection_fabric.result',1)
            ->when($filter->orderBy && $filter->orderDir, function ($q) use ($filter){
                $q->orderBy($filter->orderBy, $filter->orderDir);
            })->get();

        $st_inventory_info = StInventory::where('inspection_type','Fabric')->get()->keyby('item_inspection_id');

        $query = collect($st_inspection_fabric_info)->map(function($q) use($st_inventory_info,$color_list,$ware_house_list,$bin_list){
            // dd($color_list,$q);
            $q->bin_id = isset($st_inventory_info[$q->id]['bin_id']) ? $st_inventory_info[$q->id]['bin_id'] : '' ;
            $q->ware_house_id = isset($st_inventory_info[$q->id]['ware_house_id']) ? $st_inventory_info[$q->id]['ware_house_id'] :'';
            $q->bin_name = $q->bin_id != '' ? $bin_list[$q->bin_id] : '' ;
            $q->ware_house_name = $q->ware_house_id != '' ? $ware_house_list[$q->ware_house_id] :'';
            $q->color_name = isset($color_list[$q->clr_id]->clr_name) ? $color_list[$q->clr_id]->clr_name :'';
            // dd($st_inventory_info);
            return $q;
        })
            ->when($filter->warehouse_id, function ($q) use ($filter){
                return $q->where('ware_house_id', $filter->warehouse_id);
            })
            ->when($filter->bin_id, function ($q) use ($filter){
                return $q->where('bin_id', $filter->bin_id);
            })
            ->when($filter->challan_no, function ($q) use ($filter){
                return $q->where('challan_no', $filter->challan_no);
            })
            ->when($filter->inventory_check && $filter->inventory_check != 'false', function ($q) use ($filter){
                return $q->where('ware_house_id', '<>', null);
            });

        $pdf = Pdf::loadView('store_inventory.common-pdf', compact('query', 'columns'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('Fabric-inventory.pdf');
    }
    public function exportPrint()
    {
        $exportRequestInfo = json_decode(request()->get('q'));
        $columns = $exportRequestInfo->columns;
        $filter = $exportRequestInfo->filter;
        $color_list = material_color_by_id();
        $ware_house_list = DB::table('mbm_store_inventory.st_warehouse')->get()->pluck('name','id');
        $bin_list = DB::table('mbm_store_inventory.st_bin')->get()->pluck('name','id');


        $st_inspection_fabric_info = DB::table('mbm_store_inventory.st_inspection_fabric')
            ->select(
                'mbm_store_inventory.st_inspection_fabric.*',
                'mbm_store_inventory.gate_in_details.gate_in_id',
                'mbm_store_inventory.gate_in_details.clr_id',
                'mbm_store_inventory.gate_in_details.id as gate_in_details_id',
                'mbm_store_inventory.gate_in_details.cm_pi_details_id',
                'mbm_store_inventory.gate_in_details.pi_uom_id',
                'mbm_store_inventory.gate_in_details.order_id',
                'mbm_store_inventory.gate_in_details.mr_cat_item_id',
                'mbm_store_inventory.gate_in.challan_no',
                'mbm_store_inventory.gate_in.mr_supplier_id',
                'mbm_store_inventory.gate_in.mr_buyer_b_id',
                'mbm_store_inventory.gate_in.mr_style_stl_id',
                'mbm_store_inventory.gate_in.unit_id',
                'mr_style.stl_no'

            )
            ->when($filter->search, function ($q) use ($filter){
                $q->where(function ($q) use ($filter){
                    $q->where('mbm_store_inventory.st_inspection_fabric.roll_no', 'like', "%{$filter->search}%")
                        ->orWhere('mbm_store_inventory.gate_in.challan_no', 'like', "%{$filter->search}%");
                });
            })
            ->leftJoin('mbm_store_inventory.gate_in_details','mbm_store_inventory.gate_in_details.id','mbm_store_inventory.st_inspection_fabric.gi_child_id')
            ->leftJoin('mbm_store_inventory.gate_in','mbm_store_inventory.gate_in.id','mbm_store_inventory.gate_in_details.gate_in_id')
            ->leftJoin('mr_style','mr_style.stl_id','mbm_store_inventory.st_inspection_fabric.stl_id')
            ->where('mbm_store_inventory.st_inspection_fabric.result',1)
            ->when($filter->orderBy && $filter->orderDir, function ($q) use ($filter){
                $q->orderBy($filter->orderBy, $filter->orderDir);
            })->get();

        $st_inventory_info = StInventory::where('inspection_type','Fabric')->get()->keyby('item_inspection_id');

        $query = collect($st_inspection_fabric_info)->map(function($q) use($st_inventory_info,$color_list,$ware_house_list,$bin_list){
            // dd($color_list,$q);
            $q->bin_id = isset($st_inventory_info[$q->id]['bin_id']) ? $st_inventory_info[$q->id]['bin_id'] : '' ;
            $q->ware_house_id = isset($st_inventory_info[$q->id]['ware_house_id']) ? $st_inventory_info[$q->id]['ware_house_id'] :'';
            $q->bin_name = $q->bin_id != '' ? $bin_list[$q->bin_id] : '' ;
            $q->ware_house_name = $q->ware_house_id != '' ? $ware_house_list[$q->ware_house_id] :'';
            $q->color_name = isset($color_list[$q->clr_id]->clr_name) ? $color_list[$q->clr_id]->clr_name :'';
            // dd($st_inventory_info);
            return $q;
        })
            ->when($filter->warehouse_id, function ($q) use ($filter){
                return $q->where('ware_house_id', $filter->warehouse_id);
            })
            ->when($filter->bin_id, function ($q) use ($filter){
                return $q->where('bin_id', $filter->bin_id);
            })
            ->when($filter->challan_no, function ($q) use ($filter){
                return $q->where('challan_no', $filter->challan_no);
            })
            ->when($filter->inventory_check && $filter->inventory_check != 'false', function ($q) use ($filter){
                return $q->where('ware_house_id', '<>', null);
            });

        return view('store_inventory.common-print', compact('query', 'columns'));
    }

    public function getWareHouse()
    {

        $data = DB::table('mbm_store_inventory.st_warehouse')->whereIn('unit_id', auth()->user()->unit_permissions())->get();

        return response()->json($data);

    }
    public function getBinList()
    {

        $data = DB::table('mbm_store_inventory.st_bin')
        ->get();
        return response()->json($data);

    }
    public function getBinListIdWise($warehouse_id)
    {

        $data = DB::table('mbm_store_inventory.st_bin')
        ->where('warehouse_id',$warehouse_id)
        ->get();
        return response()->json($data);

    }
    public function getWareHouseBinWise($bin_id)
    {

        $data = DB::table('mbm_store_inventory.st_bin')
        ->select('warehouse_id')
        ->where('id',$bin_id)
        ->first();
        return response()->json($data);

    }

    public function binIndex()
    {
        $data['unit'] = collect(unit_by_id())->whereIn('hr_unit_id', [1,2,3])->values();
        $data['receive_date'] = date('Y-m-d');
        return view('store_inventory.bin_assign', compact("data"));
    }

    public function binStore(Request $request)
    {
        $input = $request->all();
        $data['type'] = 'error';
        
        $validator = Validator::make($request->all(), [
            "ware_house_id" => "required",
            "bin_id" => "required",
            "unit_id" => "required",
        ]);
        // dd($input);
        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data["message"] = $message;
            }
            return $data;
        }
        if($request->item['mr_cat_id'] == '2'){
            $data["message"] = "Accessories not develop!";
            return $data;
        }
        DB::beginTransaction();
        try {
            $stInvData = [];
            $invInsert = [];
            $invUpdate = [];
            $stockInsert = [];
            $stockUpdate = [];
            $selectItem = collect($request->selectedData)->keyby('id');
            // process select item 
            $selectItem = $this->processSelectItems($request->selectedData);
            // dd($selectItem);
            // st inventory
            $currentInv = StInventory::select('id', 'item_inspection_id', 'qty', 'stock_qty')
                ->whereIn('item_inspection_id', $input['ids'])
                ->where('inspection_type','Fabric')
                ->get()
                ->keyBy('item_inspection_id');
            $prev_stock_qty = 0;
            $getPiIds = collect($selectItem)->pluck('cm_pi_details_id')->unique();
            $piInfo = DB::table('cm_pi_details')
                ->select('id', 'consumption', 'pi_qty', 'pi_value')
                ->whereIn('id',$getPiIds)
                ->get()->keyBy('id');
            if($request->item['mr_cat_id'] == '1'){
                // dd($selectItem);
                foreach ($selectItem as $key => $row) {
                    $current_st_inventory = $currentInv[$row['id']]??null;
                    $pi_details_info = $piInfo[$row['cm_pi_details_id']]??(object)[];
                    $pi_consumption= isset($pi_details_info->consumption) ? $pi_details_info->consumption : 0;
                    $pi_qty = $pi_details_info->pi_qty??0;
                    $pi_value = $pi_details_info->pi_value??0;
                    $unitPrice = 0;
                    if($pi_qty > 0 && $pi_value > 0){
                        $unitPrice = number_format((float)$pi_value/$pi_qty, 2, '.', '');
                    }
                    if($current_st_inventory != null){
                        $stId = $current_st_inventory['id'];
                        $invUpdate[] =
                        [
                            'data' => 
                            [
                                'ware_house_id' => $request->ware_house_id,
                                'bin_id' => $request->bin_id,
                                'pi_details_id' => $row['cm_pi_details_id'],
                                'unit_price' => $unitPrice,
                                'updated_by' => auth()->user()->id
                            ],
                            'keyval' => $stId
                        ];
                        
                    }else{
                        $prev_stock_qty = $current_st_inventory['qty']??0;
                        // dd($row);
                        $p = [
                            'inspection_id' => $row['inspection_id'],
                            'roll' => $row['roll_no'],
                            'item_inspection_id' => $row['id'],
                            'ware_house_id' => $request->ware_house_id,
                            'bin_id' => $request->bin_id,
                            'gate_in_id' => $row['gi_id'],
                            'gate_in_details_id' => $row['gid_id'],
                            'pi_details_id' => $row['cm_pi_details_id'],
                            'unit_price' => $unitPrice,
                            'clr_id' => $row['clr_id'],
                            'art_id' => $row['art_id']??null,
                            'sup_id' => $row['sup_id'],
                            'style_id' => $row['stl_id'],
                            'buyer_id' => $row['b_id'],
                            'challan_no' => $row['challan_no'], //
                            'order_id' => $row['order_id'],
                            'item_id' => $row['item_id'],
                            'uom_id' => $row['uom_id'],
                            'qty' => $row['qty'],
                            'roll_stage' => 1,
                            'stock_qty' => $prev_stock_qty,
                            'remaining_qty' => $row['qty'],
                            'inspection_type' => 'Fabric',
                            'created_by' => auth()->user()->id
                        ];
                        $invInsert[] = $p;

                        $p['groupKey'] = $request->unit_id.'-'.$row['order_id'].'-'.$row['item_id'].'-'.$row['clr_id'].'-'.$row['art_id'];
                        $p['pi_consumption'] = $pi_consumption;
                        $p['garment_qty'] = $row['garments_qty'];
                        $p['order_qty'] = $row['item_order_qty'];
                        $p['bom_id'] = $row['bom_id'];
                        $p['unit_id'] = $request->unit_id;
                        $stInvData[] = $p;
                    }
                }
                // stock update
                // dd($stInvData);
                if(count($stInvData) > 0){
                    $clrWiseStock = collect($stInvData)->groupBy('groupKey', true);
                    $ordId = collect($selectItem)->pluck('order_id')->first();
                    $itemId = collect($selectItem)->pluck('item_id')->first();
                    $stQuery = StStocks::where('order_id', $ordId)
                        ->select('id', 'qty', 'receive_qty', 'garment_qty', 'order_qty',DB::raw("CONCAT(unit_id, '-', bom_id) as unit_bom_id"), 'bom_id', DB::raw("CONCAT(CONCAT(CONCAT(order_id, '-', item_id), '-', clr_id), '-', IFNULL (art_id, '')) as item_clr"), DB::raw("CONCAT(CONCAT(CONCAT(CONCAT(unit_id, '-', order_id), '-', item_id), '-', clr_id), '-', IFNULL (art_id, '')) as unit_item_clr"))
                        ->where('item_id', $itemId)
                        ->get();
                    // dd($clrWiseStock, $stQuery);
                    $stBomId = $stQuery->groupBy('unit_bom_id', true);
                    // dd($stBomId);
                    $stItemClr = $stQuery->groupBy('unit_item_clr', true);
                    // dd($clrWiseStock, $stItemClr);
                    foreach ($clrWiseStock as $key => $value) {
                        $p = $value->first();

                        /*$stQuery = StStocks::select('id', 'qty', 'stock', 'receive_stock', 'receive_qty', 'garment_qty', 'order_qty')
                        ->where('unit_id', $p['unit_id'])
                        ->where('order_id', $p['order_id'])
                        ->where('item_id', $p['item_id']);
                        if((int)$p['clr_id'] == 0){
                            $stQuery->whereNull('clr_id');
                        }else{
                            $stQuery->where('clr_id', $p['clr_id']);
                        }
                        if((int)$p['art_id'] == 0){
                            $stQuery->whereNull('art_id');
                        }else{
                            $stQuery->where('art_id', $p['art_id']);
                        }
                        $stStock = $stQuery->first();
                        dd($stStock);*/
                        
                        $st = [];
                        $st['order_id'] = $p['order_id'];
                        $st['item_id'] = $p['item_id'];
                        $st['clr_id'] = $p['clr_id'];
                        $st['art_id'] = $p['art_id']??null;
                        $st['garment_qty'] = $p['garment_qty'];
                        $st['order_qty'] = $p['order_qty'];
                        $st['bom_id'] = $p['bom_id'];
                        $st['pi_consumption'] = $p['pi_consumption'];
                        $st['uom_id'] = $p['uom_id'];
                        $st['bin_id'] = $p['bin_id'];
                        $st['unit_id'] = $p['unit_id'];
                        $st['item_type'] = 1;
                        $st['created_by'] = auth()->user()->id;
                        $st['qty'] = $value->sum('qty')??0;
                        $st['receive_qty'] = $value->sum('qty')??0;


                        if(isset($stItemClr[$key])){
                            /*if(isset($stBomId[$st['unit_id'].'-'.$st['bom_id']])){
                                $preStock = $stBomId[$st['unit_id'].'-'.$st['bom_id']]->first();
                            }else{
                                $preStock = $stItemClr[$key]->first();
                            }*/
                            $preStock = $stItemClr[$key]->first();
                            $stockUpdate[] =
                            [
                                'data' => 
                                [
                                    'garment_qty' => $st['garment_qty'] > $preStock->garment_qty?$st['garment_qty']:$preStock->garment_qty,
                                    'order_qty' => $preStock->order_qty == 0 ? $st['order_qty']:$preStock->order_qty,
                                    'qty' => $preStock->qty+$st['qty'],
                                    'receive_qty' => $preStock->receive_qty+$st['qty'],
                                    'bin_id' => $st['bin_id'],
                                    'bom_id' => $st['bom_id'],
                                    'unit_id' => $st['unit_id'],
                                    'updated_by' => auth()->user()->id
                                ],
                                'keyval' => $preStock->id
                            ];
                        }else{
                            $stockInsert[] = $st;
                        }
                    }
                }
            }else{

            }
            // dd($invInsert, $invUpdate, $stockInsert, $stockUpdate);
            // inventory insert
            if(count($invInsert) > 0){
                $chunk = collect($invInsert)->chunk(70);
                foreach ($chunk as $key => $n) {
                    DB::table('mbm_store_inventory.st_inventory')->insertOrIgnore(collect($n)->toArray());
                }
            }
            // inventory update
            if(count($invUpdate) > 0){
                $chunked = array_chunk($invUpdate, 100);
                foreach ($chunked as $key => $update) {
                    (new QueryExtra)
                    ->table('mbm_store_inventory.st_inventory')
                    ->whereKey('id')
                    ->bulkup($update);
                }
            }
            // stock insert
            if(count($stockInsert) > 0){
                $chunk = collect($stockInsert)->chunk(70);
                foreach ($chunk as $key => $n) {
                    DB::table('mbm_store_inventory.st_stocks')->insertOrIgnore(collect($n)->toArray());
                }
            }
            // stock update
            if(count($stockUpdate) > 0){
                $chunked = array_chunk($stockUpdate, 100);
                foreach ($chunked as $key => $update) {
                    (new QueryExtra)
                    ->table('mbm_store_inventory.st_stocks')
                    ->whereKey('id')
                    ->bulkup($update);
                }
            }
            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'Successfully update stock';
        } catch (\Exception $e) {
            DB::rollback();
            $data["message"] = $e->getMessage();
        }
        return $data;
    }

    public function processSelectItems($selectItem)
    {
        $piDetailsId = collect($selectItem)->pluck('cm_pi_details_id')->unique();
        $emptyPiFlag = 0;
        foreach ($piDetailsId as $key => $v) {
            if (empty($v)) {
                $emptyPiFlag = 1;
                break;
            }
        }
        if($emptyPiFlag == 1){
            $getGidIds = collect($selectItem)->pluck('gid_id')->unique();
            $getGid = DB::table('mbm_store_inventory.gate_in_details as gd')
                ->select('gd.id', 'gd.cm_pi_details_id', 'gd.pi_id')
                ->whereIn('gd.id', $getGidIds)
                ->get()
                ->keyBy('id');
            $getPiIds = collect($getGid)->pluck('pi_id')->unique();
            $getPi = DB::table('cm_pi_details')
                ->select('id as pi_details_id', 'pi_qty', 'pi_value', 'pi_id')
                ->where('pi_id', $getPiIds)
                ->get()
                ->keyBy('pi_id');
            foreach ($selectItem as $key => $row) {
                if($row['cm_pi_details_id'] == null){
                    $getGid = $getGid[$row['gid_id']]??null;
                    if($getGid == null || $getGid->pi_id == null){
                        $data["message"] = "PI Info not found!, Please contact IT Team";
                        DB::rollback();
                        return $data;
                    }
                    if($getGid->cm_pi_details_id == null){
                        $getPi = $getPi[$getGid->pi_id]??'';
                        DB::table('mbm_store_inventory.gate_in_details')
                            ->where('id', $getGid->id)
                            ->update(['cm_pi_details_id'=>$getPi->pi_details_id]);
                        $row['cm_pi_details_id'] = $getPi->pi_details_id;
                    }else{
                        $row['cm_pi_details_id'] = $getGid->cm_pi_details_id;
                    }
                    $selectItem[$key]['cm_pi_details_id'] = $getGid->cm_pi_details_id;
                }
            }
        }

        return $selectItem;
    }
}
