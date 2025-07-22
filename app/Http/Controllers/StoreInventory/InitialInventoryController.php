<?php

namespace App\Http\Controllers\StoreInventory;

use Exception;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Merch\CmPiDetail;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use function GuzzleHttp\Promise\all;
use Maatwebsite\Excel\Facades\Excel;
use Rap2hpoutre\FastExcel\FastExcel;
use App\Models\Commercial\CmPiMaster;
use App\Models\StoreInventory\GateIn;
use App\Packages\Pagination\Paginator;
use App\Services\Common\CommonService;
use App\Exports\StoreInventory\HeadCut;
use App\Models\PmsModels\Accounts\Entry;
use App\Models\StoreInventory\GateInGrn;
use App\Services\Finance\FinanceService;
use App\Models\Commercial\ImportCfCharge;
use App\Exceptions\UserDisplayableException;
use App\Models\StoreInventory\GateInDetails;
use App\Models\PmsModels\Accounts\ExchangeRate;
use App\Models\StoreInventory\InspectionFabric;
use App\Models\StoreInventory\InspectionMaster;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Models\StoreInventory\StAccessoriesDetail;
use App\Models\StoreInventory\InspectionFabricDraft;
use App\Models\StoreInventory\InspectionMasterDraft;
use App\Exports\StoreInventory\InitialInventoryExport;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
use App\Models\StoreInventory\AccessoriesInspectionSummary;
use App\Http\Resources\StoreInventory\InitialInventoryDataTableCollection;

class InitialInventoryController extends Controller
{
    protected $commService;
    protected $financeService;

    public function __construct(CommonService $commService,FinanceService $financeService)
    {
        $this->commService = $commService;
        $this->financeService = $financeService;
    }

    public function index()
    {
        // return view('store_inventory/initial_inventory');
        return view('store_inventory/index');
    }

    public function accessAttributes()
    {
        $result['type'] = 'error';
        try {
            // if (!auth()->user()->hasAnyRole(['Super Admin', 'Developer'])) {
            //     $message = "You don't have permission to Access this page.";
            //     $result['message'] = $message;
            //     return response()->json($result);
            // }
            $data['supplier'] = collect(supplier_by_id())->where('status', 1)->pluck('sup_name', 'sup_id');
            $data['uom'] = collect(uom_by_id())->pluck('measurement_short_name', 'id');
            $data['colors'] = DB::table('mr_material_color')->where('status', 1)->get()->map(function ($color) {
                $color->label = $color->clr_name . ' | ' . $color->clr_addt_name;
                // $color->label = str_replace(' |  | ', ' | ', $color->label);
                $color->label = trim($color->label, ' | ');

                return $color;
            });
            $data['received_by_gate_in_id'] = [];
            /*$data['received_by_gate_in_id'] = DB::table('mbm_store_inventory.st_inspection_fabric as sif')
                ->selectRaw('sim.gi_id, ROUND(SUM(sif.inv_yds), 2) as total_inv_yds')
                ->leftJoin('mbm_store_inventory.st_inspection_master as sim', 'sim.id', '=', 'sif.inspection_id')
                ->groupBy('sim.gi_id')
                ->pluck('total_inv_yds', 'gi_id');*/
            $data['acc_received_by_gate_in_id'] = DB::table('mbm_store_inventory.st_accessories_details as sad')
                ->selectRaw('sad.gate_in_id, ROUND(SUM(sad.receive_qty), 2) as total_inv_yds')
                ->groupBy('sad.gate_in_id')
                ->pluck('total_inv_yds', 'gate_in_id');
            $result['values'] = $data;
            $result['type'] = 'success';
        } catch (\Exception $e) {
            $result['message'] = $e->getMessage();
        }
        return response()->json($result);
    }

    function list(Request $request)
    {
        $query = DB::table('mbm_store_inventory.gate_in AS gi')
                    ->select(
                        DB::raw("CASE WHEN receiver_unit_id = 1 THEN 'MBM' WHEN receiver_unit_id = 2 THEN 'CEIL' WHEN receiver_unit_id = 3 THEN 'AQL' ELSE '-' END as unit"),
                        DB::raw("CASE WHEN ref_gi_id IS NOT NULL THEN 'Transfered' ELSE '-' END as transfered"),
                        'im.id','gi.id as gi_id',
                        'gi.id as gate_in_id',
                        'gi.mr_cat_id',
                        'gi.gate_in_code',
                        'gi.challan_no',
                        'gi.pkg_uom_id',
                        'gi.mr_supplier_id',
                        'gi.inv_no',
                        'gi.d_gate_in_master_id',
                        'im.transp_doc_date',
                        'gi.package',
                        'im.fab_value',
                        'im.transp_doc_no1',
                        'im.btb_master_id',
                        'gi.import_master_id',
                        'gi.status as gate_in_status',
                        'gi.grn_status'
                    )
                    ->leftJoin('mbmcomm.import_master AS im', 'im.id', 'gi.import_master_id')
                    ->where('gi.status', '>', 0)
                    ->where('gi.mr_cat_id', '!=', 1)
                    ->when($request->filled('search'), function ($q) use ($request) {
                        $q->where(function ($q) use ($request) {
                            $q->where('gi.gate_in_code', 'like', "%{$request->search}%")
                            ->orWhere('gi.challan_no', 'like', "%{$request->search}%")
                            ->orWhere('gi.inv_no', 'like', "%{$request->search}%");
                        });
                    })
                    ->when($request->filled('filter'), function ($q) use ($request) {
                        $filter = json_decode($request->filter, true);
                        if ($filter) {
                            foreach ($filter as $name => $value) {
                                $value = trim($value);
                                if (!empty($value)) {
                                    switch ($name) {
                                        case 'mr_supplier_id':
                                            $supplierList = collect(supplier_by_id())->pluck('sup_name', 'sup_id');
                                            $filteredSupplierIds = $supplierList->filter(function ($shortname) use ($value) {
                                                return stripos($shortname, $value) !== false;
                                            })->keys()->toArray();
                                            $q->whereIn('gi.mr_supplier_id', $filteredSupplierIds);
                                            break;
                                        case 'package':
                                            $q->where('gi.package', '=', $value);
                                            break;
                                        case 'inv_no':
                                            $q->where('gi.inv_no', 'like', "%$value%");
                                            break;
                                        default:
                                            $q->where($name, 'like', "%{$value}%");
                                            break;
                                    }
                                }
                            }
                        }
                    })
                    ->orderBy('gi.id', 'DESC');

        $gateInIds = $query->pluck('gate_in_id');

        // $rollCounts = DB::table('mbm_store_inventory.st_inspection_fabric as f')
        //                     ->select('g.id', DB::raw('COUNT(f.id) as roll_count'))
        //                     ->leftJoin('mbm_store_inventory.st_inspection_master as m', 'm.id', 'f.inspection_id')
        //                     ->leftJoin('mbm_store_inventory.gate_in as g', 'g.id', 'm.gi_id')
        //                     ->whereIn('g.id', $gateInIds->toArray())
        //                     ->groupBy('g.id')
        //                     ->get()->keyBy('id')->map(function ($count) {
        //                         return collect($count)->toArray();
        //                     })->toArray();
            // dd($rollCounts);
        $filename = 'Initial-Inventory-List.xlsx';
        $uom = collect(uom_by_id())->pluck('measurement_short_name', 'id');
        $supplier = collect(supplier_by_id())->where('status', 1)->pluck('sup_name', 'sup_id');
        // $received_by_gate_in_id = DB::table('mbm_store_inventory.st_inspection_fabric as sif')
        //         ->selectRaw('sim.gi_id, ROUND(SUM(sif.inv_yds), 2) as total_inv_yds')
        //         ->leftJoin('mbm_store_inventory.st_inspection_master as sim', 'sim.id', '=', 'sif.inspection_id')
        //         ->groupBy('sim.gi_id')
        //         ->pluck('total_inv_yds', 'gi_id');

        if($request->export == 'excel') {
            $exportedFilePath = (new FastExcel($query->get()))->export($filename, function($row) use ($uom, $supplier) {
                return [
                    'Invoice No' => $row->inv_no,
                    'Gate In No' => $row->gate_in_code,
                    'Challan No' => $row->challan_no,
                    'PKG QTY' => $row->package,
                    'PKG UOM' => $uom[$row->pkg_uom_id] ?? "",
                    'Value' => $row->fab_value,
                    'BL No' => $row->transp_doc_no1,
                    'BL Date' => $row->transp_doc_date,
                    'Supplier' => $supplier[$row->mr_supplier_id] ?? "",
                    // 'Received Qty' => $received_by_gate_in_id[$row->gate_in_id] ?? "",
                ];
            });
            $explodedPath = explode('/', $exportedFilePath);
            $fileName = $explodedPath[count($explodedPath) - 1];

            return response()->json(['download' => config('app.url').'/'.$fileName]);
        } elseif ($request->export == 'print') {
            $columns = json_decode(request()->get('columns'), true);
            foreach ($columns as $key => $column) {
                if (isset($column['key']) && $column['key'] == 'po_status') {
                    unset($columns[$key]);
                    break;
                }
            }
            $data = $query->get();
            $output = view('common.dataTablePrint', compact('data', 'columns', 'uom', 'supplier','received_by_gate_in_id'))->render();

            return response()->json(['html' => $output]);
        }

        $paginator = new Paginator();
        // $data = $paginator->paginateWithCallback($request, $query, url()->current(), function ($items) use ($rollCounts) {
        //     return $items->map(function ($item) use ($rollCounts) {
        //         $item->roll_count = isset($rollCounts[$item->gate_in_id]) ? $rollCounts[$item->gate_in_id]['roll_count'] : 0;

        //         return $item;
        //     });

        // });
        $data = $paginator->paginateWithCallback($request, $query, url()->current(), function ($items) {
            return $items;
        });

        $data = $paginator->extract_paginated_response($data->toArray());

        return JsonResource::collection($data);
    }

    // function list(Request $request)
    // {
    //     $query = DB::table('mbm_store_inventory.gate_in AS gi')
    //         ->select(
    //             DB::raw("CASE WHEN receiver_unit_id = 1 THEN 'MBM' WHEN receiver_unit_id = 2 THEN 'CEIL' WHEN receiver_unit_id = 3 THEN 'AQL' ELSE '-' END as unit"),
    //             DB::raw("CASE WHEN ref_gi_id IS NOT NULL THEN 'Transfered' ELSE '-' END as transfered"),
    //             'im.id',
    //             'gi.id as gate_in_id',
    //             'gi.mr_cat_id',
    //             'gi.gate_in_code',
    //             'gi.challan_no',
    //             'gi.pkg_uom_id',
    //             'gi.mr_supplier_id',
    //             'gi.inv_no',
    //             'gi.d_gate_in_master_id',
    //             'im.transp_doc_date',
    //             'gi.package',
    //             'im.fab_value',
    //             'im.transp_doc_no1',
    //             'im.btb_master_id',
    //             'gi.import_master_id',
    //             'gi.status as gate_in_status',
    //             'gi.grn_status'
    //         )
    //         ->leftJoin('mbmcomm.import_master AS im', 'im.id', 'gi.import_master_id')
    //         ->where('gi.status', '>', 0)
    //         ->when($request->filled('search'), function ($q) use ($request) {
    //             $q->where(function ($q) use ($request) {
    //                 $q->where('gi.gate_in_code', 'like', "%{$request->search}%")
    //                   ->orWhere('gi.challan_no', 'like', "%{$request->search}%")
    //                   ->orWhere('gi.inv_no', 'like', "%{$request->search}%");
    //             });
    //         })
    //         ->when($request->filled('filter'), function ($q) use ($request) {
    //             $filter = json_decode($request->filter, true);
    //             if ($filter) {
    //                 foreach ($filter as $name => $value) {
    //                     $value = trim($value);
    //                     if (!empty($value)) {
    //                         switch ($name) {
    //                             case 'mr_supplier_id':
    //                                 $supplierList = collect(supplier_by_id())->pluck('sup_name', 'sup_id');
    //                                 $filteredSupplierIds = $supplierList->filter(function ($shortname) use ($value) {
    //                                     return stripos($shortname, $value) !== false;
    //                                 })->keys()->toArray();
    //                                 $q->whereIn('gi.mr_supplier_id', $filteredSupplierIds);
    //                                 break;
    //                             case 'package':
    //                                 $q->where('gi.package', '=', $value);
    //                                 break;
    //                             case 'inv_no':
    //                                 $q->where('gi.inv_no', '=', $value);
    //                                 break;
    //                             default:
    //                                 $q->where($name, 'like', "%{$value}%");
    //                                 break;
    //                         }
    //                     }
    //                 }
    //             }
    //         })
    //         ->orderBy('gi.id', 'DESC');

    //     $gateInIds = $query->pluck('gate_in_id');
    //     $rollCounts = DB::table('mbm_store_inventory.st_inspection_fabric as f')
    //                         ->select('g.id', DB::raw('COUNT(f.id) as roll_count'))
    //                         ->leftJoin('mbm_store_inventory.st_inspection_master as m', 'm.id', 'f.inspection_id')
    //                         ->leftJoin('mbm_store_inventory.gate_in as g', 'g.id', 'm.gi_id')
    //                         ->whereIn('g.id', $gateInIds->toArray())
    //                         ->groupBy('g.id')
    //                         ->get()->keyBy('id')->map(function ($count) {
    //                             return collect($count)->toArray();
    //                         })->toArray();
    //     // dd($rollCounts);

    //     // $query = $query->get()->map(function ($item) use ($rollCounts) {
    //     //     $item->roll_count = isset($rollCounts[$item->id]) ? $rollCounts[$item->id]['roll_count'] : 0;

    //     //     return $item;
    //     // });

    //     // return $query;

    //     $filename = 'Initial-Inventory-List.xlsx';
    //         $uom = collect(uom_by_id())->pluck('measurement_short_name', 'id');
    //         $supplier = collect(supplier_by_id())->where('status', 1)->pluck('sup_name', 'sup_id');
    //         $received_by_gate_in_id = DB::table('mbm_store_inventory.st_inspection_fabric as sif')
    //                                     ->selectRaw('sim.gi_id, ROUND(SUM(sif.inv_yds), 2) as total_inv_yds')
    //                                     ->leftJoin('mbm_store_inventory.st_inspection_master as sim', 'sim.id', '=', 'sif.inspection_id')
    //                                     ->groupBy('sim.gi_id')
    //                                     ->pluck('total_inv_yds', 'gi_id');

    //     if($request->export == 'excel') {
    //         $exportedFilePath = (new FastExcel($query->get()))->export($filename, function($row) use ($uom, $supplier, $received_by_gate_in_id) {
    //             return [
    //                 'Invoice No' => $row->inv_no,
    //                 'Gate In No' => $row->gate_in_code,
    //                 'Challan No' => $row->challan_no,
    //                 'PKG QTY' => $row->package,
    //                 'PKG UOM' => $uom[$row->pkg_uom_id] ?? "",
    //                 'Value' => $row->fab_value,
    //                 'BL No' => $row->transp_doc_no1,
    //                 'BL Date' => $row->transp_doc_date,
    //                 'Supplier' => $supplier[$row->mr_supplier_id] ?? "",
    //                 'Received Qty' => $received_by_gate_in_id[$row->gate_in_id] ?? "",
    //             ];
    //         });
    //         $explodedPath = explode('/', $exportedFilePath);
    //         $fileName = $explodedPath[count($explodedPath) - 1];

    //         return response()->json(['download' => config('app.url').'/'.$fileName]);
    //     } elseif ($request->export == 'print') {
    //         $columns = json_decode(request()->get('columns'), true);
    //         foreach ($columns as $key => $column) {
    //             if (isset($column['key']) && $column['key'] == 'po_status') {
    //                 unset($columns[$key]);
    //                 break;
    //             }
    //         }
    //         $data = $query->get();
    //         $output = view('common.dataTablePrint', compact('data', 'columns', 'uom', 'supplier','received_by_gate_in_id'))->render();
    //         return response()->json(['html' => $output]);
    //     }

    //     $perPage = $request->filled('per_page') ? $request->per_page : 20;

    //     $results = $query->when($perPage === 'All', function ($q) {
    //         return $q->count() > 0 ? $q->count() : 1;
    //     }, function ($q) use ($perPage) {
    //         return $q->paginate($perPage);
    //     });

    //     return new QueryBuilderBaseDataTableCollection($results);
    // }

    public function exportCsv(Request $request)
    {
        $exportRequestInfo = json_decode(request()->get('q'));
        $columns = $exportRequestInfo->columns;
        $filter = $exportRequestInfo->filter;

        $query = DB::table('mbmcomm.import_master AS a')
            ->leftJoin('mbm_store_inventory.gate_in AS gi', 'a.id', 'gi.import_master_id')
            ->leftJoin('mbmcomm.btb_master AS b', 'a.btb_master_id', 'b.id')
            ->leftJoin('cm_file AS cf', 'b.file_id', 'cf.id')
            ->leftJoin('mr_country AS c', 'a.country_id', 'c.cnt_id')
            ->leftJoin('mr_port AS d', 'a.port_id', 'd.id')
            ->leftJoin('mbmcomm.setup_shipping_mode AS e', 'a.ship_mode_id', 'e.id')
            ->leftJoin('mbmcomm.setup_shipping_company_name AS f', 'a.ship_company_id', 'f.id')
            ->leftJoin('mbmcomm.bill_of_entries AS boe', 'a.id', 'boe.import_master_id')
            ->leftJoin('mr_supplier as s', 'b.mr_supplier_id', 's.sup_id')
            ->leftJoin('uom', 'a.pkg_uom_id', 'uom.id')
            ->leftJoin('uom as acu', 'a.acc_uom_id', 'acu.id')
            ->where('gi.status', '>', 0)
            /*->orderBy('gi.id', 'DESC')*/
            ->select(
                'a.*',
                'b.lc_number',
                'c.cnt_name',
                'd.port_name',
                'e.shipping_mode_name',
                'f.short_name AS shipping_company_name',
                'cf.file_no',
                'boe.control_bank_sub_date',
                's.sup_name',
                'uom.measurement_short_name as pkg_uom',
                'acu.measurement_short_name as acc_uom',
                'gi.challan_no',
                'gi.gate_in_code',
                'gi.id as gate_in_id',
                'gi.status as gate_in_status',
                'gi.mr_cat_id',
                'gi.width'
            )
            ->when($request->filled('search'), function ($q) use ($request) {
                $q->where(function ($q) use ($request) {
                    $q->where('b.lc_number', 'like', "%{$request->search}%")
                        ->orWhere('d.port_name', 'like', "%{$request->search}%")
                        ->orWhere('e.shipping_mode_name', 'like', "%{$request->search}%")
                        ->orWhere('f.short_name', 'like', "%{$request->search}%")
                        ->orWhere('cf.file_no', 'like', "%{$request->search}%")
                        ->orWhere('boe.control_bank_sub_date', 'like', "%{$request->search}%")
                        ->orWhere('s.sup_name', 'like', "%{$request->search}%")
                        ->orWhere('a.package', 'like', "%{$request->search}%")
                        ->orWhere('uom.measurement_short_name', 'like', "%{$request->search}%")
                        ->orWhere('a.transp_doc_no1', 'like', "%{$request->search}%")
                        ->orWhere('a.pkg_value', 'like', "%{$request->search}%")
                        ->orWhere('a.transp_doc_date', 'like', "%{$request->search}%")
                        ->orWhere('a.inv_no', 'like', "%{$request->search}%")
                        ->orWhere('c.cnt_name', 'like', "%{$request->search}%");
                });
            })
            ->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request) {
                $q->orderBy($request->orderBy, $request->orderDir);
            })
            ->get();

        return Excel::download(new InitialInventoryExport($query, $columns), 'Initial-inventory.csv');
    }
    public function exportExcel(Request $request)
    {
        $exportRequestInfo = json_decode(request()->get('q'));
        $columns = $exportRequestInfo->columns;
        $filter = $exportRequestInfo->filter;

        $query = DB::table('mbmcomm.import_master AS a')
            ->leftJoin('mbm_store_inventory.gate_in AS gi', 'a.id', 'gi.import_master_id')
            ->leftJoin('mbmcomm.btb_master AS b', 'a.btb_master_id', 'b.id')
            ->leftJoin('cm_file AS cf', 'b.file_id', 'cf.id')
            ->leftJoin('mr_country AS c', 'a.country_id', 'c.cnt_id')
            ->leftJoin('mr_port AS d', 'a.port_id', 'd.id')
            ->leftJoin('mbmcomm.setup_shipping_mode AS e', 'a.ship_mode_id', 'e.id')
            ->leftJoin('mbmcomm.setup_shipping_company_name AS f', 'a.ship_company_id', 'f.id')
            ->leftJoin('mbmcomm.bill_of_entries AS boe', 'a.id', 'boe.import_master_id')
            ->leftJoin('mr_supplier as s', 'b.mr_supplier_id', 's.sup_id')
            ->leftJoin('uom', 'a.pkg_uom_id', 'uom.id')
            ->leftJoin('uom as acu', 'a.acc_uom_id', 'acu.id')
            ->where('gi.status', '>', 0)
            /*->orderBy('gi.id', 'DESC')*/
            ->select(
                'a.*',
                'b.lc_number',
                'c.cnt_name',
                'd.port_name',
                'e.shipping_mode_name',
                'f.short_name AS shipping_company_name',
                'cf.file_no',
                'boe.control_bank_sub_date',
                's.sup_name',
                'uom.measurement_short_name as pkg_uom',
                'acu.measurement_short_name as acc_uom',
                'gi.challan_no',
                'gi.gate_in_code',
                'gi.id as gate_in_id',
                'gi.status as gate_in_status',
                'gi.mr_cat_id',
                'gi.width'
            )
            ->when($request->filled('search'), function ($q) use ($request) {
                $q->where(function ($q) use ($request) {
                    $q->where('b.lc_number', 'like', "%{$request->search}%")
                        ->orWhere('d.port_name', 'like', "%{$request->search}%")
                        ->orWhere('e.shipping_mode_name', 'like', "%{$request->search}%")
                        ->orWhere('f.short_name', 'like', "%{$request->search}%")
                        ->orWhere('cf.file_no', 'like', "%{$request->search}%")
                        ->orWhere('boe.control_bank_sub_date', 'like', "%{$request->search}%")
                        ->orWhere('s.sup_name', 'like', "%{$request->search}%")
                        ->orWhere('a.package', 'like', "%{$request->search}%")
                        ->orWhere('uom.measurement_short_name', 'like', "%{$request->search}%")
                        ->orWhere('a.transp_doc_no1', 'like', "%{$request->search}%")
                        ->orWhere('a.pkg_value', 'like', "%{$request->search}%")
                        ->orWhere('a.transp_doc_date', 'like', "%{$request->search}%")
                        ->orWhere('a.inv_no', 'like', "%{$request->search}%")
                        ->orWhere('c.cnt_name', 'like', "%{$request->search}%");
                });
            })
            ->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request) {
                $q->orderBy($request->orderBy, $request->orderDir);
            })
            ->get();

        return Excel::download(new InitialInventoryExport($query, $columns), 'Initial-inventory.xlsx');
    }

    public function pdf(Request $request)
    {
        $exportRequestInfo = json_decode(request()->get('q'));
        $columns = $exportRequestInfo->columns;
        $filter = $exportRequestInfo->filter;

        $query = DB::table('mbmcomm.import_master AS a')
            ->leftJoin('mbm_store_inventory.gate_in AS gi', 'a.id', 'gi.import_master_id')
            ->leftJoin('mbmcomm.btb_master AS b', 'a.btb_master_id', 'b.id')
            ->leftJoin('cm_file AS cf', 'b.file_id', 'cf.id')
            ->leftJoin('mr_country AS c', 'a.country_id', 'c.cnt_id')
            ->leftJoin('mr_port AS d', 'a.port_id', 'd.id')
            ->leftJoin('mbmcomm.setup_shipping_mode AS e', 'a.ship_mode_id', 'e.id')
            ->leftJoin('mbmcomm.setup_shipping_company_name AS f', 'a.ship_company_id', 'f.id')
            ->leftJoin('mbmcomm.bill_of_entries AS boe', 'a.id', 'boe.import_master_id')
            ->leftJoin('mr_supplier as s', 'b.mr_supplier_id', 's.sup_id')
            ->leftJoin('uom', 'a.pkg_uom_id', 'uom.id')
            ->leftJoin('uom as acu', 'a.acc_uom_id', 'acu.id')
            ->where('gi.status', '>', 0)
            /*->orderBy('gi.id', 'DESC')*/
            ->select(
                'a.*',
                'b.lc_number',
                'c.cnt_name',
                'd.port_name',
                'e.shipping_mode_name',
                'f.short_name AS shipping_company_name',
                'cf.file_no',
                'boe.control_bank_sub_date',
                's.sup_name',
                'uom.measurement_short_name as pkg_uom',
                'acu.measurement_short_name as acc_uom',
                'gi.challan_no',
                'gi.gate_in_code',
                'gi.id as gate_in_id',
                'gi.status as gate_in_status',
                'gi.mr_cat_id',
                'gi.width'
            )
            ->when($request->filled('search'), function ($q) use ($request) {
                $q->where(function ($q) use ($request) {
                    $q->where('b.lc_number', 'like', "%{$request->search}%")
                        ->orWhere('d.port_name', 'like', "%{$request->search}%")
                        ->orWhere('e.shipping_mode_name', 'like', "%{$request->search}%")
                        ->orWhere('f.short_name', 'like', "%{$request->search}%")
                        ->orWhere('cf.file_no', 'like', "%{$request->search}%")
                        ->orWhere('boe.control_bank_sub_date', 'like', "%{$request->search}%")
                        ->orWhere('s.sup_name', 'like', "%{$request->search}%")
                        ->orWhere('a.package', 'like', "%{$request->search}%")
                        ->orWhere('uom.measurement_short_name', 'like', "%{$request->search}%")
                        ->orWhere('a.transp_doc_no1', 'like', "%{$request->search}%")
                        ->orWhere('a.pkg_value', 'like', "%{$request->search}%")
                        ->orWhere('a.transp_doc_date', 'like', "%{$request->search}%")
                        ->orWhere('a.inv_no', 'like', "%{$request->search}%")
                        ->orWhere('c.cnt_name', 'like', "%{$request->search}%");
                });
            })
            ->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request) {
                $q->orderBy($request->orderBy, $request->orderDir);
            })
            ->get();

        $pdf = Pdf::loadView('store_inventory.common-pdf', compact('query', 'columns'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('Initial-inventory.pdf');
    }

    public function printInitialInventory()
    {
        $exportRequestInfo = json_decode(request()->get('q'));
        $columns = $exportRequestInfo->columns;
        $filter = $exportRequestInfo->filter;

        $query = DB::table('mbmcomm.import_master AS a')
            ->leftJoin('mbm_store_inventory.gate_in AS gi', 'a.id', 'gi.import_master_id')
            ->leftJoin('mbmcomm.btb_master AS b', 'a.btb_master_id', 'b.id')
            ->leftJoin('cm_file AS cf', 'b.file_id', 'cf.id')
            ->leftJoin('mr_country AS c', 'a.country_id', 'c.cnt_id')
            ->leftJoin('mr_port AS d', 'a.port_id', 'd.id')
            ->leftJoin('mbmcomm.setup_shipping_mode AS e', 'a.ship_mode_id', 'e.id')
            ->leftJoin('mbmcomm.setup_shipping_company_name AS f', 'a.ship_company_id', 'f.id')
            ->leftJoin('mbmcomm.bill_of_entries AS boe', 'a.id', 'boe.import_master_id')
            ->leftJoin('mr_supplier as s', 'b.mr_supplier_id', 's.sup_id')
            ->leftJoin('uom', 'a.pkg_uom_id', 'uom.id')
            ->leftJoin('uom as acu', 'a.acc_uom_id', 'acu.id')
            ->where('gi.status', '>', 0)
            /*->orderBy('gi.id', 'DESC')*/
            ->select(
                'a.*',
                'b.lc_number',
                'c.cnt_name',
                'd.port_name',
                'e.shipping_mode_name',
                'f.short_name AS shipping_company_name',
                'cf.file_no',
                'boe.control_bank_sub_date',
                's.sup_name',
                'uom.measurement_short_name as pkg_uom',
                'acu.measurement_short_name as acc_uom',
                'gi.challan_no',
                'gi.gate_in_code',
                'gi.id as gate_in_id',
                'gi.status as gate_in_status',
                'gi.mr_cat_id',
                'gi.width'
            )
            ->when($request->filled('search'), function ($q) use ($request) {
                $q->where(function ($q) use ($request) {
                    $q->where('b.lc_number', 'like', "%{$request->search}%")
                        ->orWhere('d.port_name', 'like', "%{$request->search}%")
                        ->orWhere('e.shipping_mode_name', 'like', "%{$request->search}%")
                        ->orWhere('f.short_name', 'like', "%{$request->search}%")
                        ->orWhere('cf.file_no', 'like', "%{$request->search}%")
                        ->orWhere('boe.control_bank_sub_date', 'like', "%{$request->search}%")
                        ->orWhere('s.sup_name', 'like', "%{$request->search}%")
                        ->orWhere('a.package', 'like', "%{$request->search}%")
                        ->orWhere('uom.measurement_short_name', 'like', "%{$request->search}%")
                        ->orWhere('a.transp_doc_no1', 'like', "%{$request->search}%")
                        ->orWhere('a.pkg_value', 'like', "%{$request->search}%")
                        ->orWhere('a.transp_doc_date', 'like', "%{$request->search}%")
                        ->orWhere('a.inv_no', 'like', "%{$request->search}%")
                        ->orWhere('c.cnt_name', 'like', "%{$request->search}%");
                });
            })
            ->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request) {
                $q->orderBy($request->orderBy, $request->orderDir);
            })
            ->get();

        return view('store_inventory.common-print', compact('query', 'columns'));
    }

    public function store(Request $request)
    {
        DB::beginTransaction();
        try {
            $pi_data = [];
            foreach ($request->pi_data as $item_data) {
                $pi_data[] = (object) $item_data;
            }
            $pi_data = collect($pi_data);

            $total_roll_qty = 0;
            $total_receive_qty = 0;
            if ($request->mr_cat_id == '1') {
                if ($request->pi_or_color_wise == 'color_wise') {
                    foreach ($request->item_color_article_data as $item_data) {
                        $pi_info_update = $pi_data
                            ->where('mr_cat_item_id', $item_data['mr_cat_item_id'])
                            ->where('clr_id', $item_data['clr_id'])
                            ->where('article_id', $item_data['article_id'])->sortBy('pi_date')->values()->all();
                        $act_qty = $item_data['act_qty'];

                        $no_of_pi_data = collect($pi_info_update)->count();
                        $i = 0;
                        foreach ($pi_info_update as $val1) {
                            $val1->cutable_witdh = $item_data['cutable_witdh'] ?? null;
                            $val1->act_qty = ($val1->qty < $act_qty) && (++$i != $no_of_pi_data) ? $val1->qty : $act_qty;
                            $val1->receive_qty = 0;
                            $act_qty -= $val1->act_qty;
                        }

                        $total_roll_qty += $item_data['receive_qty'];
                        $total_receive_qty += $item_data['receive_qty'];
                        DB::table('mbm_store_inventory.gate_in_details_fabric_summary')->updateOrInsert([
                            'gate_in_id' => $request->id,
                            'unit_id' => $request->unit_id,
                            'receiver_unit_id' => $request->receiver_unit_id,
                            'mr_cat_item_id' => $item_data['mr_cat_item_id'],
                            'clr_id' => $item_data['clr_id'],
                            'article_id' => $item_data['article_id'],
                        ], [
                            'import_master_id' => $request->import_master_id,
                            'mr_cat_item_mcat_id' => $item_data['mr_cat_item_mcat_id'],
                            'cutable_witdh' => $item_data['cutable_witdh'] ?? null,
                            'pi_uom_id' => $item_data['pi_uom_id'] ?? null,
                            'qty' => $item_data['qty'] ?? null,
                            'act_qty' => $item_data['act_qty'] ?? null,
                            'roll_qty' => $item_data['receive_qty'] ?? null,
                        ]);
                    }
                } else {
                    $item_color_article = $pi_data->groupBy(['mr_cat_item_id', 'clr_id', 'article_id']);
                    foreach ($item_color_article as $item_id => $item) {
                        foreach ($item as $clr_id => $color) {
                            foreach ($color as $art_id => $article) {
                                $qty = 0;
                                $act_qty = 0;
                                $receive_qty = 0;
                                foreach ($article as $art) {
                                    $qty += $art->qty ? $art->qty : 0;
                                    $act_qty += $art->act_qty ? $art->act_qty : 0;
                                    $receive_qty += $art->receive_qty ? $art->receive_qty : 0;
                                }
                                DB::table('mbm_store_inventory.gate_in_details_fabric_summary')->updateOrInsert([
                                    'gate_in_id' => $request->id,
                                    'unit_id' => $request->unit_id,
                                    'receiver_unit_id' => $request->receiver_unit_id,
                                    'mr_cat_item_id' => $article->pluck('mr_cat_item_id')->unique()->first() ?? null,
                                    'clr_id' => $article->pluck('clr_id')->unique()->first() ?? null,
                                    'article_id' => $article->pluck('article_id')->unique()->first() ?? null,
                                ], [
                                    'import_master_id' => $request->import_master_id,
                                    'mr_cat_item_mcat_id' => $request->mr_cat_id ?? null,
                                    'cutable_witdh' => $article->pluck('cutable_witdh')->unique()->first() ?? null,
                                    'pi_uom_id' => $article->pluck('pi_uom_id')->unique()->first() ?? null,
                                    'qty' => $qty ?? null,
                                    'act_qty' => $act_qty ?? null,
                                    'roll_qty' => $receive_qty ?? null,
                                ]);
                            }
                        }
                    }
                    foreach ($pi_data as $item) {
                        $total_roll_qty += $item->receive_qty;
                        $total_receive_qty += $item->receive_qty;
                    }
                }
            } else {
                foreach ($pi_data as $item) {
                    $total_roll_qty += $item->receive_qty;
                    $total_receive_qty += $item->receive_qty;
                }
            }

            $cat_id = $request->mr_cat_id == '1' ? '1' : '2';
            $inspection = InspectionMaster::updateOrCreate(
                ['gi_id' => $request->id],
                [
                    'inspection_date' => date('Y-m-d'),
                    'type' => $cat_id,
                    'qty' => $total_receive_qty,
                    'uom' => $request->pkg_uom_id,
                    'package_qty' => $total_roll_qty,
                    'unit_id' => $request->unit_id,
                    'receiver_unit_id' => $request->receiver_unit_id,
                    /*'width' => $request->width,*/
                ]
            );
            $insId = $inspection->id;
            $cm_pi_details_info = DB::table('cm_pi_details')->whereIn('id', $pi_data->pluck('cm_pi_details_id'))->get()->keyBy('id');
            foreach ($pi_data as $key => $details) {

                $color_Data = collect($request->item_color_article_data)
                    ->where('mr_cat_item_id', $details->mr_cat_item_id)
                    ->where('clr_id', $details->clr_id)
                    ->where('article_id', $details->article_id)->values();

                $roll_qty = isset($color_Data[0]) ? round(($color_Data[0]['receive_qty'] > 0 ? $color_Data[0]['qty'] / $color_Data[0]['receive_qty'] : 0)) : 0;

                $receive_qty = $roll_qty > 0 ? round($details->act_qty / $roll_qty) : 0;

                if ($request->direct_status == "1") {
                    $st_child_data = GateInDetails::updateOrCreate(
                        [
                            'gate_in_id' => $request->id,
                            'pi_id' => $details->cm_pi_master_id,
                            'mr_cat_item_id' => $details->mr_cat_item_id,
                            'clr_id' => $details->clr_id,
                            'art_id' => $details->article_id,
                        ],
                        [
                            'import_master_id' => $request->import_master_id,
                            'unit_id' => $request->unit_id,
                            'receiver_unit_id' => $request->receiver_unit_id,
                            'import_child_details_id' => $details->id,
                            'import_child_pi_qty' => $details->pi_qty,
                            'receive_qty' => $details->receive_qty ?? 0,
                            'pi_uom_id' => $details->pi_uom_id,
                            'roll_qty' => $receive_qty,
                            'order_id' => $details->order_id,
                            'act_qty' => $details->act_qty,
                            'cutable_witdh' => isset($color_Data[0]) ? $color_Data[0]['cutable_witdh'] : '',
                            'cm_pi_details_id' => $details->cm_pi_details_id,
                            'garment_qty' => $details->garment_qty,
                            'consumption' => $details->consumption,
                            'art_id' => $details->article_id,
                            'stl_id' => $details->stl_id,
                            'depends_on' => $details->depends_on,
                            'pi_unit_price' => $details->unit_price ?? null,
                            'mr_order_bom_costing_booking_id' => $cm_pi_details_info[$details->cm_pi_details_id]->mr_order_bom_costing_booking_id ?? null,
                            'bom_type' => $cm_pi_details_info[$details->cm_pi_details_id]->bom_type ?? null,
                        ]
                    );
                } else {
                    $st_child_data = GateInDetails::updateOrCreate(
                        [
                            'gate_in_id' => $request->id,
                            'import_master_id' => $request->import_master_id,
                            'import_child_details_id' => $details->id
                        ],
                        [
                            'pi_id' => $details->cm_pi_master_id,
                            'unit_id' => $request->unit_id,
                            'receiver_unit_id' => $request->receiver_unit_id,
                            'cm_pi_details_id' => $details->cm_pi_details_id,
                            'gate_in_id' => $request->id,
                            'import_master_id' => $request->import_master_id,
                            'clr_id' => $details->clr_id,
                            'import_child_details_id' => $details->id,
                            'import_child_pi_qty' => $details->pi_qty,
                            'receive_qty' => $details->receive_qty ?? 0,
                            'pi_uom_id' => $details->pi_uom_id,
                            'roll_qty' => $receive_qty,
                            'mr_cat_item_id' => $details->mr_cat_item_id,
                            'order_id' => $details->order_id,
                            'act_qty' => $details->act_qty,
                            'cutable_witdh' => isset($color_Data[0]) ? $color_Data[0]['cutable_witdh'] : '',
                            'art_id' => $details->article_id,
                            'mr_order_bom_costing_booking_id' => $cm_pi_details_info[$details->cm_pi_details_id]->mr_order_bom_costing_booking_id ?? null,
                            'bom_type' => $cm_pi_details_info[$details->cm_pi_details_id]->bom_type ?? null,
                        ]
                    );
                }

                if ($request->mr_cat_id != '1') {
                    $acc_code = $this->generate_acc_code();
                    DB::table('mbm_store_inventory.st_accessories_inspection')->updateOrInsert(
                        ['gi_child_id' => $st_child_data->id],
                        [
                            'inspection_id' => $insId,
                            'unit_id' => $request->unit_id,
                            'receiver_unit_id' => $request->receiver_unit_id,
                            'received_qty' => $details->receive_qty ?? 0,
                            'acc_code' => $acc_code
                        ]
                    );
                }
            }
            DB::table('mbm_store_inventory.gate_in')->where('id', $request->id)
                ->update([
                    'width' => $request->width, 'total_roll_qty' => $total_roll_qty,
                    'total_receive_qty' => $total_receive_qty, 'status' => 2, 'package' => $request->package, 'pkg_uom_id' => $request->pkg_uom_id,
                ]);

            $total_receive_qty = DB::table('mbm_store_inventory.gate_in')->where('import_master_id', $request->import_master_id)->sum('total_receive_qty');
            if ($request->direct_status != "1" && $request->mr_cat_id != 1 && ($total_receive_qty < $request->package)) {
                DB::table('mbmcomm.import_master')->where('id', $request->import_master_id)->update(['store_receive_status' => 2]);
            }
            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'Receive Qty Has Been Updated Successfully';
            return $data;
        } catch (\Exception $e) {
            DB::rollback();
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            return $data;
        }
    }

    protected function generate_acc_code()
    {
        $acc_code = substr(number_format(time() * rand(), 0, '', ''), 0, 3) . date('ymd');
        if(DB::table('mbm_store_inventory.st_accessories_inspection')->where('acc_code',$acc_code)->exists())
        {
            return $this->generate_acc_code();
        }else{
            return $acc_code;
        }
    }

    public function get_pi_info($import_master_id, $gate_id)
    {
        $data['type'] = 'error';
        try {

            $gate_in_data = DB::table('mbm_store_inventory.gate_in as gi')
                ->leftJoin('mbmcomm.import_master as im', 'gi.import_master_id', 'im.id')
                ->leftJoin('mbmcomm.setup_shipping_mode as s', 'im.ship_mode_id', 's.id')
                ->leftJoin('mr_buyer as b', 'gi.mr_buyer_b_id', 'b.b_id')
                ->leftJoin('mr_supplier as s', 'gi.mr_supplier_id', 's.sup_id')
                ->leftJoin('hr_unit as h', 'gi.unit_id', 'h.hr_unit_id')
                ->leftJoin('uom as fu', 'im.fab_uom_id', 'fu.id')
                ->leftJoin('uom as au', 'im.acc_uom_id', 'au.id')
                ->leftJoin('uom as pu', 'im.pkg_uom_id', 'pu.id')
                ->select(
                    'gi.*',
                    'im.inv_no',
                    'im.transp_doc_no1',
                    's.shipping_mode_name',
                    'im.pkg_value',
                    'b.b_shortname',
                    's.sup_name',
                    'h.hr_unit_short_name',
                    'im.fab_uom_id',
                    'im.acc_uom_id',
                    'im.pkg_uom_id',
                    'fu.measurement_short_name as fabric_uom',
                    'au.measurement_short_name as acc_uom',
                    'pu.measurement_short_name as pkg_uom',
                    DB::raw("CASE WHEN ref_gi_id > 0 THEN true ELSE false END as is_transfered")
                )
                ->where('gi.id', $gate_id)
                ->first();

            $gate_in_details = DB::table('mbm_store_inventory.gate_in_details')->where('gate_in_id', $gate_id)->get();
            // dd($gate_in_details);
            $data['gate_in_detail_found'] = count($gate_in_details) > 0 ? true : false;
            $gate_in_details_fabric_summary = DB::table('mbm_store_inventory.gate_in_details_fabric_summary as s')
                ->select('s.*', DB::raw("CONCAT(s.reference_clr_id,'_',CONCAT(REPLACE(s.reference_clr_name,' ','_'),'_',s.reference_clr_code)) as ref_code"))
                ->where('gate_in_id', $gate_id)->orderBy('id', 'asc')->get();

            $color_by_id = material_color_by_id();
            $data['package_data'] = collect($gate_in_details_fabric_summary)->groupBy('ref_code')->map(function ($q) {
                $clr = collect($q)->first();
                $color_styles = json_decode($clr->style_summary);
                $color_orders = json_decode($clr->order_summary);

                $styles = collect($color_styles)->count() > 0 ? DB::table('mr_style')->whereIn('stl_id',collect($color_styles)->pluck('stl_id')->all())->get()->keyBy('stl_id') : [];
                $orders = collect($color_orders)->count() > 0 ? DB::table('mr_order_entry')->whereIn('order_id',collect($color_orders)->pluck('order_id')->all())->get()->keyBy('order_id') : [];

                return (object)[
                    "reference_clr_name" => $clr->reference_clr_name,
                    "act_qty" => collect($q)->sum('act_qty'),
                    "act_qty_mtr" => number_format(collect($q)->sum('act_qty') * 0.9144,2,'.',''),
                    "roll_qty" => collect($q)->sum('roll_qty'),
                    "price" => $clr->price,
                    'styles' => collect($color_styles)->count() > 0 ? collect($color_styles)->map(function($s) use ($styles){
                        $s->stl_no = isset($styles[$s->stl_id]) ? $styles[$s->stl_id]->stl_no : '';
                        $s->receive_qty_mtr = number_format($s->receive_qty * 0.9144,2,'.','');
                        return $s;
                    })->values()->all() : [],
                    'orders' => collect($color_orders)->count() > 0 ? collect($color_orders)->map(function($o) use ($orders){
                        $o->order_code = isset($orders[$o->order_id]) ? $orders[$o->order_id]->order_code : '';
                        $o->receive_qty_mtr = number_format($o->receive_qty * 0.9144,2,'.','');
                        return $o;
                    })->values()->all() : [],
                    'row' => collect($color_orders)->count() > 0 ? collect($color_orders)->count() : collect($color_styles)->count(),
                    'order_style' => collect($color_orders)->count() > 0 ? 1 : 2
                ];
            })->values()->all();

            $consignment_pi_info = DB::table('mbmcomm.import_child_pi as icd')
                ->leftJoin('mbmcomm.import_child as ic', 'icd.import_child_id', 'ic.id')
                ->leftJoin('mr_cat_item as i', 'icd.mr_cat_item_id', 'i.id')
                // ->leftJoin('mr_material_color as c', 'icd.clr_id', 'c.clr_id')
                ->leftJoin('cm_pi_master as cm_pi', 'icd.cm_pi_master_id', 'cm_pi.id')
                ->leftJoin('cm_pi_details as cpd', 'icd.cm_pi_details_id', 'cpd.id')
                ->leftJoin('mr_order_entry as o', 'icd.order_id', 'o.order_id')
                ->leftJoin('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
                ->where('ic.import_id', $gate_in_data->import_master_id)
                ->select('icd.*','o.order_code', 'o.prod_unit', 'o.unit_id as order_unit',DB::raw("DATE_FORMAT(o.order_delivery_date,'%d-%b-%Y') as order_delivery_date"),
                 'o.mr_style_stl_id as stl_id','s.stl_no', 'i.item_name', 'cm_pi.pi_no', 'cm_pi.pi_date','cpd.pi_unit_price','cpd.art_id as article_id')
                ->get();

            $order_list = collect($consignment_pi_info)->map(function($q){
                return collect($q)->only(['stl_no','stl_id','order_id','order_code'])->merge(['order_style' => $q->order_code.' | '.$q->stl_no])->all();
            })->unique()->all();

            // $import_pi_article = DB::table("mbmcomm.import_child_pi as a")
            //     ->leftJoin('cm_pi_details as b', 'a.cm_pi_details_id', 'b.id')
            //     ->leftJoin('mr_article as c', 'b.art_id', 'c.id')
            //     ->select('a.*', 'b.art_id', 'c.art_name')
            //     ->whereIn('a.import_child_item_details_id', $consignment_pi_info->pluck('id'))->get();

            $import_pi_article = DB::table('mr_article')->whereIn('id',collect($consignment_pi_info)->pluck('article_id')->unique()->filter()->all())->pluck('art_name','id')->toArray();

            $pi_data = collect($consignment_pi_info)->map(function ($q) use ($gate_in_data, $gate_in_details, $color_by_id, $import_pi_article, $gate_in_details_fabric_summary) {
                // $import_pi_article_info = $import_pi_article->where('import_child_item_details_id', $q->id)
                //     ->where('clr_id', $q->clr_id)
                //     ->where('cm_pi_master_id', $q->cm_pi_master_id)
                //     ->where('mr_cat_item_id', $q->mr_cat_item_id);

                // dd($q->clr_id,$q->cm_pi_master_id,$q->mr_cat_item_id, $import_pi_article_info);
                // $q->article_id = isset($import_pi_article['']) $import_pi_article_info;

                $receive_data = collect($gate_in_details)->where('import_master_id', $gate_in_data->import_master_id)
                    ->where('import_child_details_id', $q->id);

                if ($q->mr_cat_item_mcat_id == 1) {
                    if ($q->article_id) {
                        $receive_qty_roll = $gate_in_details_fabric_summary->where('import_master_id', $gate_in_data->import_master_id)
                            ->where('mr_cat_item_id', $q->mr_cat_item_id)->where('clr_id', $q->clr_id)
                            ->where('article_id', $q->article_id)->first()->roll_qty ?? null;

                        $fabric_summary = $gate_in_details_fabric_summary->where('import_master_id', $gate_in_data->import_master_id)
                            ->where('mr_cat_item_id', $q->mr_cat_item_id)->where('clr_id', $q->clr_id)
                            ->where('article_id', $q->article_id);
                    } else {
                        $receive_qty_roll = $gate_in_details_fabric_summary->where('import_master_id', $gate_in_data->import_master_id)
                            ->where('mr_cat_item_id', $q->mr_cat_item_id)->where('clr_id', $q->clr_id)->first()->roll_qty ?? null;

                        $fabric_summary = $gate_in_details_fabric_summary->where('import_master_id', $gate_in_data->import_master_id)
                            ->where('mr_cat_item_id', $q->mr_cat_item_id)->where('clr_id', $q->clr_id);
                    }
                    $q->reference_clr_name = count($fabric_summary) > 0 ? $fabric_summary->first()->reference_clr_name  : '';
                    $q->act_qty = count($receive_data) > 0 ? $receive_data->first()->act_qty : 0;
                    $q->receive_qty = $receive_qty_roll;
                    $q->cutable_witdh = count($receive_data) > 0 ? $receive_data->first()->cutable_witdh : '';
                    // $q->unit_price = count($import_pi_article_info) > 0 ? collect($import_pi_article_info)->first()->pi_unit_price : 0;
                } else {
                    $q->receive_qty = count($receive_data) > 0 ? $receive_data->first()->receive_qty : 0;
                    $q->act_qty = 0;
                    // $q->unit_price = $q->pi_unit_price;
                }
                $q->unit_price = $q->pi_unit_price;
                $q->article_name =  isset($import_pi_article[$q->article_id]) ? $import_pi_article[$q->article_id] : null;
                $q->clr_name = (isset($q->clr_id) && $q->clr_id != "0") ? ($color_by_id[$q->clr_id]->clr_name . ' ' . $color_by_id[$q->clr_id]->clr_addt_name) : null;
                $q->color_name = (isset($q->clr_id) && $q->clr_id != "0") ? $color_by_id[$q->clr_id]->clr_name : null;
                $q->additional_color_name = (isset($q->clr_id) && $q->clr_id != "0") ? $color_by_id[$q->clr_id]->clr_addt_name : null;
                $q->pi_uom_id = $gate_in_data->fab_uom_id ?? $gate_in_data->acc_uom_id;
                $q->pkg_uom_id = $gate_in_data->pkg_uom_id;
                $q->pi_uom = $gate_in_data->fabric_uom ?? $gate_in_data->acc_uom;
                $q->pkg_uom = $gate_in_data->pkg_uom;
                $q->group_key = str_replace(' ','_',$q->item_name).'_'.$q->order_id.'_'.$q->clr_id.'_'.$q->unit_price;
                return $q;
            });

            if ($gate_in_data->direct_status == "1") {
                $article_by_id = article_by_id();

                $direct_gate_in_master = DB::table('mbm_store_inventory.direct_gate_in_master')->where('id', $gate_in_data->d_gate_in_master_id)->get()->keyBy('id');
                $direct_gate_in_child = DB::table('mbm_store_inventory.direct_gate_in_child')->where('d_gate_in_master_id', $gate_in_data->d_gate_in_master_id)->get();
                $d_setup_shipping_mode = DB::table('mbmcomm.setup_shipping_mode')->where('id', $direct_gate_in_child->pluck('ship_mode_id')->unique()->first())->first() ?? null;

                $gate_in_data->mr_cat_id = $gate_in_data->direct_status == '1' ? $direct_gate_in_master[$gate_in_data->d_gate_in_master_id]->item : $gate_in_data->mr_cat_id;
                $gate_in_data->shipping_mode_name =  $gate_in_data->direct_status == '1' ? ($d_setup_shipping_mode->shipping_mode_name ?? null) : $gate_in_data->shipping_mode_name;

                $item_wise_pi_data = collect($this->getItemWisePiData($direct_gate_in_child->pluck('pi_id'), $gate_id));

                $order_list = collect($item_wise_pi_data)->map(function($q){
                    return collect($q)->only(['stl_no','stl_id','order_id','order_code'])->merge(['order_style' => $q->order_code.' | '.$q->stl_no])->all();
                })->unique()->all();
                $pi_data = [];
                $getItemsData = collect($item_wise_pi_data)->groupBy('item_group');

                $dependsOn = collect($item_wise_pi_data)->pluck('depends_on')->first()??0;
                $itemName = collect($item_wise_pi_data)->pluck('item_name')->first()??'';
                // ['Zipper', 'Hidden Zipper','Drawcord','Draw Cord', 'Thread','D-core'];
                if (collect($item_wise_pi_data)->contains('mr_cat_item_mcat_id', 1)) {

                    // $pi_item_color = $item_wise_pi_data->groupBy(['id', 'mr_cat_item_id', 'clr_id', 'pi_unit_price']);
                    foreach ($item_wise_pi_data as $pi_id => $pi) {
                        $pi_info = (Object)[
                            'id' => null,
                            'mr_cat_item_id' => $pi->mr_cat_item_id,//
                            'mr_cat_item_mcat_id' => $pi->mr_cat_item_mcat_id,//
                            'import_id' => null,
                            'import_child_id' => null,
                            'cm_pi_master_id' => $pi->id,
                            'cm_pi_details_id' => $pi->cm_pi_details_id,
                            'clr_id' => $pi->clr_id,
                            'order_id' => $pi->order_id,
                            'order_code' => $pi->order_code,
                            'order_delivery_date' => date('d-M-Y',strtotime($pi->order_delivery_date)),
                            'order_unit' => $pi->order_unit,
                            'prod_unit' => $pi->prod_unit,
                            'uom' => $pi->uom,
                            'pi_qty' => $pi->pi_qty,
                            'qty' => $pi->pi_qty,
                            'depends_on' => $pi->depends_on,
                            'import_child_pi_id' => null,
                            'garment_qty' => $pi->garment_qty,
                            'consumption' => $pi->consumption,
                            'ud_status' => null,
                            'item_name' => $pi->item_name,
                            'clr_name' => $pi->clr_name,
                            'color_name' => $pi->color_name,
                            'additional_color_name' => $pi->additional_color_name,
                            'pi_no' => $pi->pi_no,
                            'stl_id' => $pi->stl_id,
                            'stl_no' => $pi->stl_no,
                            'receive_qty' => 0,
                            'act_qty' => 0,
                            'cutable_witdh' => null,
                            'pi_uom_id' => $pi->uom,
                            'pkg_uom_id' => null,
                            'pi_uom' => $pi->measurement_short_name,
                            'pkg_uom' => null,
                            'article_name' => isset($pi->article_id) && $pi->article_id != 0 ? $article_by_id[$pi->article_id]->art_name : null,
                            'article_id' => $pi->article_id,
                            'pi_date' => $pi->pi_date,
                            'unit_price' => $pi->pi_unit_price,
                            'reference_clr_name' => $pi->clr_name,
                            'group_key' => str_replace(' ','_',$pi->item_name).'_'.$pi->order_id.'_'.$pi->clr_id.'_'.$pi->pi_unit_price
                        ];

                        $pi_data[] = $pi_info;

                        // foreach ($pi as $item_id => $item) {
                        //     foreach ($item as $clr_id => $color) {
                        //         foreach ($color as $unit_p) {
                        //             $pi_info = (object)[
                        //                 'id' => null,
                        //                 'mr_cat_item_id' => $item_id ?? null,//
                        //                 'mr_cat_item_mcat_id' => $gate_in_data->mr_cat_id ?? null,//
                        //                 'import_id' => null,
                        //                 'import_child_id' => null,
                        //                 'cm_pi_master_id' => $pi_id ?? null,
                        //                 'cm_pi_details_id' => $unit_p->pluck('cm_pi_details_id')->unique()->first() ?? null,
                        //                 'clr_id' => $clr_id ?? null,
                        //                 'order_id' => $unit_p->pluck('order_id')->unique()->first() ?? null,
                        //                 'uom' => $unit_p->pluck('uom')->unique()->first() ?? null,
                        //                 'pi_qty' => $unit_p->sum('pi_qty') ?? null,
                        //                 'qty' => $unit_p->sum('pi_qty') ?? null,
                        //                 'depends_on' => $unit_p->pluck('depends_on')->unique()->first() ?? null,
                        //                 'created_at' => null,
                        //                 'updated_at' => null,
                        //                 'import_child_pi_id' => null,
                        //                 'garment_qty' => $unit_p->sum('garment_qty') ?? null,
                        //                 'consumption' => $unit_p->avg('consumption') ?? null,
                        //                 'ud_status' => null,
                        //                 'item_name' => $unit_p->first()->item_name ?? null,
                        //                 'clr_name' => $unit_p->first()->clr_name ?? null,
                        //                 'pi_no' => $unit_p->first()->pi_no ?? null,
                        //                 'stl_id' => $unit_p->first()->stl_id ?? null,
                        //                 'receive_qty' => null,
                        //                 'act_qty' => null,
                        //                 'cutable_witdh' => null,
                        //                 'pi_uom_id' => $unit_p->pluck('uom')->unique()->first() ?? null,
                        //                 'pkg_uom_id' => null,
                        //                 'pi_uom' => $unit_p->pluck('measurement_short_name')->unique()->first() ?? null,
                        //                 'pkg_uom' => null,
                        //                 'article_name' => isset($unit_p->first()->article_id) && $unit_p->first()->article_id != 0 ? $article_by_id[$unit_p->first()->article_id]->art_name : null,
                        //                 'article_id' => $unit_p->first()->article_id ?? null,
                        //                 'pi_date' => $unit_p->pluck('pi_date')->unique()->first() ?? null,
                        //                 'unit_price' => (string)$unit_p->avg('pi_unit_price') ?? null,
                        //                 'reference_clr_name' => $unit_p->first()->clr_name,
                        //             ];
                        //             $receive_data = collect($gate_in_details)->where('pi_id', $pi_id)->where('mr_cat_item_id', $item_id)
                        //                 ->where('clr_id', $clr_id);
                        //             // if ($gate_in_data->mr_cat_id == "1") {
                        //             $receive_qty_roll = $gate_in_details_fabric_summary->where('mr_cat_item_id', $item_id)->where('clr_id', $clr_id)->where('article_id', $unit_p->first()->article_id??null)->first()->roll_qty ?? null;
                        //             $pi_info->act_qty = count($receive_data) > 0 ? $receive_data->first()->act_qty : '';
                        //             if($gate_in_data->mr_cat_id == '1'){
                        //                 $pi_info->receive_qty = $receive_qty_roll;
                        //             }else{
                        //                 $pi_info->receive_qty = count($receive_data) > 0 ? $receive_data->first()->receive_qty : '';
                        //             }
                        //             $pi_info->cutable_witdh = count($receive_data) > 0 ? $receive_data->first()->cutable_witdh : '';
                        //             // } else {
                        //             //     $pi_info->receive_qty = count($receive_data) > 0 ? $receive_data->first()->receive_qty : '';
                        //             //     $pi_info->act_qty = '';
                        //             // }

                        //             $pi_data[] = $pi_info;
                        //         }
                        //     }
                        // }
                    }
                }else if (($dependsOn == 1 || $dependsOn == 3 || $dependsOn == 5) && !in_array($itemName, ['Zipper', 'Hidden Zipper','Drawcord','Draw Cord', 'Thread','D-core'])) {
                    $pi_item_color = $item_wise_pi_data->groupBy(['id', 'mr_cat_item_id', 'clr_id']);
                    foreach ($pi_item_color as $pi_id => $pi) {
                        foreach ($pi as $item_id => $item) {
                            foreach ($item as $clr_id => $color) {
                                $pi_info = (object)[
                                    'id' => null,
                                    'mr_cat_item_id' => $item_id ?? null,
                                    'mr_cat_item_mcat_id' => $gate_in_data->mr_cat_id ?? null,
                                    'import_id' => null,
                                    'import_child_id' => null,
                                    'cm_pi_master_id' => $pi_id ?? null,
                                    'cm_pi_details_id' => $color->pluck('cm_pi_details_id')->unique()->first() ?? null,
                                    'clr_id' => $clr_id ?? null,
                                    'order_id' => $color->pluck('order_id')->unique()->first() ?? null,
                                    'order_code' => $color->pluck('order_code')->unique()->first() ?? null,
                                    'order_delivery_date' => $color->pluck('order_delivery_date')->unique()->first() ?? null,
                                    'uom' => $color->pluck('uom')->unique()->first() ?? null,
                                    'pi_qty' => $color->sum('pi_qty') ?? null,
                                    'qty' => $color->sum('pi_qty') ?? null,
                                    'depends_on' => $color->pluck('depends_on')->unique()->first() ?? null,
                                    'created_at' => null,
                                    'updated_at' => null,
                                    'import_child_pi_id' => null,
                                    'garment_qty' => $color->sum('garment_qty') ?? null,
                                    'consumption' => $color->avg('consumption') ?? null,
                                    'ud_status' => null,
                                    'item_name' => $color->first()->item_name ?? null,
                                    'clr_name' => $color->first()->clr_name ?? null,
                                    'pi_no' => $color->first()->pi_no ?? null,
                                    'stl_id' => $color->first()->stl_id ?? null,
                                    'receive_qty' => 0,
                                    'act_qty' => 0,
                                    'cutable_witdh' => null,
                                    'pi_uom_id' => $color->pluck('uom')->unique()->first() ?? null,
                                    'pkg_uom_id' => null,
                                    'pi_uom' => $color->pluck('measurement_short_name')->unique()->first() ?? null,
                                    'pkg_uom' => null,
                                    'article_name' => isset($color->first()->article_id) && $color->first()->article_id != 0 ? $article_by_id[$color->first()->article_id]->art_name : null,
                                    'article_id' => $color->first()->article_id ?? null,
                                    'pi_date' => $color->pluck('pi_date')->unique()->first() ?? null,
                                    'unit_price' => (string)$color->avg('pi_unit_price') ?? null,
                                    'reference_clr_name' => $color->first()->clr_name,
                                    'group_key' => ''
                                ];
                                $receive_data = collect($gate_in_details)->where('pi_id', $pi_id)->where('mr_cat_item_id', $item_id)
                                    ->where('clr_id', $clr_id);
                                // if ($gate_in_data->mr_cat_id == "1") {
                                $receive_qty_roll = $gate_in_details_fabric_summary->where('mr_cat_item_id', $item_id)->where('clr_id', $clr_id)->where('article_id', $color->first()->article_id??null)->first()->roll_qty ?? null;
                                $pi_info->act_qty = count($receive_data) > 0 ? $receive_data->first()->act_qty : 0;
                                if($gate_in_data->mr_cat_id == '1'){
                                    $pi_info->receive_qty = $receive_qty_roll;
                                }else{
                                    $pi_info->receive_qty = count($receive_data) > 0 ? $receive_data->first()->receive_qty : '';
                                }
                                $pi_info->cutable_witdh = count($receive_data) > 0 ? $receive_data->first()->cutable_witdh : '';
                                $pi_data[] = $pi_info;
                            }
                        }
                    }
                }else if ($dependsOn == 2) {
                    $pi_item_color = $item_wise_pi_data->groupBy(['id', 'mr_cat_item_id', 'mr_product_size_id']);
                    // dd($pi_item_color);
                    foreach ($pi_item_color as $pi_id => $pi) {
                        foreach ($pi as $item_id => $item) {
                            foreach ($item as $clr_id => $color) {
                                foreach ($color as $unit_p) {
                                    $pi_info = (object)[
                                        'id' => null,
                                        'mr_cat_item_id' => $item_id ?? null,
                                        'mr_cat_item_mcat_id' => $gate_in_data->mr_cat_id ?? null,
                                        'import_id' => null,
                                        'import_child_id' => null,
                                        'cm_pi_master_id' => $pi_id ?? null,
                                        'cm_pi_details_id' => $unit_p->pluck('cm_pi_details_id')->unique()->first() ?? null,
                                        'clr_id' => null,
                                        'size_details_id' => $clr_id ?? null,
                                        'order_id' => $unit_p->pluck('order_id')->unique()->first() ?? null,
                                        'order_code' => $color->pluck('order_code')->unique()->first() ?? null,
                                        'order_delivery_date' => $color->pluck('order_delivery_date')->unique()->first() ?? null,
                                        'uom' => $unit_p->pluck('uom')->unique()->first() ?? null,
                                        'pi_qty' => $unit_p->sum('pi_qty') ?? null,
                                        'qty' => $unit_p->sum('pi_qty') ?? null,
                                        'depends_on' => $unit_p->pluck('depends_on')->unique()->first() ?? null,
                                        'created_at' => null,
                                        'updated_at' => null,
                                        'import_child_pi_id' => null,
                                        'garment_qty' => $unit_p->sum('garment_qty') ?? null,
                                        'consumption' => $unit_p->avg('consumption') ?? null,
                                        'ud_status' => null,
                                        'item_name' => $unit_p->first()->item_name ?? null,
                                        'clr_name' => $unit_p->first()->clr_name ?? null,
                                        'pi_no' => $unit_p->first()->pi_no ?? null,
                                        'stl_id' => $unit_p->first()->stl_id ?? null,
                                        'receive_qty' => 0,
                                        'act_qty' => 0,
                                        'cutable_witdh' => null,
                                        'pi_uom_id' => $unit_p->pluck('uom')->unique()->first() ?? null,
                                        'pkg_uom_id' => null,
                                        'pi_uom' => $unit_p->pluck('measurement_short_name')->unique()->first() ?? null,
                                        'pkg_uom' => null,
                                        'article_name' => isset($unit_p->first()->article_id) && $unit_p->first()->article_id != 0 ? $article_by_id[$unit_p->first()->article_id]->art_name : null,
                                        'article_id' => $unit_p->first()->article_id ?? null,
                                        'pi_date' => $unit_p->pluck('pi_date')->unique()->first() ?? null,
                                        'unit_price' => (string)$unit_p->avg('pi_unit_price') ?? null,
                                        'reference_clr_name' => $unit_p->first()->clr_name,
                                        'group_key' => ''
                                    ];
                                    $receive_data = collect($gate_in_details)->where('pi_id', $pi_id)->where('mr_cat_item_id', $item_id)
                                        ->where('clr_id', $clr_id);
                                    // if ($gate_in_data->mr_cat_id == "1") {
                                    $receive_qty_roll = $gate_in_details_fabric_summary->where('mr_cat_item_id', $item_id)->where('clr_id', $clr_id)->where('article_id', $unit_p->first()->article_id??null)->first()->roll_qty ?? null;
                                    $pi_info->act_qty = count($receive_data) > 0 ? $receive_data->first()->act_qty : 0;
                                    if($gate_in_data->mr_cat_id == '1'){
                                        $pi_info->receive_qty = $receive_qty_roll;
                                    }else{
                                        $pi_info->receive_qty = count($receive_data) > 0 ? $receive_data->first()->receive_qty : '';
                                    }
                                    $pi_info->cutable_witdh = count($receive_data) > 0 ? $receive_data->first()->cutable_witdh : '';
                                    // } else {
                                    //     $pi_info->receive_qty = count($receive_data) > 0 ? $receive_data->first()->receive_qty : '';
                                    //     $pi_info->act_qty = '';
                                    // }

                                    $pi_data[] = $pi_info;
                                }
                            }
                        }
                    }
                } else {

                    $clrExists = collect($item_wise_pi_data)->whereNotNull('clr_id')->pluck('clr_id')->first();
                    if($dependsOn == '1' && !in_array($itemName, ['Zipper', 'Hidden Zipper','Drawcord','Draw Cord', 'Thread','D-core'])){
                        $pi_item_color = $item_wise_pi_data->groupBy(['id', 'mr_cat_item_id', 'clr_id']);
                    }else{
                        $pi_item_color = $item_wise_pi_data->groupBy(['id', 'mr_cat_item_id']);
                    }

                    // dd($dependsOn, $pi_item_color);
                    foreach ($pi_item_color as $pi_id => $pi) {
                        // foreach ($pi as $item_id => $item) {
                        foreach ($pi as $item_id => $color) {
                            // foreach ($color as $unit_p) {
                                $pi_info = (object)[
                                    'id' => null,
                                    'mr_cat_item_id' => $item_id ?? null,
                                    'mr_cat_item_mcat_id' => $gate_in_data->mr_cat_id ?? null,
                                    'import_id' => null,
                                    'import_child_id' => null,
                                    'cm_pi_master_id' => $pi_id ?? null,
                                    'cm_pi_details_id' => $color->pluck('cm_pi_details_id')->unique()->first() ?? null,
                                    'clr_id' => $color->first()->clr_id ?? null,
                                    'order_id' => $color->pluck('order_id')->unique()->first() ?? null,
                                    'order_code' => $color->pluck('order_code')->unique()->first() ?? null,
                                    'order_delivery_date' => $color->pluck('order_delivery_date')->unique()->first() ?? null,
                                    'uom' => $color->pluck('uom')->unique()->first() ?? null,
                                    'pi_qty' => $color->sum('pi_qty') ?? null,
                                    'qty' => $color->sum('pi_qty') ?? null,
                                    'depends_on' => $color->pluck('depends_on')->unique()->first() ?? null,
                                    'created_at' => null,
                                    'updated_at' => null,
                                    'import_child_pi_id' => null,
                                    'garment_qty' => $color->sum('garment_qty') ?? null,
                                    'consumption' => $color->avg('consumption') ?? null,
                                    'ud_status' => null,
                                    'item_name' => $color->first()->item_name ?? null,
                                    'clr_name' => $color->first()->clr_name ?? null,
                                    'pi_no' => $color->first()->pi_no ?? null,
                                    'stl_id' => $color->first()->stl_id ?? null,
                                    'receive_qty' => 0,
                                    'act_qty' => 0,
                                    'cutable_witdh' => null,
                                    'pi_uom_id' => $color->pluck('uom')->unique()->first() ?? null,
                                    'pkg_uom_id' => null,
                                    'pi_uom' => $color->pluck('measurement_short_name')->unique()->first() ?? null,
                                    'pkg_uom' => null,
                                    'article_name' =>  isset($color->first()->article_id)&&$color->first()->article_id!='0' ? $article_by_id[$color->first()->article_id]->art_name : null,
                                    'article_id' => $color->first()->article_id ?? null,
                                    'pi_date' => $color->pluck('pi_date')->unique()->first() ?? null,
                                    'unit_price' => (string) $color->avg('pi_unit_price') ?? null,
                                    'reference_clr_name' => $color->first()->clr_name,
                                    'group_key' => ''
                                ];


                                $receive_data = collect($gate_in_details)->where('pi_id', $pi_id)->where('mr_cat_item_id', $item_id);

                                // if ($gate_in_data->mr_cat_id == "1") {
                                //     $receive_qty_roll = $gate_in_details_fabric_summary->where('mr_cat_item_id', $item_id)->sum('roll_qty') ?? null;
                                //     $pi_info->act_qty = count($receive_data) > 0 ? $receive_data->first()->act_qty : '';
                                //     $pi_info->receive_qty = $receive_qty_roll;
                                //     $pi_info->cutable_witdh = count($receive_data) > 0 ? $receive_data->first()->cutable_witdh : '';
                                // } else {
                                $pi_info->receive_qty = count($receive_data) > 0 ? $receive_data->first()->receive_qty : '';
                                $pi_info->act_qty = 0;
                                // }

                                $pi_data[] = $pi_info;
                            // }
                        }
                        // }
                    }
                }

                $pi_data = collect($pi_data);
            }

            $gate_in_data->pi_data = $pi_data;
            $existing_rolls = null;
            $piDetailsId = array_unique($pi_data->pluck('cm_pi_details_id')->toArray());
            if (count($piDetailsId)) { // Get gate in details id by cm_pi_details_id
                $gateInDetails = DB::table('mbm_store_inventory.gate_in_details')->select('id')->whereIn('cm_pi_details_id', $piDetailsId)->get()->pluck('id')->toArray();

                $existing_rolls = DB::table('mbm_store_inventory.st_inspection_fabric as f')->select(DB::raw("SUM(f.inv_yds) as total_yds"), DB::raw("COUNT(f.id) as roll_count"), DB::raw("CONCAT_WS('-', order_id, clr_id, art_id) as grp_key"))->whereIn('gi_child_id', array_unique($gateInDetails))->groupBy('grp_key')->get()->keyBy('grp_key');
            }

            $units = unit_by_id()->toArray();

            $counter = 0;
            $pattern = '/[,\';"_\-.]/';
            $item_color_article_data = collect($pi_data)->groupBy('group_key')->map(function($q,$key) use (&$counter,$pattern, $units, $existing_rolls) {
                $counter++;
                $piData = collect($q)->first();
                $unit = '-';
                if (isset($piData->prod_unit) && !is_null($piData->prod_unit) && isset($units[$piData->prod_unit])) {
                    $unit = $units[$piData->prod_unit]['hr_unit_short_name'];
                } else if (isset($piData->order_unit) && !is_null($piData->order_unit) && isset($units[$piData->order_unit])) {
                    $unit = $units[$piData->order_unit]['hr_unit_short_name'];
                }

                return (object)[
                    'mr_cat_item_id' => $piData->mr_cat_item_id,
                    'item_name' => $piData->item_name,
                    'mr_cat_item_mcat_id' => $piData->mr_cat_item_mcat_id,
                    'order_id' => $piData->order_id,
                    'stl_id' => $piData->stl_id,
                    'clr_id' => $piData->clr_id,
                    'clr_name' => trim($piData->clr_name),
                    'color_name' => isset($piData->color_name) ? preg_replace($pattern, '', trim($piData->color_name)) : null,
                    'additional_color_name' => isset($piData->additional_color_name) ? preg_replace($pattern, '', trim($piData->additional_color_name)) : null,
                    'reference_clr_name' => isset($piData->reference_clr_name) ? trim($piData->reference_clr_name) : "",
                    'article_id' => $piData->article_id,
                    'article_name' => $piData->article_name,
                    'cutable_witdh' => $piData->cutable_witdh ?? '',
                    'pi_uom_id' => $piData->pi_uom_id,
                    'pi_uom' => $piData->pi_uom,
                    'pi_price' => $piData->unit_price,
                    'item_color_price' => $piData->item_name. ' | ' .$piData->order_code. ' | ' . $unit . ' | ' .$piData->order_delivery_date. ' | ' . $piData->clr_name.' | '.$piData->qty . ' | ' . $piData->unit_price,
                    'itcp' => $key,
                    'qty' => collect($q)->sum('qty'),
                    'act_qty' => collect($q)->sum('act_qty'),
                    'receive_qty' => $piData->receive_qty,
                    'counter' => $counter,
                    'grp_key' => $piData->order_id . '-' . $piData->clr_id . '-' . $piData->article_id,
                    'existing_roll_count' => !is_null($existing_rolls) && isset($existing_rolls[$piData->order_id . '-' . $piData->clr_id . '-' . $piData->article_id]) ? $existing_rolls[$piData->order_id . '-' . $piData->clr_id . '-' . $piData->article_id]->roll_count : 0,
                    'existing_roll_yds' => !is_null($existing_rolls) && isset($existing_rolls[$piData->order_id . '-' . $piData->clr_id . '-' . $piData->article_id]) ?$existing_rolls[$piData->order_id . '-' . $piData->clr_id . '-' . $piData->article_id]->total_yds : 0,
                ];
            })->values();

            $gate_in_data->item_color_article_data = $item_color_article_data;

            $gate_in_data->files = DB::table('mbm_store_inventory.st_file')->where(['subject_id' => $gate_id, 'subject_type' => 'gate_in'])->get();

            $gate_in_data->pi_or_color_wise = null;
            $gate_in_data->package_type = $gate_in_data->package_status ? ($gate_in_data->package_status == 1 ? 'auto' : 'manual' ) : 'auto';
            $gate_in_data->send_status = $gate_in_data->send_status ? ($gate_in_data->send_status == 1 ? 'inspection' : 'inventory') : 'inspection';

            foreach ($order_list as $key => $order) {
                $item_color_article_data->map(function ($x) use ($order, $key, &$order_list) {
                    if ($x->order_id == $order['order_id']) {
                        $order_list[$key]['existing_roll_count'] = $x->existing_roll_count;
                        $order_list[$key]['existing_roll_yds'] = $x->existing_roll_yds;
                    }
                });
            }

            $gate_in_data->order_list = $order_list;

            $data['uoms'] = uom_by_id();
            $data['item_data'] = $gate_in_data;
            $data['type'] = 'success';

            return response()->json($data);
        } catch (Exception $e) {

            $data['message'] = $e->getMessage();

            return response()->json($data, 400);
        }
    }
    public function get_roll_info($gate_id)
    {
        try {
            $data['gate_in_data'] = DB::table('mbm_store_inventory.gate_in as a')
                ->leftJoin('hr_unit as b', 'a.unit_id', 'b.hr_unit_id')
                ->leftJoin('mr_supplier as c', 'a.mr_supplier_id', 'c.sup_id')
                ->select('a.*', 'b.hr_unit_short_name', 'c.sup_name', DB::raw("DATE_FORMAT(a.created_at, '%M-%Y') monthyear"))
                ->where('a.id', $gate_id)->first();

            $inspection_master = DB::table('mbm_store_inventory.st_inspection_master')->where('gi_id', $gate_id)->first();

            $inspection_roll = DB::table('mbm_store_inventory.st_inspection_fabric as a')
                ->leftJoin('mr_order_entry as b', 'a.order_id', 'b.order_id')
                ->leftJoin('mr_style as c', 'a.stl_id', 'c.stl_id')
                ->leftJoin('mbm_store_inventory.st_inspection_master as sim', 'a.inspection_id', 'sim.id')
                ->leftJoin('uom', 'sim.uom', 'uom.id')
                ->leftJoin('mr_material_color as clr', 'a.clr_id', 'clr.clr_id')
                ->leftJoin('mbm_store_inventory.gate_in_details as gid', 'a.gi_child_id', 'gid.gate_in_id')
                ->leftJoin('mr_article as art', 'gid.art_id', 'art.id')
                ->where('a.inspection_id', $inspection_master->id)
                ->select(
                    'a.id',
                    'a.inspection_id',
                    'a.gi_child_id',
                    'a.sup_roll_no',
                    'a.roll_no',
                    'a.inv_width',
                    'a.act_width',
                    'a.lot_no',
                    'a.inv_yds',
                    'a.act_yds',
                    'a.clr_id',
                    'a.inv_point',
                    'a.inv_weight',
                    'a.inv_net_weight',
                    'a.cutable_witdh',
                    'a.barcode_status',
                    'a.shade',
                    'a.shrinkage_group',
                    'b.order_code',
                    'b.order_qty',
                    'c.stl_no',
                    'uom.measurement_short_name as uom',
                    'clr.clr_code',
                    'clr.clr_addt_name',
                    'art.composition',
                    'art.art_name as article',
                    // 'gid.created_at',
                    // DB::raw("CONCAT_WS(' ',MONTH(gid.created_at),YEAR(gid.created_at)) as monthyear"),
                    // DB::raw("DATE_FORMAT(gid.created_at, '%M-%Y') monthyear"),
                    DB::raw("CONCAT(a.reference_clr_id,'_',CONCAT(REPLACE(a.clr_name,' ','_'),'_',a.reference_clr_code)) as ref_code")
                )
                ->get();
            // dd($inspection_roll);
            if ($inspection_master->gi_type == 2) {
                $color = collect(DB::table('mbm_store_inventory.gate_in_details_fabric_summary as a')
                    ->leftJoin('mr_material_color as b', 'a.clr_id', 'b.clr_id')
                    ->leftJoin('mr_cat_item as c', 'a.mr_cat_item_id', 'c.id')
                    ->leftJoin('mr_article as art', 'a.article_id', 'art.id')
                    ->select('a.*', 'b.clr_id', 'b.clr_name', 'b.clr_code', 'c.item_name', DB::raw("CONCAT(reference_clr_id,'_',CONCAT(REPLACE(reference_clr_name,' ','_'),'_',reference_clr_code)) as ref_code"), 'art.art_name', 'art.composition')
                    ->where('a.gate_in_id', $gate_id)
                    ->get())->groupBy('ref_code')->map(function ($q) use ($inspection_roll) {
                    $color = (object)[];
                    $color = clone collect($q)->first();
                    $color->active = false;
                    $rolls = collect($inspection_roll)->groupBy('ref_code');
                    $color->rolls = isset($rolls[$color->ref_code]) ? $rolls[$color->ref_code] : [];
                    return $color;
                })->values()->all();
                if (isset($color[0])) {
                    $color[0]->active = true;
                }
                // dd($color);
                $data['roll_data'] = $color;
            } else {
                if (date('Y-m-d', strtotime($inspection_master->created_at)) > '2023-04-13') {
                    $color = DB::table('mbm_store_inventory.gate_in_details_fabric_summary as a')
                        ->leftJoin('mr_material_color as b', 'a.clr_id', 'b.clr_id')
                        ->leftJoin('mr_cat_item as c', 'a.mr_cat_item_id', 'c.id')
                        ->select('a.*', 'b.clr_id', 'b.clr_name', 'b.clr_code', 'c.item_name')
                        ->where('a.gate_in_id', $gate_id)
                        ->get();

                    $articles = DB::table('mr_article')->whereIn('id', array_map('intval', explode(',', $color->pluck('article_id')->implode(','))))->get();


                    // dd($inspection_master,$color,$articles,$inspection_roll);
                    if (!$inspection_roll->isEmpty()) {

                        $inspection_roll = collect($inspection_roll)->groupBy('clr_id')->all();

                        $color = collect($color)->map(function ($q) use ($inspection_master, $inspection_roll, $articles) {
                            $color = (object) [];
                            $color->color = clone $q;
                            $color->color->article_name = '';
                            $arts = array_map('intval', explode(',', $color->color->article_id));
                            $numItems = count($arts);
                            $i = 0;
                            foreach ($arts as $art_id) {
                                $color->color->article_name .= $articles->where('id', (string)$art_id)->first()->art_name ?? '';
                                if (++$i != $numItems) {
                                    $color->color->article_name .= ', ';
                                }
                            }
                            $color->inspection_master = $inspection_master;
                            $color->rolls = isset($inspection_roll[$q->clr_id]) ? collect($inspection_roll[$q->clr_id])->all() : [];
                            $color->rolls = collect($color->rolls)->map(function ($item) use ($q) {
                                $item->cutable_witdh = $q->cutable_witdh;
                                return $item;
                            });

                            if (count($color->rolls) != (int) collect($q)->sum('roll_qty')) {
                                $remaining_roll = (int) collect($q)->sum('roll_qty') - count($color->rolls);
                                $rolls = [];
                                for ($i = 0; $i < $remaining_roll; $i++) {
                                    $color->rolls[] = (object) [
                                        'id' => '',
                                        'inspection_id' => $inspection_master->id,
                                        'sup_roll_no' => '',
                                        'roll_no' => '', //date('di') . substr(number_format(time() * rand(), 0, '', ''), 0, 8),
                                        'inv_width' => $inspection_master->width ?? $q->cutable_witdh,
                                        'act_width' => '',
                                        'lot_no' => '',
                                        'inv_yds' => '',
                                        'act_yds' => '',
                                        'clr_id' => $q->clr_id,
                                        'clr_name' => $q->clr_name,
                                        'clr_code' => $q->clr_code,
                                        'inv_point' => '',
                                        'inv_weight' => '',
                                        'inv_net_weight' => '',
                                        'cutable_witdh' => $q->cutable_witdh,
                                        'barcode_status' => 0,
                                        'order_code' => '',
                                        'order_qty' => '',
                                        'stl_no' => '',
                                    ];
                                }
                            }
                            $color->active = false;
                            return $color;
                        })->values();
                    } else {

                        $color = collect($color)->map(function ($q) use ($inspection_master, $articles) {
                            $color = (object) [];
                            $color->color = clone $q;

                            $color->color->article_name = '';
                            $arts = array_map('intval', explode(',', $color->color->article_id));
                            $numItems = count($arts);
                            $i = 0;
                            foreach ($arts as $art_id) {
                                $color->color->article_name .= $articles->where('id', (string)$art_id)->first()->art_name ?? '';
                                if (++$i != $numItems) {
                                    $color->color->article_name .= ', ';
                                }
                            }
                            $color->inspection_master = $inspection_master;
                            $color->rolls = [];
                            for ($i = 0; $i < (int) $q->roll_qty; $i++) {
                                $color->rolls[$i] = (object) [
                                    'id' => '',
                                    'inspection_id' => $inspection_master->id,
                                    'sup_roll_no' => '',
                                    'roll_no' => '', //date('di') . substr(number_format(time() * rand(), 0, '', ''), 0, 8),
                                    'inv_width' => $inspection_master->width ?? $q->cutable_witdh,
                                    'act_width' => $inspection_master->width,
                                    'lot_no' => '',
                                    'inv_yds' => '',
                                    'act_yds' => '',
                                    'clr_id' => $q->clr_id,
                                    'clr_name' => $q->clr_name,
                                    'clr_code' => $q->clr_code,
                                    'inv_point' => '',
                                    'inv_weight' => '',
                                    'inv_net_weight' => '',
                                    'cutable_witdh' => $q->cutable_witdh,
                                    'barcode_status' => 0,
                                    'order_code' => '',
                                    'order_qty' => '',
                                    'stl_no' => '',
                                ];
                            }
                            $color->active = false;
                            return $color;
                        })->values();
                    }
                } else {
                    $color = DB::table('mbm_store_inventory.gate_in_details as a')
                        ->leftJoin('mr_material_color as b', 'a.clr_id', 'b.clr_id')
                        ->select('a.*', 'b.clr_id', 'b.clr_name', 'b.clr_code')
                        ->where('a.gate_in_id', $gate_id)
                        ->get();

                    if (!$inspection_roll->isEmpty()) {
                        $inspection_roll = collect($inspection_roll)->groupBy('clr_id')->all();
                        $color = collect($color)->groupBy('clr_id')->map(function ($q) use ($inspection_master, $inspection_roll) {
                            $color = (object) [];
                            $color->color = clone $q[0];
                            $color->inspection_master = $inspection_master;
                            $color->rolls = isset($inspection_roll[$q[0]->clr_id]) ? collect($inspection_roll[$q[0]->clr_id])->all() : [];
                            $color->rolls = collect($color->rolls)->map(function ($item) use ($q) {
                                $item->cutable_witdh = $q[0]->cutable_witdh;
                                return $item;
                            });

                            if (count($color->rolls) != (int) collect($q)->sum('roll_qty')) {
                                $remaining_roll = (int) collect($q)->sum('roll_qty') - count($color->rolls);
                                $rolls = [];
                                for ($i = 0; $i < $remaining_roll; $i++) {
                                    $color->rolls[] = (object) [
                                        'id' => '',
                                        'inspection_id' => $inspection_master->id,
                                        'sup_roll_no' => '',
                                        'roll_no' => '', //date('di') . substr(number_format(time() * rand(), 0, '', ''), 0, 8),
                                        'inv_width' => $inspection_master->width ?? $q[0]->cutable_witdh,
                                        'act_width' => '',
                                        'lot_no' => '',
                                        'inv_yds' => '',
                                        'act_yds' => '',
                                        'clr_id' => $q[0]->clr_id,
                                        'clr_name' => $q[0]->clr_name,
                                        'clr_code' => $q[0]->clr_code,
                                        'inv_point' => '',
                                        'inv_weight' => '',
                                        'inv_net_weight' => '',
                                        'cutable_witdh' => $q[0]->cutable_witdh,
                                        'barcode_status' => 0,
                                        'order_code' => '',
                                        'order_qty' => '',
                                        'stl_no' => '',
                                    ];
                                }
                            }
                            $color->active = false;
                            return $color;
                        })->values();
                    } else {
                        $color = collect($color)->groupBy('clr_id')->map(function ($q) use ($inspection_master) {
                            $color = (object) [];
                            $color->color = clone $q[0];
                            $color->inspection_master = $inspection_master;
                            $color->rolls = [];
                            for ($i = 0; $i < (int) collect($q)->sum('roll_qty'); $i++) {
                                $color->rolls[$i] = (object) [
                                    'id' => '',
                                    'inspection_id' => $inspection_master->id,
                                    'sup_roll_no' => '',
                                    'roll_no' => '', //date('di') . substr(number_format(time() * rand(), 0, '', ''), 0, 8),
                                    'inv_width' => $inspection_master->width ?? $q[0]->cutable_witdh,
                                    'act_width' => $inspection_master->width,
                                    'lot_no' => '',
                                    'inv_yds' => '',
                                    'act_yds' => '',
                                    'clr_id' => $q[0]->clr_id,
                                    'clr_name' => $q[0]->clr_name,
                                    'clr_code' => $q[0]->clr_code,
                                    'inv_point' => '',
                                    'inv_weight' => '',
                                    'inv_net_weight' => '',
                                    'cutable_witdh' => $q[0]->cutable_witdh,
                                    'barcode_status' => 0,
                                    'order_code' => '',
                                    'order_qty' => '',
                                    'stl_no' => '',
                                ];
                            }
                            $color->active = false;
                            return $color;
                        })->values();
                    }
                }

                if (isset($color[0])) {
                    $color[0]->active = true;
                }
                $data['roll_data'] = $color;
            }

            $data['inspection_master'] = $inspection_master;
            $data['type'] = 'success';
            return $data;
        } catch (\Exception $e) {
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            return $data;
        }
    }

    public function get_acc_info($gate_id)
    {
        $data['type'] = 'error';
        try {
            $item_list = ['Zipper', 'Hidden Zipper','Drawcord','Draw Cord', 'Thread','D-core'];
            $items = DB::table('mbm_store_inventory.gate_in_details as a')
                ->leftJoin('mbm_store_inventory.st_accessories_inspection as acc', 'a.id', 'acc.gi_child_id')
                ->leftJoin('mbm_store_inventory.gate_in as g', 'a.gate_in_id', 'g.id')
                ->leftJoin('mbmcomm.import_child_item_details as pid', 'a.import_child_details_id', 'pid.id')
                ->leftJoin('mr_cat_item as j', 'a.mr_cat_item_id', 'j.id')
                ->leftJoin('mr_material_color as c', 'a.clr_id', 'c.clr_id')
                // ->leftJoin('mr_article as k', 'pid.art_id', 'k.id')
                ->leftJoin('uom as i', 'a.pi_uom_id', 'i.id')
                ->select(
                    'a.*',
                    'acc.id as acc_inspection_id',
                    'acc.acc_code',
                    'j.item_name',
                    'g.challan_no',
                    'g.unit_id',
                    'g.receiver_unit_id',
                    'g.mr_buyer_b_id',
                    'g.direct_status',
                    'g.d_gate_in_master_id',
                    'a.depends_on as g_depends_on',
                    'a.garment_qty as g_garment_qty',
                    'a.consumption as g_consumption',
                    'c.clr_name',
                    'i.measurement_short_name as uom_name',
                    'i.measurement_short_name as uom',
                    'pid.pi_qty',
                    'pid.depends_on as p_depends_on',
                    'acc.received_qty',
                    'pid.garment_qty as p_garment_qty',
                    'pid.consumption as p_consumption'
                )
                ->where([['a.gate_in_id', $gate_id], ['acc.received_qty', '>', 0]])
                ->get();

            $items = collect($items)->map(function ($q) {
                $q->pi_qty = $q->direct_status == '1' ? $q->import_child_pi_qty : $q->pi_qty;
                $q->depends_on = $q->direct_status == '1' ? $q->g_depends_on : $q->p_depends_on;
                $q->garment_qty = $q->direct_status == '1' ? $q->g_garment_qty : $q->p_garment_qty;
                $q->consumption = $q->direct_status == '1' ? $q->g_consumption : $q->p_consumption;
                return $q;
            });
            if ($items->first()->direct_status == "1") {
                $item_wise_pi_data = collect($this->getItemWisePiData($items->pluck('pi_id')->unique()->values(), $gate_id));
                // dd($item_wise_pi_data);
                // dd($item_wise_pi_data->map(function($q){ return collect($q)->only(['pi_no', 'order_id', 'clr_name', 'mr_product_size_name', 'pi_qty'])->all();}));
                // $pi_item_data = $item_wise_pi_data->groupBy(['id', 'cm_pi_details_id','mr_cat_item_id', 'article_id']);
                // $items = collect($items)->map(function ($q) use($pi_item_data) {
                //     $p_i_d = $pi_item_data[$q->pi_id][$q->cm_pi_details_id][$q->mr_cat_item_id][$q->art_id];
                //     $q->depends_on = $p_i_d[0]->depends_on ?? $q->depends_on;
                //     dd($q);
                //     return $q;
                // });

                // dd($items,$item_wise_pi_data->groupBy(['id', 'mr_cat_item_id','clr_id','article_id', 'pi_unit_price']));
                $size_data = [];

                foreach ($item_wise_pi_data as $pi) {
                    // dd($pi);
                    $pi_info = (object)[
                        'id' => null,
                        'import_child_id' => null,
                        'cm_pi_master_id' => $pi->id ?? null,
                        'cm_pi_details_id' => $pi->cm_pi_details_id ?? null,
                        'mr_cat_item_id' => $pi->mr_cat_item_id ?? null,
                        'mr_cat_item_mcat_id' => $pi->mr_cat_item_mcat_id ?? null,
                        'po_no' => $pi->po_no ?? null,
                        'po_id' => $pi->po_id ?? null,
                        'clr_id' => $pi->clr_id ?? null,
                        'tape_id' => $pi->tape_id ?? null,
                        'size_length' => $pi->size_length ?? null,
                        'pc_nine' => $pi->pc_nine ?? null,
                        'shade_id' => $pi->shade_id ?? null,
                        'brand_id' => $pi->brand_id ?? null,
                        'brand' => $pi->brand ?? null,
                        'tex_id' => $pi->tex_id ?? null,
                        'uom' => $pi->uom ?? null,
                        'mr_product_size_id' => $pi->mr_product_size_id ?? null,
                        'mr_product_size_name' => $pi->mr_product_size_name ?? null,
                        'order_id' => $pi->order_id ?? null,
                        'order_code' => $pi->order_code ?? null,
                        'pi_qty' => $pi->pi_qty ?? null,
                        'receive_qty' => $pi->receive_qty ?? 0,
                        'pi_value' => $pi->pi_value ?? null,
                        'pi_unit_price' => $pi->pi_unit_price ?? null,
                        'stl_description' => $pi->stl_description ?? null,
                        'qty' => null,
                        'depends_on' => $pi->depends_on ?? null,
                        'created_at' => null,
                        'updated_at' => null,
                        'import_child_item_details_id' => null,
                        'garment_qty' => $pi->garment_qty ?? null,
                        'consumption' => $pi->consumption ?? null,
                        'teeth_color' => $pi->teeth_color ?? null,
                        'puller_color' => $pi->puller_color ?? null,
                        'teeth_color_reference' => $pi->teeth_color_reference ?? null,
                        'puller_color_reference' => $pi->puller_color_reference ?? null,
                        'puller_color_reference' => $pi->puller_color_reference ?? null,
                        'imp_uom' => $pi->uom ?? null,
                        'cm_pi_size_details_id' => $pi->size_details_id ?? null,
                        'cm_pi_zipper_details_id' => $pi->zipper_details_id ?? null,
                        'imp_value' => null,
                        'country_id' => $pi->country_id ?? null,
                        'uom_name' => $pi->measurement_short_name ?? null,
                        'clr_name' => $pi->clr_name ?? null,
                        'tape_color' => $pi->tape_color ?? null,
                        'shade_name' => $pi->shade_name ?? null,
                        'tex_name' => $pi->tex_name ?? null,
                        'length' => $pi->size_length ?? null,
                        'size_name' => $pi->mr_product_size_name ?? null,
                        'pi_no' => $pi->pi_no ?? null,

                    ];
                    $size_data[] = $pi_info;
                }
                $size_data = collect($size_data);
            } else {
                $size_data = DB::table('mbmcomm.import_child_pi as zd')
                    ->leftJoin('mr_material_color as c', 'zd.clr_id', 'c.clr_id')
                    ->leftJoin('mbm_store_inventory.st_accessories_details as acc', 'zd.id', 'acc.import_child_pi_id')
                    ->leftJoin('mr_supplier_shades as s', 'zd.shade_id', 's.id')
                    ->leftJoin('mr_thread_brand as b', 'zd.brand', 'b.id')
                    ->leftJoin('mr_tex_count as tx', 'zd.tex_id', 'tx.id')
                    ->leftJoin('mr_tape_color as t', 'zd.tape_id', 't.id')
                    ->leftJoin('mr_product_size as si', 'zd.mr_product_size_id', 'si.id')
                    ->leftJoin('uom', 'zd.uom', 'uom.id')
                    ->leftJoin('cm_pi_master as pim', 'zd.cm_pi_master_id', 'pim.id')
                    ->whereIn('zd.import_child_item_details_id', collect($items)->pluck('import_child_details_id')->all())
                    ->select(
                        'zd.*',
                        'uom.measurement_short_name as uom_name',
                        'c.clr_name',
                        't.tape_color',
                        's.shade_name',
                        'tx.tex_name',
                        'tx.length',
                        'acc.receive_qty',
                        'si.mr_product_pallete_name as size_name',
                        'pim.pi_no'
                    )
                    ->get();
            }

            // dd(collect($size_data)->where('import_child_item_details_id',83));

            $st_accessories_details_data = DB::table('mbm_store_inventory.st_accessories_details')
                ->where('gate_in_id', $gate_id)
                ->get();
            // dd($items);
            foreach ($items as $item) {
                if (in_array($item->item_name, $item_list)) {
                    if ($item->item_name == 'Thread' || $item->item_name == 'D-core') {
                        $details = collect([]);
                        // dd(collect($size_data)->pluck('cm_pi_size_details_id'));
                        $with_color = collect($size_data)->unique('cm_pi_size_details_id')->where('clr_id', '!=', 0)->whereNotNull('clr_id');

                        if (count($with_color) > 0) {
                            $with_color = collect($with_color)->where('import_child_item_details_id', $item->import_child_details_id)->groupBy('clr_id')->map(function ($q) {
                                $sd = (object) [];
                                $sd->clr_id = collect($q)->first()->clr_id;
                                $sd->clr_name = collect($q)->first()->clr_name;
                                $sd->pc_nine = collect($q)->first()->pc_nine;
                                $sd->shades = collect($q)->map(function ($sd) {
                                    $sd->shade_text = $sd->shade_id . '_' . $sd->stl_description;
                                    return $sd;
                                })->groupBy('shade_text')->map(function ($sd) {
                                    $shade = (object) [];
                                    $shade->shade_id = collect($sd)->first()->shade_id;
                                    $shade->shade_name = collect($sd)->first()->shade_name;
                                    $shade->remarks = collect($sd)->first()->stl_description;
                                    $shade->texes = collect($sd)->map(function ($t) {
                                        $t->receive_qty = optional($t)->receive_qty ? optional($t)->receive_qty : 0;
                                        return $t;
                                    });
                                    $shade->rowSpan = count($shade->texes);
                                    return $shade;
                                })->values();
                                $sd->rowSpan = collect($sd->shades)->sum('rowSpan');
                                return $sd;
                            });
                            $details = collect($details)->merge($with_color);
                        }

                        $without_color = collect($size_data)->unique('cm_pi_size_details_id')->whereIn('clr_id', [0, '']);
                        if (count($without_color) > 0) {
                            // dd(collect($without_color)->where('import_child_item_details_id', $item->import_child_details_id)->groupBy('garment_qty'));
                            $without_color = collect($without_color)->where('import_child_item_details_id', $item->import_child_details_id)->groupBy('garment_qty')->map(function ($q) {
                                $sd = (object) [];
                                $sd->clr_id = '';
                                $sd->clr_name = '';
                                $sd->pc_nine = '';
                                $sd->shades = collect($q)->map(function ($sd) {
                                    $sd->shade_text = $sd->shade_id . '_' . $sd->stl_description;
                                    return $sd;
                                })->groupBy('shade_text')->map(function ($sd) {
                                    $shade = (object) [];
                                    $shade->shade_id = collect($sd)->first()->shade_id;
                                    $shade->shade_name = collect($sd)->first()->shade_name;
                                    $shade->remarks = collect($sd)->first()->stl_description;
                                    $shade->texes = collect($sd)->map(function ($t) {
                                        $t->receive_qty = optional($t)->receive_qty ? optional($t)->receive_qty : 0;
                                        return $t;
                                    });
                                    $shade->rowSpan = count($shade->texes);
                                    return $shade;
                                })->values();
                                $sd->rowSpan = collect($sd->shades)->sum('rowSpan');
                                return $sd;
                            });
                            $details = collect($details)->merge($without_color);
                        }
                        $size_details = $details;
                    } else {
                        // dd($item, $size_data);
                        $size_details = collect($size_data)->where('import_child_item_details_id', $item->import_child_details_id)->groupBy('clr_id')->map(function ($q) {
                            $color = (object) [];
                            $color->clr_id = collect($q)->first()->clr_id;
                            $color->clr_name = collect($q)->first()->clr_name;
                            $color->pc_nine = collect($q)->first()->pc_nine;
                            // $color->teeth_color = collect($q)->first()->teeth_color;
                            // $color->puller_color = collect($q)->first()->puller_color;
                            $color->teeth_color = '';
                            $color->puller_color = '';
                            $color->tape = collect($q)->groupBy('tape_id')->map(function ($t) {
                                $tape = (object) [];
                                $tape->tape_id = collect($t)->first()->tape_id;
                                $tape->tape_color = collect($t)->first()->tape_color;
                                $tape->sizes = collect($t)->map(function ($s) {
                                    $product_size = explode(',', $s->mr_product_size_name);
                                    $sizes = [];
                                    if (count($product_size) > 0) {

                                        foreach ($product_size as $key => $value) {
                                            $size_name = preg_split("/(\/| \?|=|X|x|-)/", $value)[0];
                                            $check_size = preg_split("/(\/| \?|=|X|x|-)/", $value);
                                            $check_size_integer = end($check_size);
                                            $sizes[] = !(int) $check_size_integer ? $value : $check_size_integer;
                                        }
                                    }

                                    $s->mr_product_size_name = count($sizes) > 0 ? rtrim(implode(', ', $sizes), ',') : '';
                                    $s->receive_qty = optional($s)->receive_qty ? optional($s)->receive_qty : 0;
                                    return $s;
                                });
                                $tape->rowSpan = count($t);
                                return $tape;
                            })->values();
                            $color->rowSpan = count($q);
                            return $color;
                        })->values();
                    }

                    $item->size_details = $size_details;
                } else {

                    if ($item->depends_on == 1 || $item->depends_on == 2 || $item->depends_on == 3 || $item->depends_on == 5) {
                        if ($items->first()->direct_status == "1") {
                            if(in_array($item->depends_on, [1,3,5]) && $item->clr_id != '' && $item->clr_id != '0'){
                                $newSizeDetails = collect($size_data)->where('cm_pi_details_id', $item->cm_pi_details_id)->where('clr_id', $item->clr_id)->map(function ($s) use($st_accessories_details_data) {
                                    $s->receive_qty = $st_accessories_details_data->where('cm_pi_size_details_id', $s->cm_pi_size_details_id)->first()->receive_qty ?? 0;
                                    return $s;
                                });
                            }else if(in_array($item->depends_on, [2])){
                                // dd($item, $size_data);
                                $newSizeDetails = collect($size_data)->where('cm_pi_details_id', $item->cm_pi_details_id)->map(function ($s) use($st_accessories_details_data) {
                                    $s->receive_qty = $st_accessories_details_data->where('cm_pi_size_details_id', $s->cm_pi_size_details_id)->first()->receive_qty ?? 0;
                                    return $s;
                                });

                            } else{
                                $newSizeDetails = collect($size_data)->where('cm_pi_details_id', $item->cm_pi_details_id)->map(function ($s) use($st_accessories_details_data) {
                                    $s->receive_qty = $st_accessories_details_data->where('cm_pi_size_details_id', $s->cm_pi_size_details_id)->first()->receive_qty ?? 0;
                                    return $s;
                                });
                            }

                        }else{
                            $newSizeDetails = collect($size_data)->where('import_child_item_details_id', $item->import_child_details_id)->map(function ($s) {
                                $s->receive_qty = optional($s)->receive_qty ? optional($s)->receive_qty : 0;
                                return $s;
                            });
                        }
                        // dd($newSizeDetails);
                        $formatSizeDetails = [];
                        foreach ($newSizeDetails as $key => $newSize) {
                            $formatSizeDetails[] = $newSize;
                        }

                        $item->size_details = $formatSizeDetails;

                        $item->rowSpan = count($size_data);
                    } else {
                        if($item->depends_on == '0'){
                            $newSizeDetails = collect($size_data)->where('mr_cat_item_id', $item->mr_cat_item_id)->map(function ($s) use($st_accessories_details_data) {
                                $s->receive_qty = $st_accessories_details_data->where('cm_pi_size_details_id', $s->cm_pi_size_details_id)->first()->receive_qty ?? 0;
                                return $s;
                            });
                        }else{
                            $newSizeDetails = collect($size_data)->where('cm_pi_details_id', $item->cm_pi_details_id)->map(function ($s) use($st_accessories_details_data) {
                                $s->receive_qty = $st_accessories_details_data->where('cm_pi_size_details_id', $s->cm_pi_size_details_id)->first()->receive_qty ?? 0;
                                return $s;
                            });
                        }
                        if ($items->first()->direct_status == "1") {
                            $acc_details = $st_accessories_details_data->where('gate_in_id', $item->gate_in_id)->where('cm_pi_details_id', $item->cm_pi_details_id)
                            ->first();
                        } else {
                            $acc_details = $st_accessories_details_data->where('import_child_details_id', $item->import_child_details_id)->first();
                        }
                        $item->receive_qty = $acc_details ? $acc_details->receive_qty : $item->received_qty;
                        $formatSizeDetails =[];
                        foreach ($newSizeDetails as $key => $newSize) {
                            $formatSizeDetails[] = $newSize;
                        }
                        $item->size_details = $formatSizeDetails;
                        $item->rowSpan = count($size_data);
                    }
                }

                $item->total_pi_qty = isset($item->size_details) && count($item->size_details) > 0?collect($item->size_details)->sum('pi_qty')??0:0;
                $item->total_receive_pi_qty = isset($item->size_details) && count($item->size_details) > 0?collect($item->size_details)->sum('receive_qty')??0:0;
            }
            // dd($items);
            $data['items'] = $items;
            $data['type'] = 'success';
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return $data;
    }
    public function roll_store(Request $request)
    {
        $data['type'] = 'error';
        DB::beginTransaction();
        try {

            $inspection = $request->inspection;
            $counter = 0;
            if ($inspection['gi_type'] == 2) {
                $colors = $request->data;
                $total_rcv_qty = 0;
                foreach ($colors as $color) {
                    $total_rcv_qty += collect($color['rolls'])->sum('inv_yds');
                    DB::table('mbm_store_inventory.gate_in_details_fabric_summary')->where('id', $color['id'])->update(['act_qty' => collect($color['rolls'])->sum('inv_yds')]);
                    $pi = collect($color['rolls'])->groupBy('gi_child_id')->map(function ($q) {
                        return collect($q)->sum('inv_yds');
                    });
                    foreach ($pi as $key => $value) {
                        GateInDetails::findOrFail($key)->update(['receive_qty' => $value, 'act_qty' => $value]);
                    }
                    foreach ($color['rolls'] as $key => $roll) {
                        $inspection_roll = InspectionFabric::findOrFail($roll['id'])->update([
                            'inv_width' => $roll['inv_width'],
                            'act_width' => $roll['act_width'],
                            'sup_roll_no' => $roll['sup_roll_no'],
                            'inv_yds' => $roll['inv_yds'],
                            'lot_no' => $roll['lot_no'],
                        ]);
                        DB::table('mbm_store_inventory.po_roll')->where('st_inspection_fabric_id', $roll['id'])->update(['roll_qty' => $roll['inv_yds']]);
                        if ($inspection_roll) {
                            $counter++;
                        }
                    }
                }
                InspectionMaster::findOrFail($inspection['id'])->update(['act_qty' => $total_rcv_qty]);
                // dd($counter);
            } else {
                // dd($request->data[0]['inspection_master']['gi_id']);
                $gi_id = $request->data[0]['inspection_master']['gi_id'];

                $totalPiQty = 0;
                $totalActQty = 0;
                $gate_in_details = DB::table('mbm_store_inventory.gate_in_details')
                    ->where('gate_in_id', $gi_id)->get();
                // dd($request->data,$gate_in_details);
                $importChildId =  collect($gate_in_details)->pluck('import_child_details_id') ?? [];
                $importChild = DB::table('mbmcomm.import_child_pi as ic')
                    ->select('ic.mr_cat_item_id', 'ic.clr_id', 'ic.order_id', 'ic.qty', 'o.mr_style_stl_id as stl_id', 'o.order_delivery_date')
                    ->whereIn('import_child_item_details_id', $importChildId)
                    ->leftJoin('mr_order_entry as o', 'ic.order_id', 'o.order_id')
                    ->orderBy('o.order_delivery_date', 'asc')
                    ->get();
                $importChild = collect($importChild)->map(function ($q) {
                    if ($q->clr_id != '' && $q->clr_id != 0) {
                        $q->po_id = DB::table('mr_purchase_order')
                            ->where('mr_order_entry_order_id', $q->order_id)
                            ->where('clr_id', $q->clr_id)
                            ->pluck('po_id')->first() ?? '';
                    } else {
                        $q->po_id = '';
                    }
                    return $q;
                });
                // set style, order , po
                $stlId = '';
                $ordId = '';
                $poId = '';
                $da = [];
                $insertData = [];
                $updateData = [];
                // dd($request->data);
                foreach ($request->data as $key => $color) {
                    // dd($importChild);
                    $totalPiQty += $color['import_child_pi_qty'] ?? 0;
                    foreach ($color['rolls'] as $roll) {
                        $inspection_fabric = InspectionFabric::where([
                            'inspection_id' => $color['inspection_master']['id'],
                            'gi_child_id' => $color['color']['article_id'] != 0 ? collect($gate_in_details)->where('clr_id', $roll['clr_id'])->where('art_id', $color['color']['article_id'])->first()->id : collect($gate_in_details)->where('clr_id', $roll['clr_id'])->whereNull('art_id')->first()->id,
                            // 'gi_child_id' => $color['color']['id'],
                            'roll_no' => $roll['roll_no'],
                        ])->first();
                        // dd($inspection_fabric);
                        if ($roll['act_yds'] != '' && (int) $roll['act_yds'] > 0) {
                            foreach ($importChild as $key => $poInfo) {
                                if ((int) $poInfo->qty > 0) {
                                    if ((int) $poInfo->qty > (int) $roll['act_yds']) {
                                        $poInfo->qty = (int) $poInfo->qty - (int) $roll['act_yds'];
                                        $stlId = $poInfo->stl_id;
                                        $ordId = $poInfo->order_id;
                                        $poId = $poInfo->po_id;
                                        break;
                                    } else {
                                        if (count($importChild) != (int) $key + 1) {
                                            $checkQty = (40 / 100) * (int) $poInfo->qty;
                                            if ($checkQty >= (int) $roll['act_yds']) {
                                                $poInfo->qty = 0;
                                                $stlId = $poInfo->stl_id;
                                                $ordId = $poInfo->order_id;
                                                $poId = $poInfo->po_id;
                                                break;
                                            }
                                        } else {
                                            $poInfo->qty = 0;
                                            $stlId = $poInfo->stl_id;
                                            $ordId = $poInfo->order_id;
                                            $poId = $poInfo->po_id;
                                            break;
                                        }
                                    }
                                }
                            }
                        }
                        // dd($request->data);
                        $totalActQty += $roll['act_width'];
                        // $da[] = [
                        //     'sup_roll_no' => $roll['sup_roll_no'],
                        //     'inv_width' => $roll['inv_width'],
                        //     'act_width' => $roll['act_width'],
                        //     'inv_yds' => $roll['inv_yds'],
                        //     'act_yds' => $roll['act_yds'],
                        //     'clr_id' => $roll['clr_id'],
                        //     'stl_id' => $stlId,
                        //     'order_id' => $ordId,
                        //     'po_id' => $poId
                        // ];
                        if ($inspection_fabric) {
                            $inspection_fabric->update([
                                'sup_roll_no' => $roll['sup_roll_no'],
                                'inv_width' => $roll['inv_width'],
                                'act_width' => $roll['act_width'],
                                'inv_yds' => $roll['inv_yds'],
                                'act_yds' => $roll['act_yds'],
                                'clr_id' => $roll['clr_id'],
                                'lot_no' => $roll['lot_no'],
                                'stl_id' => $stlId,
                                'order_id' => $ordId,
                                'po_id' => $poId,
                                'cutable_witdh' => $roll['cutable_witdh'],
                                'barcode_status' => $roll['barcode_status'] ?? 0,
                                'art_id' => $color['color']['article_id']??null,
                                'gi_child_id' => $color['color']['article_id'] != 0 ? collect($gate_in_details)->where('clr_id', $roll['clr_id'])->where('art_id', $color['color']['article_id'])->first()->id : collect($gate_in_details)->where('clr_id', $roll['clr_id'])->whereNull('art_id')->first()->id,
                            ]);
                        } else {
                            $insertData[] = [
                                'inspection_id' => $color['inspection_master']['id'],
                                'gi_child_id' => $color['color']['article_id'] != 0 ? collect($gate_in_details)->where('clr_id', $roll['clr_id'])->where('art_id', $color['color']['article_id'])->first()->id : collect($gate_in_details)->where('clr_id', $roll['clr_id'])->whereNull('art_id')->first()->id,
                                'sup_roll_no' => $roll['sup_roll_no'],
                                'art_id' => $color['color']['article_id']??null,
                                'roll_no' => $roll['roll_no'],
                                'inv_width' => $roll['inv_width'],
                                'act_width' => $roll['act_width'],
                                'inv_yds' => $roll['inv_yds'],
                                'act_yds' => $roll['act_yds'],
                                'clr_id' => $roll['clr_id'],
                                'lot_no' => $roll['lot_no'],
                                'stl_id' => $stlId,
                                'order_id' => $ordId,
                                'po_id' => $poId,
                                'cutable_witdh' => $roll['cutable_witdh'],
                                'barcode_status' => $roll['barcode_status'] ?? 0,
                            ];
                        }

                        if ($inspection_fabric) {
                            $counter++;
                        }
                    }
                }

                if (count($insertData) > 0) {
                    $counter++;
                    $chunk = collect($insertData)->chunk(20);
                    foreach ($chunk as $key => $n) {
                        //InspectionFabric::insert(collect($n)->toArray());
                        foreach (collect($n)->toArray() as $rollInfo) {
                            $rollMonthYear = date('ym');
                            $maxUniqueNumber = (int)(InspectionFabric::query()
                                ->where('roll_no_year_month', $rollMonthYear)
                                ->max('roll_no_unique')) + 1;

                            $newRollNo = $rollMonthYear . str_pad($maxUniqueNumber, 6, 00, STR_PAD_LEFT);

                            $rollInfo['roll_no'] = $newRollNo;
                            $rollInfo['roll_no_year_month'] = $rollMonthYear;
                            $rollInfo['roll_no_unique'] = $maxUniqueNumber;
                            InspectionFabric::query()->create($rollInfo);
                        }
                    }
                    $total_act_yds = InspectionFabric::where('inspection_id', $color['inspection_master']['id'])->sum('act_yds');
                    InspectionMaster::findOrFail($color['inspection_master']['id'])->update(['act_qty' => $total_act_yds]);
                }
            }

            if ($counter > 0) {

                $data['type'] = 'success';
                $data['message'] = 'Data Has Been Saved Successfully';
            } else {
                $data['message'] = 'Failed To Save Data';
            }
            $importMasterId = $request->data[0]['color']['import_master_id'] ?? '';
            if ($importMasterId != '' && ($totalActQty < $totalPiQty)) {
                DB::table('mbmcomm.import_master')->where('id', $importMasterId)->update(['store_receive_status' => 2]);
            }
            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }
    public function acc_store(Request $request)
    {
        // return $request->all();
        $data['type'] = 'error';
        DB::beginTransaction();
        $getOrdStl = DB::table('mr_order_entry')
            ->select('mr_style_stl_id', 'order_id')
            ->pluck('mr_style_stl_id', 'order_id');
        $purchaseOrd = DB::table('mr_purchase_order')
            ->select('po_id', 'mr_order_entry_order_id as order_id', 'clr_id')
            ->get();
        try {
            // dd($request->all());
            $counter = 0;
            $item_name = $request->data[0]['item_name'];
            $st_acc_data = [];
            foreach ($request->data as $acc_data) {
                if (in_array($acc_data['item_name'], ['Zipper', 'Hidden Zipper', 'Drawcord', 'Draw Cord'])) {
                    foreach ($acc_data['size_details'] as $color) {
                        foreach ($color['tape'] as $tape) {
                            foreach ($tape['sizes'] as $size) {
                                $st_acc_data[] = [
                                    'gate_in_id' => $acc_data['gate_in_id'],
                                    'unit_id' => $acc_data['unit_id'],
                                    'receiver_unit_id' => $acc_data['receiver_unit_id'],
                                    'gate_in_details_id' => $acc_data['id'],
                                    'cm_pi_details_id' => $acc_data['cm_pi_details_id'],
                                    'import_child_pi_id' => $size['id'],
                                    'cm_pi_zipper_details_id' => $size['cm_pi_zipper_details_id'],
                                    'mr_cat_item_id' => $acc_data['mr_cat_item_id'],
                                    'st_acc_inspection_id' => $acc_data['acc_inspection_id'],
                                    'type' => 1,
                                    'clr_id' => $color['clr_id'],
                                    'tape_id' => $tape['tape_id'],
                                    'order_id' => $size['order_id'],
                                    'po_id' => collect($purchaseOrd)->where('order_id', $size['order_id'])->where('clr_id', $color['clr_id'])->pluck('po_id')->first() ?? '',
                                    'stl_id' => $getOrdStl[$size['order_id']] ?? '',
                                    'size_length' => $size['size_length'],
                                    'qty' => $size['pi_qty'],
                                    'receive_qty' => $size['receive_qty'],
                                    'pi_uom_id' => $size['uom'],
                                    'depends_on' => $size['depends_on'],
                                    'garments_qty' => $size['garment_qty'],
                                    'consumption' => $size['consumption'],
                                    'created_at' => date('Y-m-d H:i:s'),
                                ];
                            }
                        }
                    }
                } elseif (in_array($acc_data['item_name'], ['Thread', 'D-core'])) {
                    foreach ($acc_data['size_details'] as $color) {
                        foreach ($color['shades'] as $shade) {
                            foreach ($shade['texes'] as $tex) {

                                $st_acc_data[] = [
                                    'gate_in_id' => $acc_data['gate_in_id'],
                                    'unit_id' => $acc_data['unit_id'],
                                    'receiver_unit_id' => $acc_data['receiver_unit_id'],
                                    'gate_in_details_id' => $acc_data['id'],
                                    'cm_pi_details_id' => $acc_data['cm_pi_details_id'],
                                    'import_child_pi_id' => $tex['id'],
                                    'cm_pi_size_details_id' => $tex['cm_pi_size_details_id'],
                                    'mr_cat_item_id' => $acc_data['mr_cat_item_id'],
                                    'st_acc_inspection_id' => $acc_data['acc_inspection_id'],
                                    'type' => 2,
                                    'qty' => $tex['pi_qty'],
                                    'receive_qty' => $tex['receive_qty'],
                                    'clr_id' => $color['clr_id'],
                                    'shade_id' => $shade['shade_id'],
                                    'brand' => $tex['brand_id'],
                                    'tex_id' => $tex['tex_id'],
                                    'order_id' => $tex['order_id'],
                                    'po_id' => collect($purchaseOrd)->where('order_id', $tex['order_id'])->where('clr_id', $color['clr_id'])->pluck('po_id')->first() ?? '',
                                    'stl_id' => $getOrdStl[$tex['order_id']] ?? '',
                                    'pi_uom_id' => $tex['uom'],
                                    'depends_on' => $tex['depends_on'],
                                    'garments_qty' => $tex['garment_qty'],
                                    'consumption' => $tex['consumption'],
                                    'remarks' => $shade['remarks'],
                                    'created_at' => date('Y-m-d H:i:s'),
                                ];
                            }
                        }
                    }
                } else {
                    // dd($acc_data);
                    if (count($acc_data['size_details']) > 0) {
                        // dd($acc_data['size_details']);
                        foreach ($acc_data['size_details'] as $size) {
                            $poId = '';
                            if($acc_data['depends_on'] == 5){
                                $poId = $size['po_id'];
                            }else{
                                if ((isset($size['mr_product_size_id']) && !empty($size['mr_product_size_id']))||(isset($size['clr_id']) && !empty($size['clr_id']))) {
                                    if (isset($size['clr_id']) && (int) $size['clr_id'] > 0) {
                                        $poId = collect($purchaseOrd)->where('order_id', $size['order_id'])->where('clr_id', $size['clr_id'])->pluck('po_id')->first() ?? '';
                                    }
                                }else{
                                    $poId = collect($purchaseOrd)->where('order_id', $size['order_id'])->pluck('po_id')->first() ?? '';
                                }
                            }

                            $st_acc_data[] = [
                                'gate_in_id' => $acc_data['gate_in_id'],
                                'unit_id' => $acc_data['unit_id'],
                                'receiver_unit_id' => $acc_data['receiver_unit_id'],
                                'gate_in_details_id' => $acc_data['id'],
                                'cm_pi_details_id' => $acc_data['cm_pi_details_id'],
                                'import_child_pi_id' => $size['id'] ?? null,
                                'cm_pi_size_details_id' => $size['cm_pi_size_details_id'],
                                'mr_cat_item_id' => $acc_data['mr_cat_item_id'],
                                'st_acc_inspection_id' => $acc_data['acc_inspection_id'],
                                'type' => 4,
                                'qty' => $size['pi_qty'],
                                'order_id' => $size['order_id'],
                                'po_id' => $poId,
                                'stl_id' => $getOrdStl[$size['order_id']] ?? '',
                                'size_id' => $size['mr_product_size_id'],
                                'clr_id' => $size['clr_id']??null,
                                'size' => $size['mr_product_size_name'],
                                'receive_qty' => $size['receive_qty'],
                                'pi_uom_id' => $size['uom'],
                                'depends_on' => $size['depends_on'],
                                'garments_qty' => $size['garment_qty'],
                                'consumption' => $size['consumption'],
                                'created_at' => date('Y-m-d H:i:s'),
                            ];
                        }
                    } else {
                        $poId = '';
                        if (isset($acc_data['clr_id']) && (int) $acc_data['clr_id'] > 0) {
                            $poId = collect($purchaseOrd)->where('order_id', $acc_data['order_id'])->where('clr_id', $acc_data['clr_id'])->pluck('po_id')->first() ?? '';
                        }
                        $st_acc_data[] = [
                            'gate_in_id' => $acc_data['gate_in_id'],
                            'unit_id' => $acc_data['unit_id'],
                            'receiver_unit_id' => $acc_data['receiver_unit_id'],
                            'gate_in_details_id' => $acc_data['id'] ?? null,
                            'cm_pi_details_id' => $acc_data['cm_pi_details_id'],
                            'cm_pi_size_details_id' => $acc_data['cm_pi_size_details_id'] ?? null,
                            'import_child_details_id' => $acc_data['import_child_details_id'],
                            'mr_cat_item_id' => $acc_data['mr_cat_item_id'],
                            'st_acc_inspection_id' => $acc_data['acc_inspection_id'],
                            'type' => 3,
                            'qty' => $acc_data['pi_qty'],
                            'receive_qty' => $acc_data['receive_qty'],
                            'pi_uom_id' => $acc_data['uom'],
                            'order_id' => $acc_data['order_id'],
                            'po_id' => $poId,
                            'clr_id' => $acc_data['clr_id']??null,
                            'stl_id' => $getOrdStl[$acc_data['order_id']] ?? '',
                            'garments_qty' => $acc_data['garment_qty'],
                            'consumption' => $acc_data['consumption'],
                            'created_at' => date('Y-m-d H:i:s'),
                        ];
                    }
                }

            }
            // dd($st_acc_data);
            // delete receive qty

            if (count($st_acc_data) > 0) {
                foreach ($st_acc_data as $value) {
                    if ($value['type'] == 1) {
                        $st_acc = StAccessoriesDetail::where([
                            'gate_in_id' => $value['gate_in_id'],
                            'unit_id' => $value['unit_id'],
                            'receiver_unit_id' => $value['receiver_unit_id'],
                            'import_child_pi_id' => $value['import_child_pi_id'],
                            'gate_in_details_id' => $value['gate_in_details_id'],
                            'cm_pi_details_id' => $value['cm_pi_details_id'],
                            'mr_cat_item_id' => $value['mr_cat_item_id'],
                            'st_acc_inspection_id' => $value['st_acc_inspection_id'],
                            'cm_pi_zipper_details_id' => $value['cm_pi_zipper_details_id'],
                            'order_id' => $value['order_id'],
                            'type' => 1,
                        ])->first();
                        if ($st_acc) {
                            if ($value['receive_qty'] > 0) {
                                $result = $st_acc->update($value);
                            } else {
                                $result = $st_acc->delete();
                            }
                        } else {
                            if ($value['receive_qty'] > 0) {
                                $result = StAccessoriesDetail::create($value);
                            } else {
                                $result = false;
                            }
                        }
                        if ($result) {
                            $counter++;
                        }
                    } elseif ($value['type'] == 2) {
                        /*$st_acc = StAccessoriesDetail::where([
                            'gate_in_id' => $value['gate_in_id'],
                            'gate_in_details_id' => $value['gate_in_details_id'],
                            'import_child_pi_id' => $value['import_child_pi_id'],
                            'mr_cat_item_id' => $value['mr_cat_item_id'],
                            'st_acc_inspection_id' => $value['st_acc_inspection_id'],
                            'cm_pi_size_details_id' => $value['cm_pi_size_details_id'],
                            'order_id' => $value['order_id'],
                            'type' => 2,
                        ])->first();*/

                        $stAccQuery = StAccessoriesDetail::where([
                            'gate_in_id' => $value['gate_in_id'],
                            'unit_id' => $value['unit_id'],
                            'receiver_unit_id' => $value['receiver_unit_id'],
                            'gate_in_details_id' => $value['gate_in_details_id'],
                            'import_child_pi_id' => $value['import_child_pi_id'],
                            'mr_cat_item_id' => $value['mr_cat_item_id'],
                            'st_acc_inspection_id' => $value['st_acc_inspection_id'],
                            'cm_pi_size_details_id' => $value['cm_pi_size_details_id'],
                            'order_id' => $value['order_id'],
                            'type' => 2,
                        ]);
                        if(isset($value['clr_id']) && $value['clr_id'] != ''){
                            $stAccQuery->where('clr_id', $value['clr_id']);
                        }
                        if(isset($value['shade_id']) && $value['shade_id'] != ''){
                            $stAccQuery->where('shade_id', $value['shade_id']);
                        }
                        if(isset($value['tape_id']) && $value['tape_id'] != ''){
                            $stAccQuery->where('tape_id', $value['tape_id']);
                        }
                        if(isset($value['tex_id']) && $value['tex_id'] != ''){
                            $stAccQuery->where('tex_id', $value['tex_id']);
                        }
                        if(isset($value['size_id']) && $value['size_id'] != ''){
                            $stAccQuery->where('size_id', $value['size_id']);
                        }
                        $st_acc = $stAccQuery->first();

                        if ($st_acc) {
                            if ($value['receive_qty'] > 0) {
                                $result = $st_acc->update($value);
                            } else {
                                $result = $st_acc->delete();
                            }
                        } else {
                            if ($value['receive_qty'] > 0) {
                                $result = StAccessoriesDetail::create($value);
                            } else {
                                $result = false;
                            }
                        }

                        if ($result) {
                            $counter++;
                        }
                    } elseif ($value['type'] == 3) {
                        $result = StAccessoriesDetail::updateOrCreate([
                            'gate_in_id' => $value['gate_in_id'],
                            'unit_id' => $value['unit_id'],
                            'receiver_unit_id' => $value['receiver_unit_id'],
                            'gate_in_details_id' => $value['gate_in_details_id'],
                            'import_child_details_id' => $value['import_child_details_id'],
                            'mr_cat_item_id' => $value['mr_cat_item_id'],
                            'st_acc_inspection_id' => $value['st_acc_inspection_id'],
                            'order_id' => $value['order_id'],
                            // 'cm_pi_zipper_details_id' => $value['cm_pi_zipper_details_id'],
                            'type' => 3,
                        ], $value);
                        if ($result) {
                            $counter++;
                        }
                    } else {
                        $result = StAccessoriesDetail::updateOrCreate([
                            'gate_in_id' => $value['gate_in_id'],
                            'unit_id' => $value['unit_id'],
                            'receiver_unit_id' => $value['receiver_unit_id'],
                            'gate_in_details_id' => $value['gate_in_details_id'],
                            'import_child_pi_id' => $value['import_child_pi_id'] ?? null,
                            'mr_cat_item_id' => $value['mr_cat_item_id'],
                            'st_acc_inspection_id' => $value['st_acc_inspection_id'],
                            'cm_pi_size_details_id' => $value['cm_pi_size_details_id'],
                            'order_id' => $value['order_id'],
                            'type' => 4,
                        ], $value);
                        if ($result) {
                            $counter++;
                        }
                    }
                }
            }
            // dd($request->data);
            if (isset($request->data[0]['gate_in_id'])) {
                $item = item_by_id();
                $summary_date = DB::table('mbm_store_inventory.st_accessories_inspection as a')
                ->join('mbm_store_inventory.st_accessories_details as b', 'a.id', 'b.st_acc_inspection_id')->select('a.id as st_acc_inspection_id', 'a.gi_child_id', 'a.inspection_id', 'b.receive_qty', 'b.stl_id', 'b.order_id', 'b.mr_cat_item_id', 'b.tape_id', 'b.shade_id', 'b.clr_id', 'b.id as st_acc_dtl_id', 'b.po_id', 'b.tape_id')->where('b.gate_in_id', $request->data[0]['gate_in_id'])->get();
                // dd($summary_date);
                collect($summary_date)->map(function ($q) use ($item) {
                    $q->item_name = $item[$q->mr_cat_item_id]->item_name ?? null;
                    if ($q->item_name == 'Thread' || $q->item_name == 'Zipper' || $q->item_name == 'Hidden Zipper' || $q->item_name == 'Drawcord' || $q->item_name == 'D-CORE') {
                        $q->clr_id = null;
                    }
                    $clrId = $q->clr_id != null && $q->clr_id != ''?$q->clr_id:0;
                    $shadeId = $q->shade_id != null && $q->shade_id != ''?$q->shade_id:0;
                    $tapeId = $q->tape_id != null && $q->tape_id != ''?$q->tape_id:0;
                    $poId = $q->po_id != null && $q->po_id != ''?$q->po_id:0;
                    $q->group_key = $q->gi_child_id.'-'.$q->stl_id.'-'.$q->mr_cat_item_id.'-'.$q->order_id.'-'.$clrId.'-'.$poId.'-'.$shadeId.'-'.$tapeId;
                    // $q->group_key = $q->stl_id.'-'.$q->mr_cat_item_id.'-'.$q->order_id.'-'.$clrId.'-'.$poId.'-'.$shadeId.'-'.$tapeId;
                    return $q;
                });
                // dd($summary_date->groupBy('group_key'));
                // $summary = $summary_date->groupBy(['gi_child_id', 'stl_id', 'order_id', 'mr_cat_item_id', 'tape_id', 'shade_id', 'clr_id']);
                $summary = $summary_date->groupBy('group_key')
                ->map(function($q){
                    $p = (object)[];
                    $p = $q->first();
                    $p->receive_qty = $q->sum('receive_qty')??0;
                    return $p;
                });
                // dd($summary);
                foreach ($summary as $key1 => $value) {
                    $code = (int) (substr(number_format(time() * rand(), 0, '', ''), 0, 3) . date('ymd'));
                    $acc_code = $this->acc_code($code);
                    // dd($value);
                    $st_acc_ins_sum = AccessoriesInspectionSummary::updateOrCreate(
                        [
                            'gate_in_id' => $request->data[0]['gate_in_id'],
                            'unit_id' => $request->data[0]['unit_id'],
                            'receiver_unit_id' => $request->data[0]['receiver_unit_id'],
                            'gi_child_id' => $value->gi_child_id,
                            'stl_id' => $value->stl_id,
                            'mr_cat_item_id' => $value->mr_cat_item_id,
                            'tape_id' => $value->tape_id,
                            'shade_id' => $value->shade_id,
                            'clr_id' => $value->clr_id,
                            'order_id' => $value->order_id,
                            'po_id' => $value->po_id,
                        ],
                        [
                            'st_acc_inspection_id' => $value->st_acc_inspection_id ?? null,
                            'acc_code' => $acc_code,
                            'inspection_id' => $value->inspection_id ?? null,
                            'received_qty' => $value->receive_qty ?? 0,
                            'updated_by' => auth()->user()->id,
                        ]
                    );
                    DB::table('mbm_store_inventory.st_accessories_details')->where('id', $value->st_acc_dtl_id)->update(['st_acc_inspection_sum_id' => $st_acc_ins_sum->id]);

                }
                /*foreach ($summary as $gi_child_id => $gi_dtl) {
                    foreach ($gi_dtl as $stl_id => $style) {
                        foreach ($style as $mr_cat_item_id => $item) {
                            foreach ($item as $tape_id => $tape) {
                                foreach ($tape as $shade_id => $shade) {
                                    foreach ($shade as $clr_id => $color) {
                                        // dump($color);
                                        $code = (int) (substr(number_format(time() * rand(), 0, '', ''), 0, 3) . date('ymd'));
                                        $acc_code = $this->acc_code($code);
                                        $st_acc_ins_sum = AccessoriesInspectionSummary::updateOrCreate(
                                            [
                                                'gate_in_id' => $request->data[0]['gate_in_id'],
                                                'gi_child_id' => $gi_child_id,
                                                'stl_id' => $stl_id,
                                                'mr_cat_item_id' => $mr_cat_item_id,
                                                'tape_id' => $tape_id,
                                                'shade_id' => $shade_id,
                                                'clr_id' => $clr_id,
                                            ],
                                            [
                                                'st_acc_inspection_id' => $color->first()->st_acc_inspection_id ?? null,
                                                'acc_code' => $acc_code,
                                                'inspection_id' => $color->first()->inspection_id ?? null,
                                                'received_qty' => $color->sum('receive_qty') ?? null,
                                                'updated_by' => auth()->user()->id,
                                            ]
                                        );
                                        DB::table('mbm_store_inventory.st_accessories_details')->whereIn('id', $color->pluck('st_acc_dtl_id'))->update(['st_acc_inspection_sum_id' => $st_acc_ins_sum->id]);
                                    }
                                }
                            }
                        }
                    }
                }*/
            }
            DB::commit();
            if ($counter > 0) {
                $data['type'] = 'success';
                $data['message'] = 'Data Has Been Saved Successfully';
            } else {
                $data['message'] = 'Failed To Save Data';
            }
        } catch (\Exception $e) {
            // dd($e->getMessage());
            DB::rollback();
            $data['message'] = $e->getMessage();
        }
        return $data;
    }
    private function acc_code($acc_code)
    {
        if (DB::table('mbm_store_inventory.st_accessories_inspection_summary')->where('acc_code', $acc_code)->exists()) {
            $acc_code = $this->acc_code($acc_code + 1);
        }
        return $acc_code;
    }
    public function roll_delete($id, Request $request)
    {
        DB::beginTransaction();
        try {
            DB::table('mbm_store_inventory.st_inspection_fabric')->where('id', $id)->delete();
            $total_act_yds = DB::table('mbm_store_inventory.st_inspection_fabric')->where('inspection_id', $request->id)->sum('act_yds');
            DB::table('mbm_store_inventory.st_inspection_master')->where('id', $request->id)->update(['act_qty' => $total_act_yds]);
            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'Roll Has Been deleted Successfully';
            return $data;
        } catch (\Exception $e) {
            DB::rollback();
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            return $data;
        }
    }
    public function getItemWisePiData($pi_ids, $gate_id = null)
    {
        try {
            $getColor = material_color_by_id();
            $getCountry = country_by_id();
            $pi = DB::table('cm_pi_master as a')
                ->join('cm_pi_details as b', 'a.id', 'b.pi_id')
                ->join('mr_order_entry as f', 'b.order_id', 'f.order_id')
                ->leftJoin('mr_style as h', 'f.mr_style_stl_id', 'h.stl_id')
                ->leftJoin('uom as g', 'b.uom', 'g.id')
                ->leftJoin('mr_article as i', 'b.art_id', 'i.id')
                ->leftJoin('mr_cat_item as d', 'b.mr_cat_item_id', 'd.id')
                ->leftJoin('mr_product_size as e', 'b.size', 'e.id')
                // ->leftJoin('mbm_store_inventory.st_accessories_details as acc', 'b.id', 'acc.cm_pi_details_id')
                ->select([
                    'a.*',
                    'b.id as cm_pi_details_id',
                    'b.pi_qty',
                    'b.pi_value',
                    'b.pi_unit_price',
                    'b.depends_on',
                    'b.mr_cat_item_id',
                    'b.clr_id',
                    'b.size as mr_product_size_id',
                    'b.mr_cat_item_mcat_id',
                    'b.uom',
                    'b.order_id',
                    'f.unit_id as order_unit',
                    'f.prod_unit',
                    'b.consumption',
                    'b.garments_qty as garment_qty',
                    'b.pi_revision_price',
                    'b.pi_revision_value',
                    'b.art_id as article_id',
                    DB::raw('false AS imp_uom'),
                    DB::raw('null AS imp_value'),
                    'd.item_name',
                    'e.mr_product_pallete_name as mr_product_size_name',
                    'g.measurement_short_name',
                    'h.stl_description',
                    'i.construction',
                    'h.stl_id',
                    'h.stl_no',
                    'f.order_code','f.order_delivery_date'
                    // 'acc.receive_qty',
                ])
                ->whereIn('a.id', $pi_ids)
                ->orderBy('a.pi_no', 'ASC')
                ->distinct('a.id')
                ->get();
            collect($pi)->map(function ($q) use ($getColor) {
                $q->pi_unit_price = (string)(($q->pi_revision_price != null && $q->pi_revision_price != "0") ? $q->pi_revision_price : $q->pi_unit_price);
                $q->pi_value = ($q->pi_revision_value != null && $q->pi_revision_value != "0") ? $q->pi_revision_value : $q->pi_value;
                $q->clr_name = isset($getColor[$q->clr_id]->clr_name) ? $getColor[$q->clr_id]->clr_name : '';
                $q->clr_name .=  isset($getColor[$q->clr_id]->clr_addt_name) ? ' ' . $getColor[$q->clr_id]->clr_addt_name : '';
                $q->color_name = isset($getColor[$q->clr_id]->clr_name) ? $getColor[$q->clr_id]->clr_name : '';
                $q->additional_color_name =  isset($getColor[$q->clr_id]->clr_addt_name) ? $getColor[$q->clr_id]->clr_addt_name : '';
                return $q;
            });

            $details_size = DB::table('cm_pi_size_details as a')
                ->leftJoin('mr_product_size as c', 'a.size_id', 'c.id')
                ->leftJoin('mr_purchase_order as mpo', 'a.po_id', '=', 'mpo.po_id')
                ->whereIn('cm_pi_details_id', $pi->pluck('cm_pi_details_id'))
                ->select([
                    'a.*',
                    'mpo.po_no',
                    'c.mr_product_pallete_name as mr_product_size_name',
                ])
                ->orderBy('a.id', 'asc')
                ->get();
            collect($details_size)->map(function ($q) use ($getColor, $getCountry) {
                $q->pi_price = ($q->pi_revision_price != null && $q->pi_revision_price != "0") ? $q->pi_revision_price : $q->pi_price;
                $q->pi_value = ($q->pi_revision_value != null && $q->pi_revision_value != "0") ? $q->pi_revision_value : $q->pi_value;
                $q->clr_name = isset($getColor[$q->clr_id]->clr_name) ? $getColor[$q->clr_id]->clr_name : '';
                $q->clr_name .=  isset($getColor[$q->clr_id]->clr_addt_name) ? ' ' . $getColor[$q->clr_id]->clr_addt_name : '';
                $q->color_name = isset($getColor[$q->clr_id]->clr_name) ? $getColor[$q->clr_id]->clr_name : '';
                $q->additional_color_name =  isset($getColor[$q->clr_id]->clr_addt_name) ? $getColor[$q->clr_id]->clr_addt_name : '';
                $q->country_name = $getCountry[$q->country_id]->cnt_name ?? null;
                return $q;
            });
            $pi_size_details = DB::table('cm_pi_size_details as sd')
                ->leftJoin('mr_product_size as s', 'sd.size_id', 's.id')
                ->leftJoin('mr_purchase_order as mpo', 'sd.po_id', '=', 'mpo.po_id')
                ->leftJoin('mr_supplier_shades as t', 'sd.shade_id', 't.id')
                ->leftJoin('mr_thread_brand as b', 'sd.brand', 'b.id')
                ->leftJoin('mr_tex_count as tx', 'sd.tex_id', 'tx.id')
                ->leftJoin('mbm_store_inventory.st_accessories_details as acc', 'sd.id', 'acc.cm_pi_size_details_id')
                ->select(
                    'sd.*',
                    'mpo.remarks as pc_nine',
                    's.mr_product_pallete_name as size',
                    't.shade_name',
                    'b.id as brand_id',
                    'b.name as brand',
                    'tx.tex_name',
                    'tx.length',
                    'mpo.po_no',
                    DB::raw("(CASE WHEN acc.gate_in_id = $gate_id THEN acc.receive_qty ELSE 0 END) as receive_qty")
                )
                ->whereIn('sd.cm_pi_details_id', $pi->pluck('cm_pi_details_id'))
                // ->when($gate_id,function($q) use ($gate_id){
                //     $q->where('acc.gate_in_id',$gate_id);
                // })
                ->orderBy('sd.id', 'asc')
                ->get();
            collect($pi_size_details)->map(function ($q) use ($getColor, $getCountry) {
                $q->pi_price = ($q->pi_revision_price != null && $q->pi_revision_price != "0") ? $q->pi_revision_price : $q->pi_price;
                $q->pi_value = ($q->pi_revision_value != null && $q->pi_revision_value != "0") ? $q->pi_revision_value : $q->pi_value;
                $q->clr_name = isset($getColor[$q->clr_id]->clr_name) ? $getColor[$q->clr_id]->clr_name : '';
                $q->clr_name .=  isset($getColor[$q->clr_id]->clr_addt_name) ? ' ' . $getColor[$q->clr_id]->clr_addt_name : '';
                $q->color_name = isset($getColor[$q->clr_id]->clr_name) ? $getColor[$q->clr_id]->clr_name : '';
                $q->additional_color_name =  isset($getColor[$q->clr_id]->clr_addt_name) ? $getColor[$q->clr_id]->clr_addt_name : '';
                $q->country_name = $getCountry[$q->country_id]->cnt_name ?? null;
                return $q;
            });
            if (!$pi_size_details->isEmpty()) {
                $pi_size_details = collect($pi_size_details)->groupBy('cm_pi_details_id', true);
            }

            $zipper_details = DB::table('cm_pi_zipper_details as zd')
                ->leftJoin('mr_tape_color as t', 'zd.tape_id', 't.id')
                ->leftJoin('mr_purchase_order as mpo', 'zd.po_id', '=', 'mpo.po_id')
                ->leftJoin('mbm_store_inventory.st_accessories_details as acc', 'zd.id', 'acc.cm_pi_zipper_details_id')
                ->select(
                    'zd.*',
                    't.tape_color',
                    'mpo.remarks as pc_nine',
                    'mpo.po_no',
                    DB::raw("(CASE WHEN acc.gate_in_id = $gate_id THEN acc.receive_qty ELSE 0 END) as receive_qty")
                )
                ->whereIn('zd.cm_pi_details_id', $pi->pluck('cm_pi_details_id'))
                ->get();

            collect($zipper_details)->map(function ($q) use ($getColor) {
                $q->clr_name = isset($getColor[$q->clr_id]->clr_name) ? $getColor[$q->clr_id]->clr_name : '';
                $q->clr_name .=  isset($getColor[$q->clr_id]->clr_addt_name) ? ' ' . $getColor[$q->clr_id]->clr_addt_name : '';
                $q->color_name = isset($getColor[$q->clr_id]->clr_name) ? $getColor[$q->clr_id]->clr_name : '';
                $q->additional_color_name =  isset($getColor[$q->clr_id]->clr_addt_name) ? $getColor[$q->clr_id]->clr_addt_name : '';
                return $q;
            });
            if (!$zipper_details->isEmpty()) {
                $zipper_details = collect($zipper_details)->groupBy('cm_pi_details_id', true);
            }

            // $con_imp_pi_data = DB::table('mbmcomm.import_child_pi')->whereIn('cm_pi_master_id', $pi->pluck('id'))->get();
            $pi = $pi->toArray();
            // dd($pi);
            $new_pi = [];
            foreach ($pi as $item) {
            // dd($item);
                $item->item_group = $item->id.'-'.$item->mr_cat_item_id;
                if ($item->item_name == 'Thread' && $item->depends_on != '0') {
                    $new_item = new \StdClass();
                    $new_item = clone $item;
                    $details = collect([]);
                    $size_details = isset($pi_size_details[$new_item->cm_pi_details_id]) ? $pi_size_details[$new_item->cm_pi_details_id] : [];
                    $with_color  = collect($size_details)->where('clr_id', '<>', 0);
                    if (count($with_color) > 0) {
                        $with_color = collect($with_color)->groupBy('clr_id')->map(function ($q) {
                            $sd = (object)[];
                            $sd->clr_id = collect($q)->first()->clr_id;
                            $sd->clr_name = collect($q)->first()->clr_name;
                            $sd->color_name = collect($q)->first()->color_name;
                            $sd->additional_color_name = collect($q)->first()->additional_color_name;
                            $sd->pc_nine = collect($q)->first()->pc_nine;
                            $sd->garment_qty = collect($q)->first()->garment_qty;
                            $sd->shades = collect($q)->map(function ($sd) {
                                $sd->shade_text = $sd->shade_id . '_' . $sd->remarks;
                                return $sd;
                            })->groupBy('shade_text')->map(function ($sd) {
                                $shade = (object)[];
                                $shade->shade_id = collect($sd)->first()->shade_id;
                                $shade->shade_name = collect($sd)->first()->shade_name;
                                $shade->remarks = collect($sd)->first()->remarks;
                                $shade->texes = collect($sd);
                                $shade->total_qty = collect($sd)->sum('pi_qty');
                                $shade->total_value = collect($sd)->sum('pi_value');
                                $shade->rowSpan = count($shade->texes);
                                return $shade;
                            })->values();
                            $sd->rowSpan = collect($sd->shades)->sum('rowSpan');
                            return $sd;
                        });
                        $details = collect($details)->merge($with_color);
                    }

                    $without_color = collect($size_details)->where('clr_id', 0);
                    if (count($without_color) > 0) {
                        $without_color = collect($without_color)->groupBy('garment_qty')->map(function ($q) {
                            $sd = (object)[];
                            $sd->clr_id = '';
                            $sd->clr_name = '';
                            $sd->color_name = '';
                            $sd->additional_color_name = '';
                            $sd->pc_nine = '';
                            $sd->garment_qty = collect($q)->first()->garment_qty;
                            $sd->shades = collect($q)->map(function ($sd) {
                                $sd->shade_text = $sd->shade_id . '_' . $sd->remarks;
                                return $sd;
                            })->groupBy('shade_text')->map(function ($sd) {
                                $shade = (object)[];
                                $shade->shade_id = collect($sd)->first()->shade_id;
                                $shade->shade_name = collect($sd)->first()->shade_name;
                                $shade->texes = collect($sd);
                                $shade->total_qty = collect($sd)->sum('pi_qty');
                                $shade->total_value = collect($sd)->sum('pi_value');
                                $shade->rowSpan = count($shade->texes);
                                return $shade;
                            })->values();
                            $sd->rowSpan = collect($sd->shades)->sum('rowSpan');
                            return $sd;
                        });
                        $details = collect($details)->merge($without_color);
                    }
                    $new_item->pi_size_details = $details;
                    foreach ($new_item->pi_size_details as $dtl1) {
                        foreach ($dtl1->shades as $dtl2) {
                            foreach ($dtl2->texes as $dtl3) {
                                $new_item->check = false;
                                $new_item->clr_id = $dtl3->clr_id ?? null;
                                $new_item->clr_name = $dtl3->clr_name ?? null;
                                $new_item->color_name = $dtl3->color_name ?? null;
                                $new_item->additional_color_name = $dtl3->additional_color_name ?? null;
                                $new_item->tape_id = null;
                                $new_item->tape_color = null;
                                $new_item->size_length = $dtl3->length ?? null;
                                $new_item->mr_product_size_name = $dtl3->size ?? null;
                                $new_item->mr_product_size_id = $dtl3->size_id ?? null;
                                $new_item->pi_qty = $dtl3->pi_qty ?? null;
                                $new_item->receive_qty = $dtl3->receive_qty ?? null;
                                $new_item->pi_value = $dtl3->pi_value ?? null;
                                $new_item->pi_unit_price = (string)$dtl3->pi_price ?? null;
                                $new_item->pc_nine = $dtl3->pc_nine ?? null;
                                $new_item->zipper_details_id = null;
                                $new_item->size_details_id = $dtl3->id ?? null;
                                $new_item->stl_description = $dtl3->remarks ?? null;
                                $new_item->shade_name = $dtl3->shade_name ?? null;
                                $new_item->shade_id = $dtl3->shade_id ?? null;
                                $new_item->brand = $dtl3->brand ?? null;
                                $new_item->brand_id = $dtl3->brand_id ?? null;
                                $new_item->tex_name = $dtl3->tex_name ?? null;
                                $new_item->tex_id = $dtl3->tex_id ?? null;
                                $new_item->qty = null;
                                // $new_item->pre_imp_qty = $con_imp_pi_data->where('cm_pi_master_id', $dtl3->cm_pi_master_id)->where('cm_pi_details_id', $dtl3->cm_pi_details_id)->where('cm_pi_size_details_id', $dtl3->id)->sum('qty') ?? null;
                                $new_item->garment_qty = $dtl3->garment_qty ?? null;
                                $new_item->consumption = $dtl3->pi_unit_consumption ?? null;
                                $new_item->teeth_color =  null;
                                $new_item->puller_color =  null;
                                $new_item->teeth_color_reference =  null;
                                $new_item->puller_color_reference =  null;
                                $new_item->country_id = $dtl3->country_id ?? null;
                                $new_item->country_name = $dtl3->country_name ?? null;
                                $new_item->article_id =$item->article_id ?? null;
                                $xy = clone $new_item;
                                $new_pi[] = $xy;
                            }
                        }
                    }
                } elseif (($item->item_name == 'Zipper' || $item->item_name == 'Hidden Zipper') && ($item->depends_on != '0')) {
                    $new_item = new \StdClass();
                    $new_item = clone $item;
                    $size_dtls = isset($zipper_details[$new_item->cm_pi_details_id]) ? $zipper_details[$new_item->cm_pi_details_id] : [];
                    $new_item->pi_size_details = collect($size_dtls)->groupBy('clr_id')->map(function ($z) {
                        $color = (object)[];
                        $color->clr_id = collect($z)->first()->clr_id;
                        $color->clr_name = collect($z)->first()->clr_name;
                        $color->color_name = collect($z)->first()->color_name;
                        $color->additional_color_name = collect($z)->first()->additional_color_name;
                        $color->pc_nine = collect($z)->first()->pc_nine;
                        $color->tape = collect($z)->groupBy('tape_id')->map(function ($t) {
                            $tape = (object)[];
                            $tape->tape_id = collect($t)->first()->tape_id;
                            $tape->tape_color = collect($t)->first()->tape_color;
                            $tape->sizes = collect($t)->map(function ($s) {
                                $product_size = explode(',', $s->mr_product_size_name);
                                $sizes =  [];
                                if (count($product_size) > 0) {

                                    foreach ($product_size as $key => $value) {
                                        $size_name = preg_split("/(\/| \?|=|X|x|-)/", $value)[0];
                                        $check_size = preg_split("/(\/| \?|=|X|x|-)/", $value);
                                        $check_size_integer = end($check_size);
                                        $sizes[] = !(int) $check_size_integer ? $value : $check_size_integer;
                                    }
                                }

                                $s->mr_product_size_name = count($sizes) > 0 ? rtrim(implode(', ', $sizes), ',') : '';

                                return $s;
                            });
                            $tape->rowSpan = count($t);
                            return $tape;
                        })->values();
                        $color->rowSpan = count($z);
                        return $color;
                    })->values();
                    foreach ($new_item->pi_size_details as $dtl1) {
                        foreach ($dtl1->tape as $dtl2) {
                            foreach ($dtl2->sizes as $dtl3) {
                                $new_item->check = false;
                                $new_item->clr_id = $dtl3->clr_id ?? null;
                                $new_item->clr_name = $dtl3->clr_name ?? null;
                                $new_item->color_name = $dtl3->color_name ?? null;
                                $new_item->additional_color_name = $dtl3->additional_color_name ?? null;
                                $new_item->tape_id = $dtl3->tape_id ?? null;
                                $new_item->tape_color = $dtl3->tape_color ?? null;
                                $new_item->size_length = $dtl3->size_length ?? null;
                                $new_item->mr_product_size_name = $dtl3->size_name ?? null;
                                $new_item->mr_product_size_id = null;
                                $new_item->pi_qty = $dtl3->pi_qty ?? null;
                                $new_item->receive_qty = $dtl3->receive_qty ?? null;
                                $new_item->pi_value = $dtl3->pi_value ?? null;
                                $new_item->pi_unit_price = (string)$dtl3->pi_price ?? null;
                                $new_item->pc_nine = $dtl3->pc_nine ?? null;
                                $new_item->zipper_details_id = $dtl3->id ?? null;
                                $new_item->size_details_id = null;
                                $new_item->shade_name = null;
                                $new_item->shade_id = null;
                                $new_item->brand = null;
                                $new_item->brand_id = null;
                                $new_item->tex_name = null;
                                $new_item->tex_id = null;
                                $new_item->qty = null;
                                // $new_item->pre_imp_qty = $con_imp_pi_data->where('cm_pi_master_id', $dtl3->cm_pi_master_id)->where('cm_pi_details_id', $dtl3->cm_pi_details_id)->where('cm_pi_zipper_details_id', $dtl3->id)->sum('qty') ?? null;
                                $new_item->garment_qty = $dtl3->qty ?? null;
                                $new_item->consumption = $dtl3->pi_unit_consumption ?? null;
                                $new_item->teeth_color = $dtl3->teeth_color ?? null;
                                $new_item->puller_color = $dtl3->puller_color ?? null;
                                $new_item->teeth_color_reference = $dtl3->teeth_color_reference ?? null;
                                $new_item->puller_color_reference = $dtl3->puller_color_reference ?? null;
                                $new_item->country_id = null;
                                $new_item->country_name = null;
                                $new_item->article_id =$item->article_id ?? null;
                                $xy = clone $new_item;
                                $new_pi[] = $xy;
                            }
                        }
                    }
                } else {
                    if ($item->depends_on == '0') { // No color and size
                        $item->check = false;
                        $item->tape_id = null;
                        $item->tape_color = null;
                        $item->size_length = null;
                        $item->pc_nine = null;
                        $item->zipper_details_id = null;
                        $item->size_details_id = null;
                        $item->shade_name = null;
                        $item->shade_id = null;
                        $item->brand = null;
                        $item->brand_id = null;
                        $item->tex_name = null;
                        $item->tex_id = null;
                        $item->qty = null;
                        // $item->pre_imp_qty = $con_imp_pi_data->where('cm_pi_master_id', $item->id)->where('cm_pi_details_id', $item->cm_pi_details_id)->sum('qty') ?? null;
                        $item->teeth_color =  null;
                        $item->puller_color =  null;
                        $item->teeth_color_reference =  null;
                        $item->puller_color_reference =  null;
                        $item->country_id = null;
                        $item->country_name = null;
                        $item->article_id = $item->article_id ?? null;
                        $xy = clone $item;
                        $new_pi[] = $xy;
                    } else {
                        if ($item->depends_on == '1' || $item->depends_on == '4') { // 1 => color wise and 4 => country
                            if ($item->depends_on == '1') {
                                $details = $details_size->where('cm_pi_details_id', $item->cm_pi_details_id)->groupBy('clr_id');
                            } else {
                                $details = $details_size->where('cm_pi_details_id', $item->cm_pi_details_id)->groupBy('country_name');
                            }
                            foreach ($details as $detail) {
                                $item->check = false;
                                $item->clr_id = $detail->first()->clr_id ?? null;
                                $item->clr_name = $detail->first()->clr_name ?? null;
                                $item->color_name = $detail->first()->color_name ?? null;
                                $item->additional_color_name = $detail->first()->additional_color_name ?? null;
                                $item->tape_id = null;
                                $item->tape_color = null;
                                $item->size_length = null;
                                $item->pc_nine = null;
                                $item->zipper_details_id = null;
                                $item->size_details_id = $detail->first()->id ?? null;
                                $item->shade_name = null;
                                $item->shade_id = null;
                                $item->brand = null;
                                $item->brand_id = null;
                                $item->tex_name = null;
                                $item->tex_id = null;
                                $item->mr_product_size_name = $detail->first()->mr_product_size_name ?? null;
                                $item->mr_product_size_id = $detail->first()->size_id ?? null;
                                $item->pi_qty = $detail->sum('pi_qty') ?? null;
                                $item->pi_value = $detail->sum('pi_value') ?? null;
                                $item->pi_unit_price = (string)$detail->avg('pi_price') ?? null;
                                $item->qty = null;
                                // $item->pre_imp_qty = $con_imp_pi_data->where('cm_pi_master_id', $detail->first()->cm_pi_master_id)->where('cm_pi_details_id', $detail->first()->cm_pi_details_id)->where('cm_pi_size_details_id', $detail->first()->id)->sum('qty') ?? null;
                                $item->garment_qty = $detail->first()->garment_qty ?? null;
                                $item->consumption = $detail->first()->pi_unit_consumption ?? null;
                                $item->teeth_color =  null;
                                $item->puller_color =  null;
                                $item->teeth_color_reference =  null;
                                $item->puller_color_reference =  null;
                                $item->country_name =  $detail->first()->country_name ?? null;
                                $item->country_id =  $detail->first()->country_id ?? null;
                                $item->article_id =$item->article_id ?? null;

                                $xy = clone $item;
                                $new_pi[] = $xy;
                            }
                        } elseif ($item->depends_on == '2') { // size
                            $details = $details_size->where('cm_pi_details_id', $item->cm_pi_details_id)->groupBy('size_id');
                            foreach ($details as $detail) {
                                foreach ($detail as $key => $dtl) {
                                    $item->po_no = $dtl->po_no??null;
                                    $item->check = false;
                                    $item->po_id = $dtl->po_id ?? null;
                                    $item->clr_id = $dtl->clr_id ?? null;
                                    $item->clr_name = $dtl->clr_name ?? null;
                                    $item->color_name = $dtl->color_name ?? null;
                                    $item->additional_color_name = $dtl->additional_color_name ?? null;
                                    $item->tape_id = null;
                                    $item->tape_color = null;
                                    $item->size_length = null;
                                    $item->pc_nine = null;
                                    $item->zipper_details_id = null;
                                    $item->size_details_id = $dtl->id ?? null;;
                                    $item->shade_name = null;
                                    $item->shade_id = null;
                                    $item->brand = null;
                                    $item->brand_id = null;
                                    $item->tex_name = null;
                                    $item->tex_id = null;
                                    $item->mr_product_size_name = $dtl->mr_product_size_name ?? null;
                                    $item->mr_product_size_id = $dtl->size_id ?? null;
                                    $item->pi_qty = $dtl->pi_qty ?? null;
                                    $item->pi_value = $dtl->pi_value ?? null;
                                    $item->pi_unit_price = (string)$dtl->pi_price ?? null;
                                    $item->qty = null;
                                    $item->garment_qty = $dtl->garment_qty ?? null;
                                    $item->consumption = $dtl->pi_unit_consumption ?? null;
                                    $item->teeth_color =  null;
                                    $item->puller_color =  null;
                                    $item->teeth_color_reference =  null;
                                    $item->puller_color_reference =  null;
                                    $item->country_name =  $detail->first()->country_name ?? null;
                                    $item->country_id =  $detail->first()->country_id ?? null;
                                    $item->article_id =$item->article_id ?? null;
                                    $xy = clone $item;
                                    $new_pi[] = $xy;
                                }
                            }
                        } elseif ($item->depends_on == '3' || $item->depends_on == '5') {  // 3 => 'color and size', 5 => 'po'
                            if($item->depends_on == '3'){
                                $details = $details_size->where('cm_pi_details_id', $item->cm_pi_details_id)->groupBy('clr_id', 'size_id');
                            }elseif($item->depends_on == '5'){
                                $details = $details_size->where('cm_pi_details_id', $item->cm_pi_details_id)->groupBy('po_id');
                            }
                            // dd($details);
                            foreach ($details as $detail) {
                                foreach ($detail as $dtl) {
                                    if($item->depends_on == '3'){
                                        $item->group_key = $item->id.'-'.$item->mr_cat_item_id.'-'.$dtl->clr_id.'-'.$dtl->pi_price;
                                    }elseif($item->depends_on == '5'){
                                        $item->group_key = $item->id.'-'.$item->mr_cat_item_id.'-'.$dtl->po_id.'-'.$dtl->pi_price;
                                    }
                                    $item->po_no = $dtl->po_no??null;
                                    $item->check = false;
                                    $item->po_id = $dtl->po_id ?? null;
                                    $item->clr_id = $dtl->clr_id ?? null;
                                    $item->clr_name = $dtl->clr_name ?? null;
                                    $item->color_name = $dtl->color_name ?? null;
                                    $item->additional_color_name = $dtl->additional_color_name ?? null;
                                    $item->tape_id = null;
                                    $item->tape_color = null;
                                    $item->size_length = null;
                                    $item->pc_nine = null;
                                    $item->zipper_details_id = null;
                                    $item->size_details_id = $dtl->id ?? null;;
                                    $item->shade_name = null;
                                    $item->shade_id = null;
                                    $item->brand = null;
                                    $item->brand_id = null;
                                    $item->tex_name = null;
                                    $item->tex_id = null;
                                    $item->mr_product_size_name = $dtl->mr_product_size_name ?? null;
                                    $item->mr_product_size_id = $dtl->size_id ?? null;
                                    $item->pi_qty = $dtl->pi_qty ?? null;
                                    // $item->pre_imp_qty = $con_imp_pi_data->where('cm_pi_master_id', $detail->first()->cm_pi_master_id)->where('cm_pi_details_id', $detail->first()->cm_pi_details_id)->where('cm_pi_size_details_id', $detail->first()->id)->sum('qty') ?? null;
                                    $item->pi_value = $dtl->pi_value ?? null;
                                    $item->pi_unit_price = (string)$dtl->pi_price ?? null;
                                    $item->qty = null;
                                    $item->garment_qty = $dtl->garment_qty ?? null;
                                    $item->consumption = $dtl->pi_unit_consumption ?? null;
                                    $item->teeth_color =  null;
                                    $item->puller_color =  null;
                                    $item->teeth_color_reference =  null;
                                    $item->puller_color_reference =  null;
                                    $item->country_name =  $detail->first()->country_name ?? null;
                                    $item->country_id =  $detail->first()->country_id ?? null;
                                    $item->article_id =$item->article_id ?? null;
                                    $xy = clone $item;
                                    $new_pi[] = $xy;
                                }
                            }
                        }
                    }
                }
            }
            return $new_pi;
        } catch (Exception $e) {
            return [];
        }
    }

    public function transfer_data_save(Request $request)
    {
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            collect($request->colors)->map(function ($color) {
                collect($color['rolls'])->map(function ($roll) {
                    $fabricRoll = InspectionFabric::find($roll['id']);
                    $fabricRoll->cutable_witdh = $roll['cutable_width'];
                    $fabricRoll->inv_width = $roll['inv_width'];
                    $fabricRoll->act_width = $roll['act_width'];
                    $fabricRoll->inv_yds = $roll['inv_yds'];
                    $fabricRoll->inv_mtr = $roll['inv_mtr'];
                    $fabricRoll->lot_no = $roll['lot_no'];

                    $fabricRoll->save();
                });
            });

            $data['type'] = 'success';

            DB::commit();

            $data['message'] = "Roll data has been updated!";

            return response()->json($data, 200);
        } catch (\Exception $e) {
            DB::rollback();

            $data['message'] = $e->getMessage();

            return response()->json($data, 400);
        }
    }

    public function transfer_data_next(Request $request)
    {
        try {
            $gateIn = GateIn::findOrFail($request->gate_in);
            // $gateIn->inspection_master->first()->id;
            $rollCount = InspectionFabric::where('inspection_id', $gateIn->inspection_master->first()->id)->count();
            // dd($rollCount);
            $gateIn->total_roll_qty = $rollCount;
            $gateIn->total_receive_qty = $rollCount;
            $gateIn->status = 2;
            $gateIn->gi_type = 2;

            $gateIn->save();

            return response()->json(['message' => 'Data saved successfully!', 'status' => 'success', 'data' => $gateIn->inspection_master->first()->id], 200);
        } catch (Exception $exception) {
            return response()->json(['message' => $exception->getMessage(), 'status' => 'error'], 400);
        }
    }

    public function package_roll_draft(Request $request)
    {
        // return $request->all();
        $data['type'] = 'error';
        DB::beginTransaction();
        try {

            $inputs = json_decode($request->inputs);

            // dd(json_decode($request->colors));

            $rolls = [];
            $old_master_ids = InspectionMasterDraft::where("gi_id", $inputs->id)->pluck('id');
            $new_master_ids = [];
            foreach (json_decode($request->colors) as $key =>  $colors) {
                $inspection = InspectionMasterDraft::updateOrCreate([
                    "id"       => isset($colors->id) ? $colors->id : null,
                ], collect($colors)->only(["clr_id", "clr_name", "width", "total_roll"])->merge([
                    'gi_id'      => $inputs->id,
                    'unit_id'      => $inputs->unit_id,
                    'code'       => $key + 1,
                    'created_by' => auth()->user()->id,
                    'updated_by' => auth()->user()->id,
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s')
                ])->all());
                $new_master_ids[] = $inspection->id;
                foreach ($colors->rolls as $roll) {
                    $rolls[] = collect($roll)->merge([
                        'gi_id' => $inputs->id, 'inspection_id' => $inspection->id, 'clr_id' => $colors->clr_id, 'clr_name' => $colors->clr_name, 'created_by' => auth()->user()->id,
                        'updated_by' => auth()->user()->id
                    ])->all();
                }
            }
            $remove_master_ids = array_diff($old_master_ids->toArray(), $new_master_ids);
            if (count($remove_master_ids) > 0) {
                InspectionMasterDraft::whereIn("id", $remove_master_ids)->delete();
            }
            $prevoius_rolls = InspectionFabricDraft::where('gi_id', $inputs->id)->pluck('id');
            $new_rolls = collect($rolls)->pluck('id')->all();
            $remove_rolls = array_diff($prevoius_rolls->toArray(), $new_rolls);

            $counter = 0;
            $chunk = collect($rolls)->chunk(20);
            foreach ($chunk as $key => $n) {
                foreach (collect($n)->toArray() as $rollInfo) {
                    $result = InspectionFabricDraft::updateOrCreate([
                        'id' => isset($rollInfo['id']) ? $rollInfo['id'] : null
                    ], collect($rollInfo)->except(['id','stl_no'])->all());
                    if ($result) {
                        $counter++;
                    }
                }
            }
            if (count($remove_rolls) > 0) {
                InspectionFabricDraft::whereIn('id', $remove_rolls)->delete();
            }
            DB::table('mbm_store_inventory.gate_in')->where('id', $inputs->id)->update(['package'=>$inputs->package,'pkg_uom_id'=>$inputs->pkg_uom_id]);
            if ($counter > 0) {
                $data['type'] = 'success';
                $data['message'] = 'Date has been drafted successfully';
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function package_roll_store(Request $request)
    {
        $data['type'] = 'error';
        DB::beginTransaction();
        try {

            $inputs = json_decode($request->inputs);

            $rolls = [];
            foreach (json_decode($request->colors) as $colors) {
                // dd($colors);
                foreach ($colors->rolls as $roll) {
                    $rolls[] = collect($roll)->merge([
                        'cutable_witdh' => $roll->cutable_width,
                        'reference_clr_id' => $colors->clr_id,
                        'clr_name' => $colors->clr_name,
                        'reference_clr_code' => $colors->code,
                        'clr_group_id' => $colors->clr_id,
                        'clr_group_name' => $colors->clr_name,
                        'clr_group_code' => $colors->code,

                    ])->except(['cutable_width', 'id'])->all();
                }
            }
            // dd(collect($rolls)->where('inv_yds','<>',''));
            $total_rolls = collect($rolls)->count();
            $rollWithoutInvYds = collect($rolls)->filter(function ($roll) {
                return intval($roll['inv_yds']) == 0;
            });

            if ($rollWithoutInvYds->count() > 0) {
                throw new UserDisplayableException("Actual width missing! Please make sure you do input actual yds on every roll before saving. Thank you!");
            }

            $inspection_master = InspectionMaster::updateOrCreate(['gi_id' => $inputs->id], [
                'gi_id' => $inputs->id,
                'act_qty' => collect($rolls)->sum('inv_yds'),
                'inspection_date' => date('Y-m-d'),
                'type' => 1,
                'qty' => $total_rolls,
                'uom' => $inputs->pkg_uom_id,
                'package_qty' => $total_rolls,
                'gi_type' => 2,
            ]);

            $data['inspection_id'] = $inspection_master->id;
            if ($inspection_master) {
                DB::table('mbm_store_inventory.gate_in')->where('id', $inputs->id)
                    ->update([
                        'total_roll_qty' => $total_rolls,
                        'total_receive_qty' => $total_rolls,
                        'status' => 2,
                        'gi_type' => 2,
                    ]);
                $counter = 0;
                $chunk = collect($rolls)->chunk(20);

                foreach ($chunk as $key => $n) {
                    foreach (collect($n)->toArray() as $rollInfo) {

                        $rollInfo = collect($rollInfo)->except(['gi_id', 'id','stl_no'])->all();
                        $rollMonthYear = date('ym');
                        $maxUniqueNumber = (int)(InspectionFabric::query()
                            ->where('roll_no_year_month', $rollMonthYear)
                            ->max('roll_no_unique')) + 1;

                        $newRollNo = $rollMonthYear . str_pad($maxUniqueNumber, 6, 00, STR_PAD_LEFT);
                        $rollInfo['roll_no'] = $newRollNo;
                        $rollInfo['roll_no_year_month'] = $rollMonthYear;
                        $rollInfo['roll_no_unique'] = $maxUniqueNumber;
                        $rollInfo['inspection_id'] = $inspection_master->id;
                        $result = InspectionFabric::create($rollInfo);
                        if ($result) {
                            $counter++;
                        }
                    }
                }
                DB::table('mbm_store_inventory.gate_in')->where('id', $inputs->id)->update(['package'=>$inputs->package,'pkg_uom_id'=>$inputs->pkg_uom_id]);
                if ($counter > 0) {
                    $data['type'] = 'success';
                    $data['message'] = 'Date has been drafted successfully';
                    InspectionFabricDraft::where('gi_id', $inputs->id)->delete();
                    InspectionMasterDraft::where('gi_id', $inputs->id)->delete();
                }
            } else {
                $data['message'] = 'Failed to save data!';
            }
            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function package_roll_list(int $gi_id, Request $request)
    {
        $type = $request->type;
        $rolls = collect([]);
        if($type == 1)
        {
            $rolls_data = DB::table('mbm_store_inventory.st_inspection_fabric as sti')
                                ->join('mbm_store_inventory.st_inspection_master as im', 'sti.inspection_id', 'im.id', 'sti.shade')
                                ->leftJoin('mr_style as s', 'sti.stl_id', 's.stl_id')
                                ->where('im.gi_id', $gi_id)
                                ->select('sti.*', 'im.gi_id', DB::raw("CONCAT(REPLACE(sti.clr_name,' ','_'),'_',sti.reference_clr_code) as ref_code"),'s.stl_no', 'sti.shade')
                                ->orderBy('sti.id', 'asc')->get();

            if (count($rolls_data) > 0) {
                $rolls = collect($rolls_data)->groupBy('ref_code')->map(function ($q) {
                    $clr_data = collect($q)->first();
                    $color = (object)[];
                    $color->gi_id = $clr_data->gi_id;
                    $color->clr_id = $clr_data->reference_clr_id;
                    $color->clr_name = $clr_data->clr_name;
                    $color->code = $clr_data->reference_clr_code;
                    $color->width = collect($q)->first()->cutable_witdh;
                    $color->total_roll = collect($q)->count();
                    $color->total_roll_qty = number_format(collect($q)->sum('inv_yds'), 2, '.', '');
                    $color->total_roll_qty_mtr = number_format(collect($q)->sum('inv_mtr'), 2, '.', '');
                    $color->rolls = collect($q)->map(function ($r) use ($color) {
                        $roll = (object)[];
                        $roll->id = $r->id;
                        $roll->roll_no = $r->roll_no;
                        $roll->cutable_width = $r->cutable_witdh;
                        $roll->inv_width = $r->inv_width;
                        $roll->act_width = $r->act_width;
                        $roll->sup_roll_no = $r->sup_roll_no;
                        $roll->inv_yds = $r->inv_yds;
                        $roll->inv_mtr = $r->inv_mtr;
                        $roll->lot_no =  $r->lot_no;
                        $roll->stl_no =  $r->stl_no;
                        $roll->shade = $r->shade;

                        return $roll;
                    })->values();

                    $color->total_inv_qty = 0;
                    $color->colors[] = (object)[
                        'act_qty' => '',
                        'article_id' => '',
                        'article_name' => '',
                        'clr_id' => '',
                        'clr_name' => '',
                        'cutable_witdh' => '',
                        'item_name' => '',
                        'mr_cat_item_id' => '',
                        'mr_cat_item_mcat_id' => '',
                        'pi_uom' => '',
                        'pi_uom_id' => '',
                        'qty' => '',
                        'price' => '',
                        'receive_qty' => '',
                        'itcp' => ''
                    ];

                    return $color;
                })->values();

            } else {
                $rolls_data = DB::table('mbm_store_inventory.st_inspection_fabric_draft as ifd')
                    ->leftJoin('mbm_store_inventory.st_inspection_master_draft as imd', 'ifd.inspection_id', 'imd.id')
                    ->select('ifd.*', 'imd.code', 'imd.total_roll')
                    ->where('ifd.gi_id', $gi_id)
                    ->orderBy('ifd.id', 'asc')
                    ->get();
                // $rolls_data = InspectionFabricDraft::where('gi_id',$gi_id)->orderBy('id','asc')->get();
                if (count($rolls_data) > 0) {
                    $rolls = collect($rolls_data)->groupBy('inspection_id')->map(function ($q) {
                        $clr_data = collect($q)->first();
                        $color = (object)[];
                        $color->id = $clr_data->inspection_id;
                        $color->gi_id = $clr_data->gi_id;
                        $color->clr_id = $clr_data->clr_id;
                        $color->clr_name = $clr_data->clr_name;
                        $color->code = $clr_data->code;
                        $color->width = '';
                        $color->total_roll = collect($q)->count();
                        $color->rolls = collect($q)->map(function ($r) {
                            $roll = (object)[];
                            $roll->id = $r->id;
                            $roll->roll_no = $r->roll_no;
                            $roll->cutable_width = $r->cutable_width;
                            $roll->inv_width = $r->inv_width;
                            $roll->act_width = $r->act_width;
                            $roll->sup_roll_no = $r->sup_roll_no;
                            $roll->inv_yds = $r->inv_yds;
                            $roll->inv_mtr = $r->inv_mtr;
                            $roll->lot_no =  $r->lot_no;
                            return $roll;
                        })->values();
                        return $color;
                    })->values();
                }
            }
        } else {
            $rolls_data = DB::table('mbm_store_inventory.st_inspection_fabric as sti')
                                ->join('mbm_store_inventory.st_inspection_master as im', 'sti.inspection_id', 'im.id', 'sti.shade')
                                ->leftJoin('mr_style as s', 'sti.stl_id', 's.stl_id')
                                ->where('im.gi_id', $gi_id)
                                ->select('sti.*', 'im.gi_id', DB::raw("CONCAT(REPLACE(sti.clr_name,' ','_'),'_',sti.reference_clr_code) as ref_code"), 's.stl_no', 'sti.shade')
                                ->orderBy('sti.id', 'asc')->get();

            $orderIds = array_unique($rolls_data->pluck('order_id')->toArray());

            $orders = DB::table('mr_order_entry as o')->select('o.order_id', 'o.order_code')->whereIn('order_id', $orderIds)->get()->keyBy('order_id');

            $pos = po_by_id();
            $articles = article_by_id();

            if (count($rolls_data) > 0) {
                $rolls = collect($rolls_data)->groupBy('ref_code')->map(function ($q) use ($orders, $pos, $articles) {
                    $clr_data = collect($q)->first();
                    $color = (object)[];
                    $color->gi_id = $clr_data->gi_id;
                    $color->clr_id = $clr_data->reference_clr_id;
                    $color->clr_name = $clr_data->clr_name;
                    $color->code = $clr_data->reference_clr_code;
                    $color->width = collect($q)->first()->cutable_witdh;
                    $color->total_roll = collect($q)->count();
                    $color->total_roll_qty = number_format(collect($q)->sum('inv_yds'), 2, '.', '');
                    $color->rolls = collect($q)->map(function ($r) use ($orders, $pos, $articles, $color) {
                        $roll                   = (object)[];
                        $roll->id               = $r->id;
                        $roll->roll_no          = $r->roll_no;
                        $roll->cutable_width    = $r->cutable_witdh;
                        $roll->inv_width        = $r->inv_width;
                        $roll->act_width        = $r->act_width;
                        $roll->sup_roll_no      = $r->sup_roll_no;
                        $roll->inv_yds          = $r->inv_yds;
                        $roll->inv_mtr          = $r->inv_mtr;
                        $roll->lot_no           = $r->lot_no;
                        $roll->barcode_status   = $r->barcode_status;
                        $roll->result           = $r->result;
                        $roll->shade            = $r->shade;
                        $roll->shrinkage_group  = $r->shrinkage_group;
                        $roll->stl_no =  $r->stl_no;
                        $roll->order = isset($orders[$r->order_id]) ? $orders[$r->order_id]->order_code : '-';
                        $roll->po = isset($pos[$r->po_id]) ? $pos[$r->po_id]['po_no'] : '-';
                        $roll->article = isset($articles[$r->art_id]) ? $articles[$r->art_id]->art_name : '-';
                        $roll->grp_key = $r->order_id . '-' . $color->clr_id . '-' . $r->art_id;

                        return $roll;
                    })->values();
                    $color->total_inv_qty = 0;
                    $color->colors[] = (object)[
                        'act_qty' => '',
                        'article_id' => '',
                        'article_name' => '',
                        'clr_id' => '',
                        'clr_name' => '',
                        'cutable_witdh' => '',
                        'item_name' => '',
                        'mr_cat_item_id' => '',
                        'mr_cat_item_mcat_id' => '',
                        'pi_uom' => '',
                        'pi_uom_id' => '',
                        'qty' => '',
                        'price' => '',
                        'receive_qty' => '',
                        'itcp' => ''
                    ];
                    return $color;
                })->values();
            }
        }

        return response()->json($rolls);
    }

    public function head_cut_roll_data_update(Request $request)
    {
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            $counter = 0;
            $colors = $request->all();
            $rolls = collect([]);
            foreach ($colors as $key => $color) {
                $rolls = collect($color['rolls'])->chunk(50);
                foreach ($rolls as $roll) {
                    foreach (collect($roll)->toArray() as $rollInfo) {
                        $result = InspectionFabric::findOrFail($rollInfo['id'])
                        ->update(collect($rollInfo)->except(['id','roll_no','barcode_status','cutable_width','result','shrinkage_group','shade','stl_no', 'order', 'po', 'article', 'grp_key'])->merge(['cutable_witdh'=>$rollInfo['cutable_width']])->all());
                        if($result)
                        {
                            $counter++;
                        }
                    }
                }
            }
            if ($counter > 0) {
                $data['type'] = 'success';
                $data['message'] = 'Data Has Been Updated Successfully';
            }else{
                $data['message'] = 'Failed To Update!';
            }
            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function package_store(Request $request)
    {
        $data['type'] = 'error';
        DB::beginTransaction();
        try {

            $inputs = json_decode($request->inputs);

            $pi_data = collect($inputs->pi_data);
            $cm_pi_details_info = DB::table('cm_pi_details')->whereIn('id', $pi_data->pluck('cm_pi_details_id'))->get()->keyBy('id');
            $colors = json_decode($request->colors);
            // dd($colors,$inputs);
            $color_data = [];
            $gate_in_details_data = [];
            foreach ($colors as $color) {
                $roll_id = [];
                foreach ($color->colors as $key => $clr) {
                    // dd($clr);
                    $clr->inv_qty = 0;
                    $clr_qty = $clr->qty;
                    $clr->clr_roll_ids = [];
                    $clr_pi_data = collect($pi_data)->where('group_key', $clr->itcp)->values()->all();
                    // collect($pi_data)->where('mr_cat_item_id', $clr->mr_cat_item_id)
                    //     ->where('clr_id', $clr->clr_id)
                    //     ->where('article_id', $clr->article_id)
                    //     ->where('unit_price', $clr->price)
                    //     ->sortBy('pi_date')
                    //     ->values()->all();
                    // dd($clr_pi_data);
                    foreach ($color->rolls as $roll) {
                        if(!in_array($roll->id, $roll_id))
                        {
                            if (($key + 1) != count($color->colors)) {
                                if ($clr_qty >= ($roll->inv_yds * 0.4)) {
                                    $clr_qty -= $roll->inv_yds;
                                    $roll_id[] = $roll->id;
                                    $clr->clr_roll_ids[] = $roll;
                                    $clr->inv_qty += $roll->inv_yds;
                                }
                            }else{
                                $roll_id[] = $roll->id;
                                $clr->clr_roll_ids[] = $roll;
                                $clr->inv_qty += $roll->inv_yds;
                            }
                        }
                    }

                    $color_data[] = [
                        'gate_in_id' => $inputs->id,
                        'unit_id' => $inputs->unit_id,
                        'receiver_unit_id' => $inputs->receiver_unit_id,
                        'import_master_id' => $inputs->import_master_id,
                        'mr_cat_item_mcat_id' => $clr->mr_cat_item_mcat_id,
                        'mr_cat_item_id' => $clr->mr_cat_item_id,
                        'cutable_witdh' => $clr->cutable_width ?? null,
                        'pi_uom_id' => $clr->pi_uom_id ?? null,
                        'clr_id' => $clr->clr_id ?? null,
                        'article_id' => $clr->article_id ?? null,
                        'qty' => $clr->qty ?? null,
                        'act_qty' => $clr->inv_qty ?? null,
                        'roll_qty' => count($clr->clr_roll_ids),
                        'reference_clr_id' => $color->clr_id,
                        'reference_clr_name' => $color->clr_name,
                        'reference_clr_code' => $color->code,
                        'price' => $clr->price
                    ];
                    $pi_roll_id = [];
                    foreach ($clr_pi_data as $pkey => $pi) {
                        $pi->inv_qty = 0;
                        $pi->roll_ids = [];
                        $pi_qty = isset($pi->qty)?$pi->qty:$pi->pi_qty;
                        foreach ($clr->clr_roll_ids as $roll) {
                            if (!in_array($roll->id, $pi_roll_id)) {
                                if (($pkey + 1) != count($clr_pi_data)) {
                                    if ($pi_qty >= ($roll->inv_yds * 0.4)) {
                                        $pi_qty -= $roll->inv_yds;
                                        $pi_roll_id[] = $roll->id;
                                        $pi->roll_ids[] = $roll->id;
                                        $pi->inv_qty += $roll->inv_yds;
                                    }
                                } else {
                                    $pi_roll_id[] = $roll->id;
                                    $pi->roll_ids[] = $roll->id;
                                    $pi->inv_qty += $roll->inv_yds;
                                }
                            }
                        }
                        $gate_in_details_data[] = [
                            'pi_id' => $pi->cm_pi_master_id,
                            'gate_in_id' => $inputs->id,
                            'unit_id' => $inputs->unit_id,
                            'receiver_unit_id' => $inputs->receiver_unit_id,
                            'import_master_id' => $inputs->import_master_id,
                            'clr_id' => $pi->clr_id,
                            'cm_pi_details_id' => $pi->cm_pi_details_id,
                            'import_child_details_id' => $pi->id,
                            'import_child_pi_qty' => $pi->pi_qty,
                            'receive_qty' => $pi->inv_qty ?? 0,
                            'pi_uom_id' => $pi->pi_uom_id,
                            'roll_qty' => count($pi->roll_ids),
                            'mr_cat_item_id' => $pi->mr_cat_item_id,
                            'order_id' => $pi->order_id,
                            'stl_id' => $pi->stl_id,
                            'act_qty' => $pi->inv_qty,
                            'cutable_witdh' => $clr->cutable_width ?? null,
                            'art_id' => $pi->article_id,
                            'roll_id' => $pi->roll_ids,
                            'pi_unit_price' => $pi->unit_price,
                            'mr_order_bom_costing_booking_id' => $cm_pi_details_info[$pi->cm_pi_details_id]->mr_order_bom_costing_booking_id ?? null,
                            'bom_type' => $cm_pi_details_info[$pi->cm_pi_details_id]->bom_type ?? null,
                        ];
                    }
                    $clr->pi_data = $clr_pi_data;
                }

                $rolls = collect($color->rolls)->chunk(50);
                foreach ($rolls as $roll) {
                    foreach ($roll as $rollInfo) {
                        InspectionFabric::findOrFail($rollInfo->id)
                        ->update(collect($rollInfo)->except(['id','roll_no','barcode_status','cutable_width','result','shrinkage_group','shade','stl_no'])
                        ->merge(['cutable_witdh'=>$rollInfo->cutable_width])->all());
                    }
                }
            }

            $fabric_summary = DB::table('mbm_store_inventory.gate_in_details_fabric_summary')->insert($color_data);
            $po_data = [];
            // dd($gate_in_details_data);
            foreach ($gate_in_details_data as $key => $value) {
                $gi_details = GateInDetails::create(collect($value)->except('roll_id')->all());
                $inspection_fabrics = InspectionFabric::select('id','clr_name','reference_clr_id','reference_clr_code')->whereIn('id', $value['roll_id'])->get();
                $counter = 0;
                if(!$inspection_fabrics->isEmpty())
                {
                    foreach ($inspection_fabrics as $inspection_fabric) {
                        $fabricData = InspectionFabric::find($inspection_fabric->id);
                        $fabricData->update([
                            'gi_child_id' => $gi_details->id, 'order_id' => $gi_details->order_id,
                            'stl_id' => $gi_details->stl_id, 'clr_id' => $gi_details->clr_id,
                            'result' => $inputs->send_status == 'inventory' ? 1 : NULL,
                            'after_clr_group_id' => $fabricData->reference_clr_id,
                            'after_clr_group_name' => $fabricData->clr_name,
                            'after_clr_group_code' => $fabricData->reference_clr_code,
                            'unit_id' => $gi_details->unit_id,
                            'receiver_unit_id' => $gi_details->receiver_unit_id,
                            'art_id' => $gi_details->art_id,
                        ]);
                        if(!empty($fabricData->after_clr_group_id))
                        {
                            $counter++;
                        }
                    }
                }


                if($counter > 0)
                {
                    $cm_pi_master = CmPiMaster::find($value['pi_id']);
                    $cm_pi_master->received_qty += $value['receive_qty'];
                    $cm_pi_master->update();
                    $cm_pi_child = CmPiDetail::find($value['cm_pi_details_id']);
                    $cm_pi_child->received_qty += $value['receive_qty'];
                    $cm_pi_child->update();
                }

                $pi_rolls = InspectionFabric::whereIn('id', $value['roll_id'])->get();
                $po_list = DB::table('mr_purchase_order as po')
                    ->leftJoin('mr_order_bom_costing_booking as obm', 'po.mr_order_entry_order_id', 'obm.order_id')
                    ->where([['po.mr_order_entry_order_id', $value['order_id']], ['po.clr_id', $value['clr_id']], ['obm.mr_cat_item_id', $value['mr_cat_item_id']]])
                    ->when(isset($value['art_id']) && !empty($value['art_id']), function ($q) use ($value) {
                        $q->where('obm.mr_article_id', $value['art_id']);
                    })
                    ->select('po.po_id', DB::raw("(REPLACE(FORMAT(po.po_qty * obm.consumption,2),',','')) as qty"))
                    ->get();

                if (!$po_list->isEmpty()) {
                    $po_roll_id = [];
                    foreach ($po_list as $pkey => $po) {
                        $po->inv_qty = 0;
                        $po->roll_ids = [];
                        $po_qty = $po->qty;
                        foreach ($pi_rolls as $roll) {
                            if (!in_array($roll->id, $po_roll_id)) {
                                if (($pkey + 1) != count($po_list)) {
                                    if ($po_qty >= ($roll->inv_yds * 0.4)) {
                                        $po_qty -= $roll->inv_yds;
                                        $po_roll_id[] = $roll->id;
                                        $po->roll_ids[] = $roll;
                                        $po->inv_qty += $roll->inv_yds;

                                        $po_data[] = [
                                            'gate_in_id' => $inputs->id,
                                            'po_id' => $po->po_id,
                                            'st_inspection_fabric_id' => $roll->id,
                                            'po_qty' => $po->qty,
                                            'roll_qty' => $roll->inv_yds,
                                            'created_by' => auth()->user()->id,
                                            'created_at' => date('Y-m-d H:i:s')
                                        ];
                                    }
                                } else {
                                    $po_roll_id[] = $roll->id;
                                    $po->roll_ids[] = $roll;
                                    $po->inv_qty += $roll->inv_yds;

                                    $po_data[] = [
                                        'gate_in_id' => $inputs->id,
                                        'po_id' => $po->po_id,
                                        'st_inspection_fabric_id' => $roll->id,
                                        'po_qty' => $po->qty,
                                        'roll_qty' => $roll->inv_yds,
                                        'created_by' => auth()->user()->id,
                                        'created_at' => date('Y-m-d H:i:s')
                                    ];
                                }
                            }
                        }
                    }
                }
            }
            DB::table('mbm_store_inventory.gate_in')->where('id', $inputs->id)->update([
                'package'=>$inputs->package,'pkg_uom_id'=>$inputs->pkg_uom_id,
                'package_status'=>1,'send_status'=>$inputs->send_status == 'inventory' ? 2 : 1,'receive_status'=>1]);

            if (count($po_data) > 0) {
                DB::table('mbm_store_inventory.po_roll')->insert($po_data);
            }

            if ($fabric_summary) {
                $data['type'] = 'success';
                $data['message'] = 'Data Has Been Saved Successfully';
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function manual_package_store(Request $request)
    {
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            $total_rolls = collect($request->manual_colors)->sum('total_roll');
            $total_received_rolls = collect($request->manual_colors)->map(function($q){
                $q['received_rolls'] = collect($q['colors'])->sum('total_roll');
                return collect($q)->except(['rolls','colors']);
            })->sum('received_rolls');
            $receive_status = $total_rolls == $total_received_rolls ? 1 : 2;//1=Full,2=Partial
            $color_list = material_color_by_id();//Color Library Data

            $pi_data = collect($request->pi_data)->map(function($p){
                $p['pi_details_group'] = $p['cm_pi_master_id'].'_'.$p['cm_pi_details_id'].'_'.$p['pi_qty'];
                return $p;
            })->groupBy('pi_details_group')->map(function($q){
                $pi =  collect($q)->first();
                $pi['import_child_pi_qty'] = $pi['pi_qty'];
                return $pi;
            })->all();

            $cm_pi_details_info = DB::table('cm_pi_details')->whereIn('id', collect($pi_data)->pluck('cm_pi_details_id'))->get()->keyBy('id');
            $gi_data = DB::table('mbm_store_inventory.gate_in')->where('id',$request->gi_id)->first();

            $gate_in_details_data = [];
            $manual_colors = collect($request->manual_colors)->map(function($q){
                return collect($q['colors'])->sum('total_roll') > 0 ? $q : null;
            })->filter()->values()->all();

            foreach ($manual_colors as $color) {

                foreach ($color['colors'] as $key => $clr) {
                    $order_ids = collect($clr['orders'])->pluck('order_id')->all();
                    $order_pi_list = collect($pi_data)->whereIn('order_id',$order_ids)->all();

                    $color_data[] = [
                        'gate_in_id' => $request->gi_id,
                        'import_master_id' => $gi_data->import_master_id,
                        'mr_cat_item_mcat_id' => collect($order_pi_list)->count() > 0 ? collect($order_pi_list)->first()['mr_cat_item_mcat_id'] : null,
                        'mr_cat_item_id' => collect($order_pi_list)->count() > 0 ? collect($order_pi_list)->first()['mr_cat_item_id'] : null,
                        'cutable_witdh' => $color['width'] ?? null,
                        'pi_uom_id' => collect($order_pi_list)->count() > 0 ? collect($order_pi_list)->first()['pi_uom_id'] : null,
                        'clr_id' => $clr['clr_id'],
                        'article_id' => collect($order_pi_list)->count() > 0 ? collect($order_pi_list)->first()['article_id'] : null,
                        'qty' => $clr['receive_qty'] ?? null,
                        'act_qty' => $clr['receive_qty'] ?? null,
                        'roll_qty' => $clr['total_roll'] ?? null,
                        'reference_clr_id' => $clr['clr_id'],
                        'reference_clr_name' => isset($color_list[$clr['clr_id']]) ? $color_list[$clr['clr_id']]->clr_name : '',
                        'reference_clr_code' => $key+1,
                        'price' => collect($order_pi_list)->count() > 0 ? collect($order_pi_list)->first()['unit_price'] : 0,
                        'clr_group_id' => $color['clr_id'],
                        'clr_group_name' => $color['clr_name'],
                        'clr_group_code' => $color['code'],
                        'order_summary' => json_encode(collect($clr['orders'])->map(function($q){
                            return collect($q)->except('rolls');
                        })->all())
                    ];

                    $pi_roll_id = [];
                    foreach ($clr['orders'] as $order) {
                        $order_pi = collect($pi_data)->where('order_id',$order['order_id'])->all();

                        foreach ($order_pi as $pkey => $pi) {
                            $pi_qty = $pi['pi_qty'];

                            foreach ($order['rolls'] as $roll) {

                                if (array_key_last($order_pi) != $pkey) {

                                    if(($pi_qty >= ($roll['inv_yds'] * 0.4)) && !in_array($roll['id'], $pi_roll_id))
                                    {
                                        $roll['stl_id'] = $pi['stl_id'];
                                        $roll['order_id'] = $order['order_id'];
                                        $roll['clr_id'] = $clr['clr_id'];
                                        $roll['reference_clr_id'] = $clr['clr_id'];
                                        $roll['clr_name'] =isset($color_list[$clr['clr_id']]) ? $color_list[$clr['clr_id']]->clr_name : '';
                                        $roll['reference_clr_code'] =$key+1;
                                        $roll['after_clr_group_id'] = $clr['clr_id'];
                                        $roll['after_clr_group_name'] =isset($color_list[$clr['clr_id']]) ? $color_list[$clr['clr_id']]->clr_name : '';
                                        $roll['after_clr_group_code'] =$key+1;
                                        $roll['clr_group_id'] =$color['clr_id'];
                                        $roll['clr_group_name'] =$color['clr_name'];
                                        $roll['clr_group_code'] =$color['code'];

                                        $pi_qty -= $roll['inv_yds'];
                                        $pi_roll_id[] = $roll['id'];
                                        $pi_data[$pkey]['rolls'][] = $roll;
                                        $pi_data[$pkey]['receive_qty'] += $roll['inv_yds'] ?? 0;
                                        $pi_data[$pkey]['act_qty'] += $roll['inv_yds'] ?? 0;

                                    }
                                } else {
                                    if(!in_array($roll['id'], $pi_roll_id))
                                    {
                                        $roll['stl_id'] = $pi['stl_id'];
                                        $roll['order_id'] = $order['order_id'];
                                        $roll['clr_id'] = $clr['clr_id'];
                                        $roll['reference_clr_id'] = $clr['clr_id'];
                                        $roll['clr_name'] =isset($color_list[$clr['clr_id']]) ? $color_list[$clr['clr_id']]->clr_name : '';
                                        $roll['reference_clr_code'] =$key+1;
                                        $roll['after_clr_group_id'] = $clr['clr_id'];
                                        $roll['after_clr_group_name'] =isset($color_list[$clr['clr_id']]) ? $color_list[$clr['clr_id']]->clr_name : '';
                                        $roll['after_clr_group_code'] =$key+1;
                                        $roll['clr_group_id'] =$color['clr_id'];
                                        $roll['clr_group_name'] =$color['clr_name'];
                                        $roll['clr_group_code'] =$color['code'];
                                        $pi_qty -= $roll['inv_yds'];
                                        $pi_roll_id[] = $roll['id'];
                                        $pi_data[$pkey]['rolls'][] = $roll;
                                        $pi_data[$pkey]['receive_qty'] += $roll['inv_yds'] ?? 0;
                                        $pi_data[$pkey]['act_qty'] += $roll['inv_yds'] ?? 0;
                                    }
                                }
                            }

                            $pi_data[$pkey]['pi_qty'] = $pi_qty > 0 ? $pi_qty : 0;
                        }
                    }
                }
            }

            $fabric_summary = DB::table('mbm_store_inventory.gate_in_details_fabric_summary')->insert($color_data);

            $pi_data = collect($pi_data)->map(function($q){
                return isset($q['rolls']) ?  $q : null;
            })->filter()->values()->all();

            $po_data = [];
            foreach ($pi_data as $key => $pi) {
                $gi_details = GateInDetails::create(
                    [
                        'pi_id' => $pi['cm_pi_master_id'],
                        'gate_in_id' => $request->gi_id,
                        'import_master_id' => $gi_data->import_master_id,
                        'clr_id' => $pi['clr_id'],
                        'cm_pi_details_id' => $pi['cm_pi_details_id'],
                        'import_child_details_id' => $pi['id'],
                        'import_child_pi_qty' => $pi['import_child_pi_qty'],
                        'receive_qty' => $pi['receive_qty'],
                        'pi_uom_id' => $pi['pi_uom_id'],
                        'roll_qty' => count($pi['rolls']),
                        'mr_cat_item_id' => $pi['mr_cat_item_id'],
                        'order_id' => $pi['order_id'],
                        'stl_id' => $pi['stl_id'],
                        'act_qty' => $pi['receive_qty'],
                        'cutable_witdh' => $clr['cutable_width'] ?? null,
                        'art_id' => $pi['article_id'],
                        'pi_unit_price' => $pi['unit_price'],
                        'mr_order_bom_costing_booking_id' => $cm_pi_details_info[$pi['cm_pi_details_id']]->mr_order_bom_costing_booking_id ?? null,
                        'bom_type' => $cm_pi_details_info[$pi['cm_pi_details_id']]->bom_type ?? null,
                    ]
                );
                if($gi_details)
                {
                    $cm_pi_master = CmPiMaster::find($pi['cm_pi_master_id']);
                    $cm_pi_master->received_qty += $pi['receive_qty'];
                    $cm_pi_master->update();
                    $cm_pi_child = CmPiDetail::find($pi['cm_pi_details_id']);
                    $cm_pi_child->received_qty += $pi['receive_qty'];
                    $cm_pi_child->update();
                }

                $po_list = DB::table('mr_purchase_order as po')
                    ->leftJoin('mr_order_bom_costing_booking as obm', 'po.mr_order_entry_order_id', 'obm.order_id')
                    ->where([['po.mr_order_entry_order_id', $pi['order_id']], ['po.clr_id', $pi['clr_id']], ['obm.mr_cat_item_id', $pi['mr_cat_item_id']]])
                    ->when(isset($pi['article_id']) && !empty($pi['article_id']), function ($q) use ($pi) {
                        $q->where('obm.mr_article_id', $pi['article_id']);
                    })
                    ->select('po.po_id', DB::raw("(REPLACE(FORMAT(po.po_qty * obm.consumption,2),',','')) as qty"))
                    ->get();

                foreach ($pi['rolls'] as $roll) {
                    InspectionFabric::where('id',$roll['id'])->update(collect($roll)->only([
                        "stl_id","order_id","clr_id","reference_clr_id","clr_name",
                        "reference_clr_code","clr_group_id", "clr_group_name","clr_group_code",
                        "sup_roll_no","act_width","inv_yds","lot_no","inv_width","inv_mtr", "shade",
                        "after_clr_group_id","after_clr_group_name","after_clr_group_code"
                    ])->merge(['gi_child_id' => $gi_details->id,'art_id' => $gi_details->art_id,'result' => $request->send_status == 'inventory' ? 1 : NULL,
                     'binable' => $request->send_status == 'inventory' ? 1 : NULL])->all());
                }

                if (!$po_list->isEmpty()) {
                    $po_roll_id = [];
                    foreach ($po_list as $pkey => $po) {
                        $po->inv_qty = 0;
                        $po->roll_ids = [];
                        $po_qty = $po->qty;
                        foreach ($pi['rolls'] as $roll) {
                            if(!in_array($roll['id'], $po_roll_id))
                            {
                                if (($pkey + 1) != count($po_list)) {
                                    if (($po_qty >= ($roll['inv_yds'] * 0.4)) && !in_array($roll['id'], $po_roll_id)) {
                                        $po_qty -= $roll['inv_yds'];
                                        $po_roll_id[] = $roll['id'];
                                        $po->inv_qty += $roll['inv_yds'];
                                        $po_data[] = [
                                            'gate_in_id' => $request->gi_id,
                                            'po_id' => $po->po_id,
                                            'st_inspection_fabric_id' => $roll['id'],
                                            'po_qty' => $po->qty,
                                            'roll_qty' => $roll['inv_yds'],
                                            'created_by' => auth()->user()->id,
                                            'created_at' => date('Y-m-d H:i:s')
                                        ];
                                    }
                                }else{
                                    $po_qty -= $roll['inv_yds'];
                                    $po_roll_id[] = $roll['id'];
                                    $po->inv_qty += $roll['inv_yds'];
                                    $po_data[] = [
                                        'gate_in_id' => $request->gi_id,
                                        'po_id' => $po->po_id,
                                        'st_inspection_fabric_id' => $roll['id'],
                                        'po_qty' => $po->qty,
                                        'roll_qty' => $roll['inv_yds'],
                                        'created_by' => auth()->user()->id,
                                        'created_at' => date('Y-m-d H:i:s')
                                    ];
                                }
                            }

                        }
                    }
                }
            }
            $gi_update = DB::table('mbm_store_inventory.gate_in')->where('id', $request->gi_id)
            ->update(['package'=>$request->package,'pkg_uom_id'=>$request->pkg_uom_id,'package_status'=>2,
            'send_status'=>$request->send_status == 'inventory' ? 2 : 1,'receive_status'=>$receive_status]);
            $inspection_data = DB::table('mbm_store_inventory.st_inspection_master')->where('gi_id',$request->gi_id)->first();
            $inspection_rolls = DB::table('mbm_store_inventory.st_inspection_fabric')
            ->where('inspection_id',$inspection_data->id)
            ->where(function($q){
                $q->whereNull('gi_child_id')->whereNull('order_id');
            })
            ->get();
            if(!$inspection_rolls->isEmpty())
            {
                foreach ($inspection_rolls as $key => $roll) {
                    InspectionFabric::where('id',$roll->id)->update([
                        "clr_group_id" => $roll->reference_clr_id,
                        "clr_group_name" => $roll->clr_name,
                        "clr_group_code" => $roll->reference_clr_code
                    ]);
                }
            }
            if (count($po_data) > 0) {
                DB::table('mbm_store_inventory.po_roll')->insert($po_data);
            }
            if($gi_update)
            {
                $data['type'] = 'success';
                $data['message'] = 'Data save successfully';
            }else{
                $data['message'] = 'Failed to save data!';
            }
            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function manual_package_update(Request $request)
    {
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            $total_rolls = collect($request->manual_colors)->sum('total_roll');
            $total_received_rolls = collect($request->manual_colors)->map(function($q){
                $q['received_rolls'] = collect($q['colors'])->sum('total_roll');
                return collect($q)->except(['rolls','colors']);
            })->sum('received_rolls');
            $receive_status = $total_rolls == $total_received_rolls ? 1 : 2;//1=Full,2=Partial
            $color_list = material_color_by_id();//Color Library Data
            $pi_data = collect($request->pi_data)->map(function($p){
                $p['pi_details_group'] = $p['cm_pi_master_id'].'_'.$p['cm_pi_details_id'].'_'.$p['pi_qty'];
                return $p;
            })->groupBy('pi_details_group')->map(function($q){
                $pi =  collect($q)->first();
                $pi['import_child_pi_qty'] = $pi['pi_qty'];
                return $pi;
            })->all();

            $cm_pi_details_info = DB::table('cm_pi_details')->whereIn('id', collect($pi_data)->pluck('cm_pi_details_id'))->get()->keyBy('id');
            $gi_data = DB::table('mbm_store_inventory.gate_in')->where('id',$request->gi_id)->first();

            $gate_in_details_data = [];
            $manual_colors = collect($request->manual_colors)->map(function($q){
                return collect($q['colors'])->sum('total_roll') > 0 ? $q : null;
            })->filter()->values()->all();

            foreach ($manual_colors as $color) {

                foreach ($color['colors'] as $key => $clr) {
                    $order_ids = collect($clr['orders'])->pluck('order_id')->all();
                    $order_pi_list = collect($pi_data)->whereIn('order_id',$order_ids)->all();

                    $color_data[] = [
                        'gate_in_id' => $request->gi_id,
                        'import_master_id' => $gi_data->import_master_id,
                        'mr_cat_item_mcat_id' => collect($order_pi_list)->count() > 0 ? collect($order_pi_list)->first()['mr_cat_item_mcat_id'] : null,
                        'mr_cat_item_id' => collect($order_pi_list)->count() > 0 ? collect($order_pi_list)->first()['mr_cat_item_id'] : null,
                        'cutable_witdh' => $color['width'] ?? null,
                        'pi_uom_id' => collect($order_pi_list)->count() > 0 ? collect($order_pi_list)->first()['pi_uom_id'] : null,
                        'clr_id' => $clr['clr_id'],
                        'article_id' => collect($order_pi_list)->count() > 0 ? collect($order_pi_list)->first()['article_id'] : null,
                        'qty' => $clr['receive_qty'] ?? null,
                        'act_qty' => $clr['receive_qty'] ?? null,
                        'roll_qty' => $clr['total_roll'] ?? null,
                        'reference_clr_id' => $clr['clr_id'],
                        'reference_clr_name' => isset($color_list[$clr['clr_id']]) ? $color_list[$clr['clr_id']]->clr_name : '',
                        'reference_clr_code' => $key+1,
                        'price' => collect($order_pi_list)->count() > 0 ? collect($order_pi_list)->first()['unit_price'] : 0,
                        // 'clr_group_id' => $color['clr_id'],
                        // 'clr_group_name' => $color['clr_name'],
                        // 'clr_group_code' => $color['code'],
                        'order_summary' => json_encode(collect($clr['orders'])->map(function($q){
                            return collect($q)->except('rolls');
                        })->all())
                    ];

                    $pi_roll_id = [];
                    foreach ($clr['orders'] as $order) {
                        $order_pi = collect($pi_data)->where('order_id',$order['order_id'])->all();
                        foreach ($order_pi as $pkey => $pi) {
                            $pi_qty = $pi['pi_qty'];

                            foreach ($order['rolls'] as $roll) {
                               if (array_key_last($order_pi) != $pkey) {
                                    if(($pi_qty >= ($roll['inv_yds'] * 0.4)) && !in_array($roll['id'], $pi_roll_id))
                                    {
                                        $roll['stl_id'] = $pi['stl_id'];
                                        $roll['order_id'] = $order['order_id'];
                                        $roll['clr_id'] = $clr['clr_id'];
                                        $roll['reference_clr_id'] = $clr['clr_id'];
                                        $roll['clr_name'] =isset($color_list[$clr['clr_id']]) ? $color_list[$clr['clr_id']]->clr_name : '';
                                        $roll['reference_clr_code'] =$key+1;
                                        $roll['after_clr_group_id'] = $clr['clr_id'];
                                        $roll['after_clr_group_name'] =isset($color_list[$clr['clr_id']]) ? $color_list[$clr['clr_id']]->clr_name : '';
                                        $roll['after_clr_group_code'] =$key+1;
                                        $pi_qty -= $roll['inv_yds'];
                                        $pi_roll_id[] = $roll['id'];
                                        $pi_data[$pkey]['rolls'][] = $roll;
                                        $pi_data[$pkey]['receive_qty'] += $roll['inv_yds'] ?? 0;
                                        $pi_data[$pkey]['act_qty'] += $roll['inv_yds'] ?? 0;
                                    }
                                } else {
                                    if(!in_array($roll['id'], $pi_roll_id))
                                    {
                                        $roll['stl_id'] = $pi['stl_id'];
                                        $roll['order_id'] = $order['order_id'];
                                        $roll['clr_id'] = $clr['clr_id'];
                                        $roll['reference_clr_id'] = $clr['clr_id'];
                                        $roll['clr_name'] =isset($color_list[$clr['clr_id']]) ? $color_list[$clr['clr_id']]->clr_name : '';
                                        $roll['reference_clr_code'] =$key+1;
                                        $roll['after_clr_group_id'] = $clr['clr_id'];
                                        $roll['after_clr_group_name'] =isset($color_list[$clr['clr_id']]) ? $color_list[$clr['clr_id']]->clr_name : '';
                                        $roll['after_clr_group_code'] =$key+1;
                                        $pi_qty -= $roll['inv_yds'];
                                        $pi_roll_id[] = $roll['id'];
                                        $pi_data[$pkey]['rolls'][] = $roll;
                                        $pi_data[$pkey]['receive_qty'] += $roll['inv_yds'] ?? 0;
                                        $pi_data[$pkey]['act_qty'] += $roll['inv_yds'] ?? 0;
                                    }
                                }
                            }
                            $pi_data[$pkey]['pi_qty'] = $pi_qty > 0 ? $pi_qty : 0;
                        }
                    }
                }
            }

            DB::table('mbm_store_inventory.gate_in_details_fabric_summary')->where([['gate_in_id', $request->gi_id],
            ['import_master_id', $gi_data->import_master_id]])->delete();
            $fabric_summary = DB::table('mbm_store_inventory.gate_in_details_fabric_summary')->insert($color_data);

            $pi_data = collect($pi_data)->map(function($q){
                return isset($q['rolls']) ?  $q : null;
            })->filter()->values()->all();

            $po_data = [];
            foreach ($pi_data as $key => $pi) {
                $gi_details = GateInDetails::updateOrCreate([
                    'pi_id' => $pi['cm_pi_master_id'],
                    'gate_in_id' => $request->gi_id,
                    'import_master_id' => $gi_data->import_master_id,
                    'clr_id' => $pi['clr_id'],
                    'order_id' => $pi['order_id']
                ],
                    [
                        'pi_id' => $pi['cm_pi_master_id'],
                        'gate_in_id' => $request->gi_id,
                        'import_master_id' => $gi_data->import_master_id,
                        'clr_id' => $pi['clr_id'],
                        'cm_pi_details_id' => $pi['cm_pi_details_id'],
                        'import_child_details_id' => $pi['id'],
                        'import_child_pi_qty' => $pi['import_child_pi_qty'],
                        'receive_qty' => $pi['receive_qty'],
                        'pi_uom_id' => $pi['pi_uom_id'],
                        'roll_qty' => count($pi['rolls']),
                        'mr_cat_item_id' => $pi['mr_cat_item_id'],
                        'order_id' => $pi['order_id'],
                        'stl_id' => $pi['stl_id'],
                        'act_qty' => $pi['receive_qty'],
                        'cutable_witdh' => $clr['cutable_width'] ?? null,
                        'art_id' => $pi['article_id'],
                        'pi_unit_price' => $pi['unit_price'],
                        'mr_order_bom_costing_booking_id' => $cm_pi_details_info[$pi['cm_pi_details_id']]->mr_order_bom_costing_booking_id ?? null,
                        'bom_type' => $cm_pi_details_info[$pi['cm_pi_details_id']]->bom_type ?? null,
                    ]
                );

                $po_list = DB::table('mr_purchase_order as po')
                    ->leftJoin('mr_order_bom_costing_booking as obm', 'po.mr_order_entry_order_id', 'obm.order_id')
                    ->where([['po.mr_order_entry_order_id', $pi['order_id']], ['po.clr_id', $pi['clr_id']], ['obm.mr_cat_item_id', $pi['mr_cat_item_id']]])
                    ->when(isset($pi['article_id']) && !empty($pi['article_id']), function ($q) use ($pi) {
                        $q->where('obm.mr_article_id', $pi['article_id']);
                    })
                    ->select('po.po_id', DB::raw("(REPLACE(FORMAT(po.po_qty * obm.consumption,2),',','')) as qty"))
                    ->get();

                foreach ($pi['rolls'] as $roll) {
                    $fabric_roll = InspectionFabric::find($roll['id']);
                    if(empty($fabric_roll->shade) && empty($fabric_roll->shrinkage_group))
                    {
                        if($fabric_roll->after_clr_group_id)
                        {
                            $fabric_roll->update(collect($roll)->only([
                                "stl_id", "order_id", "clr_id", "reference_clr_id", "clr_name", "reference_clr_code", "clr_group_id",
                                "clr_group_name", "clr_group_code", "sup_roll_no", "act_width", "inv_yds", "lot_no", "inv_width", "inv_mtr", "shade"
                            ])->merge(['gi_child_id' => $gi_details->id,'art_id' => $gi_details->art_id,
                             'result' => $request->send_status == 'inventory' ? 1 : NULL,
                              'binable' => $request->send_status == 'inventory' ? 1 : NULL])->all());
                        }else{
                            $fabric_roll->update(collect($roll)->only([
                                "stl_id", "order_id", "clr_id", "reference_clr_id", "clr_name", "reference_clr_code", "clr_group_id",
                                "clr_group_name", "clr_group_code", "sup_roll_no", "act_width", "inv_yds", "lot_no", "inv_width", "inv_mtr", "shade",
                                "after_clr_group_id","after_clr_group_name","after_clr_group_code"
                            ])->merge(['gi_child_id' => $gi_details->id,'art_id' => $gi_details->art_id,
                             'result' => $request->send_status == 'inventory' ? 1 : NULL,
                              'binable' => $request->send_status == 'inventory' ? 1 : NULL])->all());
                        }

                    }
                }

                if (!$po_list->isEmpty()) {
                    $po_roll_id = [];
                    foreach ($po_list as $pkey => $po) {
                        $po->inv_qty = 0;
                        $po->roll_ids = [];
                        $po_qty = $po->qty;
                        foreach ($pi['rolls'] as $roll) {
                            if(!in_array($roll['id'], $po_roll_id))
                            {
                                if (($pkey + 1) != count($po_list)) {
                                    if (($po_qty >= ($roll['inv_yds'] * 0.4)) && !in_array($roll['id'], $po_roll_id)) {
                                        $po_qty -= $roll['inv_yds'];
                                        $po_roll_id[] = $roll['id'];
                                        $po->inv_qty += $roll['inv_yds'];
                                        $po_data[] = [
                                            'gate_in_id' => $request->gi_id,
                                            'po_id' => $po->po_id,
                                            'st_inspection_fabric_id' => $roll['id'],
                                            'po_qty' => $po->qty,
                                            'roll_qty' => $roll['inv_yds'],
                                            'created_by' => auth()->user()->id,
                                            'created_at' => date('Y-m-d H:i:s')
                                        ];
                                    }
                                }else{
                                    $po_qty -= $roll['inv_yds'];
                                    $po_roll_id[] = $roll['id'];
                                    $po->inv_qty += $roll['inv_yds'];
                                    $po_data[] = [
                                        'gate_in_id' => $request->gi_id,
                                        'po_id' => $po->po_id,
                                        'st_inspection_fabric_id' => $roll['id'],
                                        'po_qty' => $po->qty,
                                        'roll_qty' => $roll['inv_yds'],
                                        'created_by' => auth()->user()->id,
                                        'created_at' => date('Y-m-d H:i:s')
                                    ];
                                }
                            }
                        }
                    }
                }
            }


            $gi_update = GateIn::find($request->gi_id)
            ->update(['package'=>$request->package,'pkg_uom_id'=>$request->pkg_uom_id,'package_status'=>2,
            'send_status'=>($request->send_status == 'inventory' ? 2 : 1),'receive_status'=>$receive_status]);

            if (count($po_data) > 0) {
                foreach ($po_data as $key => $value) {
                    DB::table('mbm_store_inventory.po_roll')->updateOrInsert([
                        'gate_in_id' => $request->gi_id,
                        'po_id' => $value['po_id'],
                        'st_inspection_fabric_id' => $value['st_inspection_fabric_id'],
                    ],$value);
                }
            }

            if($gi_update)
            {
                $data['type'] = 'success';
                $data['message'] = 'Data save successfully';
            }else{
                $data['message'] = 'Failed to save data!';
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function manual_package_data(int $gi_id)
    {
        $rolls_data = DB::table('mbm_store_inventory.st_inspection_fabric as sti')
            ->join('mbm_store_inventory.st_inspection_master as im', 'sti.inspection_id', 'im.id')
            ->leftJoin('mr_style as s', 'sti.stl_id', 's.stl_id')
            ->leftJoin('mr_order_entry as o', 'sti.order_id', 'o.order_id')
            ->where('im.gi_id', $gi_id)
            ->select('sti.*', 'im.gi_id', 's.stl_no','o.order_code',DB::raw("CONCAT(REPLACE(sti.clr_group_name,' ','_'),'_',sti.clr_group_code) as ref_code"),
            DB::raw("CONCAT(REPLACE(sti.clr_name,' ','_'),'_',sti.reference_clr_code) as clr_code"))
            ->orderBy('sti.id', 'asc')->get();
        $colors = collect([]);

        if (count($rolls_data) > 0) {
            $colors = collect($rolls_data)->groupBy('ref_code')->map(function ($q) {
                $clr_data                     = collect($q)->first();
                $color                        = (object)[];
                $color->gi_id                 = $clr_data->gi_id;
                $color->clr_id                = $clr_data->clr_group_id;
                $color->clr_name              = $clr_data->clr_group_name;
                $color->code                  = $clr_data->clr_group_code;
                $color->width                 = collect($q)->first()->cutable_witdh;
                $color->total_roll            = collect($q)->count();
                $color->total_roll_qty        = number_format(collect($q)->sum('inv_yds'), 2, '.', '');
                $color->total_roll_qty_mtr    = number_format(collect($q)->sum('inv_mtr'), 2, '.', '');
                $color->rolls = collect($q)->map(function ($r) {
                    $roll                   = (object)[];
                    $roll->id               = $r->id;
                    $roll->roll_no          = $r->roll_no;
                    $roll->cutable_width    = $r->cutable_witdh;
                    $roll->inv_width        = $r->inv_width;
                    $roll->act_width        = $r->act_width;
                    $roll->sup_roll_no      = $r->sup_roll_no;
                    $roll->inv_yds          = $r->inv_yds;
                    $roll->inv_mtr          = $r->inv_mtr;
                    $roll->lot_no           = $r->lot_no;
                    $roll->result           = $r->result ? $r->result : '';
                    $roll->stl_id           = $r->stl_id ?? NULL;
                    $roll->order_id         = $r->order_id ?? NULL;
                    $roll->clr_code         = $r->clr_code;
                    $roll->shade            = $r->shade;
                    $roll->shrinkage_group  = $r->shrinkage_group;
                    $roll->stl_no           = $r->stl_no;
                    $roll->order_code       = $r->order_code;
                    return $roll;
                })->values()->all();

                $colors = collect($q)->groupBy('clr_code')->map(function ($c,$clr_code) use ($color) {
                    $clr_data = collect($c)->first();
                    $clr_rolls = collect($color->rolls)->where('clr_code',$clr_code);
                    $clr = (object)[];
                    if(collect($clr_rolls)->whereNotNull('order_id')->count() > 0)
                    {
                        $clr->clr_id        = $clr_data->reference_clr_id;
                        $clr->clr_name      = $clr_data->clr_name;
                        $clr->code          = $clr_data->reference_clr_code;
                        $clr->receive_qty   = number_format(collect($clr_rolls)->whereNotNull('order_id')->sum('inv_yds'), 2, '.', '');
                        $clr->total_roll    = collect($clr_rolls)->whereNotNull('order_id')->count();
                        $clr->orders = collect($clr_rolls)->whereNotNull('order_id')->groupBy('order_id')->map(function ($s,$order_id) {
                            $order              = (object)[];
                            $order->order_id    = $order_id;
                            $order->receive_qty = number_format(collect($s)->sum('inv_yds'), 2, '.', '');
                            $order->total_roll  = collect($s)->count();
                            $order->rolls       = collect($s)->values();
                            $order->disable     = collect($s)->whereNotNull('shade')->whereNotNull('shrinkage_group')->count();
                            return $order;
                        })->values()->all();
                        $clr->disable = collect($clr->orders)->sum('disable');
                        $clr->row     = count($clr->orders);
                        return $clr;
                    }else{
                        return null;
                    }
                })->filter()->values()->all();
                if(collect($colors)->count() > 0){
                    $color->colors  = $colors;
                }else{
                    $color->colors[] = (Object)[
                        'clr_id' => '',
                        'clr_name' => '',
                        'code' => '',
                        'receive_qty' => '',
                        'total_roll' => '',
                        'orders' =>  [(object)[
                           'order_id' => '',
                           'receive_qty' => '',
                           'total_roll' => '',
                           'rolls' => [],
                           'disable' => 0
                        ]],
                        'disable' => 0,
                        'row' => 1
                    ];
                }
                return $color;
            })->values()->all();
        }
        // dd($colors);
        return response()->json($colors);
    }

    public function update_barcode_status(Request $request)
    {
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            if($request->has('rolls'))
            {
                DB::table('mbm_store_inventory.st_inspection_fabric')->whereIn('id', collect($request->rolls)->pluck('id')->all())->update(['barcode_status' => 1]);
            }else{
                if (isset($request->id)) {
                    DB::table('mbm_store_inventory.st_inspection_fabric')->where('id', $request->id)->update(['barcode_status' => 1]);
                }
            }

            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'update barcode status';
        } catch (\Exception $e) {
            DB::rollback();
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function store_grn_data(int $id)
    {
        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            $created_by = auth()->user()->id;
            $created_at = date('Y-m-d H:i:s');
            $default_coa = accountDefaultSettings();
            $gateIn = DB::table('mbm_store_inventory.gate_in as g')
            ->join('mr_supplier as s','g.mr_supplier_id','s.sup_id')
            ->selectRaw("g.id,g.challan_no,g.receiver_unit_id as unit_id,g.import_master_id,g.receive_date,g.package,g.pkg_uom_id, s.sup_name")
            ->where('g.id',$id)
            // ->where('g.grn_status','<>',1)
            ->first();

            if(!$gateIn)
            {
                $data['message'] = 'Challan not found';
                return response()->json($data);
            }

            $cost_center = $this->financeService->cost_center_by_unit_dept($gateIn->unit_id,62);//62=Store Department
            $item_data = [];
            $gate_in_grn_data = [];
            $exchangeRateId = null;
            if($gateIn->import_master_id)
            {
                $import_data = DB::table('mbmcomm.import_master as m')
                ->leftJoin('mbmcomm.btb_master as b','m.btb_master_id','b.id')
                ->leftJoin('mbmcomm.cm_bank_acceptance_imp as i','m.cm_bank_acpt_id','i.id')
                ->where('m.id',$gateIn->import_master_id)
                ->selectRaw("m.id,m.transp_doc_no1 as bl_no,b.lc_number,m.delivery,m.transp_doc_date as bl_date,m.acceptance_amount,i.acceptance_comm,m.btb_master_id,m.cm_bank_acpt_id")
                ->first();
                //Fetch Exchange Rate Data From Acceptance Journal
                $acceptanceJournal = Entry::with('exchangeRate')->where('subject_id',$import_data->cm_bank_acpt_id)->where('subject_type','git_bank_acceptane_imp')->orderBy('id')->first();
                $exchangeRateId   = $acceptanceJournal->exchange_rate_id;
                $exchangeRate = collect(json_decode($acceptanceJournal->exchangeRate->rates))->all()[2]->selling_rate;

                //Fetch PI Item Wise Data
                $import_child_pi = DB::table('mbmcomm.import_child as ic')
                ->join('mbmcomm.import_child_pi as icp','icp.import_child_id','ic.id')
                ->join('mr_cat_item as mci','icp.mr_cat_item_id','mci.id')
                ->join('cm_pi_details as cpd','icp.cm_pi_details_id','cpd.id')
                ->where('ic.import_id',$gateIn->import_master_id)
                ->where('icp.qty','>',0)
                ->select('icp.imp_value','icp.qty','icp.cm_pi_details_id','icp.mr_cat_item_id','cpd.order_id','cpd.mr_order_bom_costing_booking_id','cpd.bom_type',
                'icp.cm_pi_master_id','icp.mr_cat_item_mcat_id','mci.inventory_account_id','cpd.consumption',DB::raw("(CASE
                WHEN icp.mr_cat_item_mcat_id = 1 THEN 'cutting'
                WHEN icp.mr_cat_item_mcat_id = 2 THEN 'sewing'
                WHEN icp.mr_cat_item_mcat_id = 3 THEN 'finishing'
                WHEN icp.mr_cat_item_mcat_id = 4 THEN 'machine'
                WHEN icp.mr_cat_item_mcat_id = 5 THEN 'chemical'
                WHEN icp.mr_cat_item_mcat_id = 6 THEN 'stone' END) as issue_opr
                  "))
                ->get();

                $item_ids = $import_child_pi->pluck('mr_cat_item_id')->unique()->all();
                $pi_ids = $import_child_pi->pluck('cm_pi_master_id')->unique()->all();
                $cm_pi_size_details = [];
                if(in_array(167, $item_ids) || in_array(632, $item_ids))//167=Thread,632=D-CORE
                {
                    $cm_pi_size_details = $this->thread_details($pi_ids);
                }

                //Item Inventory Chart Of Account
                $inventory_acc_ids = $import_child_pi->pluck('inventory_account_id')->unique()->all();
                $inventory_coa = DB::table('pms.chart_of_accounts')->where('id',$inventory_acc_ids)->pluck('name','id')->toArray();

                //Fetch LC Charge Data

                $lc_charges = DB::table('mbmcomm.btb_child_pi as bcp')
                ->join('mbmcomm.btb_child as bc','bcp.btb_child_id','bc.id')
                ->whereIn('bcp.cm_pi_master_id',$pi_ids)
                ->where('bcp.btb_master_id',$import_data->btb_master_id)
                ->groupBy('bcp.btb_child_id')
                ->pluck('lc_charge','bcp.btb_child_id')
                ->toArray();

                $total_insurance_charge = DB::table('mbmcomm.btb_child_insurance')->whereIn('btb_child_id',array_keys($lc_charges))->sum('insurance_charge');//Total Insurance Charges For The Consignment
                $total_lc_charge = array_sum(array_values($lc_charges));//Total LC Charges For The Consignment
                $consignment_amount = $import_data->acceptance_amount??0;
                $acceptance_commission = $import_data->acceptance_comm??0;

                $items = $this->category_and_pi_details_wise_data($import_child_pi,$cm_pi_size_details);
                $debitSum = $creditSum=0;
                foreach ($items as $item) {
                    foreach ($item->pi_items as $pi_item) {
                        $pi_item_value = number_format($pi_item->value * $exchangeRate,2,'.','');
                        list($pi_lc_charge,$pi_insurance_charge,$pi_accpt_commission)  = [0,0,0];
                        if($consignment_amount > 0)
                        {
                            $pi_lc_charge = number_format(($total_lc_charge/$consignment_amount) * $pi_item_value,2,'.','');
                            $pi_insurance_charge = number_format(($total_insurance_charge/$consignment_amount) * $pi_item_value,2,'.','');
                            $pi_accpt_commission = number_format(($acceptance_commission/$consignment_amount) * $pi_item_value,2,'.','');
                        }

                        $pi_item_total_amount = number_format($pi_item_value + $pi_lc_charge + $pi_insurance_charge + $pi_accpt_commission,2,'.','');
                        $per_unit_price = number_format($pi_item_total_amount/$pi_item->qty,3,'.','');
                        $gate_in_grn_data[] = collect($pi_item)->merge([
                            'gi_id' => $id,
                            'amount_bdt' => $pi_item_total_amount,
                            'charges' => json_encode(compact('pi_item_value','pi_lc_charge','pi_insurance_charge','pi_accpt_commission')),
                            'consignment_value' => $consignment_amount,
                            'unit_price' => number_format($pi_item_total_amount/$pi_item->qty,3,'.',''),
                            'thread_per_gmt_price_bdt' => number_format($pi_item->thread_per_gmt_price_usd * $exchangeRate,3,'.',''),
                            'exc_rate' => $exchangeRate,
                            'consumption' => $pi_item->consumption,
                            'created_by' => $created_by,
                            'created_at' => $created_at,
                            ])->all();
                    }

                    $product_value = number_format($item->value * $exchangeRate,2,'.','');

                    $json_details = [];
                    $json_details[] = ['key'=> 'CHALLAN NO.','value'=> $gateIn->challan_no];
                    $json_details[] = ['key'=> 'B/L NO.','value'=> $import_data->bl_no];
                    $json_details[] = ['key'=> 'L/C NO.','value'=> $import_data->lc_number];
                    $provision_charge_items = [];

                    if($product_value > 0)
                    {
                        $json_details[] = ['key'=> 'PRODUCT VALUE','value'=> 'BDT '.$product_value];
                        array_push($provision_charge_items, [
                            'cost_centre_id' => $cost_center ? $cost_center->id : null,
                            'chart_of_account_id' => $default_coa['git_material_acc_id'],
                            'debit' => 0,
                            'credit' => $product_value,
                            'narration' => "GRN :: GIT Material Value Credit",
                            'type' => 'store_grn',
                            'source' => $import_data->id
                        ]);
                        $creditSum += $product_value;
                    }
                    $total_bank_charge = ($total_lc_charge ?? 0) + ($acceptance_commission ?? 0);
                    if($total_bank_charge > 0)
                    {
                        $json_details[] = ['key'=> 'L/C CHARGE','value'=> 'BDT '.$total_lc_charge ?? 0];
                        $json_details[] = ['key'=> 'ACCEPTANCE COMMISSION','value'=> 'BDT '.$acceptance_commission ?? 0];
                        array_push($provision_charge_items, [
                            'cost_centre_id' => $cost_center ? $cost_center->id : null,
                            'chart_of_account_id' => $default_coa['lc_com_cha_acc_id'],
                            'debit' => 0,
                            'credit' => $total_bank_charge,
                            'narration' => "GRN :: L/C Commission & Charges Credit",
                            'type' => 'store_grn',
                            'source' => $import_data->id
                        ]);
                        $creditSum += $total_bank_charge;
                    }
                    if($total_insurance_charge > 0)
                    {
                        $json_details[] = ['key'=> 'INSURANCE CHARGE','value'=> 'BDT '.$total_insurance_charge];
                        array_push($provision_charge_items, [
                            'cost_centre_id' => $cost_center ? $cost_center->id : null,
                            'chart_of_account_id' => $default_coa['git_ins_pre_acc_id'],
                            'debit' => 0,
                            'credit' => $total_insurance_charge,
                            'narration' => "GRN :: Insurance Premium (Import) Credit",
                            'type' => 'store_grn',
                            'source' => $import_data->id
                        ]);
                        $creditSum += $total_insurance_charge;
                    }


                    $total_amount =  $product_value + $total_bank_charge + $total_insurance_charge;

                    array_push($item_data, [
                        'cost_centre_id' => $cost_center ? $cost_center->id : null,
                        'chart_of_account_id' => $item->inventory_account_id,
                        'debit' => $total_amount,
                        'credit' => 0,
                        'narration' => 'GRN :: Inventory Debit',
                        'type' => 'store_grn',
                        'source' => $import_data->id
                    ]);
                    $debitSum += $total_amount;

                    $item_data = array_merge($item_data,$provision_charge_items);

                    $json_details[] =  ['key'=> 'TOTAL AMOUNT','value'=> $total_amount];
                    $json_details[] =  ['key'=> 'GRN','value'=> 'YES'];

                    $json_data = (object)[
                        'source_point' => 'GRN AT STORE',
                        'show_json_data' => 1,
                        'details' => $json_details,
                        'subject_id' => $id,
                        'subject_type' => 'grn_at_store',
                    ];
                }

                if(number_format($debitSum,2,'.','') != number_format($creditSum,2,'.',''))
                {
                    $data['message'] = 'Journal debit and credit mismatch';
                    return response()->json($data);
                }


            }else{
                $exchange_rate    = $this->financeService->current_exchange_rate('USD',$gateIn->receive_date);
                $exchangeRateId = $exchange_rate->id;
                $exchangeRate = $exchange_rate->selling_rate;
                $pi_ids = DB::table('mbm_store_inventory.direct_gate_in_child')->where('gate_in_id',$id)->distinct()->pluck('pi_id')->toArray();
                $pi_details = DB::table('cm_pi_details as cpd')
                 ->join('mr_cat_item as mci','cpd.mr_cat_item_id','mci.id')
                ->whereIn('cpd.pi_id',$pi_ids)
                ->selectRaw("SUM(cpd.pi_value) as imp_value,SUM(cpd.pi_qty) as qty,cpd.mr_cat_item_id,cpd.order_id,cpd.id as cm_pi_details_id,cpd.pi_id as cm_pi_master_id,
                cpd.mr_order_bom_costing_booking_id,cpd.bom_type,cpd.mr_cat_item_mcat_id,mci.inventory_account_id,cpd.consumption,(CASE
                WHEN cpd.mr_cat_item_mcat_id = 1 THEN 'cutting'
                WHEN cpd.mr_cat_item_mcat_id = 2 THEN 'sewing'
                WHEN cpd.mr_cat_item_mcat_id = 3 THEN 'finishing'
                WHEN cpd.mr_cat_item_mcat_id = 4 THEN 'machine'
                WHEN cpd.mr_cat_item_mcat_id = 5 THEN 'chemical'
                WHEN cpd.mr_cat_item_mcat_id = 6 THEN 'stone' END) as issue_opr")
                ->groupBy('cpd.mr_cat_item_id','cpd.mr_order_bom_costing_booking_id')
                ->get();

                $item_ids = $pi_details->pluck('mr_cat_item_id')->unique()->all();
                $cm_pi_size_details = [];
                if(in_array(167, $item_ids) || in_array(632, $item_ids))//167=Thread,632=D-CORE
                {
                    $cm_pi_size_details = $this->thread_details($pi_ids);
                }

                $inventory_acc_ids = $pi_details->pluck('inventory_account_id')->unique()->all();
                $inventory_coa = DB::table('pms.chart_of_accounts')->where('id',$inventory_acc_ids)->pluck('name','id')->toArray();

                $items = $this->category_and_pi_details_wise_data($pi_details,$cm_pi_size_details);

                foreach ($items as $item) {
                    $product_value = number_format($item->value * $exchangeRate,2,'.','');
                    foreach ($item->pi_items as $pi_item) {

                        $pi_item_value = number_format($pi_item->value * $exchangeRate,2,'.','');

                        list($pi_lc_charge,$pi_insurance_charge,$pi_accpt_commission)  = [0,0,0];

                        $pi_item_total_amount = number_format($pi_item_value + $pi_lc_charge + $pi_insurance_charge + $pi_accpt_commission,2,'.','');
                        $per_unit_price = number_format($pi_item_total_amount/$pi_item->qty,3,'.','');
                        $gate_in_grn_data[] = collect($pi_item)->merge([
                            'gi_id' => $id,
                            'amount_bdt' => $pi_item_total_amount,
                            'charges' => json_encode(compact('pi_item_value','pi_lc_charge','pi_insurance_charge','pi_accpt_commission')),
                            'consignment_value' => $product_value,
                            'unit_price' => number_format($pi_item_total_amount/$pi_item->qty,3,'.',''),
                            'thread_per_gmt_price_bdt' => number_format($pi_item->thread_per_gmt_price_usd * $exchangeRate,3,'.',''),
                            'exc_rate' => $exchangeRate,
                            'consumption' => $pi_item->consumption,
                            'created_by' => $created_by,
                            'created_at' => $created_at,
                            ])->all();
                    }

                    $json_details = [];
                    $json_details[] = ['key'=> 'CHALLAN NO.','value'=> $gateIn->challan_no];
                    $provision_charge_items = [];

                    if($product_value == 0)
                    {
                        $data['message'] = 'Journal debit and credit mismatch';
                        return response()->json($data);
                    }
                    $json_details[] = ['key'=> 'PRODUCT VALUE','value'=> 'BDT '.$product_value];
                    array_push($provision_charge_items, [
                        'cost_centre_id' => $cost_center ? $cost_center->id : null,
                        'chart_of_account_id' => $default_coa['git_material_acc_id'],
                        'debit' => 0,
                        'credit' => $product_value,
                        'narration' => "GRN :: GIT Material Value Credit",
                        'type' => 'store_grn',
                        'source' => $id
                    ]);
                    array_push($item_data, [
                        'cost_centre_id' => $cost_center ? $cost_center->id : null,
                        'chart_of_account_id' => $item->inventory_account_id,
                        'debit' => $product_value,
                        'credit' => 0,
                        'narration' => 'GRN :: Inventory Debit',
                        'type' => 'store_grn',
                        'source' => $id
                    ]);

                    $item_data = array_merge($item_data,$provision_charge_items);

                    $json_details[] =  ['key'=> 'TOTAL AMOUNT','value'=> $product_value];
                    $json_details[] =  ['key'=> 'GRN','value'=> 'YES'];

                    $json_data = (object)[
                        'source_point' => 'GRN AT STORE',
                        'show_json_data' => 1,
                        'details' => $json_details,
                        'subject_id' => $id,
                        'subject_type' => 'grn_at_store',
                    ];

                }
            }

            if(count($gate_in_grn_data) == 0)
            {
                $data['message'] = "GRN item data can't be empty";
                return response()->json($data);
            }

            GateInGrn::insert($gate_in_grn_data);
            // $result = $this->financeService->saveLedgerEntries(5, date($gateIn->receive_date,strtotime('Y-m-d H:i:s')), 1, '', 'GRN AT STORE', $item_data, $exchangeRateId, 0, 0, 0, ($cost_center ? $cost_center->company_id : 0), $json_data);
            if($result['success'] = true)
            {
                DB::table('mbm_store_inventory.gate_in')->where('id',$id)->update(['grn_status'=>1]);
                $bom_data = DB::table('mbm_store_inventory.gate_in_grn')->where('gi_id',$id)->selectRaw("(SUM(amount_bdt/qty) * IFNULL(consumption,0)) as price,mr_order_bom_costing_booking_id,issue_opr,thread_per_gmt_price_bdt")->groupBy('mr_order_bom_costing_booking_id')->get();

                foreach ($bom_data as $bom) {
                    DB::table('mr_order_bom_costing_booking')->where('id',$bom->mr_order_bom_costing_booking_id)->update(['issue_price' => $bom->thread_per_gmt_price_bdt > 0 ?  $bom->thread_per_gmt_price_bdt : $bom->price,'issue_opr' => $bom->issue_opr]);
                }
                $data['status'] = 'success';
                $data['message'] = 'GRN Data Saved Successfully';
            }else{
                $data['message'] = $result['message'];
            }
            // dd('ok');
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    private function thread_details($pi_ids)
    {
        $pi_details = DB::table('cm_pi_size_details as cps')
                    ->join('mr_tex_count as t','cps.tex_id','t.id')
                    ->whereIn('cps.cm_pi_master_id',$pi_ids)
                    ->where('cps.pi_unit_consumption','>',0)
                    ->selectRaw("cps.pi_unit_consumption,cps.pi_price,t.length,cps.cm_pi_details_id,cps.pi_qty,cps.pi_value,cps.clr_id")
                    ->orderBy('cps.id','asc')
                    ->get();

        $count_color = $pi_details->pluck('clr_id')->unique()->filter()->count();
        if($count_color > 0)
        {
            $first_clr_id = $pi_details->first()->clr_id;
            $pi_details = $pi_details->filter(fn($item) => $item->clr_id == $first_clr_id || empty($item->clr_id))->map(function($q){
                $q->per_garment_price = ($q->pi_unit_consumption * $q->pi_price)/$q->length;
                return $q;
            });
        }else{
            $pi_details = $pi_details->map(function($q){
                $q->per_garment_price = ($q->pi_unit_consumption * $q->pi_price)/$q->length;
                return $q;
            });
        }

        $pi_details = $pi_details->groupBy('cm_pi_details_id')->map(function($q){
                return [
                    'per_garment_price' => number_format($q->sum('per_garment_price'),2,'.',''),
                    'qty' => $q->sum('pi_qty'),
                    'value' => $q->sum('pi_value')
                ];
            });
        return $pi_details;
    }

    private function category_and_pi_details_wise_data($data,$cm_pi_size_details)
    {
        return collect($data)->groupBy('mr_cat_item_mcat_id')->map(function($q) use ($cm_pi_size_details){
                    $item = collect($q)->first();
                    return (object)[
                        'cm_pi_master_id' => $item->cm_pi_master_id,
                        'cm_pi_details_id' => $item->cm_pi_details_id,
                        'mr_cat_item_mcat_id' => $item->mr_cat_item_mcat_id,
                        'inventory_account_id' => $item->inventory_account_id,
                        'value' => number_format(collect($q)->sum('imp_value'),2,'.',''),
                        'pi_items' => collect($q)->groupBy('cm_pi_details_id')->map(function($p) use ($cm_pi_size_details){
                            $pitem = collect($p)->first();
                            return (object)[
                                'cm_pi_master_id'      => $pitem->cm_pi_master_id,
                                'cm_pi_details_id'     => $pitem->cm_pi_details_id,
                                'mr_cat_item_mcat_id'  => $pitem->mr_cat_item_mcat_id,
                                'inventory_account_id' => $pitem->inventory_account_id,
                                'mr_cat_item_id'       => $pitem->mr_cat_item_id,
                                "order_id"             => $pitem->order_id,
                                "mr_order_bom_costing_booking_id"=>$pitem->mr_order_bom_costing_booking_id,
                                "bom_type"=> $pitem->bom_type,
                                'qty' => isset($cm_pi_size_details[$pitem->cm_pi_details_id]) ? $cm_pi_size_details[$pitem->cm_pi_details_id]['qty'] : collect($p)->sum('qty'),
                                'value' => isset($cm_pi_size_details[$pitem->cm_pi_details_id]) ? $cm_pi_size_details[$pitem->cm_pi_details_id]['value'] : number_format(collect($p)->sum('imp_value'),2,'.',''),
                                'consumption' => $pitem->consumption,
                                'thread_per_gmt_price_usd' => isset($cm_pi_size_details[$pitem->cm_pi_details_id]) ? $cm_pi_size_details[$pitem->cm_pi_details_id]['per_garment_price'] : 0,
                                'issue_opr' => $pitem->issue_opr,
                            ];
                        })->values()
                    ];
                })->values();
    }

    public function color_list(Request $request)
    {
        $color_name  = isset($request->color_name) ? $request->color_name : '';
        $data = DB::table('mr_material_color')
        ->when($color_name,function($q) use ($color_name){
            $q->where('clr_name','LIKE',"%{$color_name}%");
        })
        ->where('status', 1)
        ->select('clr_id','clr_name')
        ->get();
        return response()->json($data);
    }

    public function export_head_cut($gi_id, $clr_id)
    {
        $rolls_data = DB::table('mbm_store_inventory.st_inspection_fabric as sti')
            ->join('mbm_store_inventory.st_inspection_master as im', 'sti.inspection_id', 'im.id')
            ->join('mbm_store_inventory.gate_in as gi', 'im.gi_id', 'gi.id')
            ->leftJoin('mbmcomm.import_master as imp', 'gi.import_master_id', 'imp.id')
            ->leftJoin('mbmcomm.btb_master as btb', 'imp.btb_master_id', 'btb.id')
            ->leftJoin('cm_file as fl', 'btb.file_id', 'fl.id')
            ->leftJoin('mr_supplier as sup', 'btb.mr_supplier_id', 'sup.sup_id')
            ->leftJoin('mr_style as s', 'sti.stl_id', 's.stl_id')
            ->leftJoin('mr_buyer as byr', 's.mr_buyer_b_id', 'byr.b_id')
            ->where('im.gi_id', $gi_id)
            ->where('clr_group_id', $clr_id)
            ->select('sti.*', 'im.gi_id', 'fl.file_no', 'byr.b_name', 'sup.sup_name', 'gi.inv_no', 'gi.package','gi.receive_date', 's.stl_no', DB::raw("CONCAT(REPLACE(sti.clr_group_name,' ','_'),'_',sti.clr_group_code) as ref_code"))
            ->orderBy('sti.id', 'asc')->get();
        $filename = 'Head_cut';
        $filename .= $rolls_data->first()->package;
        $filename .= '.xlsx';
        return Excel::download(new HeadCut($rolls_data), $filename);
    }
}
