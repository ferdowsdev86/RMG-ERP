<?php

namespace App\Http\Controllers\StoreInventory\Inspection;

use DataTables;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Helpers\PaginationHelper;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Maatwebsite\Excel\Facades\Excel;
use Rap2hpoutre\FastExcel\FastExcel;
use App\Packages\Pagination\Paginator;
use App\Services\Common\CommonService;
use App\Exceptions\UserDisplayableException;
use App\Models\StoreInventory\InspectionFabric;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Models\StoreInventory\InspectionFabricChild;
use App\Exports\StoreInventory\ExportFabricInspection;
use App\Exports\StoreInventory\FebricInspectionExport;
use App\Exceptions\UserDisplayableExceptionWithErrorStatus;
use App\Exports\StoreInventory\ExportFabricInspectionMulti;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
use App\Exports\StoreInventory\ExportFabricInspectionCutMulti;
use App\Exports\StoreInventory\ExportFabricInspectionMultiGrp;
use App\Exports\StoreInventory\ExportFabricInspectionCutMultiGrp;
use App\Exports\StoreInventory\FabricInspectionMultiSheet\ExportFabricInspectionGrp;
use App\Http\Resources\StoreInventory\FabricInspectionRollDataTableCollection;
use Illuminate\Support\Facades\Cache;


class FabricInspectionController extends Controller
{
    protected $commService;

    public function __construct(CommonService $commService)
    {
        $this->commService = $commService;
        ini_set('zlib.output_compression', 1);
        ini_set('max_execution_time', 2000);
    }

    public function index()
    {
        // return view('store_inventory.inspection.fabric.index_new');
        return view('store_inventory.index');
    }

    public function attributes()
    {
        $result['type'] = 'error';
        try {
            $data['buyers'] = collect(buyer_by_id())->pluck('b_shortname', 'b_id');
            $data['suppliers'] = collect(supplier_by_id())->where('status', 1)->pluck('sup_name', 'sup_id');
            $data['articles'] = collect(article_by_id())->pluck('art_name', 'id');
            $result['values'] = $data;
            $result['type'] = 'success';
        } catch (\Exception $e) {
            $result['message'] = $e->getMessage();
        }
        return response()->json($result);
    }

    public function shrinkageGroup()
    {

        $data['buyers'] = collect(buyer_by_id())->pluck('b_shortname', 'b_id');
        $data['suppliers'] = collect(supplier_by_id())->where('status', 1)->pluck('sup_name', 'sup_id');
        $data['articles'] = collect(article_by_id())->pluck('art_name', 'id');
        return view('store_inventory.inspection.fabric.shrinkage_group', compact('data'));
    }

    public function shrinkageGroupData(Request $request)
    {
        $query = DB::table("mbm_store_inventory.st_shrinkage_group")
            ->select("*")
            ->when($request->filled('search'), function ($q) use ($request) {
                $value = $request->search;
                $q->where('group', 'like', "%{$value}%")
                ->orWhere('min_length_percentage', 'like', "%{$value}%")
                ->orWhere('adjust_length_percentage', 'like', "%{$value}%")
                ->orWhere('min_width_percentage', 'like', "%{$value}%")
                ->orWhere('adjust_width_percentage', 'like', "%{$value}%")
                ->orWhere('max_width_percentage', 'like', "%{$value}%")
                ->orWhere('max_length_percentage', 'like', "%{$value}%");
            })
            ->when(empty($request->filled('filter')), function ($q) use ($request) {
                $q->where('stage', 'one');
            })
            ->when($request->filled('filter'), function ($q) use ($request) {
                $filter = json_decode($request->filter, true);

                if ($filter && isset($filter['mr_buyer_b_id'])) {
                    $value = trim($filter['mr_buyer_b_id']);
                    if (!empty($value)) {
                        $buyerList = collect(buyer_by_id())->pluck('b_shortname', 'b_id');
                        $filteredBuyerIds = $buyerList->filter(function ($shortname) use ($value) {
                            return stripos($shortname, $value) !== false;
                        })->keys()->toArray();
                        $q->whereIn('o.mr_buyer_b_id', $filteredBuyerIds);
                    }
                }
                if ($filter) {
                    foreach ($filter as $name => $value) {
                        $value = trim($value);
                        if (!empty($value)) {
                            switch ($name) {
                                case 'buyer_id':
                                    $q->where('buyer_id', $value);
                                    break;
                                case 'stage':
                                    $q->where('stage', $value);
                                    break;
                                case 'group':
                                    $q->where('group', $value);
                                    break;
                                default:
                                    $q->where($name, 'like', "%{$value}%");
                                    break;
                            }
                        }
                    }
                }
            });

        $perPage = $request->filled('per_page') ? $request->per_page : 20;

        if ($perPage === 'All' && $query->count() > 0) {
            $perPage = $query->count();
        } else if ($perPage === 'All' && $query->count() == 0) {
            $perPage = 1;
        }

        $results = $query->paginate($perPage);

        return new QueryBuilderBaseDataTableCollection($results);
    }

    public function new()
    {
        $tableData = DB::table('mbm_store_inventory.st_inspection_fabric AS f')
            ->select(
                'f.*',
                'im.imp_code',
                'im.inv_no',
                's.sup_name',
                'b.b_name',
                'b.b_id',
                'g.package',
                'st.stl_no',
                'g.challan_no',
                'g.id as gate_id',
                'g.shrinkage_sheet',
                'gid.gate_in_id',
                // DB::raw('ROUND(sum(f.inv_yds),2) as total_inv_yds'),
                DB::raw("CONCAT(CONCAT(gid.gate_in_id,'_',CONCAT(f.after_clr_group_id,'_',CONCAT(REPLACE(f.after_clr_group_name,' ','_'),'_',f.after_clr_group_code))),'_',f.stl_id) as ref_code"),
                'clr.clr_name',
                'gid.art_id',
                'art.art_name',
                'f.after_clr_group_name as ref_clr_name'
            )
            ->leftJoin('mbm_store_inventory.gate_in_details AS gid', 'f.gi_child_id', 'gid.id')
            ->leftJoin('mbm_store_inventory.gate_in AS g', 'gid.gate_in_id', 'g.id')
            ->leftJoin('mbmcomm.import_master AS im', 'gid.import_master_id', 'im.id')
            ->leftJoin('mr_supplier AS s', 'g.mr_supplier_id', 's.sup_id')
            ->leftJoin('mr_buyer AS b', 'g.mr_buyer_b_id', 'b.b_id')
            ->leftJoin('mr_style AS st', 'f.stl_id', 'st.stl_id')
            ->leftJoin('mr_material_color AS clr', 'f.clr_id', 'clr.clr_id')
            ->leftJoin('mr_article AS art', 'gid.art_id', 'art.id')
            ->whereNotNull('f.gi_child_id')
            ->whereNotNull('f.clr_name')
            ->whereNotNull('f.reference_clr_code')
            ->whereIn('g.receiver_unit_id', auth()->user()->unit_permissions())
            ->orderBy('f.id', 'asc')
            // ->where('g.challan_no','DM/24/2464')
            // ->groupBy(['g.challan_no', 'f.reference_clr_id',  'f.clr_name','f.reference_clr_code' ])
            ->get();

        // dd(collect($tableData)->groupBy('ref_code'));
        $data['tableData'] = collect($tableData)->groupBy('ref_code')->map(function ($q) {
            $data = (object)[];
            $data = collect($q)->first();
            $data->total_roll = collect($q)->count();
            $data->total_inv_yds = number_format(collect($q)->sum('inv_yds'), 2, '.', ',');
            return $data;
        })->values()->all();
        $data['styles']  = DB::table('mr_style')->select(["stl_id", "stl_no"])
            ->orderBy('stl_id', 'desc')
            ->get();

        $data['po_list'] = DB::table('mr_purchase_order')->select('po_id', 'po_no')
            ->whereNotNull('po_no')
            ->get();
        $data['color'] = material_color_by_id();
        $data['buyers'] = DB::table('mr_buyer')->select('b_name', 'b_id')->get();
        $data['suppliers'] = DB::table('mr_supplier')->select('sup_name', 'sup_id')->where('status', 1)->orderBy('sup_name', 'asc')->get();
        return view('store_inventory.inspection.fabric.index', compact('data'));
    }

    public function dataTable_1(Request $request)
    {
        DB::enableQueryLog();
        $query = DB::table('mbm_store_inventory.fabric_color_rolls AS f')
        ->select(
            'g.receiver_unit_id',
            'f.unit_id',
            'g.id as gate_in_id',
            'g.challan_no',
            'g.inv_no',
            'f.stl_id',
            'f.aw_clr_id',
            'f.aw_clr_name',
            'f.aw_clr_code',
            DB::raw("CONCAT_WS(' | ', f.aw_clr_name, f.aw_clr_addt_name) as color"),
            'f.aw_clr_name as ref_clr_name',
            'g.package',
            'f.wash_shrinkage_status',
            'g.mr_buyer_b_id',
            'g.mr_buyer_b_id as b_id',
            'g.id as gate_id',
            'g.shrinkage_sheet',
            'g.mr_supplier_id',
            DB::raw("CONCAT_WS('-', g.id, f.unit_id, f.aw_clr_id, f.art_id) as ref_code"),
            DB::raw("CONCAT_WS('-', 'g', g.id, 'c', f.aw_clr_id, 'a', f.art_id, 's', f.stl_id, 'o', f.order_id) as gcaso"),
            'f.art_id',
            DB::raw("ROUND(SUM(f.inv_yds), 2) as total_inv_yds"),
            DB::raw("COUNT(f.id) as total_roll"),
            DB::raw("f.id as roll_id"),
            DB::raw("
                CASE
                    WHEN f.order_id IS NOT NULL THEN f.order_id
                    WHEN f.gi_order_id IS NOT NULL THEN f.gi_order_id
                    ELSE NULL
                END as effective_order_id
            "),
            'o.order_code',
            's.stl_no',
            // DB::raw("'-' as shade_shrinkage_date"),
            DB::raw("DATE_FORMAT(MAX(fws.created_at), '%e %M, %Y') as shade_shrinkage_date"),
            DB::raw("DATE_FORMAT(MAX(fws.created_at), '%Y-%m-%d') as shade_shrinkage_date_in_plain")
        )
        ->leftJoin('mbm_store_inventory.gate_in AS g', 'f.gi_id', 'g.id')
        ->leftJoin('mbm_store_inventory.fabric_wash_shrinkages as fws', 'fws.fcr_id', '=', 'f.id')
        ->leftJoin('mr_order_entry AS o', function ($join) {
            $join->on('o.order_id', '=', DB::raw("
                CASE
                    WHEN f.order_id IS NOT NULL THEN f.order_id
                    WHEN f.gi_order_id IS NOT NULL THEN f.gi_order_id
                    ELSE NULL
                END
            "));
        })
        ->leftJoin('mr_style AS s', 'o.mr_style_stl_id', '=', 's.stl_id')
        ->whereIn('f.unit_id', auth()->user()->unit_permissions())
        ->groupBy('ref_code')
        ->orderBy('f.id', 'desc')
        ->when($request->filled('search'), function ($q) use ($request) {
            $q->where(function ($o) use ($request) {
                $o->where('g.challan_no', 'like', "%{$request->search}%")
       ->orWhere('g.inv_no', 'like', "%{$request->search}%")
                ->orWhere('f.aw_clr_name', 'like', "%{$request->search}%");
                // ->orWhere('g.package', $request->search);
            });
        })
        ->when($request->filled('filter'), function ($q) use ($request) {
            $filter = json_decode($request->filter, true);

            if ($filter) {
                foreach ($filter as $name => $value) {
                    $value = trim($value);
                    if ($name == 'shade_shrinkage_date') {
                        $q->whereDate('fws.created_at', $value);
                    } else if (!empty($value)) {
                        switch ($name) {
                            case 'art_id':
                                $articleList = collect(article_by_id())->pluck('art_name', 'id');
                                $filteredArticleIds = $articleList->filter(function ($shortname) use ($value) {
                                    return stripos($shortname, $value) !== false;
                                })->keys()->toArray();
                                $q->whereIn('f.art_id', $filteredArticleIds);
                                break;
                            case 'mr_supplier_id':
                                $supplierList = collect(supplier_by_id())->pluck('sup_name', 'sup_id');
                                $filteredSupplierIds = $supplierList->filter(function ($shortname) use ($value) {
                                    return stripos($shortname, $value) !== false;
                                })->keys()->toArray();
                                $q->whereIn('g.mr_supplier_id', $filteredSupplierIds);
                                break;
                            case 'mr_buyer_b_id':
                                $buyerList = collect(buyer_by_id())->pluck('b_shortname', 'b_id');
                                $filteredBuyerIds = $buyerList->filter(function ($shortname) use ($value) {
                                    return stripos($shortname, $value) !== false;
                                })->keys()->toArray();

                                $q->whereIn('g.mr_buyer_b_id', $filteredBuyerIds);
                                break;
                            case 'ref_clr_name':
                                $q->where('f.aw_clr_name', 'like', "%{$value}%");
                                break;
                            case 'color':
                                $q->where('f.aw_clr_name', 'like', "%{$value}%");
                                break;
                            case 'inv_no':
                                $q->where('g.inv_no', 'LIKE', "%$value%");
                                break;
                            case 'package':
                                $q->where('g.package', '=', $value);
                                break;
                            case 'challan_no':
                                $q->where('g.challan_no', 'LIKE', "%{$value}%");
                                break;
                            default:
                                $q->where($name, 'like', "%{$value}%");
                                break;
                        }
                    }
                }
            }
        });
        // dd($query->get());
        // dd(DB::getQueryLog());

        // Initial and Paginated HTTP Response
        if (!$request->has('export') || strlen($request->export) == 0) {
            $paginator = new Paginator();

            $data = $paginator->paginateWithCallback($request, $query, url()->current(), function ($data) {
                return $data->map(function($_data) {
                    $_data->checked = false;
                    // dd($_data);

                    return $_data;
                });
            });

            $data = $paginator->extract_paginated_response($data->toArray());

            return JsonResource::collection($data);
        }


        // In case of Export
        $filename = 'Initial-Inventory-List.xlsx';
        $buyerList = collect(buyer_by_id())->pluck('b_shortname', 'b_id');
        $supplier = collect(supplier_by_id())->where('status', 1)->pluck('sup_name', 'sup_id');
        $articles = collect(article_by_id())->pluck('art_name', 'id');

        if($request->export == 'excel'){
            $exportedFilePath = (new FastExcel($query->get()))->export($filename, function($row) use ($articles, $buyerList, $supplier) {
                return [
                    'Invoice No' => $row->inv_no??'-',
                    'Challan No' => $row->challan_no,
                    'Color' => $row->ref_clr_name,
                    'Article' => $articles[$row->art_id] ?? "",
                    'Buyer' => $buyerList[$row->mr_buyer_b_id] ?? "",
                    'Supplier' => $supplier[$row->mr_supplier_id] ?? "",
                    'Package Qty' => $row->package,
                    'Total Roll' => $row->total_roll,
                    'Total Inv Yds' => $row->total_inv_yds,
                ];
            });

            $explodedPath = explode('/', $exportedFilePath);
            $fileName = $explodedPath[count($explodedPath) - 1];

            return response()->json(['download' => config('app.url').'/'.$fileName], 200);
        }
        // elseif ($request->export == 'print') {
        //     $columns = json_decode(request()->get('columns'), true);
        //     foreach ($columns as $key => $column) {
        //         if (isset($column['key']) && $column['key'] == 'po_status') {
        //             unset($columns[$key]);
        //             break;
        //         }
        //     }

        //     $data = $query->get();

        //     $output = view('common.dataTablePrint', compact('data', 'columns', 'articles', 'supplier','buyerList'))->render();

        //     return response()->json(['html' => $output]);
        // }

        // $perPage = $request->filled('per_page') ? $request->per_page : 20;
        // $results = $query->when($perPage == 'All', function ($q) {
        //     return $q->count() > 0 ? $q->count() : 1;
        // }, function ($q) use ($perPage) {
        //     return $q->paginate($perPage);
        // });

        // return new QueryBuilderBaseDataTableCollection($results);
    }
    public function dataTable(Request $request)
    {

      // Decode and prepare basic data
        $filter = json_decode($request->filter, true);
        $search = $request->search;
        $perPage = $request->per_page ?? 15;

        // Use raw SQL caching to avoid repeated pluck/filter in PHP
        $styleList = DB::table('mr_style')->select('stl_id', 'stl_no')->get()->keyBy('stl_id');
        $articleList = DB::table('mr_article')->select('id', 'art_name')->get()->keyBy('id');
        $supplierList = DB::table('mr_supplier')->select('sup_id', 'sup_name')->where('status', 1)->orderBy('sup_name', 'asc')->get()->keyBy('sup_id');
        $buyerList = DB::table('mr_buyer')->select('b_id', 'b_shortname')->get()->keyBy('b_id');

        // Prepare filtered order IDs
        $GetorderInfo = [];

        if (!empty($filter['order_code'])) {
            $GetorderInfo = DB::table('mr_order_entry')
                ->where('order_code', 'like', "%{$filter['order_code']}%")
                ->pluck('order_id')
                ->toArray();
        }

        if (!empty($filter['stl_no'])) {
            $matchedStyleIds = $styleList->filter(fn($style) => stripos($style->stl_no, trim($filter['stl_no'])) !== false)->keys()->toArray();
            $GetorderInfo = DB::table('mr_order_entry')
                ->whereIn('mr_style_stl_id', $matchedStyleIds)
                ->pluck('order_id')
                ->toArray();
        }

        // Subquery with grouping
        $rollAggSub = DB::table('mbm_store_inventory.fabric_color_rolls as f')
            ->selectRaw("
                f.id,
                f.gi_id,
                f.unit_id,
                f.aw_clr_id,
                f.art_id,
                ROUND(SUM(f.inv_yds), 2) as total_inv_yds,
                COUNT(f.id) as total_roll,
                MIN(f.id) as roll_id,
                MAX(f.aw_clr_name) as aw_clr_name,
                MAX(f.aw_clr_code) as aw_clr_code,
                MAX(f.aw_clr_addt_name) as aw_clr_addt_name,
                MAX(f.wash_shrinkage_status) as wash_shrinkage_status,
                MAX(f.stl_id) as stl_id,
                MAX(f.order_id) as order_id,
                MAX(f.gi_order_id) as gi_order_id,
                CASE WHEN f.order_id IS NOT NULL THEN f.order_id
                    WHEN f.gi_order_id IS NOT NULL THEN f.gi_order_id
                    ELSE NULL END as effective_order_id
            ")
            ->whereIn('f.unit_id', auth()->user()->unit_permissions())
            ->groupBy('f.gi_id', 'f.unit_id', DB::raw("COALESCE(f.order_id, f.gi_order_id)"), 'f.aw_clr_id', 'f.art_id');

        // Final Query with joins
        $paginated = DB::table(DB::raw("({$rollAggSub->toSql()}) as agg"))
            ->mergeBindings($rollAggSub)
            ->leftJoin('mbm_store_inventory.gate_in as g', 'agg.gi_id', '=', 'g.id')
            ->leftJoin('mr_order_entry as o', 'agg.effective_order_id', '=', 'o.order_id')
            ->leftJoin('mr_style as s', 'o.mr_style_stl_id', '=', 's.stl_id')
            ->leftJoin('mbm_store_inventory.fabric_wash_shrinkages as fws', 'agg.id', '=', 'fws.fcr_id')
            ->selectRaw("
                agg.*, g.receiver_unit_id, g.id as gate_in_id, g.challan_no,
                g.inv_no, g.package, g.mr_buyer_b_id, g.mr_supplier_id,
                g.shrinkage_sheet, o.order_code, o.mr_style_stl_id, s.stl_no,
                DATE_FORMAT(fws.created_at, '%e %b, %Y') as shade_shrinkage_date,
                fws.created_at as shade_shrinkage_date_in_plain,
                CONCAT_WS(' | ', agg.aw_clr_name, agg.aw_clr_addt_name) as color,
                CONCAT_WS('-', agg.gi_id, agg.unit_id, agg.aw_clr_id, agg.art_id) as ref_code,
                CONCAT_WS('-', 'g', agg.gi_id, 'c', agg.aw_clr_id, 'a', agg.art_id, 's', agg.stl_id, 'o', agg.order_id) as gcaso
            ");

        // Apply filters and search
        if (!empty($GetorderInfo)) {
            $paginated->where(function ($q) use ($GetorderInfo) {
                $q->whereIn('agg.order_id', $GetorderInfo)
                ->orWhereIn('agg.gi_order_id', $GetorderInfo);
            });
        }

        if (!empty($search)) {
            $paginated->where(function ($q) use ($search) {
                $q->where('g.challan_no', 'like', "%{$search}%")
                ->orWhere('g.inv_no', 'like', "%{$search}%")
                ->orWhere('agg.aw_clr_name', 'like', "%{$search}%");
            });
        }

        // Dynamic filters
        foreach ((array) $filter as $key => $value) {
            if (empty(trim($value))) continue;
            $value = trim($value);
            switch ($key) {
                case 'art_id':
                    $ids = $articleList->filter(fn($a) => stripos($a->art_name, $value) !== false)->keys()->toArray();
                    $paginated->whereIn('agg.art_id', $ids);
                    break;
                case 'mr_supplier_id':
                    $ids = $supplierList->filter(fn($s) => stripos($s->sup_name, $value) !== false)->keys()->toArray();
                    $paginated->whereIn('g.mr_supplier_id', $ids);
                    break;
                case 'mr_buyer_b_id':
                    $ids = $buyerList->filter(fn($b) => stripos($b->b_shortname, $value) !== false)->keys()->toArray();
                    $paginated->whereIn('g.mr_buyer_b_id', $ids);
                    break;
                case 'color':
                    $paginated->where('agg.aw_clr_name', 'like', "%{$value}%");
                    break;
                case 'inv_no':
                    $paginated->where('g.inv_no', 'like', "%{$value}%");
                    break;
                case 'package':
                    $paginated->where('g.package', $value);
                    break;
                case 'challan_no':
                    $paginated->where('g.challan_no', 'like', "%{$value}%");
                    break;
                case 'stl_no':
                    $paginated->where('s.stl_no', 'like', "%{$value}%");
                    break;
                case 'order_code':
                    $paginated->where('o.order_code', 'like', "%{$value}%");
                    break;
                case 'shade_shrinkage_date':
                    $paginated->whereDate('fws.created_at', trim($value));
                    break;
            }
        }

        // Final order and paginate
        $paginated->orderByDesc('agg.id');


         // In case of Export
         if($request->export == 'excel'){
            $filename = 'Initial-Inventory-List.xlsx';
            $buyerList = collect(buyer_by_id())->pluck('b_shortname', 'b_id');
            $supplier = collect(supplier_by_id())->where('status', 1)->pluck('sup_name', 'sup_id');
            $articles = collect(article_by_id())->pluck('art_name', 'id');

             $exportedFilePath = (new FastExcel($paginated->get()))->export($filename, function($row) use ($articles, $buyerList, $supplier) {
                 return [
                     'Invoice No' => $row->inv_no??'-',
                     'Challan No' => $row->challan_no,
                     'Color' => $row->aw_clr_name,
                     'Article' => $articles[$row->art_id] ?? "",
                     'Buyer' => $buyerList[$row->mr_buyer_b_id] ?? "",
                     'Supplier' => $supplier[$row->mr_supplier_id] ?? "",
                     'Package Qty' => $row->package,
                     'Total Roll' => $row->total_roll,
                     'Total Inv Yds' => $row->total_inv_yds,
                 ];
             });

             $explodedPath = explode('/', $exportedFilePath);
             $fileName = $explodedPath[count($explodedPath) - 1];

             return response()->json(['download' => config('app.url').'/'.$fileName], 200);
         }else{

            if ($perPage === 'All') {
                $results = $paginated->get();
                $serial = 1;
                $results->transform(function ($item) use (&$serial) {
                    $item->serial = $serial++;
                    return $item;
                });
            } else {
                $results = $paginated->paginate($perPage);
                $serial = ($results->currentPage() - 1) * $results->perPage() + 1;
                $results->getCollection()->transform(function ($item) use (&$serial) {
                    $item->serial = $serial++;
                    return $item;
                });
            }
            return new QueryBuilderBaseDataTableCollection($results);

         }





    }

    public function list()
    {
        $getBuyer = buyer_by_id();
        $getSupplier = supplier_by_id();

        $queryData = DB::table('mbm_store_inventory.gate_in AS g')
            ->select(['g.id', 'g.challan_no', 'g.inv_no', 'g.receive_date', 'stl.stl_no', 'p.pi_no', 'g.mr_supplier_id', 'g.mr_buyer_b_id', 'g.total_receive_qty', 'i.package_qty'])
            ->where('g.mr_cat_id', 'like', '%1%')
            ->where('g.status', 1)
            ->leftJoin('mbm_store_inventory.st_inspection_master AS i', 'i.gi_id', "g.id")
            ->leftJoin('mr_style AS stl', 'stl.stl_id', "g.mr_style_stl_id")
            ->leftJoin('cm_pi_master AS p', 'p.id', "g.pi_id")
            ->orderBy('g.id', 'DESC');
        $data = $queryData->get();

        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('b_name', function ($data) use ($getBuyer) {
                return $getBuyer[$data->mr_buyer_b_id]->b_name ?? '';
            })
            ->addColumn('sup_name', function ($data) use ($getSupplier) {
                return $getSupplier[$data->mr_supplier_id]->sup_name ?? '';
            })
            ->addColumn('action', function ($data) {
                $action_buttons = "<a href='" . url("store_inventory/inspection/fabric-inspection-create/$data->id") . "' class=\"btn btn-sm btn-success\" data-toggle=\"tooltip\" title=\"Fabric Inspection\">
                    <i class=\"las la-clipboard-list\"></i>
                    </a>";
                return $action_buttons;
            })
            ->rawColumns(['pi_no', 'challan_no', 'inv_no', 'sup_name', 'b_name', 'stl_no', 'total_receive_qty', 'package_qty', 'action'])
            ->make(true);
    }

    public function rollList(Request $request)
    {
        $buyer_id = $request->has('buyer_id') && !empty($request->buyer_id) ? $request->buyer_id : '';
        $supplier_id = $request->has('supplier_id') && !empty($request->supplier_id) ? $request->supplier_id : '';
        $roll_no = $request->has('factory_roll_no') && !empty($request->factory_roll_no) ? $request->factory_roll_no : '';
        $sup_roll_no = $request->has('supplier_roll_no') && !empty($request->supplier_roll_no) ? $request->supplier_roll_no : '';
        $inv_no = $request->has('inv_no') && !empty($request->inv_no) ? $request->inv_no : '';
        $challan_no = $request->has('challan_no') && !empty($request->challan_no) ? $request->challan_no : '';
        $package_qty = $request->has('package_qty') && !empty($request->package_qty) ? $request->package_qty : '';

        $query = DB::table('mbm_store_inventory.st_inspection_fabric AS f')
            ->select('f.*', 'im.imp_code', 'im.inv_no', 's.sup_name', 'b.b_name', 'g.package', 'st.stl_no', 'g.challan_no')
            ->leftJoin('mbm_store_inventory.gate_in_details AS gid', 'f.gi_child_id', 'gid.id')
            ->leftJoin('mbm_store_inventory.gate_in AS g', 'gid.gate_in_id', 'g.id')
            ->leftJoin('mbmcomm.import_master AS im', 'gid.import_master_id', 'im.id')
            ->leftJoin('mr_supplier AS s', 'g.mr_supplier_id', 's.sup_id')
            ->leftJoin('mr_buyer AS b', 'g.mr_buyer_b_id', 'b.b_id')
            ->leftJoin('mr_style AS st', 'f.stl_id', 'st.stl_id')
            ->when($inv_no, function ($q) use ($inv_no) {
                $q->where('im.imp_code', 'LIKE', "%{$inv_no}%");
            })
            ->when($challan_no, function ($q) use ($challan_no) {
                // $q->where('im.inv_no', 'LIKE', "%{$challan_no}%");
                $q->where('g.challan_no', 'LIKE', "%{$challan_no}%");
            })
            ->when($roll_no, function ($q) use ($roll_no) {
                $q->where('f.roll_no', 'LIKE', "%{$roll_no}%");
            })
            ->when($sup_roll_no, function ($q) use ($sup_roll_no) {
                $q->where('f.sup_roll_no', 'LIKE', "%{$sup_roll_no}%");
            })
            ->when($buyer_id, function ($q) use ($buyer_id) {
                $q->where('g.mr_buyer_b_id', $buyer_id);
            })
            ->when($supplier_id, function ($q) use ($supplier_id) {
                $q->where('g.mr_supplier_id', $supplier_id);
            })
            ->when($package_qty, function ($q) use ($package_qty) {
                $q->where('g.package', $package_qty);
            })
            ->when($request->filled('search'), function ($q) use ($request) {
                $q->where(function ($q) use ($request) {
                    $q->where('im.imp_code', 'LIKE', "%{$request->search}%")
                        ->orWhere('g.challan_no', 'LIKE', "%{$request->search}%")
                        ->orWhere('f.roll_no', 'LIKE', "%{$request->search}%")
                        ->orWhere('f.sup_roll_no', 'LIKE', "%{$request->search}%")
                        ->orWhere('g.mr_buyer_b_id', 'LIKE', "%{$request->search}%")
                        ->orWhere('g.mr_supplier_id', 'LIKE', "%{$request->search}%")
                        ->orWhere('st.stl_no', 'LIKE', "%{$request->search}%")
                        ->orWhere('b.b_name', 'LIKE', "%{$request->search}%")
                        ->orWhere('s.sup_name', 'LIKE', "%{$request->search}%")
                        ->orWhere('g.package', 'LIKE', "%{$request->search}%");
                });
            })
            ->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request) {
                $q->orderBy($request->orderBy, $request->orderDir);
            });
        /*->when(!$request->filled('orderBy') && !$request->filled('orderDir'), function ($q) use ($request){
                $q->orderBy('id', 'desc');
            });*/
        // dd($query->get()->groupBy(['challan_no', 'clr_id']));
        $queryData = $query->groupBy(['g.challan_no', 'f.clr_id'])->paginate($request->get('per_page')); //$this->commService->sortPaginate($query, $request);
        // dd($queryData);
        return new FabricInspectionRollDataTableCollection($queryData, []);
    }

    public function exportCsvrollList()
    {
        $exportRequestInfo = json_decode(request()->get('q'));
        $columns = $exportRequestInfo->columns;
        $filter = $exportRequestInfo->filter;

        $buyer_id = $filter->buyer_id && !empty($filter->buyer_id) ? $filter->buyer_id : '';
        $supplier_id = $filter->supplier_id && !empty($filter->supplier_id) ? $filter->supplier_id : '';
        $roll_no = $filter->factory_roll_no && !empty($filter->factory_roll_no) ? $filter->factory_roll_no : '';
        $sup_roll_no = $filter->supplier_roll_no && !empty($filter->supplier_roll_no) ? $filter->supplier_roll_no : '';
        $inv_no = $filter->inv_no && !empty($filter->inv_no) ? $filter->inv_no : '';
        $challan_no = $filter->challan_no && !empty($filter->challan_no) ? $filter->challan_no : '';
        $package_qty = $filter->package_qty && !empty($filter->package_qty) ? $filter->package_qty : '';

        $query = DB::table('mbm_store_inventory.st_inspection_fabric AS f')
            ->select('f.*', 'im.imp_code', 'im.inv_no', 's.sup_name', 'b.b_name', 'g.package', 'st.stl_no')
            ->leftJoin('mbm_store_inventory.gate_in_details AS gid', 'f.gi_child_id', 'gid.id')
            ->leftJoin('mbm_store_inventory.gate_in AS g', 'gid.gate_in_id', 'g.id')
            ->leftJoin('mbmcomm.import_master AS im', 'gid.import_master_id', 'im.id')
            ->leftJoin('mr_supplier AS s', 'g.mr_supplier_id', 's.sup_id')
            ->leftJoin('mr_buyer AS b', 'g.mr_buyer_b_id', 'b.b_id')
            ->leftJoin('mr_style AS st', 'f.stl_id', 'st.stl_id')
            ->when($inv_no, function ($q) use ($inv_no) {
                $q->where('im.imp_code', 'LIKE', "%{$inv_no}%");
            })
            ->when($challan_no, function ($q) use ($challan_no) {
                $q->where('im.inv_no', 'LIKE', "%{$challan_no}%");
            })
            ->when($roll_no, function ($q) use ($roll_no) {
                $q->where('f.roll_no', 'LIKE', "%{$roll_no}%");
            })
            ->when($sup_roll_no, function ($q) use ($sup_roll_no) {
                $q->where('f.sup_roll_no', 'LIKE', "%{$sup_roll_no}%");
            })
            ->when($buyer_id, function ($q) use ($buyer_id) {
                $q->where('g.mr_buyer_b_id', $buyer_id);
            })
            ->when($supplier_id, function ($q) use ($supplier_id) {
                $q->where('g.mr_supplier_id', $supplier_id);
            })
            ->when($package_qty, function ($q) use ($package_qty) {
                $q->where('g.package', $package_qty);
            })
            ->when($filter->search, function ($q) use ($filter) {
                $q->where(function ($q) use ($filter) {
                    $q->where('im.imp_code', 'LIKE', "%{$filter->search}%")
                        ->orWhere('im.inv_no', 'LIKE', "%{$filter->search}%")
                        ->orWhere('f.roll_no', 'LIKE', "%{$filter->search}%")
                        ->orWhere('f.sup_roll_no', 'LIKE', "%{$filter->search}%")
                        ->orWhere('g.mr_buyer_b_id', 'LIKE', "%{$filter->search}%")
                        ->orWhere('g.mr_supplier_id', 'LIKE', "%{$filter->search}%")
                        ->orWhere('st.stl_no', 'LIKE', "%{$filter->search}%")
                        ->orWhere('b.b_name', 'LIKE', "%{$filter->search}%")
                        ->orWhere('s.sup_name', 'LIKE', "%{$filter->search}%")
                        ->orWhere('g.package', 'LIKE', "%{$filter->search}%");
                });
            })
            ->when($filter->orderBy && $filter->orderDir, function ($q) use ($filter) {
                $q->orderBy($filter->orderBy, $filter->orderDir);
            })->get();

        return Excel::download(new FebricInspectionExport($query, $columns), 'Febric_inspaction.csv');
    }

    public function exportExcelrollList()
    {
        $exportRequestInfo = json_decode(request()->get('q'));
        $columns = $exportRequestInfo->columns;
        $filter = $exportRequestInfo->filter;

        $buyer_id = $filter->buyer_id && !empty($filter->buyer_id) ? $filter->buyer_id : '';
        $supplier_id = $filter->supplier_id && !empty($filter->supplier_id) ? $filter->supplier_id : '';
        $roll_no = $filter->factory_roll_no && !empty($filter->factory_roll_no) ? $filter->factory_roll_no : '';
        $sup_roll_no = $filter->supplier_roll_no && !empty($filter->supplier_roll_no) ? $filter->supplier_roll_no : '';
        $inv_no = $filter->inv_no && !empty($filter->inv_no) ? $filter->inv_no : '';
        $challan_no = $filter->challan_no && !empty($filter->challan_no) ? $filter->challan_no : '';
        $package_qty = $filter->package_qty && !empty($filter->package_qty) ? $filter->package_qty : '';

        $query = DB::table('mbm_store_inventory.st_inspection_fabric AS f')
            ->select('f.*', 'im.imp_code', 'im.inv_no', 's.sup_name', 'b.b_name', 'g.package', 'st.stl_no')
            ->leftJoin('mbm_store_inventory.gate_in_details AS gid', 'f.gi_child_id', 'gid.id')
            ->leftJoin('mbm_store_inventory.gate_in AS g', 'gid.gate_in_id', 'g.id')
            ->leftJoin('mbmcomm.import_master AS im', 'gid.import_master_id', 'im.id')
            ->leftJoin('mr_supplier AS s', 'g.mr_supplier_id', 's.sup_id')
            ->leftJoin('mr_buyer AS b', 'g.mr_buyer_b_id', 'b.b_id')
            ->leftJoin('mr_style AS st', 'f.stl_id', 'st.stl_id')
            ->when($inv_no, function ($q) use ($inv_no) {
                $q->where('im.imp_code', 'LIKE', "%{$inv_no}%");
            })
            ->when($challan_no, function ($q) use ($challan_no) {
                $q->where('im.inv_no', 'LIKE', "%{$challan_no}%");
            })
            ->when($roll_no, function ($q) use ($roll_no) {
                $q->where('f.roll_no', 'LIKE', "%{$roll_no}%");
            })
            ->when($sup_roll_no, function ($q) use ($sup_roll_no) {
                $q->where('f.sup_roll_no', 'LIKE', "%{$sup_roll_no}%");
            })
            ->when($buyer_id, function ($q) use ($buyer_id) {
                $q->where('g.mr_buyer_b_id', $buyer_id);
            })
            ->when($supplier_id, function ($q) use ($supplier_id) {
                $q->where('g.mr_supplier_id', $supplier_id);
            })
            ->when($package_qty, function ($q) use ($package_qty) {
                $q->where('g.package', $package_qty);
            })
            ->when($filter->search, function ($q) use ($filter) {
                $q->where(function ($q) use ($filter) {
                    $q->where('im.imp_code', 'LIKE', "%{$filter->search}%")
                        ->orWhere('im.inv_no', 'LIKE', "%{$filter->search}%")
                        ->orWhere('f.roll_no', 'LIKE', "%{$filter->search}%")
                        ->orWhere('f.sup_roll_no', 'LIKE', "%{$filter->search}%")
                        ->orWhere('g.mr_buyer_b_id', 'LIKE', "%{$filter->search}%")
                        ->orWhere('g.mr_supplier_id', 'LIKE', "%{$filter->search}%")
                        ->orWhere('st.stl_no', 'LIKE', "%{$filter->search}%")
                        ->orWhere('s.sup_name', 'LIKE', "%{$filter->search}%")
                        ->orWhere('b.b_name', 'LIKE', "%{$filter->search}%")
                        ->orWhere('g.package', 'LIKE', "%{$filter->search}%");
                });
            })
            ->when($filter->orderBy && $filter->orderDir, function ($q) use ($filter) {
                $q->orderBy($filter->orderBy, $filter->orderDir);
            })->get();

        return Excel::download(new FebricInspectionExport($query, $columns), 'Febric_inspaction.xlsx');
    }
    public function exportPDFrollList()
    {
        $exportRequestInfo = json_decode(request()->get('q'));
        $columns = $exportRequestInfo->columns;
        $filter = $exportRequestInfo->filter;

        $buyer_id = $filter->buyer_id && !empty($filter->buyer_id) ? $filter->buyer_id : '';
        $supplier_id = $filter->supplier_id && !empty($filter->supplier_id) ? $filter->supplier_id : '';
        $roll_no = $filter->factory_roll_no && !empty($filter->factory_roll_no) ? $filter->factory_roll_no : '';
        $sup_roll_no = $filter->supplier_roll_no && !empty($filter->supplier_roll_no) ? $filter->supplier_roll_no : '';
        $inv_no = $filter->inv_no && !empty($filter->inv_no) ? $filter->inv_no : '';
        $challan_no = $filter->challan_no && !empty($filter->challan_no) ? $filter->challan_no : '';
        $package_qty = $filter->package_qty && !empty($filter->package_qty) ? $filter->package_qty : '';

        $query = DB::table('mbm_store_inventory.st_inspection_fabric AS f')
            ->select('f.*', 'im.imp_code', 'im.inv_no', 's.sup_name', 'b.b_name', 'g.package', 'st.stl_no')
            ->leftJoin('mbm_store_inventory.gate_in_details AS gid', 'f.gi_child_id', 'gid.id')
            ->leftJoin('mbm_store_inventory.gate_in AS g', 'gid.gate_in_id', 'g.id')
            ->leftJoin('mbmcomm.import_master AS im', 'gid.import_master_id', 'im.id')
            ->leftJoin('mr_supplier AS s', 'g.mr_supplier_id', 's.sup_id')
            ->leftJoin('mr_buyer AS b', 'g.mr_buyer_b_id', 'b.b_id')
            ->leftJoin('mr_style AS st', 'f.stl_id', 'st.stl_id')
            ->when($inv_no, function ($q) use ($inv_no) {
                $q->where('im.imp_code', 'LIKE', "%{$inv_no}%");
            })
            ->when($challan_no, function ($q) use ($challan_no) {
                $q->where('im.inv_no', 'LIKE', "%{$challan_no}%");
            })
            ->when($roll_no, function ($q) use ($roll_no) {
                $q->where('f.roll_no', 'LIKE', "%{$roll_no}%");
            })
            ->when($sup_roll_no, function ($q) use ($sup_roll_no) {
                $q->where('f.sup_roll_no', 'LIKE', "%{$sup_roll_no}%");
            })
            ->when($buyer_id, function ($q) use ($buyer_id) {
                $q->where('g.mr_buyer_b_id', $buyer_id);
            })
            ->when($supplier_id, function ($q) use ($supplier_id) {
                $q->where('g.mr_supplier_id', $supplier_id);
            })
            ->when($package_qty, function ($q) use ($package_qty) {
                $q->where('g.package', $package_qty);
            })
            ->when($filter->search, function ($q) use ($filter) {
                $q->where(function ($q) use ($filter) {
                    $q->where('im.imp_code', 'LIKE', "%{$filter->search}%")
                        ->orWhere('im.inv_no', 'LIKE', "%{$filter->search}%")
                        ->orWhere('f.roll_no', 'LIKE', "%{$filter->search}%")
                        ->orWhere('f.sup_roll_no', 'LIKE', "%{$filter->search}%")
                        ->orWhere('g.mr_buyer_b_id', 'LIKE', "%{$filter->search}%")
                        ->orWhere('g.mr_supplier_id', 'LIKE', "%{$filter->search}%")
                        ->orWhere('st.stl_no', 'LIKE', "%{$filter->search}%")
                        ->orWhere('s.sup_name', 'LIKE', "%{$filter->search}%")
                        ->orWhere('b.b_name', 'LIKE', "%{$filter->search}%")
                        ->orWhere('g.package', 'LIKE', "%{$filter->search}%");
                });
            })
            ->when($filter->orderBy && $filter->orderDir, function ($q) use ($filter) {
                $q->orderBy($filter->orderBy, $filter->orderDir);
            })->get();

        $pdf = Pdf::loadView('store_inventory.inspection.fabric.pdf', compact('query', 'columns'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('Febric-inspection.pdf');
    }
    public function exportPrintrollList()
    {
        $exportRequestInfo = json_decode(request()->get('q'));
        $columns = $exportRequestInfo->columns;
        $filter = $exportRequestInfo->filter;

        $buyer_id = $filter->buyer_id && !empty($filter->buyer_id) ? $filter->buyer_id : '';
        $supplier_id = $filter->supplier_id && !empty($filter->supplier_id) ? $filter->supplier_id : '';
        $roll_no = $filter->factory_roll_no && !empty($filter->factory_roll_no) ? $filter->factory_roll_no : '';
        $sup_roll_no = $filter->supplier_roll_no && !empty($filter->supplier_roll_no) ? $filter->supplier_roll_no : '';
        $inv_no = $filter->inv_no && !empty($filter->inv_no) ? $filter->inv_no : '';
        $challan_no = $filter->challan_no && !empty($filter->challan_no) ? $filter->challan_no : '';
        $package_qty = $filter->package_qty && !empty($filter->package_qty) ? $filter->package_qty : '';

        $query = DB::table('mbm_store_inventory.st_inspection_fabric AS f')
            ->select('f.*', 'im.imp_code', 'im.inv_no', 's.sup_name', 'b.b_name', 'g.package', 'st.stl_no')
            ->leftJoin('mbm_store_inventory.gate_in_details AS gid', 'f.gi_child_id', 'gid.id')
            ->leftJoin('mbm_store_inventory.gate_in AS g', 'gid.gate_in_id', 'g.id')
            ->leftJoin('mbmcomm.import_master AS im', 'gid.import_master_id', 'im.id')
            ->leftJoin('mr_supplier AS s', 'g.mr_supplier_id', 's.sup_id')
            ->leftJoin('mr_buyer AS b', 'g.mr_buyer_b_id', 'b.b_id')
            ->leftJoin('mr_style AS st', 'f.stl_id', 'st.stl_id')
            ->when($inv_no, function ($q) use ($inv_no) {
                $q->where('im.imp_code', 'LIKE', "%{$inv_no}%");
            })
            ->when($challan_no, function ($q) use ($challan_no) {
                $q->where('im.inv_no', 'LIKE', "%{$challan_no}%");
            })
            ->when($roll_no, function ($q) use ($roll_no) {
                $q->where('f.roll_no', 'LIKE', "%{$roll_no}%");
            })
            ->when($sup_roll_no, function ($q) use ($sup_roll_no) {
                $q->where('f.sup_roll_no', 'LIKE', "%{$sup_roll_no}%");
            })
            ->when($buyer_id, function ($q) use ($buyer_id) {
                $q->where('g.mr_buyer_b_id', $buyer_id);
            })
            ->when($supplier_id, function ($q) use ($supplier_id) {
                $q->where('g.mr_supplier_id', $supplier_id);
            })
            ->when($package_qty, function ($q) use ($package_qty) {
                $q->where('g.package', $package_qty);
            })
            ->when($filter->search, function ($q) use ($filter) {
                $q->where(function ($q) use ($filter) {
                    $q->where('im.imp_code', 'LIKE', "%{$filter->search}%")
                        ->orWhere('im.inv_no', 'LIKE', "%{$filter->search}%")
                        ->orWhere('f.roll_no', 'LIKE', "%{$filter->search}%")
                        ->orWhere('f.sup_roll_no', 'LIKE', "%{$filter->search}%")
                        ->orWhere('g.mr_buyer_b_id', 'LIKE', "%{$filter->search}%")
                        ->orWhere('g.mr_supplier_id', 'LIKE', "%{$filter->search}%")
                        ->orWhere('st.stl_no', 'LIKE', "%{$filter->search}%")
                        ->orWhere('s.sup_name', 'LIKE', "%{$filter->search}%")
                        ->orWhere('b.b_name', 'LIKE', "%{$filter->search}%")
                        ->orWhere('g.package', 'LIKE', "%{$filter->search}%");
                });
            })
            ->when($filter->orderBy && $filter->orderDir, function ($q) use ($filter) {
                $q->orderBy($filter->orderBy, $filter->orderDir);
            })->get();


        return view('store_inventory.inspection.fabric.print', compact('query', 'columns'));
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

    public function insCreate($id)
    {
        $color = material_color_by_id();
        $data['color'] = $color;
        $data['buyer'] = buyer_by_id();
        $data['supplier'] = supplier_by_id();
        $inspection = DB::table('mbm_store_inventory.gate_in AS g')
            ->select(['g.id', 'g.challan_no', 'g.inv_no', 'g.receive_date', 'stl.stl_no', 'p.pi_no', 'g.mr_supplier_id', 'g.mr_buyer_b_id', 'g.total_receive_qty', 'g.stl_description', 'g.construction', 'i.package_qty', 'i.id as ins_id', 'i.inspection_date', 'i.width', 'i.weight', 'i.shrinkage_group', 'i.shade', 'i.qty', 'i.uom', 'i.package_qty'])
            ->where('g.id', $id)
            ->leftJoin('mbm_store_inventory.st_inspection_master AS i', 'i.gi_id', "g.id")
            ->leftJoin('mr_style AS stl', 'stl.stl_id', "g.mr_style_stl_id")
            ->leftJoin('cm_pi_master AS p', 'p.id', "g.pi_id")
            ->first();
        $insColor = DB::table('mbm_store_inventory.gate_in_details')
            ->select('clr_id')
            ->where('gate_in_id', $inspection->id)
            ->pluck('clr_id');
        $inspection->color = collect($insColor)->map(function ($q) use ($color) {
            return [
                'clr_id' => $q,
                'clr_name' => $color[$q]->clr_name
            ];
        });
        if ($inspection->ins_id != '') {
            $inspection->details = DB::table('mbm_store_inventory.st_inspection_fabric')
                ->where('inspection_id', $inspection->ins_id)
                ->orderBy('id', 'asc')
                ->get();
        }
        $data['inspection'] = $inspection;
        return view('store_inventory.inspection.fabric.create', compact('data'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $data['type'] = 'error';
        try {
            DB::table('mbm_store_inventory.st_inspection_fabric')
                ->where('id', $request->id)
                ->update([
                    "before_wash_width" => $request->before_wash_width,
                    "before_wash_length" => $request->before_wash_length,
                    "length_1" => $request->length_1,
                    "length_2" => $request->length_2,
                    "length_3" => $request->length_3,
                    "width_1" => $request->width_1,
                    "width_2" => $request->width_2,
                    "width_3" => $request->width_3,
                    "avg_length" => $request->avg_length,
                    "avg_width" => $request->avg_width,
                    "shrinkage_length" => $request->shrinkage_length,
                    "shrinkage_width" => $request->shrinkage_width,
                    "shrinkage_group" => $request->shrinkage_group,
                    "shade" => $request->shade,
                    "remarks" => $request->remarks,
                    "after_clr_id" => $request->after_clr_id
                ]);
            $data['type'] = 'success';
            $data['message'] = 'Successfully Updated inspection';
            return $data;
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            return $data;
        }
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

    public function getRoll($roll)
    {
        $data['type'] = 'error';
        try {
            $data['value'] = DB::table('mbm_store_inventory.st_inspection_fabric')
                ->where('roll_no', $roll)
                ->first();
            $data['type'] = 'success';
            return $data;
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            return $data;
        }
    }
    public function styleUpdate(Request $request, $id)
    {
        $data['status'] = false;
        DB::beginTransaction();
        try {

            $stl_no = DB::table('mr_style')
                ->select('stl_no')
                ->where('stl_id', $request->stl_id)
                ->first();
            $inspectionFabric = InspectionFabric::findOrFail($id);
            $inspectionFabric->stl_id = $request->stl_id;
            $inspectionFabric->po_id = $request->po_id;
            $inspectionFabric->save();
            $inspectionFabric->stl_no = optional($stl_no)->stl_no;

            $data['value'] = $inspectionFabric;
            $data['status'] = true;
            $data['message'] = 'Data Update Successfully';

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }
    public function inspectionEntry(Request $request)
    {
        $data['type'] = 'error';
        try {
            $roll_po = DB::table('mbm_store_inventory.po_roll')->where('gate_in_id', $request->gate_in_id)->pluck('po_id', 'st_inspection_fabric_id')->toArray();
            // $data['po_list'] = collect($roll_po)->count() > 0 ? DB::table('mr_purchase_order as po')->leftJoin('mr_material_color as m', 'po.clr_id', '=', 'm.clr_id')->whereIn('po.po_id', array_values(array_unique($roll_po)))->selectRaw("po.po_id,CONCAT(po.po_no,' | ',m.clr_name) as po_no")->get() : [];

            $data['inspection_data'] = DB::table('mbm_store_inventory.st_inspection_fabric AS f')
                                            ->select(
                                                "f.id",
                                                "f.inspection_id",
                                                "f.gi_child_id",
                                                "f.sup_roll_no",
                                                "f.status",
                                                "f.shrinkage_group",
                                                "f.shade",
                                                "f.roll_no",
                                                "f.inv_width",
                                                "f.act_width",
                                                "f.inv_yds",
                                                DB::raw("CASE WHEN `f`.`inv_mtr` != NULL THEN `f`.`inv_yds` ELSE cast(`f`.`inv_yds` * 0.9144 as decimal(10,2)) END as inv_mtr"),
                                                // "f.inv_mtr",
                                                "f.remarks",
                                                "f.clr_id",
                                                "f.art_id",
                                                "f.po_id",
                                                "f.after_clr_id",
                                                "f.cutable_witdh",
                                                "f.avg_shrinkage_length",
                                                "f.avg_shrinkage_width",
                                                "f.stl_id",
                                                "f.order_id",
                                                DB::raw('IFNULL(f.before_wash_length, 50) AS before_wash_length'),
                                                DB::raw('IFNULL(f.before_wash_width, 50) AS before_wash_width'),
                                                // 'im.imp_code',
                                                // 'im.inv_no',
                                                // 's.sup_name',
                                                // 'b.b_name',
                                                'g.mr_buyer_b_id as b_id',
                                                'g.package',
                                                // DB::raw("COALESCE(st.stl_no,gst.stl_no) as stl_no"),
                                                'g.challan_no',
                                                'g.receiver_unit_id as unit_id',
                                                'g.inv_no',
                                                'g.mr_supplier_id',
                                                DB::raw("DATE_FORMAT(g.created_at, '%M-%Y') monthyear"),
                                                // 'clr.clr_name',
                                                'f.after_clr_group_name as ref_clr_name',
                                                'im.gi_id as gate_in_id',
                                                // 'pr.po_id'
                                            )
                                            ->leftJoin('mbm_store_inventory.st_inspection_master AS im', 'f.inspection_id', 'im.id')
                                            ->leftJoin('mbm_store_inventory.gate_in AS g', 'im.gi_id', 'g.id')
                                            // ->leftJoin('mbm_store_inventory.gate_in_details AS gd', 'gd.gate_in_id', 'g.id')
                                            // ->leftJoin('mbmcomm.import_master AS im', 'gid.import_master_id', 'im.id')
                                            // ->leftJoin('mr_supplier AS s', 'g.mr_supplier_id', 's.sup_id')
                                            // ->leftJoin('mr_buyer AS b', 'g.mr_buyer_b_id', 'b.b_id')
                                            // ->leftJoin('mr_style AS st', 'f.stl_id', 'st.stl_id')
                                            // ->leftJoin('mr_style AS gst', 'gid.stl_id', 'gst.stl_id')
                                            // ->leftJoin('mr_material_color AS clr', 'f.clr_id', 'clr.clr_id')
                                            // ->leftJoin('mbm_store_inventory.po_roll as pr', 'f.id', 'pr.st_inspection_fabric_id')
                                            ->where([
                                                ['im.gi_id', $request->gate_in_id], ['f.after_clr_group_id', $request->reference_clr_id],
                                                ['f.after_clr_group_code', $request->reference_clr_code], ['f.after_clr_group_name', $request->ref_clr_name],
                                                ['f.stl_id', $request->stl_id],
                                                // ['gd.art_id', $request->art_id]
                                            ])
                                            ->get();

            $st_inspection_fabric_child = DB::table('mbm_store_inventory.st_inspection_fabric_child')->whereIn('inspection_fabric_id', $data['inspection_data']->pluck('id'))->get();
            $data['gate_id_details'] = DB::table('mbm_store_inventory.gate_in_details as gid')
            ->join('cm_pi_details as cpd', 'gid.cm_pi_details_id', 'cpd.id')
            ->join('cm_pi_master as cpm', 'cpd.pi_id', 'cpm.id')
            ->join('mr_order_entry as o', 'gid.order_id', 'o.order_id')
            ->join('mr_style AS gst', 'gid.stl_id', 'gst.stl_id')
            ->leftJoin('mr_article as art', 'gid.art_id', 'art.id')
            ->where('gid.gate_in_id', $request->gate_in_id)
            ->select(
                'gid.id',
                'cpm.pi_no',
                'gid.order_id',
                'art.id as art_id',
                DB::raw("CONCAT(gst.stl_no,' | ',o.order_code) as style_order"),
                'art.id as art_id', 'art.art_name', 'o.order_code', 'o.order_qty', 'art.composition', 'gst.stl_no'
            )
            ->get();

            $orderIds = $data['gate_id_details']->pluck('order_id')->unique()->toArray();

            $clrs = DB::table('mr_purchase_order AS po')->select('c.clr_id as value', DB::raw("CONCAT_WS(' | ', c.clr_name, c.clr_addt_name) as label"))
                        ->leftJoin('mr_material_color AS c', 'c.clr_id', 'po.clr_id')
                        ->whereIn('po.mr_order_entry_order_id', $orderIds)
                        ->get()->unique();

            if ($clrs->count() == 0) {
                $clrs = DB::table('mr_order_entry AS o')->select('c.clr_id as value', DB::raw("CONCAT_WS(' | ', c.clr_name, c.clr_addt_name) as label"))
                            // ->leftJoin('mr_style AS s', 's.stl_id', 'o.stl_id')
                            ->leftJoin('mr_style_color AS sc', 'sc.stl_id', 'o.mr_style_stl_id')
                            ->leftJoin('mr_material_color AS c', 'c.clr_id', 'sc.clr_id')
                            ->whereIn('order_id', $orderIds)->get()->unique();
            }

            $ordWiseInfo = collect($data['gate_id_details'])->keyBy('order_id');
            $buyers = buyer_by_id();
            collect($data['inspection_data'])->map(function ($q) use ($st_inspection_fabric_child, $roll_po, $ordWiseInfo, $buyers) {
                $child = $st_inspection_fabric_child->where('inspection_fabric_id', $q->id)->sortBy('serial');
                if ($child->count() == 0) {
                    $wash = [];
                    array_push($wash, [
                        'id' => null,
                        'before_wash_length' => '50',
                        'length_1' => null,
                        'length_2' => null,
                        'length_3' => null,
                        'before_wash_width' => '50',
                        'width_1' => null,
                        'width_2' => null,
                        'width_3' => null,
                        'avg_length' => null,
                        'avg_width' => null,
                        'shrinkage_length' => null,
                        'shrinkage_width' => null,
                    ]);

                    $q->wash_data = collect($wash);
                } else {
                    $q->wash_data = $child->values();
                }
                $q->po_id = isset($roll_po[$q->id]) ? $roll_po[$q->id] : '';
                $q->order_code = $ordWiseInfo[$q->order_id]->order_code??'';
                $q->order_qty = $ordWiseInfo[$q->order_id]->order_qty??0;
                $q->article = $ordWiseInfo[$q->order_id]->art_name??0;
                $q->art_id = $q->art_id != null?$q->art_id:($ordWiseInfo[$q->order_id]->art_id??null);
                $q->composition = $ordWiseInfo[$q->order_id]->composition??0;
                $q->stl_no = $ordWiseInfo[$q->order_id]->stl_no??0;
                $q->po_id = isset($roll_po[$q->id]) ? $roll_po[$q->id] : '';
                $q->buyer_name = $buyers[$q->b_id]->b_shortname??'';

                return $q;
            });

            $shrinkage_group = DB::table('mbm_store_inventory.st_shrinkage_group');

            /*if (isset($data['inspection_data'][0]->b_id) && $data['inspection_data'][0]->b_id == '68') {
                $shrinkage_group->where('buyer_id', 68);
            } else {
                $shrinkage_group->where('buyer_id', '!=', 68)->orWhereNull('buyer_id');
            }*/
            $data['shrinkage_group'] = $shrinkage_group->get();

            // $colors = collect(material_color_by_id())->map(function ($color) {
            //     $color->label = $color->clr_name . ' | ' . $color->clr_addt_name;
            //     $color->label = trim($color->label, ' | ');

            //     return $color;
            // })->toArray();

            $data['color'] = $clrs;
            $data['articles'] = article_by_id();

            if(isset($data['inspection_data'][0])){
                $data['gate_in_data'] = collect($data['inspection_data'][0])->only(['inv_no', 'challan_no', 'package', 'monthyear']);
                $data['gate_in_data']['hr_unit_short_name'] = unit_by_id()[$data['inspection_data'][0]->unit_id]['hr_unit_short_name']??'';
                $data['gate_in_data']['sup_name'] = supplier_by_id()[$data['inspection_data'][0]->mr_supplier_id]->sup_name??'';
            }else{
                $data['gate_in_data'] = [];
            }
            $data['order_list'] = collect($data['gate_id_details'])->unique('order_id');
            $data['po_list'] = DB::table('mr_purchase_order as po')->leftJoin('mr_material_color as m', 'po.clr_id', '=', 'm.clr_id')->whereIn('po.mr_order_entry_order_id', collect($data['gate_id_details'])->pluck('order_id')->unique()->all())->selectRaw("po.po_id,CONCAT(po.po_no,' | ',m.clr_name) as po_no")->get();

            // $data['invoice_no'] = collect($data['inspection_data'])->first()->inv_no;
            // $data['clr_name'] = collect($data['inspection_data'])->first()->ref_clr_name;
            $data['type'] = 'success';
            return $data;
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            return $data;
        }
    }

    public function inspectionGroupEntry(Request $request)
    {
        $rows = collect($request->rows)->map(function ($row) {
            return collect(json_decode($row));
        });

        // dd($rows, $rows->pluck('gate_in_id'));

        $gateInIds = array_unique($rows->pluck('gate_in_id')->toArray());
        $referenceClrIds = array_unique($rows->pluck('reference_clr_id')->toArray());
        $referenceClrCodes = array_unique($rows->pluck('reference_clr_code')->toArray());
        $referenceClrNames = array_unique($rows->pluck('ref_clr_name')->toArray());
        $styleIds = array_unique($rows->pluck('stl_id')->toArray());

        $data['type'] = 'error';
        try {
            $roll_po = DB::table('mbm_store_inventory.po_roll')->whereIn('gate_in_id', $gateInIds)->pluck('po_id', 'st_inspection_fabric_id')->toArray();
            $data['inspection_data'] = DB::table('mbm_store_inventory.st_inspection_fabric AS f')
                                            ->select(
                                                "f.id",
                                                "f.inspection_id",
                                                "f.gi_child_id",
                                                "f.sup_roll_no",
                                                "f.status",
                                                "f.shrinkage_group",
                                                "f.shade",
                                                "f.roll_no",
                                                "f.inv_width",
                                                "f.act_width",
                                                "f.inv_yds",
                                                DB::raw("CASE WHEN `f`.`inv_mtr` != NULL THEN `f`.`inv_yds` ELSE cast(`f`.`inv_yds` * 0.9144 as decimal(10,2)) END as inv_mtr"),
                                                // "f.inv_mtr",
                                                "f.remarks",
                                                "f.clr_id",
                                                "f.clr_name",
                                                "f.po_id",
                                                "f.after_clr_id",
                                                "f.cutable_witdh",
                                                "f.avg_shrinkage_length",
                                                "f.avg_shrinkage_width",
                                                "f.stl_id",
                                                "f.order_id",
                                                "f.art_id",
                                                DB::raw('IFNULL(f.before_wash_length, 50) AS before_wash_length'),
                                                DB::raw('IFNULL(f.before_wash_width, 50) AS before_wash_width'),
                                                'g.mr_buyer_b_id as b_id',
                                                'g.package',
                                                'g.challan_no',
                                                'g.receiver_unit_id as unit_id',
                                                'g.inv_no',
                                                'g.mr_supplier_id',
                                                'g.shrinkage_sheet',
                                                DB::raw("DATE_FORMAT(g.created_at, '%M-%Y') monthyear"),
                                                'f.after_clr_group_name as ref_clr_name',
                                                'im.gi_id as gate_in_id',
                                                DB::raw("CONCAT_WS('-', g.id, f.after_clr_group_id, IFNULL (f.art_id, 'A'), f.stl_id) as gca"),
                                            )
                                            ->leftJoin('mbm_store_inventory.st_inspection_master AS im', 'f.inspection_id', 'im.id')
                                            ->leftJoin('mbm_store_inventory.gate_in AS g', 'im.gi_id', 'g.id')
                                            ->whereIn('im.gi_id', $gateInIds)
                                            ->whereIn('f.stl_id', $styleIds)
                                            ->whereIn('f.after_clr_group_name', $referenceClrNames)
                                            ->whereIn('f.after_clr_group_code', $referenceClrCodes)
                                            ->whereIn('f.after_clr_group_id', $referenceClrIds)
                                            ->orderBy('g.challan_no')
                                            ->get();//->groupBy('gca');

            $buyers = array_unique($data['inspection_data']->pluck('b_id')->toArray());
            $articls = article_by_id();
            $d = $data['inspection_data']->map(function($data) use ($articls) {
                $data->art_name = $articls[$data->art_id]->art_name;

                $data->ica = $data->inv_no . ' | ' . $data->clr_name . ' | ' . $data->art_name;

                return $data;
            })->pluck('ica');

            $data['title'] = implode(', ', array_unique($d->toArray()));

            if (count($buyers) > 1) {
                throw new UserDisplayableException('You can not perform shade shirnkage with multiple buyer\'s fabrics!');
            }

            $st_inspection_fabric_child = DB::table('mbm_store_inventory.st_inspection_fabric_child')->whereIn('inspection_fabric_id', $data['inspection_data']->pluck('id'))->get();

            $data['gate_id_details'] = DB::table('mbm_store_inventory.gate_in_details as gid')
                                            ->join('cm_pi_details as cpd', 'gid.cm_pi_details_id', 'cpd.id')
                                            ->join('cm_pi_master as cpm', 'cpd.pi_id', 'cpm.id')
                                            ->join('mr_order_entry as o', 'gid.order_id', 'o.order_id')
                                            ->join('mr_style AS gst', 'gid.stl_id', 'gst.stl_id')
                                            ->leftJoin('mr_article as art', 'gid.art_id', 'art.id')
                                            ->whereIn('gid.gate_in_id', $gateInIds)
                                            ->select(
                                                'gid.gate_in_id',
                                                'gid.id',
                                                'cpm.pi_no',
                                                'gid.order_id',
                                                DB::raw("CONCAT(gst.stl_no,' | ',o.order_code) as style_order"),
                                                'art.id as art_id', 'art.art_name', 'o.order_code', 'o.order_qty', 'art.composition', 'gst.stl_no'
                                            )
                                            ->get();//->groupBy('gate_in_id')

            $orderIds = $data['gate_id_details']->pluck('order_id')->unique()->toArray();

            $clrs = DB::table('mr_purchase_order AS po')->select('c.clr_id as value', DB::raw("CONCAT_WS(' | ', c.clr_name, c.clr_addt_name) as label"))
                        ->leftJoin('mr_material_color AS c', 'c.clr_id', 'po.clr_id')
                        ->whereIn('po.mr_order_entry_order_id', $orderIds)
                        ->get()->unique();

            if ($clrs->count() == 0) {
                $clrs = DB::table('mr_order_entry AS o')->select('c.clr_id as value', DB::raw("CONCAT_WS(' | ', c.clr_name, c.clr_addt_name) as label"))
                            // ->leftJoin('mr_style AS s', 's.stl_id', 'o.stl_id')
                            ->leftJoin('mr_style_color AS sc', 'sc.stl_id', 'o.mr_style_stl_id')
                            ->leftJoin('mr_material_color AS c', 'c.clr_id', 'sc.clr_id')
                            ->whereIn('order_id', $orderIds)->get()->unique();
            }

            $ordWiseInfo = collect($data['gate_id_details'])->keyBy('order_id');

            $buyers = buyer_by_id();

            collect($data['inspection_data'])->map(function ($q) use ($st_inspection_fabric_child, $roll_po, $ordWiseInfo, $buyers) {
                $child = $st_inspection_fabric_child->where('inspection_fabric_id', $q->id)->sortBy('serial');
                if ($child->count() == 0) {
                    $wash = [];
                    array_push($wash, [
                        'id' => null,
                        'before_wash_length' => '50',
                        'length_1' => null,
                        'length_2' => null,
                        'length_3' => null,
                        'before_wash_width' => '50',
                        'width_1' => null,
                        'width_2' => null,
                        'width_3' => null,
                        'avg_length' => null,
                        'avg_width' => null,
                        'shrinkage_length' => null,
                        'shrinkage_width' => null,
                    ]);

                    $q->wash_data = collect($wash);
                } else {
                    $q->wash_data = $child->values();
                }

                $q->po_id = isset($roll_po[$q->id]) ? $roll_po[$q->id] : '';
                $q->order_code = $ordWiseInfo[$q->order_id]->order_code??'';
                $q->order_qty = $ordWiseInfo[$q->order_id]->order_qty??0;
                $q->article = $ordWiseInfo[$q->order_id]->art_name??0;
                $q->composition = $ordWiseInfo[$q->order_id]->composition??0;
                $q->stl_no = $ordWiseInfo[$q->order_id]->stl_no??0;
                $q->po_id = isset($roll_po[$q->id]) ? $roll_po[$q->id] : '';
                $q->buyer_name = $buyers[$q->b_id]->b_shortname??'';

                return $q;
            });

            $shrinkage_group = DB::table('mbm_store_inventory.st_shrinkage_group');

            $data['shrinkage_group'] = $shrinkage_group->get();

            // $colors = collect(material_color_by_id())->map(function ($color) {
            //     $color->label = $color->clr_name . ' | ' . $color->clr_addt_name;
            //     $color->label = trim($color->label, ' | ');

            //     return $color;
            // })->toArray();

            $data['color'] = $clrs;

            if(isset($data['inspection_data'][0])){
                $data['gate_in_data'] = collect($data['inspection_data'][0])->only(['inv_no', 'challan_no', 'package', 'monthyear']);
                $data['gate_in_data']['hr_unit_short_name'] = unit_by_id()[$data['inspection_data'][0]->unit_id]['hr_unit_short_name']??'';
                $data['gate_in_data']['sup_name'] = supplier_by_id()[$data['inspection_data'][0]->mr_supplier_id]->sup_name??'';
            } else {
                $data['gate_in_data'] = [];
            }

            $data['order_list'] = collect($data['gate_id_details'])->unique('order_id');

            $data['po_list'] = DB::table('mr_purchase_order as po')->leftJoin('mr_material_color as m', 'po.clr_id', '=', 'm.clr_id')->whereIn('po.mr_order_entry_order_id', collect($data['gate_id_details'])->pluck('order_id')->unique()->all())->selectRaw("po.po_id,CONCAT(po.po_no,' | ',m.clr_name) as po_no")->get();

            $data['type'] = 'success';

            return $data;
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();

            return response()->json($data, 400);
        }

    }

    public function inspectionBulkStore(Request $request)
    {
        $data['type'] = 'error';
        DB::beginTransaction();
        try {

            // dd($request->inspection_data[0]['wash_data']);
            $st_inspection_fabric_child_ids = DB::table('mbm_store_inventory.st_inspection_fabric_child')->whereIn('inspection_fabric_id', collect($request->inspection_data)->pluck('id'))->pluck('id')->toArray();
            if(isset($request->gate_id) && $request->gate_id != '' && isset($request->shrinkage_sheet) && $request->shrinkage_sheet != ''){
                DB::table('mbm_store_inventory.gate_in')->where('id', $request->gate_id)->update(['shrinkage_sheet' => $request->shrinkage_sheet]);
            }
            $new_st_inspection_fabric_child_ids = [];
            $counter = 0;
            $inspectionData = collect($request->inspection_data)->chunk(50);
            $colors = material_color_by_id();

            foreach ($inspectionData as $inspection_data) {

                foreach ($inspection_data as $inspection) {
                    $inspection_fabric = InspectionFabric::findOrFail($inspection['id']);
                    if(!empty($inspection['after_clr_id']))
                    {
                        if($inspection['after_clr_id'] != $inspection_fabric->after_clr_group_id)
                        {
                            $reference_clr_code = 1;
                            $max_reference_clr_code = InspectionFabric::where([
                                'inspection_id'=> $inspection['inspection_id'],
                                'after_clr_group_id' => $inspection['after_clr_id'],
                                // 'after_clr_group_name'=> !is_null($colors[$inspection['after_clr_id']]->clr_addt_name) || strlen($colors[$inspection['after_clr_id']]->clr_addt_name) != 0 ? $colors[$inspection['after_clr_id']]->clr_addt_name : $colors[$inspection['after_clr_id']]->clr_name,
                            ])->max('after_clr_group_code');
                            if(!$max_reference_clr_code)
                            {
                                $max_reference_clr_code = InspectionFabric::where('inspection_id',$inspection['inspection_id'])->max('after_clr_group_code');
                                $reference_clr_code = $max_reference_clr_code + 1;
                            }else{
                                $reference_clr_code = $max_reference_clr_code;
                            }

                            $inspection_fabric->update(collect($inspection)->only([
                                'act_width', 'order_id', 'stl_id', 'po_id', 'gi_child_id', 'shrinkage_group',
                                 'shade', 'remarks', 'after_clr_id', 'avg_shrinkage_length', 'avg_shrinkage_width', 'art_id'
                                ])->merge([
                                'inspection_entry_status' => 1,
                                'after_clr_group_id' => $inspection['after_clr_id'],
                                'after_clr_group_name'=> !is_null($colors[$inspection['after_clr_id']]->clr_addt_name) || strlen($colors[$inspection['after_clr_id']]->clr_addt_name) != 0 ? $colors[$inspection['after_clr_id']]->clr_addt_name : $colors[$inspection['after_clr_id']]->clr_name,
                                'after_clr_group_code' => $reference_clr_code
                                ])->all());
                        }else{
                            $inspection_fabric->update(collect($inspection)->only([
                                'act_width', 'order_id', 'stl_id', 'po_id', 'gi_child_id', 'shrinkage_group',
                                 'shade', 'remarks', 'after_clr_id', 'avg_shrinkage_length', 'avg_shrinkage_width', 'art_id'
                                ])->merge(['inspection_entry_status' => 1])->all());
                        }
                    }else{
                        $inspection_fabric->update(collect($inspection)->only([
                            'act_width', 'order_id', 'stl_id', 'po_id', 'gi_child_id', 'shrinkage_group',
                             'shade', 'remarks', 'after_clr_id', 'avg_shrinkage_length', 'avg_shrinkage_width', 'art_id'
                            ])->merge(['inspection_entry_status' => 1])->all());
                    }


                    foreach ($inspection['wash_data'] as $w_key => $wash_data) {
                        $inspection_fabric_child = InspectionFabricChild::updateOrCreate(
                            ['id' => $wash_data['id']],
                            collect($wash_data)->only([
                                'before_wash_width', 'before_wash_length',
                                'length_1', 'length_2', 'length_3',
                                'width_1', 'width_2', 'width_3',
                                'avg_length', 'avg_width', 'shrinkage_length', 'shrinkage_width'
                            ])->merge([
                                'inspection_fabric_id' => $inspection_fabric->id ??  null,
                                'inspection_id' => $inspection_fabric->inspection_id ??  null,
                                'gi_child_id' => $inspection_fabric->gi_child_id ??  null,
                                'serial' => $w_key + 1 ??  null,
                                'updated_by' => auth()->user()->id
                            ])->all()
                        );
                        $new_st_inspection_fabric_child_ids[] = $inspection_fabric_child->id;
                        if ($inspection_fabric && $inspection_fabric_child) {
                            $counter++;
                        }
                    }
                    DB::table('mbm_store_inventory.po_roll')->where('st_inspection_fabric_id', $inspection['id'])->update(["po_id" => $inspection['po_id'], 'gate_in_id' => $inspection['gate_in_id']]);
                }
            }
            $removed_st_inspection_fabric_child_ids = array_diff($st_inspection_fabric_child_ids, $new_st_inspection_fabric_child_ids);
            if (count($removed_st_inspection_fabric_child_ids) > 0) {
                DB::table('mbm_store_inventory.st_inspection_fabric_child')->whereIn('id', $removed_st_inspection_fabric_child_ids)->delete();
            }
            if ($counter > 0) {
                $data['type'] = 'success';
                $data['message'] = 'Successfully Updated inspection';
            } else {
                $data['message'] = 'Failed To Update';
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function inspectionBulkStoreByGrp(Request $request)
    {
        $data['type'] = 'error';
        DB::beginTransaction();
        try {

            if (!$request->has('rows')) {
                throw new UserDisplayableException('Invalid Request');
            }

            $rows = collect($request->rows)->map(function ($row) {
                return collect($row);
            });

            // dd($rows);

            $gateIns = array_unique($rows->pluck('gate_in_id')->toArray());
            $clrNames = array_unique($rows->pluck('ref_clr_name')->toArray());
            $styles = array_unique($rows->pluck('stl_id')->toArray());

            $fabricIds = array_unique(collect($request->inspection_data)->pluck('id')->toArray());

            // dd($request->inspection_data[0]['wash_data']);
            $st_inspection_fabric_child_ids = DB::table('mbm_store_inventory.st_inspection_fabric_child')->whereIn('inspection_fabric_id', $fabricIds)->pluck('id')->toArray();
            // dd($st_inspection_fabric_child_ids);
            // dd($st_inspection_fabric_child_ids);
            if(count($gateIns) > 0 && $request->shrinkage_sheet != ''){
                DB::table('mbm_store_inventory.gate_in')->whereIn('id', $gateIns)->update(['shrinkage_sheet' => $request->shrinkage_sheet]);
            }
            $new_st_inspection_fabric_child_ids = [];
            $counter = 0;
            $inspectionData = collect($request->inspection_data)->chunk(50);
            $colors = material_color_by_id();

            foreach ($inspectionData as $inspection_data) {

                foreach ($inspection_data as $inspection) {
                    $inspection_fabric = InspectionFabric::findOrFail($inspection['id']);

                    if(!empty($inspection['after_clr_id']))
                    {
                        if($inspection['after_clr_id'] != $inspection_fabric->after_clr_group_id)
                        {
                            $reference_clr_code = 1;
                            $max_reference_clr_code = InspectionFabric::where([
                                                                            'inspection_id'=> $inspection['inspection_id'],
                                                                            'after_clr_group_id' => $inspection['after_clr_id'],
                                                                            // 'after_clr_group_name'=> $colors[$inspection['after_clr_id']]->clr_name
                                                                        ])->max('after_clr_group_code');

                            if(!$max_reference_clr_code) {
                                $max_reference_clr_code = InspectionFabric::where('inspection_id',$inspection['inspection_id'])->max('after_clr_group_code');
                                $reference_clr_code = $max_reference_clr_code + 1;
                            } else {
                                $reference_clr_code = $max_reference_clr_code;
                            }

                            $inspection_fabric->update(collect($inspection)->only([
                                'act_width', 'order_id', 'stl_id', 'po_id', 'gi_child_id', 'shrinkage_group',
                                 'shade', 'remarks', 'after_clr_id', 'avg_shrinkage_length', 'avg_shrinkage_width', 'art_id'
                                ])->merge([
                                'inspection_entry_status' => 1,
                                'after_clr_group_id' => $inspection['after_clr_id'],
                                'after_clr_group_name'=> !is_null($colors[$inspection['after_clr_id']]->clr_addt_name) || strlen($colors[$inspection['after_clr_id']]->clr_addt_name) != 0 ? $colors[$inspection['after_clr_id']]->clr_addt_name : $colors[$inspection['after_clr_id']]->clr_name,
                                'after_clr_group_code' => $reference_clr_code
                                ])->all());
                        } else {
                            // dd(collect($inspection)->only([
                            //     'act_width', 'order_id', 'stl_id', 'po_id', 'gi_child_id', 'shrinkage_group',
                            //      'shade', 'remarks', 'after_clr_id', 'avg_shrinkage_length', 'avg_shrinkage_width', 'art_id'
                            //     ])->merge(['inspection_entry_status' => 1])->all());
                            $inspection_fabric->update(
                                collect($inspection)->only([
                                'act_width', 'order_id', 'stl_id', 'po_id', 'gi_child_id', 'shrinkage_group',
                                 'shade', 'remarks', 'after_clr_id', 'avg_shrinkage_length', 'avg_shrinkage_width', 'art_id'
                                ])->merge(['inspection_entry_status' => 1])->all()
                            );
                        }
                    } else {
                        $inspection_fabric->update(collect($inspection)->only([
                            'act_width', 'order_id', 'stl_id', 'po_id', 'gi_child_id', 'shrinkage_group',
                             'shade', 'remarks', 'after_clr_id', 'avg_shrinkage_length', 'avg_shrinkage_width', 'art_id'
                            ])->merge(['inspection_entry_status' => 1])->all());
                    }

                    foreach ($inspection['wash_data'] as $w_key => $wash_data) {
                        $inspection_fabric_child = InspectionFabricChild::updateOrCreate(
                            ['id' => $wash_data['id']],
                            collect($wash_data)->only([
                                'before_wash_width', 'before_wash_length',
                                'length_1', 'length_2', 'length_3',
                                'width_1', 'width_2', 'width_3',
                                'avg_length', 'avg_width', 'shrinkage_length', 'shrinkage_width'
                            ])->merge([
                                'inspection_fabric_id' => $inspection_fabric->id ??  null,
                                'inspection_id' => $inspection_fabric->inspection_id ??  null,
                                'gi_child_id' => $inspection_fabric->gi_child_id ??  null,
                                'serial' => $w_key + 1 ??  null,
                                'updated_by' => auth()->user()->id
                            ])->all()
                        );

                        $new_st_inspection_fabric_child_ids[] = $inspection_fabric_child->id;
                        if ($inspection_fabric && $inspection_fabric_child) {
                            $counter++;
                        }
                    }

                    DB::table('mbm_store_inventory.po_roll')->where('st_inspection_fabric_id', $inspection['id'])->update(["po_id" => $inspection['po_id'], 'gate_in_id' => $inspection['gate_in_id']]);
                }
            }

            $removed_st_inspection_fabric_child_ids = array_diff($st_inspection_fabric_child_ids, $new_st_inspection_fabric_child_ids);

            if (count($removed_st_inspection_fabric_child_ids) > 0) {
                DB::table('mbm_store_inventory.st_inspection_fabric_child')->whereIn('id', $removed_st_inspection_fabric_child_ids)->delete();
            }

            if ($counter > 0) {
                $data['type'] = 'success';
                $data['message'] = 'Successfully Updated inspection';
            } else {
                $data['message'] = 'Failed To Update';
            }

            DB::commit();

            return response()->json($data);
        } catch (\Exception $e) {
            DB::rollback();

            $data['message'] = $e->getMessage();

            return response()->json($data, 400);
        }
    }

    public function inspectionExcel(Request $request)
    {
        $data['type'] = 'error';
        try {
            $query = DB::table('mbm_store_inventory.st_inspection_fabric AS f')
                                            ->select(
                                                'f.*',
                                                'o.order_code',
                                                DB::raw("COALESCE((CASE WHEN f.order_id = '0' THEN NULL ELSE f.order_id END),gid.order_id) as order_id"),
                                                DB::raw("COALESCE((CASE WHEN f.stl_id = '0' THEN NULL ELSE f.stl_id END),gid.stl_id) as stl_id"),
                                                DB::raw('IFNULL(f.before_wash_length, 50) AS before_wash_length'),
                                                DB::raw('IFNULL(f.before_wash_width, 50) AS before_wash_width'),
                                                'im.imp_code',
                                                'im.inv_no',
                                                's.sup_name',
                                                'b.b_name',
                                                'g.package',
                                                DB::raw("COALESCE(st.stl_no,gst.stl_no) as stl_no"),
                                                'g.challan_no',
                                                'clr.clr_name',
                                                // 'f.clr_name as ref_clr_name',
                                                'f.after_clr_group_name',
                                                DB::raw("CASE WHEN f.after_clr_group_name = null THEN f.clr_name ELSE f.after_clr_group_name END as ref_clr_name"),
                                                DB::raw("CASE WHEN f.after_clr_group_id = null THEN f.clr_name ELSE f.after_clr_group_id END as ref_clr_id"),
                                                'gid.gate_in_id',
                                                'pim.pi_no',
                                                // 'pr.po_id',
                                                'art.composition',
                                                'art.art_name',
                                                'g.shrinkage_sheet',
                                                'g.mr_buyer_b_id',
                                                // 'g.package'
                                            )
                                            ->leftJoin('mbm_store_inventory.st_inspection_master AS inm', 'f.inspection_id', 'inm.id')
                                            ->leftJoin('mbm_store_inventory.gate_in_details AS gid', 'f.gi_child_id', 'gid.id')
                                            ->leftJoin('cm_pi_master AS pim', 'pim.id', 'gid.pi_id')
                                            ->leftJoin('mbm_store_inventory.gate_in AS g', 'gid.gate_in_id', 'g.id')
                                            ->leftJoin('mbmcomm.import_master AS im', 'gid.import_master_id', 'im.id')
                                            ->leftJoin('mr_supplier AS s', 'g.mr_supplier_id', 's.sup_id')
                                            ->leftJoin('mr_buyer AS b', 'g.mr_buyer_b_id', 'b.b_id')
                                            ->leftJoin('mr_style AS st', 'f.stl_id', 'st.stl_id')
                                            ->leftJoin('mr_style AS gst', 'gid.stl_id', 'gst.stl_id')
                                            ->leftJoin('mr_material_color AS clr', 'f.clr_id', 'clr.clr_id')
                                            // ->leftJoin('mbm_store_inventory.po_roll as pr', 'f.id', 'pr.st_inspection_fabric_id')
                                            ->leftJoin('mr_article AS art', 'f.art_id', 'art.id')
                                            ->leftJoin('mr_order_entry as o', 'o.order_id', 'f.order_id');

            if($request->has('gate_in_id')) {
                $query = $query->where('inm.gi_id', $request->gate_in_id);
            }
            if($request->has('reference_clr_id')) {
                $query = $query->where('f.after_clr_group_id', $request->reference_clr_id);
            }

            if($request->has('ref_clr_name') && !is_null($request->ref_clr_name) && $request->ref_clr_name !== "null") {
                $query = $query->where('f.after_clr_group_name', $request->ref_clr_name);
            }
            if($request->has('reference_clr_code') && !is_null($request->reference_clr_code) && $request->reference_clr_code !== "null") {
                $query = $query->where('f.after_clr_group_code', $request->reference_clr_code);
            }
            if($request->has('stl_id') && !is_null($request->stl_id)) {
                $query = $query->where('f.stl_id', $request->stl_id);
            }
            $data['inspection_data'] = $query->get();

            $data['orders'] = implode(', ', array_unique($data['inspection_data']->pluck('order_code')->toArray()));

            $color = material_color_by_id();

            $st_inspection_fabric_child = DB::table('mbm_store_inventory.st_inspection_fabric_child')->whereIn('inspection_fabric_id', $data['inspection_data']->pluck('id'))->get();

            collect($data['inspection_data'])->map(function ($q) use ($st_inspection_fabric_child, $color) {
                $child = $st_inspection_fabric_child->where('inspection_fabric_id', $q->id)->sortBy('serial');
                if ($child->count() == 0) {
                    $wash = [];
                    array_push($wash, [
                        'id' => null,
                        'before_wash_length' => '50',
                        'length_1' => null,
                        'length_2' => null,
                        'length_3' => null,
                        'before_wash_width' => '50',
                        'width_1' => null,
                        'width_2' => null,
                        'width_3' => null,
                        'avg_length' => null,
                        'avg_width' => null,
                        'shrinkage_length' => null,
                        'shrinkage_width' => null,
                    ]);

                    $q->wash_data = collect($wash);
                } else {
                    $q->wash_data = $child->values();
                }

                $q->color_addt_name = isset($color[$q->ref_clr_id]) && isset($color[$q->ref_clr_id]->clr_addt_name) ? $color[$q->ref_clr_id]->clr_addt_name : '';

                return $q;
            });

            // dd($data['inspection_data']);

            $no_of_wash = $data['inspection_data'][0]->wash_data->count();
            $shrinkage_sheet = null;
            $buyer_id = null;
            if (isset($data['inspection_data'][0])) {
                $shrinkage_sheet = $data['inspection_data'][0]->shrinkage_sheet;
                $buyer_id = $data['inspection_data'][0]->mr_buyer_b_id;
            }

            $shrinkage_group_id =  collect($data['inspection_data'])->unique('shrinkage_group')->whereNotNull('shrinkage_group')->pluck('shrinkage_group');

            if (count($shrinkage_group_id) > 0) {
                $data_shrinkage_group = DB::table('mbm_store_inventory.st_shrinkage_group')
                ->select('min_length_percentage', 'max_length_percentage', 'min_width_percentage', 'max_width_percentage', 'group')
                    ->whereIn('group', $shrinkage_group_id);

                if ($buyer_id == '68' && $shrinkage_sheet == '1') {
                    $data_shrinkage_group->where('buyer_id', $buyer_id);
                } else {
                    $data_shrinkage_group->where('buyer_id', 0);
                }
                if ($no_of_wash == 1) {
                    $data_shrinkage_group->where('stage', 'one');
                } else {
                    $data_shrinkage_group->where('stage', 'many');
                }
                $data_shrinkage_group = $data_shrinkage_group->get()->keyBy('group');


                $inspection_data_all = $data['inspection_data'];

                $data['shrinkageGroupData'] = collect($data['inspection_data']->unique('shrinkage_group')->whereNotNull('shrinkage_group')->groupBy(['shrinkage_group']))->map(function ($value, $key) use ($data_shrinkage_group, $inspection_data_all) {

                    $data = $value[0];
                    $countAllData = collect($inspection_data_all)->where('shrinkage_group', $key)->count();

                    $data_sg = $data_shrinkage_group[$data->shrinkage_group]??'';
                    if($data_sg != ''){
                        $value->shrinkage_string = 'SG# ' . $key . ' : L= ' . $data_sg->min_length_percentage . ' to ' . $data_sg->max_length_percentage . ' %, ' . 'W= ' . $data_sg->min_width_percentage . ' to ' . $data_sg->max_width_percentage . ' %= ' . $countAllData . ' rl ';
                    }else{
                        $value->shrinkage_string = 'SG# ' . $key . ' : L= ' . '' . ' to ' . '' . ' %, ' . 'W= ' . '' . ' to ' . '' . ' %= ' . $countAllData . ' rl ';
                    }

                    return $value->shrinkage_string;
                });
            } else {
                $data['shrinkageGroupData'] = [];
            }

            $gate_id_details = DB::table('mbm_store_inventory.gate_in_details as gid')
            ->leftJoin('cm_pi_details as cpd', 'gid.cm_pi_details_id', 'cpd.id')
            ->leftJoin('cm_pi_master as cpm', 'cpd.pi_id', 'cpm.id')
            ->leftJoin('mr_order_entry as o', 'gid.order_id', 'o.order_id')
            ->leftJoin('mr_style AS gst', 'gid.stl_id', 'gst.stl_id')
            ->leftJoin('mr_article as art', 'gid.art_id', 'art.id')
            ->where('gid.gate_in_id', $request->gate_in_id)
                ->select('gid.id', 'cpm.pi_no', 'gid.order_id', 'o.order_code', 'gid.stl_id', 'gst.stl_no', DB::raw("CONCAT(gst.stl_no,' | ',o.order_code) as style_order"), 'art.art_name')
                ->get()->keyBy('id');

            $order_list = collect($gate_id_details)->unique('order_id')->keyBy('order_id');
            $po_list = DB::table('mr_purchase_order')->whereIn('po_id', collect($data['inspection_data'])->pluck('po_id')->unique()->all())->select('po_id', 'po_no', 'clr_id')->get();
            collect($po_list)->map(function ($q) use ($color) {
                $q->po_no = $q->po_no . ' | ' . $color[$q->clr_id]->clr_name ?? null;
                return $q;
            })->values()->all();
            $po_list = $po_list->keyBy('po_id');
            $data['invoice_no'] = collect($data['inspection_data'])->first()->inv_no;
            $data['clr_name'] = collect($data['inspection_data'])->first()->ref_clr_name;


            collect($data['inspection_data'])->map(function ($q) use ($order_list, $po_list, $gate_id_details, $color) {
                $q->style_order = $order_list[$q->order_id]->style_order ?? null;
                $q->po_no = $po_list[$q->po_id]->po_no ?? null;
                $q->pi_no = $gate_id_details[$q->gi_child_id]->pi_no ?? null;
                $q->after_clr_name = $color[$q->after_clr_id]->clr_name ?? null;
                return $q;
            });

            $data['gate'] = DB::table('mbm_store_inventory.gate_in')->where('id', $request->gate_in_id)->first();

            $unit_data = unit_by_id()[$data['gate']->receiver_unit_id] ?? null;
            if (is_null($unit_data)) {
                throw new UserDisplayableException("You do not have the unit permission to download this Shade Shrinkage Report. Challan: " . $data['gate']->challan_no . " and Color: " . $request->ref_clr_name);
            }
            $data['gate']->unit_name = $unit_data['hr_unit_name'] ?? null;
            $data['gate']->hr_unit_logo = $unit_data['hr_unit_logo'] ?? null;
            $data['gate']->pkg_uom_name = uom_by_id()[$data['gate']->pkg_uom_id]->measurement_name ?? null;
            $data['gate']->current_date = date('d-M-y');
            $data['gate']->buyer_name = buyer_by_id()[$data['gate']->mr_buyer_b_id]->b_shortname ?? null;
            $data['gate']->supplier_name = supplier_by_id()[$data['gate']->mr_supplier_id]->sup_name ?? null;
            $data['gate']->composition = $data['inspection_data']->first()->composition ?? null;
            $data['gate']->art_name = $data['inspection_data']->first()->art_name ?? null;
            $data['gate']->color = $request->ref_clr_name ?? null;
            $data['exp_type'] = $request->type;
            $filename = 'Ins_PKG_' . $data['gate']->package . '_' . str_replace('/', '-', $data['gate']->color);

            $data['additional_info'] = DB::table('mbm_store_inventory.st_inspection_fabric_additional_info')->where('gate_in_id', $request->gate_in_id ?? null)->where('ref_clr_name', $request->ref_clr_name ?? null)->where('reference_clr_id', $request->reference_clr_id ?? null)->where('reference_clr_code', $request->reference_clr_code ?? null)->where('stl_id', $request->stl_id ?? null)->first();

            if ($request->type == '4') {
                $filename .= '.xlsx';

                return Excel::download(new ExportFabricInspectionCutMulti($data), $filename);
            }
            if ($request->type == '2') {
                $filename .= '.xlsx';

                return Excel::download(new ExportFabricInspectionMulti($data), $filename);
            }
            if ($request->type == '3') {
                $filename .= '.pdf';
                $export = $data;
                $export['pivot_data'] = $data['inspection_data']->groupBy(['shrinkage_group', 'shade', 'act_width']);
                $pdf = PDF::loadView('store_inventory.inspection.fabric.fabric_inspection_export_type_two_pdf', compact('export'));

                return $pdf->stream($filename);
            }

            $filename .= '.xlsx';

            return Excel::download(new ExportFabricInspection($data), $filename);
        } catch (\Exception $e) {
            unset($data);

            $data['status'] = 'error';
            $data['message'] = $e->getMessage();

            return abort(403, $e->getMessage());
        }
    }

    public function inspectionExcelByGrp(Request $request)
    {
        $data['type'] = 'error';
        try {
            if (!$request->has('rows')) {
                throw new UserDisplayableException('Invalid Request');
            }
            $rows = collect($request->rows);
            $gateIns = array_unique($rows->pluck('gate_in_id')->toArray());
            $clrIds = array_unique($rows->pluck('after_clr_group_id')->toArray());
            $clrNames = array_unique($rows->pluck('after_clr_group_name')->toArray());
            $clrCodes = array_unique($rows->pluck('after_clr_group_code')->toArray());
            $styles = array_unique($rows->pluck('stl_id')->toArray());

            $query = DB::table('mbm_store_inventory.st_inspection_fabric AS f')
                                            ->select(
                                                'f.*',
                                                'o.order_code',
                                                DB::raw("COALESCE((CASE WHEN f.order_id = '0' THEN NULL ELSE f.order_id END),gid.order_id) as order_id"),
                                                DB::raw("COALESCE((CASE WHEN f.stl_id = '0' THEN NULL ELSE f.stl_id END),gid.stl_id) as stl_id"),
                                                DB::raw('IFNULL(f.before_wash_length, 50) AS before_wash_length'),
                                                DB::raw('IFNULL(f.before_wash_width, 50) AS before_wash_width'),
                                                'im.imp_code',
                                                'im.inv_no',
                                                's.sup_name',
                                                'b.b_name',
                                                'g.package',
                                                DB::raw("COALESCE(st.stl_no,gst.stl_no) as stl_no"),
                                                'g.challan_no',
                                                'clr.clr_name',
                                                // 'f.clr_name as ref_clr_name',
                                                'f.after_clr_group_name',
                                                DB::raw("CASE WHEN f.after_clr_group_name = null THEN f.clr_name ELSE f.after_clr_group_name END as ref_clr_name"),
                                                DB::raw("CASE WHEN f.after_clr_group_id = null THEN f.clr_name ELSE f.after_clr_group_id END as ref_clr_id"),
                                                'gid.gate_in_id',
                                                'pim.pi_no',
                                                // 'pr.po_id',
                                                'art.composition',
                                                'art.art_name',
                                                'g.shrinkage_sheet',
                                                'g.mr_buyer_b_id',
                                            )
                                            ->leftJoin('mbm_store_inventory.st_inspection_master AS inm', 'f.inspection_id', 'inm.id')
                                            ->leftJoin('mbm_store_inventory.gate_in_details AS gid', 'f.gi_child_id', 'gid.id')
                                            ->leftJoin('cm_pi_master AS pim', 'pim.id', 'gid.pi_id')
                                            ->leftJoin('mbm_store_inventory.gate_in AS g', 'gid.gate_in_id', 'g.id')
                                            ->leftJoin('mbmcomm.import_master AS im', 'gid.import_master_id', 'im.id')
                                            ->leftJoin('mr_supplier AS s', 'g.mr_supplier_id', 's.sup_id')
                                            ->leftJoin('mr_buyer AS b', 'g.mr_buyer_b_id', 'b.b_id')
                                            ->leftJoin('mr_style AS st', 'f.stl_id', 'st.stl_id')
                                            ->leftJoin('mr_style AS gst', 'gid.stl_id', 'gst.stl_id')
                                            ->leftJoin('mr_material_color AS clr', 'f.clr_id', 'clr.clr_id')
                                            // ->leftJoin('mbm_store_inventory.po_roll as pr', 'f.id', 'pr.st_inspection_fabric_id')
                                            ->leftJoin('mr_article AS art', 'f.art_id', 'art.id')
                                            ->leftJoin('mr_order_entry as o', 'o.order_id', 'f.order_id');

            if(count($gateIns) > 0) {
                $query = $query->whereIn('inm.gi_id', $gateIns);
            }

            if(count($clrIds) > 0) {
                $query = $query->whereIn('f.after_clr_group_id', $clrIds);
            }

            if(count($clrNames) > 0) {
                $query = $query->whereIn('f.after_clr_group_name', $clrNames);
            }

            if(count($clrCodes) > 0) {
                $query = $query->whereIn('f.after_clr_group_code', $clrCodes);
            }

            if(count($styles) > 0) {
                $query = $query->whereIn('f.stl_id', $styles);
            }

            $data['inspection_data'] = $query->get();

            $data['orders'] = implode(', ', array_unique($data['inspection_data']->pluck('order_code')->toArray()));

            $color = material_color_by_id();

            $st_inspection_fabric_child = DB::table('mbm_store_inventory.st_inspection_fabric_child')->whereIn('inspection_fabric_id', $data['inspection_data']->pluck('id'))->get();

            collect($data['inspection_data'])->map(function ($q) use ($st_inspection_fabric_child, $color) {
                $child = $st_inspection_fabric_child->where('inspection_fabric_id', $q->id)->sortBy('serial');
                if ($child->count() == 0) {
                    $wash = [];
                    array_push($wash, [
                        'id' => null,
                        'before_wash_length' => '50',
                        'length_1' => null,
                        'length_2' => null,
                        'length_3' => null,
                        'before_wash_width' => '50',
                        'width_1' => null,
                        'width_2' => null,
                        'width_3' => null,
                        'avg_length' => null,
                        'avg_width' => null,
                        'shrinkage_length' => null,
                        'shrinkage_width' => null,
                    ]);

                    $q->wash_data = collect($wash);
                } else {
                    $q->wash_data = $child->values();
                }

                $q->color_addt_name = isset($color[$q->ref_clr_id]) && isset($color[$q->ref_clr_id]->clr_addt_name) ? $color[$q->ref_clr_id]->clr_addt_name : '';

                return $q;
            });

            $no_of_wash = $data['inspection_data'][0]->wash_data->count();
            $shrinkage_sheet = null;
            $buyer_id = null;
            if (isset($data['inspection_data'][0])) {
                $shrinkage_sheet = $data['inspection_data'][0]->shrinkage_sheet;
                $buyer_id = $data['inspection_data'][0]->mr_buyer_b_id;
            }

            $shrinkage_group_id =  collect($data['inspection_data'])->unique('shrinkage_group')->whereNotNull('shrinkage_group')->pluck('shrinkage_group');

            if (count($shrinkage_group_id) > 0) {
                $data_shrinkage_group = DB::table('mbm_store_inventory.st_shrinkage_group')
                ->select('min_length_percentage', 'max_length_percentage', 'min_width_percentage', 'max_width_percentage', 'group')
                    ->whereIn('group', $shrinkage_group_id);

                if ($buyer_id == '68' && $shrinkage_sheet == '1') {
                    $data_shrinkage_group->where('buyer_id', $buyer_id);
                } else {
                    $data_shrinkage_group->where('buyer_id', 0);
                }
                if ($no_of_wash == 1) {
                    $data_shrinkage_group->where('stage', 'one');
                } else {
                    $data_shrinkage_group->where('stage', 'many');
                }
                $data_shrinkage_group = $data_shrinkage_group->get()->keyBy('group');

                $inspection_data_all = $data['inspection_data'];

                $data['shrinkageGroupData'] = collect($data['inspection_data']->unique('shrinkage_group')->whereNotNull('shrinkage_group')->groupBy(['shrinkage_group']))->map(function ($value, $key) use ($data_shrinkage_group, $inspection_data_all) {

                    $data = $value[0];
                    $countAllData = collect($inspection_data_all)->where('shrinkage_group', $key)->count();

                    $data_sg = $data_shrinkage_group[$data->shrinkage_group]??'';
                    if($data_sg != ''){
                        $value->shrinkage_string = 'SG# ' . $key . ' : L= ' . $data_sg->min_length_percentage . ' to ' . $data_sg->max_length_percentage . ' %, ' . 'W= ' . $data_sg->min_width_percentage . ' to ' . $data_sg->max_width_percentage . ' %= ' . $countAllData . ' rl ';
                    }else{
                        $value->shrinkage_string = 'SG# ' . $key . ' : L= ' . '' . ' to ' . '' . ' %, ' . 'W= ' . '' . ' to ' . '' . ' %= ' . $countAllData . ' rl ';
                    }

                    return $value->shrinkage_string;
                });
            } else {
                $data['shrinkageGroupData'] = [];
            }

            $color = material_color_by_id();
            $gate_id_details = DB::table('mbm_store_inventory.gate_in_details as gid')
                                    ->leftJoin('cm_pi_details as cpd', 'gid.cm_pi_details_id', 'cpd.id')
                                    ->leftJoin('cm_pi_master as cpm', 'cpd.pi_id', 'cpm.id')
                                    ->leftJoin('mr_order_entry as o', 'gid.order_id', 'o.order_id')
                                    ->leftJoin('mr_style AS gst', 'gid.stl_id', 'gst.stl_id')
                                    ->leftJoin('mr_article as art', 'gid.art_id', 'art.id')
                                    ->whereIn('gid.gate_in_id', $gateIns)
                                    ->select('gid.id', 'cpm.pi_no', 'gid.order_id', 'o.order_code', 'gid.stl_id', 'gst.stl_no', DB::raw("CONCAT(gst.stl_no,' | ',o.order_code) as style_order"), 'art.art_name')
                                    ->get()->keyBy('id');

            $order_list = collect($gate_id_details)->unique('order_id')->keyBy('order_id');
            $po_list = DB::table('mr_purchase_order')->whereIn('po_id', collect($data['inspection_data'])->pluck('po_id')->unique()->all())->select('po_id', 'po_no', 'clr_id')->get();

            collect($po_list)->map(function ($q) use ($color) {
                $q->po_no = $q->po_no . ' | ' . $color[$q->clr_id]->clr_name ?? null;
                return $q;
            })->values()->all();

            $po_list = $po_list->keyBy('po_id');
            $data['invoice_no'] = collect($data['inspection_data'])->first()->inv_no;
            $data['clr_name'] = collect($data['inspection_data'])->first()->ref_clr_name;

            collect($data['inspection_data'])->map(function ($q) use ($order_list, $po_list, $gate_id_details, $color) {
                $q->style_order = $order_list[$q->order_id]->style_order ?? null;
                $q->po_no = $po_list[$q->po_id]->po_no ?? null;
                $q->pi_no = $gate_id_details[$q->gi_child_id]->pi_no ?? null;
                $q->after_clr_name = $color[$q->after_clr_id]->clr_name ?? null;
                return $q;
            });

            $data['gate'] = DB::table('mbm_store_inventory.gate_in')->whereIn('id', $gateIns)->get()->map(function($x) {
                return collect($x);
            });

            $receiverUnitId = $data['gate']->first()['receiver_unit_id'];
            $unit_data = unit_by_id()[$receiverUnitId] ?? null;
            if (is_null($unit_data)) {
                throw new UserDisplayableException("You do not have the unit permission to download this Shade Shrinkage Report. Challan: " . $data['gate']->challan_no . " and Color: " . $request->ref_clr_name);
            }
            $data['gate']->unit_name = $unit_data['hr_unit_name'] ?? null;
            $data['gate']->hr_unit_logo = $unit_data['hr_unit_logo'] ?? null;
            $data['gate']->pkg_uom_name = uom_by_id()[$data['gate']->first()['pkg_uom_id']]->measurement_name ?? null;
            $data['gate']->current_date = date('d-M-y');
            $data['gate']->buyer_name = buyer_by_id()[$data['gate']->first()['mr_buyer_b_id']]->b_shortname ?? null;
            $data['gate']->supplier_name = supplier_by_id()[$data['gate']->first()['mr_supplier_id']]->sup_name ?? null;
            $data['gate']->composition = $data['inspection_data']->first()->composition ?? null;
            $data['gate']->art_name = $data['inspection_data']->first()->art_name ?? null;
            $data['gate']->color = $request->ref_clr_name ?? null;
            $data['exp_type'] = $request->type;
            // dd($data['gate'],$data['gate']->first(), $data['gate']->first()['package']);
            $filename = 'Ins_PKG_' . $data['gate']->first()['package'] . '_' . str_replace('/', '-', $data['gate']->color);

            $data['additional_info'] = DB::table('mbm_store_inventory.st_inspection_fabric_additional_info')->whereIn('gate_in_id', $gateIns)->whereIn('ref_clr_name', $clrNames)->whereIn('reference_clr_id', $clrIds)->whereIn('reference_clr_code', $clrCodes)->whereIn('stl_id', $styles)->first();

            if ($request->type == '4') {
                $filename .= '.xlsx';

                return Excel::download(new ExportFabricInspectionCutMultiGrp($data), $filename);
            }
            if ($request->type == '2') {
                $filename .= '.xlsx';

                return Excel::download(new ExportFabricInspectionMultiGrp($data), $filename);
            }
            if ($request->type == '3') {
                $filename .= '.pdf';
                $export = $data;
                $export['pivot_data'] = $data['inspection_data']->groupBy(['shrinkage_group', 'shade', 'act_width']);
                $pdf = PDF::loadView('store_inventory.inspection.fabric.fabric_inspection_export_type_two_pdf_grp', compact('export'));

                return $pdf->stream($filename);
            }

            $filename .= '.xlsx';
            return Excel::download(new ExportFabricInspectionGrp($data), $filename);
        } catch (\Exception $e) {
            unset($data);

            $data['status'] = 'error';
            $data['message'] = $e->getMessage();

            return abort(403, $e->getMessage());
        }
    }

    public function additional_info_update(Request $request)
    {
        $requestCollection = collect($request->all());
        // dd($requestCollection['gate_in_id']);
        $colorLibs = DB::table("mr_material_color")->whereIn('clr_id', $requestCollection['ref_clr_id'])->get()->keyBy('clr_id');
        // dd($colorLibs);
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            foreach($requestCollection['gate_in_id'] as $key => $value) {
                // DB::table('mbm_store_inventory.st_inspection_fabric_additional_info')->updateOrInsert(
                //     [
                //         'gate_in_id' => $value ?? null,
                //         // 'ref_clr_name' => $request->ref_clr_name ?? null,
                //         'reference_clr_id' => $requestCollection['ref_clr_id'][$key] ?? null,
                //         // 'reference_clr_code' => $request->reference_clr_code ?? null,
                //         // 'stl_id' => $request->stl_id ?? null,
                //         'art_id' => $requestCollection['art_id'][$key] ?? null,
                //     ],
                //     [
                //         'garments_qty' => $request->additional_info_input['garments_qty'],
                //         'group_qty' => $request->additional_info_input['group_qty'],
                //         'ex_factory_dt' => $request->additional_info_input['ex_factory_dt'],
                //         'season' => $request->additional_info_input['season'],
                //         'pc9_or_style' => $request->additional_info_input['pc9_or_style'],
                //         'wash_detail' => $request->additional_info_input['wash_detail'],
                //         'fabric_content' => $request->additional_info_input['fabric_content'],
                //         'fabric_stretchability' => $request->additional_info_input['fabric_stretchability'],
                //         'fabric_weight' => $request->additional_info_input['fabric_weight'],
                //         'measurement_complete_dt' => $request->additional_info_input['measurement_complete_dt'],

                //         'created_by' => auth()->user()->id,
                //     ]
                // );

                DB::table('mbm_store_inventory.st_inspection_fabric_additional_info')->updateOrInsert(
                    [
                        'gate_in_id' => $value ?? null,
                        'reference_clr_id' => $requestCollection['ref_clr_id'][$key] ?? null,
                        'art_id' => $requestCollection['art_id'][$key] ?? null,
                    ],
                    array_merge(
                        [
                            'ref_clr_name' => $colorLibs[$requestCollection['ref_clr_id'][$key]]->clr_name ?? null,
                            'garments_qty' => $request->additional_info_input['garments_qty'],
                            'group_qty' => $request->additional_info_input['group_qty'],
                            'ex_factory_dt' => $request->additional_info_input['ex_factory_dt'],
                            'season' => $request->additional_info_input['season'],
                            'pc9_or_style' => $request->additional_info_input['pc9_or_style'],
                            'wash_detail' => $request->additional_info_input['wash_detail'],
                            'fabric_content' => $request->additional_info_input['fabric_content'],
                            'fabric_stretchability' => $request->additional_info_input['fabric_stretchability'],
                            'fabric_weight' => $request->additional_info_input['fabric_weight'],
                            'measurement_complete_dt' => $request->additional_info_input['measurement_complete_dt'],
                        ],
                        [
                            // Always update `updated_by`, set `created_by` only if inserting
                            'created_by' => DB::raw("IFNULL(created_by, " . auth()->user()->id . ")"),
                            'updated_by' => auth()->user()->id,
                        ]
                    )
                );
            }

            $data['type'] = 'success';
            $data['message'] = 'Successfully Updated Additional Info';


            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            $data['message'] = $e->getMessage();
        }

        return response()->json($data);
    }

    public function additional_info_update_by_grp(Request $request)
    {
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            if (!$request->has('rows')) {
                throw new UserDisplayableException('Invalid Request');
            }

            collect($request->rows)->map(function ($row) use ($request) {
                $_row = collect($row);

                DB::table('mbm_store_inventory.st_inspection_fabric_additional_info')->updateOrInsert(
                    [
                        'gate_in_id' => $_row['gate_in_id'] ?? null,
                        'ref_clr_name' => $_row['ref_clr_name'] ?? null,
                        'reference_clr_id' => $_row['after_clr_group_id'] ?? null,
                        'reference_clr_code' => $_row['after_clr_group_code'] ?? null,
                        'stl_id' => $_row['stl_id'] ?? null,
                    ],
                    [
                        'garments_qty' => $request->additional_info_input['garments_qty'],
                        'group_qty' => $request->additional_info_input['group_qty'],
                        'ex_factory_dt' => $request->additional_info_input['ex_factory_dt'],
                        'season' => $request->additional_info_input['season'],
                        'pc9_or_style' => $request->additional_info_input['pc9_or_style'],
                        'wash_detail' => $request->additional_info_input['wash_detail'],
                        'fabric_content' => $request->additional_info_input['fabric_content'],
                        'fabric_stretchability' => $request->additional_info_input['fabric_stretchability'],
                        'fabric_weight' => $request->additional_info_input['fabric_weight'],
                        'measurement_complete_dt' => $request->additional_info_input['measurement_complete_dt'],

                        'created_by' => auth()->user()->id,
                    ]
                );
            });

            $data['type'] = 'success';
            $data['message'] = 'Successfully Updated Additional Info';


            DB::commit();

            return response()->json($data, 200);
        } catch (\Exception $e) {
            DB::rollback();

            $data['message'] = $e->getMessage();

            return response()->json($data, 400);
        }

        // return response()->json($data);
    }

    public function additional_info_get(Request $request)
    {
        $requestCollection = collect($request->all());

        $data['type'] = 'error';
        try {
            DB::enableQueryLog();
            $query = DB::table('mbm_store_inventory.st_inspection_fabric_additional_info');
            $query->select("garments_qty", "group_qty", "ex_factory_dt", "season", "pc9_or_style", "wash_detail", "fabric_content", "fabric_stretchability", "fabric_weight", "measurement_complete_dt");
            $query = $query->whereIn('gate_in_id', $requestCollection['gate_in_id']);

            // if ($request->has($clrs)) {
                $query = $query->whereIn('reference_clr_id', $requestCollection['ref_clr_id']);
            // }

            $query = $query->whereIn('art_id', $requestCollection['art_id']);

            $data['value'] = $query->first();

            $data['type'] = 'success';

        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }

        return response()->json($data);
    }

    public function additional_info_get_by_grp(Request $request)
    {
        $data['type'] = 'error';
        try {
            if (!$request->has('rows')) {
                throw new UserDisplayableException('Invalid Request');
            }

            $rows = collect($request->rows)->map(function ($row) {
                return collect(json_decode($row));
            });

            $gateIns = array_unique($rows->pluck('gate_in_id')->toArray());
            $clrNames = array_unique($rows->pluck('ref_clr_name')->toArray());
            $styles = array_unique($rows->pluck('stl_id')->toArray());

            // dd($rows);
            DB::enableQueryLog();
            $query = DB::table('mbm_store_inventory.st_inspection_fabric_additional_info as fai');
            // ->select('fai.*', DB::raw("CONCAT_WS('-', fai.gate_in_id, fai.ref_clr_name, fai.stl_id) as gcs"));
            // if ($request->has('gate_in_id')) {
                $query = $query->whereIn('gate_in_id', $gateIns);
            // }
            // if ($request->has($request->ref_clr_name)) {
                $query = $query->whereIn('ref_clr_name', $clrNames);
            // }
            // if ($request->has($request->reference_clr_id)) {
            //     $query = $query->where('reference_clr_id', $request->reference_clr_id);
            // }
            // if ($request->has($request->reference_clr_code)) {
            //     $query = $query->where('reference_clr_code', $request->reference_clr_code);
            // }
            $data['value'] = $query->whereIn('stl_id', $styles)->first();
            // ->get()
            // ->groupBy('gcs')->map(function($gs) {
            //     return $gs->first();
            // });

            $data['type'] = 'success';
            // dump(DB::getQueryLog());
            // dd($data);
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }
}
