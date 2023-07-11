<?php

namespace App\Http\Controllers\StoreInventory;

use App\Exports\StoreInventory\CommonExport;
use App\Http\Resources\StoreInventory\FabriFinalInventoryDataTableCollection;
use Barryvdh\DomPDF\Facade\Pdf;
use DB,Validator;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Services\Common\CommonService;
use App\Models\StoreInventory\StStocks;
use App\Models\StoreInventory\StInventory;
use Maatwebsite\Excel\Facades\Excel;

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
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data['buyer_list'] = buyer_by_id();
        $data['sup_list'] = supplier_by_id();
        $data['color_list'] = material_color_by_id();

        return view('store_inventory.final_inventory',compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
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
        $data['type'] = 'error';
//         dd($input);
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

            $current_st_inventory = StInventory::where('item_inspection_id',$input['item_inspection_id'])
            ->where('inspection_type','Fabric')
            ->first();
            $prev_stock_qty = 0;

            $current_stock_data = StStocks::where('order_id',$input['order_id'])
                ->where('item_id',$input['item_id'])
                ->where('clr_id',$input['clr_id'])
                ->first();

            if($current_stock_data != null){
                $prev_stock_qty = $current_stock_data['qty'];
            }

            $order_info = DB::table('mr_order_entry')->where('order_id',$input['order_id'])->first();
            $garment_qty = $order_info->order_qty;

            $pi_details_info = DB::table('cm_pi_details')->where('id',$input['cm_pi_details_id'])->first();
            $pi_consumption= isset($pi_details_info->consumption) ? $pi_details_info->consumption : 0;
            // dd($current_st_inventory);

            if($current_st_inventory != null){
                $lastId = $current_st_inventory['id'];
                $storeData = StInventory::where('item_inspection_id',$input['item_inspection_id'])
                ->where('inspection_type','Fabric')
                ->update(
                    [
                        'ware_house_id' => $input['ware_house_id'],
                        'bin_id' => $input['bin_id'],
                        'updated_by' => auth()->user()->id
                    ]
                );

            }else{
                // dd('ok');
                $storeData = StInventory::create(
                    [
                        'inspection_id' => $input['inspection_id'],
                        'roll' => $input['roll_no'],
                        'item_inspection_id' => $input['item_inspection_id'],
                        'ware_house_id' => $input['ware_house_id'],
                        'bin_id' => $input['bin_id'],
                        'gate_in_id' => $input['gate_in_id'],
                        'gate_in_details_id' => $input['gate_in_details_id'],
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
                        'created_by' => auth()->user()->id
                    ]
                );

                $lastId = $storeData->id;


                if($current_stock_data != null){

                    $current_stock_qty = $current_stock_data['qty'];
                    $updated_stock_qty = $current_stock_qty + $input['roll_act_yds'];

                    StStocks::where('order_id',$input['order_id'])
                    ->where('item_id',$input['item_id'])
                    ->where('clr_id',$input['clr_id'])
                    ->update(
                        [

                            'qty' => $updated_stock_qty,
                            'updated_by' => auth()->user()->id
                        ]
                    );

                }else{

                    StStocks::create(
                        [
                            'order_id' => $input['order_id'],
                            'item_id' => $input['item_id'],
                            'clr_id' => $input['clr_id'],
                            'qty' => $input['roll_act_yds'],
                            'garment_qty' => $garment_qty,
                            'pi_consumption' => $pi_consumption,
                            'uom_id' => $input['uom_id'],
                            'item_type' => 1,
                            'created_by' => auth()->user()->id
                        ]
                    );
                }
            }

            // $storeData = StInventory::updateOrCreate(
            //     [
            //         'item_inspection_id' => $input['item_inspection_id'],
            //         'inspection_type' => 'Fabric',
            //     ],
            //     [
            //         'inspection_id' => $input['inspection_id'],
            //         'roll' => $input['roll_no'],
            //         'item_inspection_id' => $input['item_inspection_id'],
            //         'ware_house_id' => $input['ware_house_id'],
            //         'bin_id' => $input['bin_id'],
            //         'gate_in_id' => $input['gate_in_id'],
            //         'clr_id' => $input['clr_id'],
            //         'sup_id' => $input['sup_id'],
            //         'style_id' => $input['style_id'],
            //         'buyer_id' => $input['buyer_id'],
            //         'challan_no' => $input['challan_no'],
            //         'order_id' => $input['order_id'],
            //         'item_id' => $input['item_id'],
            //         'uom_id' => $input['uom_id'],
            //         'qty' => $input['roll_act_yds'],
            //         'stock_qty' => $prev_stock_qty,
            //         'remaining_qty' => $input['roll_act_yds']
            //     ]
            // );


            // $lastId = DB::getPdo()->lastInsertId();

             $data['lastId'] = $lastId;
             $data['type'] = 'success';
             $data['message'] = 'Data Saved Successfully';


            //  $data["value"] = DB::table('mbm_store_inventory.st_inspection_fabric')
            //  ->select(
            //      'mbm_store_inventory.st_inspection_fabric.*',
            //      'mbm_store_inventory.st_inventory.item_inspection_id',
            //      'mbm_store_inventory.st_inventory.ware_house_id',
            //      'mbm_store_inventory.st_inventory.bin_id',
            //      'mbm_store_inventory.st_warehouse.name as warehouse_name',
            //      'mbm_store_inventory.st_bin.name as bin_name',

            //  )
            //  ->leftJoin('mbm_store_inventory.st_inventory','mbm_store_inventory.st_inventory.item_inspection_id','mbm_store_inventory.st_inspection_fabric.id')
            //  ->leftJoin('mbm_store_inventory.st_warehouse','mbm_store_inventory.st_warehouse.id','mbm_store_inventory.st_inventory.ware_house_id')
            //  ->leftJoin('mbm_store_inventory.st_bin','mbm_store_inventory.st_bin.id','mbm_store_inventory.st_inventory.bin_id')
            //  ->where('mbm_store_inventory.st_inspection_fabric.id',$input['item_inspection_id'])
            //  ->where('mbm_store_inventory.st_inventory.inspection_type','Fabric')
            //  ->where('mbm_store_inventory.st_inspection_fabric.result',1)->first();

             $data["value"] = DB::table('mbm_store_inventory.st_inventory')
             ->where('id',$lastId)->first();


            $ware_house_list = DB::table('mbm_store_inventory.st_warehouse')->get()->pluck('name','id');
            $bin_list = DB::table('mbm_store_inventory.st_bin')->get()->pluck('name','id');

            $ware_house_id = $data["value"]->ware_house_id;
            $bin_id = $data["value"]->bin_id;

            $data["value"]->ware_house_name = isset($ware_house_list[$ware_house_id]) ? $ware_house_list[$ware_house_id] : '';
            $data["value"]->bin_name =  isset($bin_list[$bin_id]) ? $bin_list[$bin_id] : '';
            // dd($data["value"]);

             DB::commit();


         } catch(\Exception $e) {
            $data['message'] =  $e->getMessage();
        }
        return response()->json($data);

    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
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
            'mr_style.stl_no',
            'mr_order_entry.order_code',
            // 'mr_purchase_order.po_no'
        )
            ->when($request->filled('search'), function ($q) use ($request){
                $q->where(function ($q) use ($request){
                    $q->where('mbm_store_inventory.st_inspection_fabric.roll_no', 'like', "%{$request->search}%")
                        ->orWhere('mbm_store_inventory.gate_in.challan_no', 'like', "%{$request->search}%");
                });
            })
            ->when($request->filled('factory_roll_no'), function ($q) use ($request){
                    $q->where('mbm_store_inventory.st_inspection_fabric.roll_no', $request->factory_roll_no);
            })
        ->leftJoin('mbm_store_inventory.gate_in_details','mbm_store_inventory.gate_in_details.id','mbm_store_inventory.st_inspection_fabric.gi_child_id')
        ->leftJoin('mbm_store_inventory.gate_in','mbm_store_inventory.gate_in.id','mbm_store_inventory.gate_in_details.gate_in_id')
        ->leftJoin('mr_style','mr_style.stl_id','mbm_store_inventory.st_inspection_fabric.stl_id')
        ->leftJoin('mr_order_entry','mr_order_entry.order_id','mbm_store_inventory.st_inspection_fabric.order_id')
        // ->leftJoin('mbm_store_inventory.po_roll as pr', 'mbm_store_inventory.st_inspection_fabric.id', 'pr.st_inspection_fabric_id')
        // ->leftJoin('mr_purchase_order', 'pr.po_id', 'mr_purchase_order.po_id')
        ->where('mbm_store_inventory.st_inspection_fabric.result',1)
            ->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request){
                $q->orderBy($request->orderBy, $request->orderDir);
            })->get();

        $st_inventory_info = StInventory::where('inspection_type','Fabric')->get()->keyby('item_inspection_id');

        $rol_list = collect($st_inspection_fabric_info)->map(function($q) use($st_inventory_info,$color_list,$ware_house_list,$bin_list){
            // dd($color_list,$q);
            $q->bin_id = isset($st_inventory_info[$q->id]['bin_id']) ? $st_inventory_info[$q->id]['bin_id'] : '' ;
            $q->ware_house_id = isset($st_inventory_info[$q->id]['ware_house_id']) ? $st_inventory_info[$q->id]['ware_house_id'] :'';
            $q->bin_name = $q->bin_id != '' ? $bin_list[$q->bin_id] : '' ;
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
//        return response()->json($rol_list);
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

        $data = DB::table('mbm_store_inventory.st_warehouse')->get();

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
}
