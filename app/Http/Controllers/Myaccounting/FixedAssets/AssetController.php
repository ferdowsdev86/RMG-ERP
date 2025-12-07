<?php
namespace App\Http\Controllers\Myaccounting\FixedAssets;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Rap2hpoutre\FastExcel\FastExcel;
use App\Models\PmsModels\Accounts\Entry;
use App\Models\FixedAssets\FixedAssetBatch;
use App\Models\PmsModels\Accounts\EntryItem;
use App\Models\PmsModels\Accounts\CostCentre;
use App\Models\PmsModels\Accounts\FiscalYear;
use App\Models\FixedAssets\FixedAssetBatchItem;
use App\Models\PmsModels\Accounts\ChartOfAccount;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
use App\Models\Employee;
use App\Models\FixedAssets\FixedAssetBatchItemDepreciation;
use App\Models\FixedAssets\MajorCategory;
use App\Models\FixedAssets\MinorCategory;
use App\Models\PmsModels\Product;

class AssetController extends Controller
{
    public function index()
    {
        // $employee = DB::table('pms.fixed_asset_batches as fab')
        // ->join('cuttingedgedb.hr_as_basic_info as u', 'u.as_id', 'fab.subject_id')
        // ->where('fab.subject_type', 'like', '%Employee%')
        // ->select('fab.subject_id', 'u.as_name as name', 'u.associate_id as emp_id')
        // ->groupBy('fab.subject_id')
        // ->get()
        // ->keyBy('subject_id');

        // $departments = DB::table('pms.fixed_asset_batches as fab')
        // ->join('cuttingedgedb.hr_department as d', 'd.hr_department_id', 'fab.subject_id')
        // ->where('fab.subject_type', 'like', '%Department%')
        // ->select('fab.subject_id', 'd.hr_department_name as name')
        // ->groupBy('fab.subject_id')
        // ->get()
        // ->keyBy('subject_id');

        // $lines = DB::table('pms.fixed_asset_batches as fab')
        // ->join('cuttingedgedb.hr_line as l', 'l.hr_line_id', 'fab.subject_id')
        // ->where('fab.subject_type', 'like', '%Line%')
        // ->select('fab.subject_id', 'l.hr_line_name as name')
        // ->groupBy('fab.subject_id')
        // ->get()
        // ->keyBy('subject_id');

        // $floors = DB::table('pms.fixed_asset_batches as fab')
        // ->join('cuttingedgedb.hr_floor as f', 'f.hr_floor_id', 'fab.subject_id')
        // ->where('fab.subject_type', 'like', '%Floor%')
        // ->select('fab.subject_id', 'f.hr_floor_name as name')
        // ->groupBy('fab.subject_id')
        // ->get()
        // ->keyBy('subject_id');
        
        // $qry = DB::table('pms.fixed_asset_batches as fab')
        // ->join('pms.products as p', 'p.id', 'fab.product_id')
        // ->join('hr_unit as unit', 'unit.hr_unit_id', 'fab.unit_id')
        // ->join('hr_location as loc', 'loc.hr_location_id', 'fab.hr_location_id')
        // ->select(
        //     'fab.id',
        //     'fab.batch',
        //     'fab.qty',
        //     'fab.value',
        //     'fab.depreciation_rate as dep_rate',
        //     DB::raw('case when fab.assign_date then fab.assign_date else fab.depreciation_start_date end as assign_date'),
        //     'fab.subject_type',
        //     'fab.subject_id',
        //     'p.name as prod_name',
        //     'unit.hr_unit_short_name as unit',
        //     'loc.hr_location_short_name as location'
        // )
        // ->get();
        // $arr = [];
        // foreach($qry as $ftc){
        //     $floor = new $ftc->subject_type;
        //     $className = class_basename($floor);
        //     $assign_to = "";
        //     if($className == 'Employee'){
        //         $assign_to = $employee[$ftc->subject_id]->name.' ['.$employee[$ftc->subject_id]->emp_id.']';
        //     }
        //     if($className == 'Department'){
        //         $assign_to = $departments[$ftc->subject_id]->name;
        //     }
        //     if($className == 'Line'){
        //         $assign_to = 'Line - '.$lines[$ftc->subject_id]->name;
        //     }
        //     if($className == 'Floor'){
        //         $assign_to = $floors[$ftc->subject_id]->name;
        //     }
        //     $dep_val = 0;
        //     $arr[] = [
        //         'batch' => $ftc->batch,
        //         'unit' => $ftc->unit,
        //         'location' => $ftc->location,
        //         'prod_name' => $ftc->prod_name,
        //         'qty' => $ftc->qty,
        //         'dep_rate' => $ftc->dep_rate,
        //         'assign_date' => $ftc->assign_date,
        //         'asset_val' => $ftc->value,
        //         'dep_val' => $dep_val,
        //         'wdb' => $ftc->value - $dep_val,
        //         'assign_to' => $assign_to
        //     ];
        // }
        // return $arr;
        $data['units'] = DB::table('pms.fixed_asset_batches as fab')
            ->join('hr_unit as u', 'u.hr_unit_id', 'fab.unit_id')
            ->select('u.hr_unit_id','u.hr_unit_name','u.hr_unit_short_name')
            ->groupBy('fab.unit_id')
            ->get()
            ->toArray();
        $data['locations'] = location_by_id();
        $data['floors'] = DB::table('pms.fixed_asset_batches as b')
        ->leftJoin('hr_floor as p', 'b.subject_id', 'p.hr_floor_id')
        ->select('p.hr_floor_id','p.hr_floor_name','p.hr_floor_unit_id')
        ->where('b.subject_type', 'like', '%Floor%')
        ->where('p.hr_floor_active', 1)
        ->groupBy('b.subject_id')
        ->get();
        $data['lines'] = line_by_id();
        $data['products'] = DB::table('pms.fixed_asset_batches as b')
        ->leftJoin('pms.products as p', 'b.product_id', 'p.id')
        ->select('p.id','p.name')
        ->distinct()
        ->orderBy('p.name', 'asc')
        ->get();
        // $products = DB::table('pms.fixed_asset_batches as fab')
        // ->join('pms.products as p', 'p.id', 'fab.');
        return auth()->user()->canany(['Asset List']) ? view('accounting.backend.pages.fixedAssets.asset.index', ['data' => $data]) : $this->backWithError('Unauthorized');
    }

    public function assetReport(){
        // $data['units'] = unit_by_id();
        // $data['major_cats'] = DB::table('pms.asset_major_category')->get()->keyBy('code');
        // $data['minor_cats'] = DB::table('pms.asset_minor_category')->get()->keyBy('code');

        $data['major_categories'] = DB::table('pms.asset_major_category')->selectRaw("id,CONCAT('[',code,'] ',name) as name")->get()->keyBy('id');
        $data['minor_categories'] = DB::table('pms.asset_minor_category')->selectRaw("id,CONCAT('[',code,'] ',name) as name,major_category_id")->get()->keyBy('id');
        if(auth()->user()->hasRole('Super Admin') || auth()->user()->hasRole('Top Management')){
            // $data['units'] = DB::table('hr_unit')->whereIn('hr_unit_id',[1,2,3])->select('hr_unit_id','hr_unit_name','hr_unit_short_name')->orderBy('hr_unit_id','asc')->get()->toArray();
            $data['units'] = DB::table('pms.fixed_asset_batches as fab')
                ->join('hr_unit as u', 'u.hr_unit_id', 'fab.unit_id')
                ->select('u.hr_unit_id','u.hr_unit_name','u.hr_unit_short_name')
                ->groupBy('fab.unit_id')
                ->get()
                ->toArray();
            // DB::table('hr_unit')->select('hr_unit_id','hr_unit_name','hr_unit_short_name')->orderBy('hr_unit_id','asc')->get()->toArray();
            array_unshift($data['units'], (object) ["hr_unit_id" => -1, "hr_unit_name" => "All", "hr_unit_short_name" => "All"]);
            $data['default_unit_id'] = -1;
        }else{
            $data['units'] = collect(DB::table('hr_unit')->whereIn('hr_unit_id',auth()->user()->unit_permissions())->select('hr_unit_id','hr_unit_name','hr_unit_short_name')->orderBy('hr_unit_id','asc')->get())->whereIn('hr_unit_id',[1,2,3])->toArray();
            $data['default_unit_id'] = count($data['units']) > 0 ? collect($data['units'])->first()->hr_unit_id : null;
        }
        $data['floors'] = floor_by_id();
        $data['lines'] = line_by_id();
        $data['products'] = DB::table('pms.fixed_asset_batches as b')
        ->leftJoin('pms.products as p', 'b.product_id', 'p.id')
        ->select('p.id','p.name')
        ->distinct()
        ->get();

        return view('accounting.backend.pages.fixedAssets.asset.report', compact('data'));
    }

    public function assetBatchItems(Request $request)
    {
        // dd($request->all());
        $data['type'] = 'error';
        try {
            $getProdBatch = DB::table('pms.fixed_asset_batches as fab')
                ->select('fab.batch', 'fab.qty', 'fab.depreciation_start_date', 'fabi.asset_code', 'fabi.floor_id', 'fabi.line_id', 'f.hr_floor_name', 'l.hr_line_name', 'p.name', 'fab.model_no', 'fab.brand', 'fabi.mc_origin_serial')
                ->join('pms.fixed_asset_batch_items as fabi', 'fab.id', 'fabi.fixed_asset_batch_id')
                ->leftJoin('pms.products as p', 'fab.product_id', 'p.id')
                
                ->leftJoin('hr_floor as f', 'fabi.floor_id', 'f.hr_floor_id')
                ->leftJoin('hr_line as l', 'fabi.line_id', 'l.hr_line_id')
                ->where('fab.product_id', $request->product_id)
                ->get();
            $getBatches = collect($getProdBatch)->groupBy('batch', true)
                ->map(function($q){
                    $batch = (object)[];
                    $batchFirst = $q->first();
                    $batch->name = $batchFirst->batch;
                    $batch->qty = $batchFirst->qty;
                    $batch->items = $q;
                    return $batch;
                })->values();
            $data['type'] = 'success';
            $data['values'] = $getBatches;
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function assetReportData(Request $req){
        // dd($req->unit_id);
        $depreciationSub = DB::table('pms.fixed_asset_batch_item_depreciations')
        ->select('fixed_asset_batch_id', DB::raw("SUM(amount) as depreciation_amount"))
        ->groupBy('fixed_asset_batch_id');

        $qry = DB::table('pms.fixed_asset_batches as fab')
        ->join('pms.asset_major_category as amc', 'amc.id', 'fab.major_category_id')
        ->join('pms.asset_minor_category as amic', 'amic.id', 'fab.minor_category_id')
        ->join('pms.products as p', 'p.id', 'fab.product_id')
        ->leftJoinSub($depreciationSub, 'dep', function($join){
            $join->on('dep.fixed_asset_batch_id', '=', 'fab.id');
        })
        ->when($req->unit_id && !in_array('-1', $req->unit_id), function($q) use($req){
            $q->whereIn('fab.unit_id', $req->unit_id);
        })
        ->when($req->major_category_id, function($q) use($req){
            $q->where('fab.major_category_id', $req->major_category_id);
        })
        ->when($req->minor_category_id, function($q) use($req){
            $q->where('fab.minor_category_id', $req->minor_category_id);
        })
        ->when($req->product_id, function($q) use($req){
            $q->where('fab.product_id', $req->product_id);
        })
        ->select(
            'fab.product_id', 
            'amc.name as major_category', 
            'amic.name as minor_category', 
            'fab.batch',
            'p.name',
            'fab.depreciation_rate as rate',
            DB::raw("sum(qty) as qty"),
            DB::raw("sum(value) as value"),
            DB::raw("SUM(dep.depreciation_amount) as dep_amount"),
            DB::raw("SUM(value - dep.depreciation_amount) as wdv"),
        )
        ->groupBy('fab.product_id', 'p.name')
        ->orderBy('p.name', 'asc')
        ->get();

        return $qry;
    }

    public function dataTable(Request $request){
        // dd($request->all());
        $unit_ids = auth()->user()->unit_permissions;
        $unit_ids = explode(",", $unit_ids);
        // dd($unit_ids);
        $hr_floor_ids = [];
        $prod_ids = "";
        // if($request->filter){
        //     $subj_name = isset(json_decode($request->filter)->subject_id) ? json_decode($request->filter)->subject_id : '';
        //     $prod_name = isset(json_decode($request->filter)->product) ? json_decode($request->filter)->product : '';
        //     $unit_name = isset(json_decode($request->filter)->unit_id) ? json_decode($request->filter)->unit_id : '';
        //     if($subj_name){
        //         $hr_floor_ids = DB::table('hr_floor')->where('hr_floor_name', 'like', '%'.$subj_name.'%')->pluck('hr_floor_id');
        //     }

        //     if($prod_name){
        //         $prod_ids = DB::table('pms.products')->where('name', 'like', '%'.$prod_name.'%')->pluck('id');
        //     }
            
        //     if($unit_name){
        //         $unit_ids = DB::table('hr_unit')->where('hr_unit_short_name', 'like', '%'.$unit_name.'%')->pluck('hr_unit_id');
        //     }
        // }
        // $query = FixedAssetBatch::with(['subject','uom','location','item_depreciations','goodsReceivedItemsStockIn.relGoodsReceivedItems.relProduct', 'goodsReceivedItemsStockIn.relGoodsReceivedItems.relGoodsReceivedNote','unit'])
        // dd($request->batch_no);
        $query = FixedAssetBatch::with(['subject','uom','location','item_depreciations', 'unit', 'product'])
                ->when($request->floor_id, function($q) use ($request){
                    $q->where('subject_id', $request->floor_id);
                })
                ->when($request->product_id, function($q) use ($request){
                    $q->where('product_id', $request->product_id);
                })
                ->when($request->location_id, function($q) use ($request){
                    $q->where('hr_location_id', $request->location_id);
                })
                ->when($request->unit_id, function($q) use ($request){
                    $q->where('unit_id', $request->unit_id);
                })
                ->when($request->batch_no, function($q) use ($request){
                    $q->where('batch', $request->batch_no);
                })
                ->when($request->assign_date, function($q) use ($request){
                    $q->where('assign_date', $request->assign_date);
                })
                ->when($request->assign_date && $request->assign_date_to, function($q) use ($request){
                    $q->whereBetween('assign_date', [$request->assign_date, $request->assign_date_to]);
                })
                // ->whereIn('unit_id', $unit_ids)
                ->when($request->filled('search'), function ($q) use ($request) {
                    $q->where('batch', 'like', "%{$request->search}%")
                    ->orWhere(function($q) use ($request){
                        $q->whereHas('unit',function($s) use ($request){
                            $s->where(function($t) use ($request){
                                $t->where('hr_unit_name', 'like', "%{$request->search}%")->orWhere('hr_unit_short_name', 'like', "%{$request->search}%");
                            });
                        });
                    })
                    ->orWhere(function($q) use ($request){
                        $q->whereHas('costCentre',function($s) use ($request){
                            $s->where('name', 'like', "%{$request->search}%");
                        });
                    });
                })
                ->when($request->filled('filter'), function ($q) use ($request) {
                    $filter = json_decode($request->filter, true);
                    if ($filter) {
                        // foreach ($filter as $name => $value) {
                        //     $value = trim($value);
                        //     if (!empty($value)) {
                        //         switch ($name) {
                                    // case 'order_consumption_code':
                                    //     $q->where('order_code','LIKE',"%". $value."%");
                                    //     break;
                                    // case 'unit_id':
                                    //     $q->where('unit_id', $value);
                                    //     break;
                                    // case 'prod_unit':
                                    //     $q->where('prod_unit', $value);
                                    //     break;
                                    // case 'mr_buyer_b_id':
                                    //     $q->where('mr_buyer_b_id', $value);
                                    //     break;
                                    // case 'mr_brand_br_id':
                                    //     $q->where('mr_brand_br_id', $value);
                                    //     break;
                                    // case 'mr_season_se_id':
                                    //     $q->where('mr_season_se_id', $value);
                                    //     break;
                                    // case 'bulk_consumption':
                                    //     $q->where('bulk_consumption', $value);
                                    //     break;
                                    // case 'order_qty':
                                    //     $q->where('bulk_consumption', $value);
                                    //     break;
                                    // case 'stl_no':
                                    //     $q->whereHas('style',function($s) use ($value){
                                    //         $s->where('stl_no', 'like', "%{$value}%");
                                    //     });
                                    //     break;
                        //         }
                        //     }
                        // }
                    }
                })
                ->when($request->filled('range'),function($q) use ($request){
                    $range = json_decode($request->range, true);
                    if(!empty($range['from']) && !empty($range['to']))
                    {
                        $q->whereBetween('depreciation_start_date',[$range['from'],$range['to']]);
                    }
                })
                ->when($request->filled('orderBy'),function($q) use ($request){
                    $q->orderBy($request->orderBy,$request->orderDir);
                })
                ->when(!$request->filled('orderBy'),function($q){
                    $q->orderByDesc('id');
                });

        if ($request->export == 'excel') {
            return $this->exportToExcel($query);
        }

        $perPage = $request->input('per_page', 15);
        $total_qty = $query->sum('qty');
        $results = $perPage === 'All' ? $query->get() : $query->paginate($perPage);

        $results->getCollection()->transform(function ($batch) use($total_qty){
            // dd($batch);
            // Add custom accessor fields to the existing model attributes
            $batch->item_depreciations_total_amount = number_format($batch->item_depreciations_total_amount,2,'.','');
            // $batch->item_depreciations_last_month_amount = number_format($batch->item_depreciations_last_month_amount,2,'.','');
            $batch->current_amount = number_format($batch->value - $batch->item_depreciations_total_amount,2,'.','');
            $batch->item_depreciations_current_month_amount = number_format($batch->item_depreciations_current_month_amount,2,'.','');
            $batch->item_depreciations_last_month_amount = number_format($batch->item_depreciations_current_month_amount,2,'.','');
            $batch->total_qty = $total_qty;
            $batch->mc_origin_serial = $batch->mc_origin_serial;
            return $batch;
        });
        return new QueryBuilderBaseDataTableCollection($results);
    }

    public function assetCategoryItems(Request $request){
        $major_category_id = (int) $request->major_category_id;
        $minor_category_id = (int) $request->minor_category_id;
        // dd($major_category_id, $minor_category_id);
        $qry = DB::table('pms.asset_major_category as amc')
        ->join('pms.asset_minor_category as amic', 'amic.major_category_id', 'amc.id')
        ->join('pms.products as p', 'p.asset_category_id', 'amic.id')
        ->select(
            'amc.name as major',
            'amc.code as major_code',
            'amic.name as minor',
            'amic.code as minor_code',
            'p.name as item_name',
            'p.sku as item_sku',
            'p.asset_category_code as item_asset_category_code'
        )
        ->when($major_category_id, function($q) use($major_category_id){
            $q->where('amic.major_category_id', $major_category_id);
        })
        ->when($minor_category_id, function($q) use($minor_category_id){
            $q->where('amic.id', $minor_category_id)->where('p.asset_category_id', $minor_category_id);
        })
        ->get();

        return $qry;
    }

    public function getMinorCategoryList($major_category_id){
        $data['minor'] = MinorCategory::where('major_category_id', $major_category_id)->orderBy('name', 'asc')->get();
        return $data;
    }

    public function assetCategory(){
        return auth()->user()->canany(['Asset Category']) ? view('accounting.backend.pages.fixedAssets.asset.category') : $this->backWithError('Unauthorized');
    }

    public function assetCategoryReport(){
        return auth()->user()->canany(['asset category report']) ? view('accounting.backend.pages.fixedAssets.asset.category-report') : $this->backWithError('Unauthorized');
    }

    public function assetCategoryList(Request $request){
        // dd($request->all());
        $data['major'] = MajorCategory::orderBy('name', 'asc')->get();
        $minor = MinorCategory::with(['major']);
        if($request->major_category_id){
            $minor = $minor->where('major_category_id', $request->major_category_id);
        }
        $data['minor'] = $minor->orderBy('name', 'asc')->orderBy('major_category_id', 'asc')->get();
        return $data;
    }

    public function majorCategorySave(Request $e){
        $data = $e->params;
        // $e->validate([
        //     'name' => 'unique::asset_major_category,name',
        //     'code' => 'unique::asset_major_category,code'
        // ]);
        $code_cq = MajorCategory::where('code', $data['code']);
        if($data['id']){
            $code_cq = $code_cq->where('id', '<>', $data['id']);
        }
        if($code_cq->exists()){
            return response()->json(['status' => 'error', 'message' => 'Duplicate code not alowed!']);
        }

        $dt = $data['id'] ? MajorCategory::find($data['id']) : new MajorCategory;
        $dt->name = ucwords($data['name']);
        $dt->code = strtoupper($data['code']);
        $dt->depreciation_rate = $data['depreciation_rate'];        
        if($dt->save()){
            return response()->json(['status' => 'success', 'message' => 'Major Category Successfully Saved']);
        }

        return response()->json(['status' => 'error', 'message' => 'Unable to Save Major Category']);
    }

    public function minorCategorySave(Request $e){
        $data = $e->params;
        $code_cq = MinorCategory::where('code', $data['code']);
        if($data['id']){
            $code_cq = $code_cq->where('id', '<>', $data['id']);
        }
        if($code_cq->exists()){
            return response()->json(['status' => 'error', 'message' => 'Duplicate code not alowed!']);
        }

        $dt = $data['id'] ? MinorCategory::find($data['id']) : new MinorCategory;
        $dt->major_category_id = $data['major_category_id'];
        $dt->name = ucwords($data['name']);
        $dt->code = strtoupper($data['code']);
        if($dt->save()){
            $major_info = MajorCategory::find($dt->major_category_id);
            $asset_category_code = $major_info->code.$dt->code;
            $depreciation_rate = $major_info->depreciation_rate;
            Product::where('asset_category_id', $dt->id)->update([
                'asset_category_code' => $asset_category_code,
                'depreciation_rate' => $depreciation_rate
            ]);
            return response()->json(['status' => 'success', 'message' => 'Minor Category Successfully Saved']);
        }

        return response()->json(['status' => 'error', 'message' => 'Unable to Save Minor Category']);
    }    

    private function exportToExcel($query)
    {
        $unitList = collect(unit_by_id())->pluck('hr_unit_short_name', 'hr_unit_id');
        $buyerList = collect(buyer_by_id())->pluck('b_shortname', 'b_id');
        $brandList = collect(brand_by_id())->pluck('br_name', 'br_id');
        $seasonList = collect(season_by_id())->pluck('se_name', 'se_id');

        $filename = 'Asset-List.xlsx';

        $exportedFilePath = (new FastExcel($query->get()))->export($filename, function($row) use ($buyerList, $unitList, $brandList, $seasonList) {
            $product_unit_name = "";
            if(isset($row->uom) && isset($row->uom->unit_name)){
                $product_unit_name = $row->uom->unit_name;
            }
            
            $floor_qry = DB::table('hr_floor')->where('hr_floor_id', $row->subject_id)->first();
            return [
                'Batch No' => $row->batch,
                'Unit' => $row->unit->hr_unit_short_name,
                'Location' => $row->location->hr_location_name,
                // 'Reference' => $row->goods_received_items_stock_in->rel_goods_received_items->rel_goods_received_note->grn_reference_no,
                // 'Product' => $row->goods_received_items_stock_in->rel_goods_received_items->rel_product->name,
                'Quantity' => $row->qty.' '. $product_unit_name ,
                'Depreciation Rate (%)' => $row->depreciation_rate,
                'Asset Value' => $row->value,
                'Last Month Dep. Value' => $row->order_qty,
                'Total Dep. Value' => $row->order_delivery_date,
                'Floor' => $floor_qry ? $floor_qry->hr_floor_name : ''
                // 'PCD' => $row->pcd,
                // 'Bulk Consumption' => !$row->color_bulk_consumption->isEmpty() ? 'Complete' : 'Pending',
            ];
        });

        $explodedPath = explode('/', $exportedFilePath);
        $fileName = end($explodedPath);
        return response()->json(['download' => config('app.url') . '/' . $fileName]);
    }

    public function show(int $id)
    {
        $items = FixedAssetBatchItem::with('depreciations')->where('fixed_asset_batch_id',$id)->get()->map(function($q){
            $q->item_depreciations_total_amount = number_format($q->item_depreciations_total_amount,2,'.','');
            $q->current_value = number_format($q->asset_value - $q->item_depreciations_total_amount,2,'.','');
            $q->mc_origin_serial = $q->mc_origin_serial;
            return $q;
        });
        return response()->json($items);
    }

    public function assetDepreciations(int $id)
    {
        $data = FixedAssetBatchItemDepreciation::where('fixed_asset_batch_item_id',$id)->orderBy('id','asc')->get();
        return response()->json($data);
    }


}
