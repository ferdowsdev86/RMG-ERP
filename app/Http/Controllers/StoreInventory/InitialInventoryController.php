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
use App\Models\StoreInventory\StStocks;
use App\Models\PmsModels\Accounts\Entry;
use App\Models\StoreInventory\GateInGrn;
use App\Services\Finance\FinanceService;
use App\Models\Commercial\ImportCfCharge;
use App\Models\StoreInventory\StInventory;
use App\Exceptions\UserDisplayableException;
use App\Models\StoreInventory\GateInDetails;
use App\Models\PmsModels\Accounts\ExchangeRate;
use App\Models\StoreInventory\InspectionFabric;
use App\Models\StoreInventory\InspectionMaster;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Models\StoreInventory\StAccessoriesDetail;
use App\Models\StoreInventory\AccessoriesInspection;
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
    private const STORE_DB = 'mbm_store_inventory';
    private $items = [];
    private $suppliers = [];
    private $styles = [];
    private $orders = [];
    private const COLUMNS = [
        ['key' => 'po_id', 'value' => 'PO No.'],
        ['key' => 'cnt_id', 'value' => 'Country'],
        ['key' => 'clr_id', 'value' => 'Color'],
        ['key' => 'art_id', 'value' => 'Article'],
        ['key' => 'tape_id', 'value' => 'Tape Color'],
        ['key' => 'size_id', 'value' => 'Size'],
        ['key' => 'size_name', 'value' => 'Waist'],
        ['key' => 'size_length', 'value' => 'Measurement'],
        ['key' => 'shade_id', 'value' => 'Shade'],
        ['key' => 'brand', 'value' => 'Brand'],
        ['key' => 'tex_id', 'value' => 'Tex'],
    ];


    public function __construct(CommonService $commService,FinanceService $financeService)
    {
        $this->commService = $commService;
        $this->financeService = $financeService;
    }

    public function index()
    {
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
            $data['units'] = DB::table('hr_unit')->whereIn('hr_unit_id',[1,2,3])->selectRaw('hr_unit_id,hr_unit_name,hr_unit_short_name')->get()->keyBy('hr_unit_id');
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
                        'gi.bin_status',
                        'gi.packing_status',
                        'gi.receive_date',
                        'gi.grn_status',
                        'gi.mr_buyer_b_id',
                        'b.b_name',
                        'b.b_shortname',
                    )
                    ->leftJoin('mbmcomm.import_master AS im', 'im.id', 'gi.import_master_id')
                    ->leftJoin('mr_buyer as b', 'gi.mr_buyer_b_id', 'b.b_id')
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
                                        case 'unit':
                                            $q->where('gi.receiver_unit_id', 'like', "%$value%");
                                            break;
                                        case 'packing_status':
                                            $q->where('gi.packing_status', $value);
                                            break;
                                        case 'bin_status':
                                            $q->where('gi.bin_status', $value);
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

    // public function getPoList(Request $request)
    // {
    //     dd($request->all());
    // }

    public function store(Request $request)
    {
        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            $userId   = auth()->user()->id;
            $date     = date('Y-m-d H:i:s');
            $gateIn   = GateIn::findOrFail($request->id);
            $gateIn->update([
                'package'     => $request->package,
                'pkg_uom_id'     => $request->pkg_uom_id,
                'packing_status' => $request->packing_status,
                'updated_by'     => $userId
            ]);
            $pi_data = $request->pi_data;
            $accesoriesDetails = [];
            if(count($pi_data) > 0)
            {
                GateInDetails::where('gate_in_id',$gateIn->id)->delete();
                StAccessoriesDetail::where('gate_in_id',$gateIn->id)->delete();
                $prefix = date('ym') . $gateIn->id;
                $counter = 0;
                foreach ($pi_data as $pi_key => $pi) {
                    foreach ($pi['pi_details'] as $details_key => $pi_details) {
                        $piQty = collect($pi_details['size_details'])->sum('pi_qty');
                        $reciveQty = collect($pi_details['size_details'])->sum('receive_qty');
                        if($reciveQty > 0)
                        {
                            $gateInDetails = GateInDetails::create([
                                'gate_in_id' => $gateIn->id, 
                                'import_child_pi_id' => isset($pi_details['import_child_pi_id']) ?  $pi_details['import_child_pi_id'] : null, 
                                'cm_pi_details_id' => $pi_details['pi_details_id'], 
                                'clr_id' => $pi_details['clr_id'] == 0 ? null : $pi_details['clr_id'],  
                                'import_child_pi_qty' => isset($pi_details['import_child_pi_qty']) ?  $pi_details['import_child_pi_qty'] : null, 
                                'pi_uom_id' => $pi_details['uom_id'] == 0 ? null : $pi_details['uom_id'], 
                                'pi_qty' => $piQty, 
                                'receive_qty' => $reciveQty, 
                                'mr_cat_item_id' => $pi_details['mr_cat_item_id'], 
                                'order_id' => $pi_details['order_id'],  
                                'art_id' => isset($pi_details['art_id']) ?  ($pi_details['art_id'] == 0 ? null : $pi_details['art_id']) : null, 
                                'import_master_id' => isset($pi_details['import_master_id']) ?  $pi_details['import_master_id'] : null, 
                                'import_child_details_id' => isset($pi_details['import_child_details_id']) ?  $pi_details['import_child_details_id'] : null, 
                                'pi_id' => $pi['pi_id'], 
                                'depends_on' => $pi_details['depends_on'], 
                                'garment_qty' => $pi_details['garment_qty'], 
                                'consumption' => $pi_details['consumption'], 
                                'stl_id' => $pi_details['stl_id'], 
                                'mr_order_bom_costing_booking_id' => $pi_details['bom_id'], 
                                'bom_type' => $pi_details['bom_type'], 
                                'bin_id' => $pi_details['bin_id'],
                                'po_source' => $pi_details['po_source'], 
                                'clr_source' => $pi_details['clr_source'], 
                                'unit_id' => $gateIn->unit_id,
                                'receiver_unit_id' => $gateIn->receiver_unit_id,
                            ]);
                            if($gateInDetails)
                            {
                                $poIds = collect($pi_details['size_details'])->pluck('po_id')->unique()->values()->toArray();
                                $orderStyleByPo = DB::table("mr_purchase_order as p")
                                    ->select('o.order_id', 's.stl_id', 'p.po_id')
                                    ->leftJoin('mr_order_entry as o', 'o.order_id', 'p.mr_order_entry_order_id')
                                    ->leftJoin('mr_style as s', 's.stl_id', 'o.mr_style_stl_id')
                                    ->where('p.po_id', $poIds)->get()->keyBy('po_id');

                                foreach ($pi_details['size_details'] as $sd_key => $value) {
                                   
                                    if(($value['receive_qty'] ?? 0) > 0)
                                    {
                                        $counter++;
                                        $code = $prefix . str_pad($counter, 10 - strlen($prefix), '0', STR_PAD_LEFT);
                                        $accesoriesDetails[] = [
                                            'gate_in_id'=> $gateIn->id, 
                                            'gate_in_details_id' => $gateInDetails->id, 
                                            'cm_pi_details_id' => $pi_details['pi_details_id'], 
                                            'type' => 2, 
                                            'cnt_id' => isset($value['cnt_id']) && (empty($value['cnt_id']) || $value['cnt_id'] == 0) ? null : $value['cnt_id'], 
                                            'clr_id' => $value['clr_id'] == 0 ? null : $value['clr_id'], 
                                            'pi_uom_id' => $value['uom_id'] ?? $pi_details['uom_id'], 
                                            'qty' => $value['pi_qty'], 
                                            'size' => $value['size_name'], 
                                            'receive_qty' => $value['receive_qty'], 
                                            'mr_cat_item_id' => $pi_details['mr_cat_item_id'],
                                            'art_id' => isset($value['art_id']) ? ($value['art_id'] == 0 ? null : $value['art_id']) : null, 
                                            'order_id' => $orderStyleByPo[$value['po_id']]->order_id ?? $pi_details['order_id'],  
                                            'gi_order_id' => $pi_details['order_id'],  
                                            'tape_id'=> $value['tape_id'], 
                                            'shade_id'=> $value['shade_id'],  
                                            'tex_id'=> $value['tex_id'],  
                                            'barcode' => $code, 
                                            'created_at' => $date,
                                            'cm_pi_size_details_id' => $value['pi_size_details_id'], 
                                            'cm_pi_zipper_details_id' => $value['pi_zipper_details_id'], 
                                            'size_length' => $value['size_length'],
                                            'brand' => $value['brand'] == 0 ? null : $value['brand'], 
                                            'depends_on' => $pi_details['depends_on'], 
                                            'garments_qty' => $value['garment_qty'], 
                                            'import_child_pi_id' => isset($pi_details['import_child_pi_id']) ?  $pi_details['import_child_pi_id'] : null, 
                                            'import_child_details_id'=> isset($pi_details['import_child_details_id']) ?  $pi_details['import_child_details_id'] : null, 
                                            'consumption' => $value['consumption'], 
                                            'stl_id' => $orderStyleByPo[$value['po_id']]->stl_id ?? $pi_details['stl_id'], 
                                            'po_id' => $value['po_id'] == 0 ? null : $value['po_id'], 
                                            'size_id' => $value['size_id'] == 0 ? null :  $value['size_id'], 
                                            'unit_id' => $gateIn->receiver_unit_id,
                                            'receiver_unit_id' => $gateIn->receiver_unit_id,
                                            'bin_id' => $pi_details['bin_id'],
                                        ];
                                    }
                                }
                                
                            }
                        }
                    }
                }
 
                if(count($accesoriesDetails) > 0)
                {
                    $result = StAccessoriesDetail::insert($accesoriesDetails);
                    $all_accesories_details  = DB::table(self::STORE_DB.'.st_accessories_details as sa')
                    ->join('mr_order_entry as o','sa.order_id','o.order_id')
                    ->join(self::STORE_DB.'.gate_in_details as gid','sa.gate_in_details_id','gid.id')
                    ->where('sa.gate_in_id',$gateIn->id)
                    ->selectRaw("sa.id,sa.gate_in_id, sa.gate_in_details_id, sa.cm_pi_details_id, sa.clr_id, sa.pi_uom_id as uom_id,
                    sa.size as size_name, sa.receive_qty, sa.mr_cat_item_id, sa.art_id, sa.order_id, sa.tape_id, sa.shade_id, sa.tex_id, 
                    sa.barcode, sa.size_length, sa.brand, sa.depends_on,gid.mr_order_bom_costing_booking_id as bom_id,sa.cnt_id,
                    sa.garments_qty, sa.consumption, sa.stl_id, sa.po_id, sa.size_id, sa.receiver_unit_id as unit_id, sa.gi_order_id, sa.bin_id,o.order_qty,
                    CONCAT(sa.order_id,'_',IFNULL(sa.garments_qty,0),'_',IFNULL(sa.consumption,0),'_',IFNULL(sa.art_id,0),'_',IFNULL(sa.po_id,0),'_',IFNULL(sa.cnt_id,0),'_',IFNULL(sa.clr_id,0),
                 '_',IFNULL(sa.size_id,0),'_',IFNULL(sa.tape_id,0),'_',IFNULL(sa.size,0),'_',IFNULL(sa.size_length,0),'_',IFNULL(sa.shade_id,0),'_',IFNULL(sa.tex_id,0),'_',IFNULL(sa.brand,0),'_',
                 IFNULL(sa.bin_id,0),'_',IFNULL(gid.mr_order_bom_costing_booking_id,0)) as group_key,
                 CONCAT(sa.gate_in_details_id,'_',IFNULL(sa.art_id,0),'_',IFNULL(sa.po_id,0),'_',IFNULL(sa.cnt_id,0),'_',IFNULL(sa.clr_id,0),
                 '_',IFNULL(sa.tape_id,0),'_',IFNULL(sa.shade_id,0),'_',IFNULL(gid.mr_order_bom_costing_booking_id,0)) as inspection_summary_key
                    ")->get();
                    if($all_accesories_details->contains(fn($row) => $row->bin_id > 0))
                    {
                        $gateIn->update(['packing_status' => 2,'bin_status' => 2]);
                        $this->inventory_and_stock_update($all_accesories_details,$gateIn,$userId,$date);
                    }
                    if($result)
                    {
                        $data['status']  = 'success';
                        $data['message'] = 'Data has been saved successfully';
                    }else{
                        DB::rollBack();
                        $data['message'] = 'Failed to save data';
                    }
                }
            }else{
                $data['message'] = 'No PI records found';
            }
            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function update(Request $request, int $id)
    {
        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            $userId   = auth()->user()->id;
            $date     = date('Y-m-d H:i:s');
            $gateIn   = GateIn::findOrFail($id);
            $gateIn->update([
                'package'     => $request->package,
                'pkg_uom_id'     => $request->pkg_uom_id,
                'packing_status' => $gateIn->bin_status == 2 ? 2 : $request->packing_status,
                'updated_by'     => $userId
            ]);
           
            $old_details_id = GateInDetails::where('gate_in_id',$gateIn->id)->pluck('id')->toArray();
            $accesories_details_data = StAccessoriesDetail::where('gate_in_id',$gateIn->id)->select('id','barcode')->orderBy('id','asc')->get();
            $old_acc_details_id = $accesories_details_data ->pluck('id')->toArray();
            $pi_data = $request->pi_data;
            $accesoriesDetails = [];
            if(count($pi_data) > 0)
            {
                
                if(!$accesories_details_data->isEmpty())
                {
                    $prefix = $accesories_details_data->last()->barcode;
                }else{
                    $prefix = date('ym') . $gateIn->id;
                    $prefix = $prefix.str_pad(1, 10 - strlen($prefix), '0', STR_PAD_LEFT);
                }
    
                foreach ($pi_data as $pi_key => $pi) {
                    foreach ($pi['pi_details'] as $details_key => $pi_details) {
                        $piQty = collect($pi_details['size_details'])->sum('pi_qty');
                        $reciveQty = collect($pi_details['size_details'])->sum('receive_qty');
                        if($reciveQty > 0)
                        {
                            $gateInDetails = GateInDetails::updateOrCreate([
                                'gate_in_id' => $gateIn->id, 
                                'pi_id' => $pi['pi_id'],
                                'cm_pi_details_id' => $pi_details['pi_details_id'], 
                                'mr_cat_item_id' => $pi_details['mr_cat_item_id'], 
                                'order_id' => $pi_details['order_id'],  
                                'mr_order_bom_costing_booking_id' => $pi_details['bom_id'], 
                            ],[
                                'gate_in_id' => $gateIn->id, 
                                'import_child_pi_id' => isset($pi_details['import_child_pi_id']) ?  $pi_details['import_child_pi_id'] : null, 
                                'cm_pi_details_id' => $pi_details['pi_details_id'], 
                                'clr_id' => $pi_details['clr_id'] == 0 ? null : $pi_details['clr_id'],  
                                'import_child_pi_qty' => isset($pi_details['import_child_pi_qty']) ?  $pi_details['import_child_pi_qty'] : null, 
                                'pi_uom_id' => $pi_details['uom_id'] == 0 ? null : $pi_details['uom_id'], 
                                'pi_qty' => $piQty, 
                                'receive_qty' => $reciveQty, 
                                'mr_cat_item_id' => $pi_details['mr_cat_item_id'], 
                                'order_id' => $pi_details['order_id'],  
                                'art_id' => $pi_details['art_id'] == 0 ? null : $pi_details['art_id'], 
                                'import_master_id' => isset($pi_details['import_master_id']) ?  $pi_details['import_master_id'] : null, 
                                'import_child_details_id' => isset($pi_details['import_child_details_id']) ?  $pi_details['import_child_details_id'] : null, 
                                'pi_id' => $pi['pi_id'], 
                                'depends_on' => $pi_details['depends_on'], 
                                'garment_qty' => $pi_details['garment_qty'], 
                                'consumption' => $pi_details['consumption'], 
                                'stl_id' => $pi_details['stl_id'], 
                                'mr_order_bom_costing_booking_id' => $pi_details['bom_id'], 
                                'bom_type' => $pi_details['bom_type'], 
                                'bin_id' => $pi_details['bin_id'], 
                                'po_source' => $pi_details['po_source'], 
                                'clr_source' => $pi_details['clr_source'], 
                                'unit_id' => $gateIn->unit_id,
                                'receiver_unit_id' => $gateIn->receiver_unit_id,
                            ]);
                            if($gateInDetails)
                            {
                                foreach ($pi_details['size_details'] as $sd_key => $value) {
                                    if(($value['receive_qty'] ?? 0) > 0)
                                    {
                                        if(isset($value['id']) && !empty($value['id']))
                                        {
                                            StAccessoriesDetail::findOrFail($value['id'])->update([
                                                'gate_in_details_id' => $gateInDetails->id, 
                                                'cm_pi_details_id' => $pi_details['pi_details_id'], 
                                                'type' => 2, 
                                                'clr_id' => $value['clr_id'] == 0 ? null : $value['clr_id'], 
                                                'cnt_id' => $value['cnt_id'] == 0 ? null : $value['cnt_id'], 
                                                'pi_uom_id' => $value['uom_id'] ?? $pi_details['uom_id'], 
                                                'qty' => $value['pi_qty'], 
                                                'size' => $value['size_name'], 
                                                'receive_qty' => $value['receive_qty'], 
                                                'mr_cat_item_id' => $pi_details['mr_cat_item_id'],
                                                'art_id' => $value['art_id'] == 0 ? null : $value['art_id'], 
                                                'order_id' => $pi_details['order_id'],  
                                                'gi_order_id' => $pi_details['order_id'],  
                                                'tape_id'=> $value['tape_id'], 
                                                'shade_id'=> $value['shade_id'],  
                                                'tex_id'=> $value['tex_id'],  
                                                'created_at' => $date,
                                                'cm_pi_size_details_id' => $value['pi_size_details_id'], 
                                                'cm_pi_zipper_details_id' => $value['pi_zipper_details_id'], 
                                                'size_length' => $value['size_length'],
                                                'brand' => $value['brand'] == 0 ? null : $value['brand'], 
                                                'depends_on' => $pi_details['depends_on'], 
                                                'garments_qty' => $value['garment_qty'], 
                                                'import_child_pi_id' => isset($pi_details['import_child_pi_id']) ?  $pi_details['import_child_pi_id'] : null, 
                                                'import_child_details_id'=> isset($pi_details['import_child_details_id']) ?  $pi_details['import_child_details_id'] : null, 
                                                'consumption' => $value['consumption'], 
                                                'stl_id' => $pi_details['stl_id'], 
                                                'po_id'  => $value['po_id'] == 0 ? null : $value['po_id'], 
                                                'size_id' => $value['size_id'] == 0 ? null :  $value['size_id'], 
                                                'bin_id' => $pi_details['bin_id'], 
                                            ]);
                                        }else{
                                            $prefix++;
                                            $code = $prefix;
                                            $accesoriesDetails[] = [
                                                'gate_in_id'=> $gateIn->id, 
                                                'gate_in_details_id' => $gateInDetails->id, 
                                                'cm_pi_details_id' => $pi_details['pi_details_id'], 
                                                'type' => 2, 
                                                'clr_id' => $value['clr_id'] == 0 ? null : $value['clr_id'], 
                                                'cnt_id' => $value['cnt_id'] == 0 ? null : $value['cnt_id'], 
                                                'pi_uom_id' => $value['uom_id'] ?? $pi_details['uom_id'], 
                                                'qty' => $value['pi_qty'], 
                                                'size' => $value['size_name'], 
                                                'receive_qty' => $value['receive_qty'], 
                                                'mr_cat_item_id' => $pi_details['mr_cat_item_id'],
                                                'art_id' => $value['art_id'] == 0 ? null : $value['art_id'], 
                                                'order_id' => $pi_details['order_id'],  
                                                'gi_order_id' => $pi_details['order_id'],  
                                                'tape_id'=> $value['tape_id'], 
                                                'shade_id'=> $value['shade_id'],  
                                                'tex_id'=> $value['tex_id'],  
                                                'barcode' => $code, 
                                                'created_at' => $date,
                                                'cm_pi_size_details_id' => $value['pi_size_details_id'], 
                                                'cm_pi_zipper_details_id' => $value['pi_zipper_details_id'], 
                                                'size_length' => $value['size_length'],
                                                'brand' => $value['brand'] == 0 ? null : $value['brand'], 
                                                'depends_on' => $pi_details['depends_on'], 
                                                'garments_qty' => $value['garment_qty'], 
                                                'import_child_pi_id' => isset($pi_details['import_child_pi_id']) ?  $pi_details['import_child_pi_id'] : null, 
                                                'import_child_details_id'=> isset($pi_details['import_child_details_id']) ?  $pi_details['import_child_details_id'] : null, 
                                                'consumption' => $value['consumption'], 
                                                'stl_id' => $pi_details['stl_id'], 
                                                'po_id'  => $value['po_id'] == 0 ? null : $value['po_id'], 
                                                'size_id' => $value['size_id'] == 0 ? null :  $value['size_id'], 
                                                'unit_id' => $gateIn->receiver_unit_id,
                                                'receiver_unit_id' => $gateIn->receiver_unit_id,
                                                'bin_id' => $pi_details['bin_id'], 
                                            ];
                                        }
                                        
                                    }
                                }
                                
                            }
                        }
                    }
                }

                $result = StAccessoriesDetail::insert($accesoriesDetails);
                $all_accesories_details  = DB::table(self::STORE_DB.'.st_accessories_details as sa')
                ->join('mr_order_entry as o','sa.order_id','o.order_id')
                ->join(self::STORE_DB.'.gate_in_details as gid','sa.gate_in_details_id','gid.id')
                ->where('sa.gate_in_id',$gateIn->id)
                ->selectRaw("sa.id,sa.gate_in_id, sa.gate_in_details_id, sa.cm_pi_details_id, sa.clr_id, sa.pi_uom_id as uom_id,
                 sa.size as size_name, sa.receive_qty, sa.mr_cat_item_id, sa.art_id, sa.order_id, sa.tape_id, sa.shade_id, sa.tex_id, 
                 sa.barcode, sa.size_length, sa.brand, sa.depends_on,gid.mr_order_bom_costing_booking_id as bom_id,sa.cnt_id,
                 sa.garments_qty, sa.consumption, sa.stl_id, sa.po_id, sa.size_id, sa.receiver_unit_id as unit_id, sa.gi_order_id, sa.bin_id,o.order_qty,
                  CONCAT(sa.order_id,'_',IFNULL(sa.garments_qty,0),'_',IFNULL(sa.consumption,0),'_',IFNULL(sa.art_id,0),'_',IFNULL(sa.po_id,0),'_',IFNULL(sa.cnt_id,0),'_',IFNULL(sa.clr_id,0),
                 '_',IFNULL(sa.size_id,0),'_',IFNULL(sa.tape_id,0),'_',IFNULL(sa.size,0),'_',IFNULL(sa.size_length,0),'_',IFNULL(sa.shade_id,0),'_',IFNULL(sa.tex_id,0),'_',IFNULL(sa.brand,0),'_',
                 IFNULL(sa.bin_id,0),'_',IFNULL(gid.mr_order_bom_costing_booking_id,0)) as group_key,
                 CONCAT(sa.gate_in_details_id,'_',IFNULL(sa.art_id,0),'_',IFNULL(sa.po_id,0),'_',IFNULL(sa.cnt_id,0),'_',IFNULL(sa.clr_id,0),
                 '_',IFNULL(sa.tape_id,0),'_',IFNULL(sa.shade_id,0),'_',IFNULL(gid.mr_order_bom_costing_booking_id,0)) as inspection_summary_key
                 ")->get();
                $new_details_id           = GateInDetails::where('gate_in_id',$gateIn->id)->pluck('id')->toArray();
                $new_acc_details_id       = $all_accesories_details->pluck('id')->toArray();
                $remove_details_id        = array_diff($old_details_id,$new_details_id);
                $remove_acc_details_id    = array_diff($old_acc_details_id,$new_acc_details_id);
                if(count($remove_acc_details_id) > 0)
                {
                    StAccessoriesDetail::whereIn('id',$remove_acc_details_id)->delete();
                }
                if(count($remove_details_id) > 0)
                {
                    GateInDetails::whereIn('id',$remove_details_id)->delete();
                    StAccessoriesDetail::whereIn('gate_in_details_id',$remove_details_id)->delete();
                }
                if($all_accesories_details->contains(fn($row) => $row->bin_id > 0))
                {
                   $gateIn->update(['packing_status' => 2,'bin_status' => 2]);
                   $this->inventory_and_stock_update($all_accesories_details,$gateIn,$userId,$date);
                }
                $data['status']  = 'success';
                $data['message'] = 'Data has been saved successfully';

                
            }else{
                $data['message'] = 'No PI records found';
            }
           
            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    protected function inventory_and_stock_update($accessories,$gateIn,$userId,$date)
    {
        
        $prefix = date('ym') . $gateIn->id;
        $bins = DB::table(self::STORE_DB.'.st_bin')->pluck('warehouse_id','id')->toArray();
        $inspectionMaster = InspectionMaster::updateOrCreate(['gi_id' => $gateIn->id],[
            'gi_id' => $gateIn->id,
            'type' => 2, //Accessories
            'gi_type' => 2, 
            'unit_id' => $gateIn->unit_id,
            'receiver_unit_id' => $gateIn->receiver_unit_id,
        ]);
        $gateInDetails = GateInDetails::where('gate_in_id',$gateIn->id)->select('id','gate_in_id','receive_qty')->get();
        $st_accessories_inspection = [];
        foreach($gateInDetails as $key => $value)
        {
            $code = $prefix . str_pad($key+1, 10 - strlen($prefix), '0', STR_PAD_LEFT);
            $accInspection = AccessoriesInspection::create([
                'acc_code' => $code,
                'inspection_id' => $inspectionMaster->id,
                'gi_child_id' => $value->id,
                'received_qty' => $value->receive_qty
            ]);

            $st_accessories_inspection[$value->id] = $accInspection->id;
        }
        $acc_ins_sum_key = 0;
        $acc_inspection_summary = $accessories->groupBy('inspection_summary_key')->map(function($q) use (&$acc_ins_sum_key,$prefix,$gateIn,$inspectionMaster,$st_accessories_inspection){
            $data = $q->first();
            $acc_ins_sum_key++;
            $code = $prefix . str_pad($acc_ins_sum_key, 10 - strlen($prefix), '0', STR_PAD_LEFT);
            return [
                'acc_code' => $code,
                'inspection_id' => $inspectionMaster->id,
                'st_acc_inspection_id' => $st_accessories_inspection[$data->gate_in_details_id] ?? null,
                'gate_in_id' => $gateIn->id,
                'gi_child_id' => $data->gate_in_details_id,
                'stl_id' => $data->stl_id,
                'order_id' => $data->order_id,
                'mr_cat_item_id' => $data->mr_cat_item_id,
                'clr_id' => $data->clr_id,
                'art_id' => $data->art_id,
                'cnt_id' => $data->cnt_id,
                'tape_id' => $data->tape_id,
                'shade_id' => $data->shade_id,
                'po_id' => $data->po_id,
                'unit_id' => $gateIn->receiver_unit_id,
                'receiver_unit_id' => $gateIn->receiver_unit_id,
                'received_qty' => $q->sum('receive_qty')
            ];
        })->values()->toArray();
        AccessoriesInspectionSummary::insert($acc_inspection_summary);
        $stInventoryData = [];
       
        foreach ($accessories as $key => $value) {
            $stInventoryData[] = [
                'ware_house_id' => $bins[$value->bin_id], 
                'bin_id' => $value->bin_id, 
                'gate_in_id' => $value->gate_in_id, 
                'clr_id' => $value->clr_id, 
                'sup_id' => $gateIn->mr_supplier_id, 
                'style_id' => $value->stl_id, 
                'buyer_id' => $gateIn->mr_buyer_b_id, 
                'challan_no' => $gateIn->challan_no, 
                'order_id' => $value->order_id, 
                'item_id' => $value->mr_cat_item_id, 
                'uom_id' => $value->uom_id, 
                'qty' => $value->receive_qty, 
                'remaining_qty' => $value->receive_qty, 
                'depends_on' => $value->depends_on,
                'tape_id' => $value->tape_id, 
                'size_length' => $value->size_length, 
                'acc_code' => $value->barcode, 
                'shade_id' => $value->shade_id, 
                'tex_id' => $value->tex_id, 
                'size_id' => $value->size_id, 
                'gate_in_details_id' => $value->gate_in_details_id, 
                'pi_details_id' => $value->cm_pi_details_id, 
                'created_at' => $date, 
                'created_by' => $userId, 
                'art_id' => $value->art_id, 
                'unit_id' => $value->unit_id, 
                'roll_stage' => 1, 
                'po_id' => $value->po_id, 
                'thread_brand' => $value->brand,
                'size_name' => $value->size_name,
                'cnt_id' => $value->cnt_id,
                'bom_id' => $value->bom_id,
                'item_inspection_id' => $st_accessories_inspection[$value->gate_in_details_id] ?? null,
                'inspection_id' => $inspectionMaster->id,
                'inspection_type' => 'Accessories'
            ];
        }
        $stInventory = StInventory::insert($stInventoryData);
        
        $stockData = $accessories->groupBy('group_key')->map(function($q){
            $data = $q->first();
            $qty = $q->sum('receive_qty');
            $groupKey = implode('-', [
                                $data->order_id ?? 0,
                                $data->garments_qty ?? 0,
                                $data->consumption ?? 0,
                                $data->art_id ?? 0,
                                $data->po_id ?? 0,
                                $data->cnt_id ?? 0,
                                $data->clr_id ?? 0,
                                $data->size_id ?? 0,
                                $data->tape_id ?? 0,
                                $data->size ?? 0,
                                $data->size_length ?? 0,
                                $data->shade_id ?? 0,
                                $data->thread_brand_id ?? 0,
                                $data->tex_id ?? 0,
                                $data->bom_id ?? 0,
                                $data->bin_id ?? 0,
                                $data->uom_id ?? 0,
                            ]);
            return [
                'group_key'     => $groupKey,
                'order_id' => $data->order_id, 
                'item_id' => $data->mr_cat_item_id, 
                'qty' => $qty, 
                'clr_id' => $data->clr_id, 
                'art_id' => $data->art_id, 
                'garment_qty' => $data->garments_qty, 
                'pi_consumption' => $data->consumption, 
                'uom_id' => $data->uom_id, 
                'item_type' => 2, 
                'size_length' => $data->size_length, 
                'shade_id' => $data->shade_id, 
                'thread_brand' => $data->brand, 
                'tex_id' => $data->tex_id, 
                'depends_on' => $data->depends_on, 
                'tape_id' => $data->tape_id, 
                'size_id' => $data->size_id, 
                'bin_id' => $data->bin_id, 
                'unit_id' => $data->unit_id, 
                'receive_qty' => $qty, 
                'order_qty'  => $data->order_qty, 
                'bom_id' => $data->bom_id, 
                'po_id' => $data->po_id, 
                'cnt_id'  => $data->cnt_id, 
                'size_name' => $data->size_name
            ];
        })->values();

        $groupKeys = $stockData->pluck('group_key')->toArray();

        $existingStocks = StStocks::select('*', DB::raw("
            CONCAT(
                order_id,'-',
                IFNULL(garment_qty,0),'-',
                IFNULL(pi_consumption,0),'-',
                IFNULL(art_id,0),'-',
                IFNULL(po_id,0),'-',
                IFNULL(cnt_id,0),'-',
                IFNULL(clr_id,0),'-',
                IFNULL(size_id,0),'-',
                IFNULL(tape_id,0),'-',
                IFNULL(size_name,0),'-',
                IFNULL(size_length,0),'-',
                IFNULL(shade_id,0),'-',
                IFNULL(thread_brand,0),'-',
                IFNULL(tex_id,0),'-',
                IFNULL(bom_id,0),'-',
                IFNULL(bin_id,0),'-',
                IFNULL(uom_id,0)
            ) as group_key
        "))
        ->whereIn(DB::raw("
            CONCAT(
                order_id,'-',
                IFNULL(garment_qty,0),'-',
                IFNULL(pi_consumption,0),'-',
                IFNULL(art_id,0),'-',
                IFNULL(po_id,0),'-',
                IFNULL(cnt_id,0),'-',
                IFNULL(clr_id,0),'-',
                IFNULL(size_id,0),'-',
                IFNULL(tape_id,0),'-',
                IFNULL(size_name,0),'-',
                IFNULL(size_length,0),'-',
                IFNULL(shade_id,0),'-',
                IFNULL(thread_brand,0),'-',
                IFNULL(tex_id,0),'-',
                IFNULL(bom_id,0),'-',
                IFNULL(bin_id,0),'-',
                IFNULL(uom_id,0)
            )
        "), $groupKeys)
        ->get()
        ->keyBy('group_key');

        // Update or insert
        $records = [];
        foreach ($stockData as $value) {
            $key = $value['group_key'];
            if (isset($existingStocks[$key])) {
                $stock = $existingStocks[$key];
                $stock->qty += $value['qty'];
                $stock->receive_qty += $value['receive_qty'];
                $stock->updated_by = $userId;
                $stock->save();
            } else {
                unset($value['group_key']);
                $stock = StStocks::create(array_merge($value, ['created_by' => $userId]));
                if($stock){
                    $records[] = $stock;
                }
            }
        }
    }


    public function get_pi_info(int $gate_id)
    {
        $gate_in = DB::table(self::STORE_DB.'.gate_in as g')
            ->join('mr_supplier as s','g.mr_supplier_id','s.sup_id')
            ->leftJoin('mbmcomm.import_master as m','g.import_master_id','m.id')
            ->selectRaw("g.id,g.gate_in_code,g.challan_no,g.receiver_unit_id as unit_id,
            g.import_master_id,g.receive_date,g.package,g.pkg_uom_id,g.mr_supplier_id, s.sup_name,m.inv_no,
            m.transp_doc_no1 as bl_no,g.packing_status,g.bin_status")
            ->where('g.id',$gate_id)
            ->first();
        $articles = DB::table('mr_article')->where('mr_supplier_sup_id',$gate_in->mr_supplier_id)->select('id','art_name as name')->get();
        $bins = DB::table(self::STORE_DB.'.st_bin as b')->join(self::STORE_DB.'.st_warehouse as w','b.warehouse_id','w.id')->selectRaw("b.id,CONCAT(b.name,' (',w.name,')') as name")->get();
        $pi_data = [];
        if($gate_in->packing_status != 0)
        {
            $pi_data = $this->store_received_pi_data($gate_id);
        }else{
            if($gate_in->import_master_id)
            {
                $pi_data = $this->foreign_pi_data($gate_in->import_master_id);
                $this->suppliers[] = $gate_in->mr_supplier_id;  
            }else{
                $pi_data = $this->local_pi_data($gate_id);
            }
        }

        list($shades, $texes, $brands, $tape_colors) = [[],[],[],[]];
        // if(collect($this->items)->intersect(['Thread', 'D-CORE'])->isNotEmpty())
        // {
            $shades = DB::table('mr_supplier_shades')->whereIn('supplier_id',$this->suppliers)->selectRaw('id,shade_name as name')->get();
            $texes = DB::table('mr_tex_count')->whereIn('supplier_id',$this->suppliers)->selectRaw("id,CONCAT(tex_name,' (',length,'M)', tex_type) as name")->get();
            $brands = DB::table('mr_thread_brand')->select('id','name')->get();
        // }
        // if(collect($this->items)->intersect(['Zipper','Hidden Zipper','Draw Cord','Drawcord'])->isNotEmpty())
        // {
            $tape_colors = DB::table("mr_tape_color")->whereIn('supplier_id',$this->suppliers)->selectRaw('id,tape_color as name')->get();
        // }
        $styles = DB::table('mr_style')->whereIn('stl_id',$this->styles)->pluck('stl_no','stl_id')->toArray();

        $po             = DB::table('mr_purchase_order')->whereIn('mr_order_entry_order_id',$this->orders)->selectRaw('po_id,po_no,clr_id,mr_order_entry_order_id as order_id')->get();
        $poColors       = $po->pluck('clr_id')->toArray();
        $styleColors    = DB::table('mr_style_color')->whereIn('stl_id',$this->styles)->pluck('clr_id')->toArray();
        $color_ids      = array_unique(array_merge($poColors,$styleColors));
        $colors         = DB::table('mr_material_color')->whereIn('clr_id',$color_ids)->selectRaw("clr_id as id,
        (CASE WHEN clr_addt_name IS NOT NULL THEN CONCAT(clr_name,' (',clr_addt_name,')') ELSE clr_name END) as name")->get()->toArray();
        $order_po       = $po->groupBy('order_id')->toArray();
        $poSizeIds      = DB::table("mr_po_size_qty")->whereIn('po_id',$po->pluck('po_id')->toArray())->pluck('mr_product_size_id')->toArray();
        $styleSizeids   = DB::table('mr_stl_size_group as ssg')
        ->join('mr_product_size as ps','ssg.mr_product_size_group_id','ps.mr_product_size_group_id')
        ->whereIn('ssg.mr_style_stl_id',$this->styles)
        ->pluck('ps.id')->toArray();
        $size_ids       = array_unique(array_merge($poSizeIds,$styleSizeids));
        $sizes          = DB::table('mr_product_size')->whereIn('id',$size_ids)->selectRaw("id,mr_product_pallete_name as name")->get();
        $countries = DB::table('mr_country')->select('cnt_id as id','cnt_name as name')->get();
        $uoms = collect(uom_by_id())->map(function($q){
            return (Object)[
                'id' => (int) $q->id,
                'name' => $q->measurement_short_name
            ];
        })->values();
        $all_colors = collect(unique_material_color_by_id())->filter(function ($q) {
            return !empty($q->clr_name);
        })->unique('clr_name')->map(function($q){
            return ['id'=>$q->clr_id,'name'=>$q->clr_combine_name];
        })->values()->toArray();
        return response()->json(compact('gate_in','pi_data','shades','texes','brands','tape_colors','colors','order_po','sizes','countries','uoms','articles','bins','styles','all_colors'));
    }

    public function store_received_pi_data(int $gate_id)
    {
        $pi_data = DB::table(self::STORE_DB.'.gate_in_details as gid')
        ->join('cm_pi_master as pi','gid.pi_id','pi.id')
        ->join('cm_pi_details as cpd','gid.cm_pi_details_id','cpd.id')
        ->join('mr_order_entry as o','o.order_id','gid.order_id')
        ->join('mr_cat_item as i','i.id','gid.mr_cat_item_id')
        ->where('gid.gate_in_id',$gate_id)
        ->selectRaw("gid.id as gi_details_id,pi.id as pi_id,pi.pi_no,pi.total_pi_qty,cpd.id as pi_details_id,gid.order_id,gid.mr_order_bom_costing_booking_id as bom_id,o.order_code,gid.stl_id,
        gid.mr_cat_item_id,gid.clr_id,gid.art_id,null as size_id,gid.pi_uom_id as uom_id,gid.pi_qty,gid.bom_type,gid.depends_on,i.item_name,gid.clr_source,gid.po_source,
        CONCAT_WS('_',gid.order_id,gid.mr_cat_item_id) as order_item,pi.mr_supplier_sup_id as sup_id,gid.receive_qty,gid.garment_qty,gid.consumption,gid.bin_id")
        ->get();

        $gi_details_id = $pi_data->pluck('gi_details_id')->unique()->toArray();
        $this->items = $pi_data->pluck('item_name')->unique()->filter()->toArray();
        $this->suppliers = $pi_data->pluck('sup_id')->unique()->filter()->toArray();
        $this->styles = $pi_data->pluck('stl_id')->unique()->filter()->toArray();
        $this->orders = $pi_data->pluck('order_id')->unique()->filter()->toArray();

        $pi_size_and_zipper_details = DB::table(self::STORE_DB.'.st_accessories_details')
        ->whereIn('gate_in_details_id',$gi_details_id)
        ->selectRaw("id, gate_in_id, gate_in_details_id, cm_pi_details_id as pi_details_id,
            clr_id, pi_uom_id as uom_id, qty as pi_qty, size as size_name, receive_qty, 
            mr_cat_item_id, art_id, order_id, tape_id, shade_id,
            tex_id,cm_pi_size_details_id as pi_size_details_id, 
            cm_pi_zipper_details_id as pi_zipper_details_id,
            size_length, brand, depends_on, 
            garments_qty as garment_qty, import_child_pi_id,
            import_child_details_id, consumption,
            stl_id, po_id, size_id, unit_id, receiver_unit_id, gi_order_id,bin_id,cnt_id")
        ->orderBy('id','asc')
        ->get()->groupBy('gate_in_details_id')->toArray();

        $pi_data = $pi_data->groupBy('pi_id')->map(function($q,$pi_id) use ($pi_size_and_zipper_details){
            $pi_data = $q->first();
            $pi['pi_id'] = $pi_id;
            $pi['pi_no'] = $pi_data->pi_no;
            $pi['sup_id'] = $pi_data->sup_id;
            $pi['expand'] = true;
            $pi['pi_details'] = $q->groupBy('gi_details_id')->map(function($o,$gi_details_id) use ($pi_id,$pi_size_and_zipper_details){
                $order_item = $o->first();
                $sizeDetails = $pi_size_and_zipper_details[$gi_details_id] ?? [];
                if (empty($sizeDetails)) {
                    $sizeDetails = [[
                        'pi_size_details_id' => null,
                        'pi_id' => $pi_id,
                        'pi_details_id' => $order_item->pi_details_id,
                        'po_id' => null,
                        'clr_id' => $order_item->clr_id,
                        'size_id' => $order_item->size_id,
                        'garment_qty' => $order_item->garment_qty,
                        'consumption' => $order_item->consumption,
                        'shade_id' => null,
                        'tex_id' => null,
                        'brand' => null,
                        'pi_qty' => $order_item->pi_qty,
                        'art_id' => $order_item->art_id,
                        'receive_qty' => null,
                        'pi_zipper_details_id' => null,
                        'tape_id' => null,
                        'size_length' => null,
                        'actual_size_name' => null,
                        'teeth_color' => null,
                        'puller_color' => null,
                        'cnt_id' => null,
                        'size_name' => null,
                        'uom_id' => in_array($order_item->item_name,['Thread', 'D-CORE']) ? 8 : (int) $order_item->uom_id,
                    ]];
                }
                $sizeDetailsCollection = collect($sizeDetails);
                $visibilityConditions = [
                    'po_id' => $sizeDetailsCollection->where('po_id', '>', 0)->count() > 0,
                    'cnt_id' => $sizeDetailsCollection->where('cnt_id', '>', 0)->count() > 0,
                    'clr_id' => $sizeDetailsCollection->where('clr_id', '>', 0)->count() > 0,
                    'art_id' => $sizeDetailsCollection->where('art_id', '>', 0)->count() > 0,
                    'tape_id' => $sizeDetailsCollection->where('tape_id', '>', 0)->count() > 0,
                    'size_id' => $sizeDetailsCollection->where('size_id', '>', 0)->count() > 0,
                    'size_name' => $sizeDetailsCollection->where('size_name', '>', 0)->count() > 0,
                    'size_length' => $sizeDetailsCollection->where('size_length', '>', 0)->count() > 0,
                    'shade_id' => $sizeDetailsCollection->where('shade_id', '>', 0)->count() > 0,
                    'brand' => $sizeDetailsCollection->where('brand', '>', 0)->count() > 0,
                    'tex_id' => $sizeDetailsCollection->where('tex_id', '>', 0)->count() > 0,
                ];

                $poList = DB::table('mr_purchase_order as p')
                    ->leftJoin('mr_order_entry as o', 'o.order_id', 'p.mr_order_entry_order_id')
                    ->leftJoin('mr_buyer as b', 'b.b_id', 'o.mr_buyer_b_id')
                    ->whereIn('p.po_id', collect($sizeDetails)->pluck('po_id')->unique()->filter()->toArray())
                    ->where('p.export_qty', 0)
                    ->select('p.po_id as value', 'p.po_no as label')->get();

                return [
                    'gi_details_id' => $gi_details_id,
                    'pi_details_id' => $order_item->pi_details_id,
                    'order_id' => $order_item->order_id,
                    'stl_id' => $order_item->stl_id,
                    'bom_id' => $order_item->bom_id,
                    'mr_cat_item_id' => $order_item->mr_cat_item_id,
                    'order_code' => $order_item->order_code,
                    'item_name' => $order_item->item_name,
                    'clr_id' => $order_item->clr_id,
                    'art_id' => $order_item->art_id,
                    'size_id' => $order_item->size_id,
                    'bom_type' => $order_item->bom_type,
                    'garment_qty' => $order_item->garment_qty,
                    'consumption' => $order_item->consumption,
                    'cnt_id' => null,
                    'po_id' => null,
                    'depends_on' => $order_item->depends_on,
                    'pi_qty' => $order_item->pi_qty,
                    'uom_id' => in_array($order_item->item_name,['Thread', 'D-CORE']) ? 8 : (int) $order_item->uom_id,
                    'receive_qty' => $order_item->receive_qty,
                    'bin_id' => $order_item->bin_id,
                    'po_list' => $poList,
                    'po_source' => (int) $order_item->po_source,
                    'clr_source' => (int) $order_item->clr_source,
                    'size_details' => $sizeDetails,
                    'columns' => array_map(function ($column) use ($visibilityConditions) {
                        return [
                            'key' => $column['key'],
                            'value' => $column['value'],
                            'visible' => $visibilityConditions[$column['key']] ?? false,
                        ];
                    }, self::COLUMNS),
                ];
            })->values()->toArray();
            return $pi;
        })->values()->toArray();
        // dd($pi_data);
        return $pi_data;

    }

    public function local_pi_data(int $gate_id)
    {
        $pi_ids = DB::table(self::STORE_DB.'.direct_gate_in_child')->where('gate_in_id',$gate_id)->pluck('pi_id')->toArray();
           
        $pi_data = DB::table('cm_pi_master as pi')
        ->join('cm_pi_details as cpd','cpd.pi_id','pi.id')
        ->join('mr_order_entry as o','o.order_id','cpd.order_id')
        ->join('mr_cat_item as i','i.id','cpd.mr_cat_item_id')
        ->whereIn('pi.id',$pi_ids)
        ->selectRaw("pi.id as pi_id,pi.pi_no,pi.total_pi_qty,cpd.id as pi_details_id,cpd.order_id,cpd.mr_order_bom_costing_booking_id as bom_id,o.order_code,o.mr_style_stl_id,
        cpd.mr_cat_item_id,cpd.clr_id,cpd.art_id,cpd.size as size_id,cpd.uom,cpd.pi_qty,cpd.bom_type,cpd.depends_on,i.item_name,
        CONCAT_WS('_',cpd.order_id,cpd.mr_cat_item_id) as order_item,pi.mr_supplier_sup_id as sup_id,null as receive_qty,cpd.garments_qty as garment_qty,cpd.consumption")
        ->get();

        $pi_details_id = $pi_data->pluck('pi_details_id')->unique()->toArray();
        $this->items = $pi_data->pluck('item_name')->unique()->filter()->toArray();
        $this->suppliers = $pi_data->pluck('sup_id')->unique()->filter()->toArray();
        $this->styles = $pi_data->pluck('mr_style_stl_id')->unique()->filter()->toArray();
        $this->orders = $pi_data->pluck('order_id')->unique()->filter()->toArray();

        $pi_size_data = DB::table('cm_pi_size_details as cpsd')
        ->whereIn('cpsd.cm_pi_details_id',$pi_details_id)
        ->selectRaw("cpsd.id as pi_size_details_id,cpsd.cm_pi_master_id as pi_id,cpsd.cm_pi_details_id as pi_details_id,cpsd.po_id,cpsd.clr_id,
        cpsd.size_id,cpsd.shade_id,cpsd.tex_id,cpsd.brand,cpsd.pi_qty,null as receive_qty, null as pi_zipper_details_id,null as tape_id,null as size_length,
        null as actual_size_name,null as teeth_color,null as puller_color,cpsd.country_id as cnt_id,null as size_name,null as uom_id,cpsd.garment_qty,null as art_id,
        cpsd.pi_unit_consumption as consumption")
        ->where('cpsd.pi_qty','>',0)
        ->orderBy('cpsd.id','asc')
        ->get();
        
        $pi_zipper_data = DB::table('cm_pi_zipper_details as cpsd')
        ->whereIn('cpsd.cm_pi_details_id',$pi_details_id)
        ->selectRaw("cpsd.id as pi_zipper_details_id,cpsd.cm_pi_master_id as pi_id,cpsd.cm_pi_details_id as pi_details_id,cpsd.po_id,cpsd.clr_id,
        cpsd.pi_qty,cpsd.size_name,cpsd.tape_id,cpsd.size_length,cpsd.mr_product_size_name as actual_size_name,cpsd.mr_product_size_id as size_id,
        cpsd.teeth_color,cpsd.puller_color,null as receive_qty,null as shade_id,null as tex_id,null as brand,null as pi_size_details_id,null as cnt_id,null as art_id,
        cpsd.size_name,null as uom_id,cpsd.qty as garment_qty,cpsd.pi_unit_consumption as consumption")
        ->where('cpsd.pi_qty','>',0)
        ->orderBy('cpsd.id','asc')
        ->get();
        
        $pi_size_and_zipper_details = collect($pi_size_data)->merge($pi_zipper_data)->groupBy('pi_details_id')->toArray();
     
        $pi_data = $pi_data->groupBy('pi_id')->map(function($q,$pi_id) use ($pi_size_and_zipper_details){
            $pi_data = $q->first();
            $pi['pi_id'] = $pi_id;
            $pi['pi_no'] = $pi_data->pi_no;
            $pi['sup_id'] = $pi_data->sup_id;
            $pi['expand'] = true;
            $pi['pi_details'] = $q->groupBy('pi_details_id')->map(function($o,$pi_details_id) use ($pi_id,$pi_size_and_zipper_details){
                $order_item = $o->first();
                $details_qty = $o->sum('pi_qty');
                $sizeDetails = collect($pi_size_and_zipper_details[$pi_details_id] ?? [])->map(function($d) use ($order_item){
                    $d->art_id = $order_item->art_id;
                    return $d;
                })->toArray() ?? [];
                if (empty($sizeDetails)) {
                    $sizeDetails = [[
                        'pi_size_details_id' => null,
                        'pi_id' => $pi_id,
                        'pi_details_id' => $pi_details_id,
                        'po_id' => null,
                        'clr_id' => $order_item->clr_id,
                        'size_id' => $order_item->size_id,
                        'art_id' => $order_item->art_id,
                        'garment_qty' => $order_item->garment_qty,
                        'consumption' => $order_item->consumption,
                        'shade_id' => null,
                        'tex_id' => null,
                        'brand' => null,
                        'pi_qty' => $details_qty,
                        'receive_qty' => null,
                        'pi_zipper_details_id' => null,
                        'tape_id' => null,
                        'size_length' => null,
                        'actual_size_name' => null,
                        'teeth_color' => null,
                        'puller_color' => null,
                        'cnt_id' => null,
                        'size_name' => null,
                        'uom_id' => in_array($order_item->item_name,['Thread', 'D-CORE']) ? 8 : (in_array($order_item->item_name,['Zipper', 'Hidden Zipper','Drawcord','Draw Cord']) ? 7 : (int) $order_item->uom),
                    ]];
                }

                // Precompute visibility conditions once
                $sizeDetailsCollection = collect($sizeDetails);
                $visibilityConditions = [
                    'po_id' => $sizeDetailsCollection->where('po_id', '>', 0)->count() > 0,
                    'cnt_id' => $sizeDetailsCollection->where('cnt_id', '>', 0)->count() > 0,
                    'clr_id' => $sizeDetailsCollection->where('clr_id', '>', 0)->count() > 0,
                    'art_id' => $sizeDetailsCollection->where('art_id', '>', 0)->count() > 0,
                    'tape_id' => $sizeDetailsCollection->where('tape_id', '>', 0)->count() > 0,
                    'size_id' => $sizeDetailsCollection->where('size_id', '>', 0)->count() > 0,
                    'size_name' => $sizeDetailsCollection->where('size_name', '>', 0)->count() > 0,
                    'size_length' => $sizeDetailsCollection->where('size_length', '>', 0)->count() > 0,
                    'shade_id' => $sizeDetailsCollection->where('shade_id', '>', 0)->count() > 0,
                    'brand' => $sizeDetailsCollection->where('brand', '>', 0)->count() > 0,
                    'tex_id' => $sizeDetailsCollection->where('tex_id', '>', 0)->count() > 0,
                ];
                return [
                    'pi_details_id' => $pi_details_id,
                    'order_id' => $order_item->order_id,
                    'stl_id' => $order_item->mr_style_stl_id,
                    'bom_id' => $order_item->bom_id,
                    'mr_cat_item_id' => $order_item->mr_cat_item_id,
                    'order_code' => $order_item->order_code,
                    'item_name' => $order_item->item_name,
                    'clr_id' => $order_item->clr_id,
                    'art_id' => $order_item->art_id,
                    'size_id' => $order_item->size_id,
                    'bom_type' => $order_item->bom_type,
                    'garment_qty' => $order_item->garment_qty,
                    'consumption' => $order_item->consumption,
                    'cnt_id' => null,
                    'po_id' => null,
                    'depends_on' => $order_item->depends_on,
                    'pi_qty' => $details_qty,
                    'uom_id' => in_array($order_item->item_name,['Thread', 'D-CORE']) ? 8 : (in_array($order_item->item_name,['Zipper', 'Hidden Zipper','Drawcord','Draw Cord']) ? 7 : (int) $order_item->uom),
                    'receive_qty' => 0,
                    'bin_id' => null,
                    'po_list' => [],
                    'po_source' => 1,
                    'clr_source' => 1,//1=PO Color,2=All Color
                    'size_details' => $sizeDetails,
                    'columns' => array_map(function ($column) use ($visibilityConditions) {
                        return [
                            'key' => $column['key'],
                            'value' => $column['value'],
                            'visible' => $visibilityConditions[$column['key']] ?? false,
                        ];
                    }, self::COLUMNS),
                ];
            })->values()->toArray();
            return $pi;
        })->values()->toArray();
        // dd($pi_data);
        return $pi_data;
    }

    public function foreign_pi_data(int $import_master_id)
    {
        $pi_data = DB::table('mbmcomm.import_child as ic')
        ->join('mbmcomm.import_child_pi as icp','icp.import_child_id','ic.id')
        ->join('cm_pi_master as pi','icp.cm_pi_master_id','pi.id')
        ->join('cm_pi_details as cpd','icp.cm_pi_details_id','cpd.id')
        ->join('mr_order_entry as o','o.order_id','cpd.order_id')
        ->join('mr_cat_item as i','i.id','cpd.mr_cat_item_id')
        ->where('ic.import_id',$import_master_id)
        ->selectRaw("icp.import_child_id,icp.id as import_child_pi_id,pi.pi_no,icp.cm_pi_master_id as pi_id,icp.cm_pi_details_id as pi_details_id,
        icp.cm_pi_size_details_id as pi_size_details_id,icp.cm_pi_zipper_details_id as pi_zipper_details_id,ic.total_qty as total_pi_qty,
        o.order_id,o.order_code,cpd.mr_order_bom_costing_booking_id as bom_id,o.mr_style_stl_id as stl_id,
        icp.mr_cat_item_id,icp.clr_id,cpd.art_id,icp.mr_product_size_id as size_id,
        icp.mr_product_size_name as size_name,icp.imp_uom as uom_id,icp.shade_id,icp.brand_id as brand,icp.tex_id,
        icp.tape_id,icp.size_length,icp.country_id as cnt_id,icp.depends_on,icp.qty as pi_qty,null as receive_qty,icp.garment_qty,
        icp.consumption,cpd.bom_type,i.item_name,null as po_id")
        ->get();

        $this->items = $pi_data->pluck('item_name')->unique()->filter()->toArray();
        $this->styles = $pi_data->pluck('stl_id')->unique()->filter()->toArray();
        $this->orders = $pi_data->pluck('order_id')->unique()->filter()->toArray();

        // $visibilityConditions = [
        //     'po_id' => $pi_data->where('po_id', '>', 0)->count() > 0,
        //     'cnt_id' => $pi_data->where('cnt_id', '>', 0)->count() > 0,
        //     'clr_id' => $pi_data->where('clr_id', '>', 0)->count() > 0,
        //     'art_id' => $pi_data->where('art_id', '>', 0)->count() > 0,
        //     'tape_id' => $pi_data->where('tape_id', '>', 0)->count() > 0,
        //     'size_id' => $pi_data->where('size_id', '>', 0)->count() > 0,
        //     'size_name' => $pi_data->where('size_name', '>', 0)->count() > 0,
        //     'size_length' => $pi_data->where('size_length', '>', 0)->count() > 0,
        //     'shade_id' => $pi_data->where('shade_id', '>', 0)->count() > 0,
        //     'brand' => $pi_data->where('brand', '>', 0)->count() > 0,
        //     'tex_id' => $pi_data->where('tex_id', '>', 0)->count() > 0,
        // ];

        $pi_data = $pi_data->groupBy('pi_id')->map(function($q,$pi_id){
            $pi_data = $q->first();
            $pi['pi_id'] = $pi_id;
            $pi['pi_no'] = $pi_data->pi_no;
            $pi['expand'] = true;
            $pi['pi_details'] = $q->groupBy('pi_details_id')->map(function($o,$pi_details_id) use ($pi_id){
                $order_item = $o->first();
                $details_qty = $o->sum('pi_qty');

                $sizeDetailsCollection = collect($o);
                $visibilityConditions = [
                    'po_id'       => $sizeDetailsCollection->where('po_id', '>', 0)->count() > 0,
                    'cnt_id'      => $sizeDetailsCollection->where('cnt_id', '>', 0)->count() > 0,
                    'clr_id'      => $sizeDetailsCollection->where('clr_id', '>', 0)->count() > 0,
                    'art_id'      => $sizeDetailsCollection->where('art_id', '>', 0)->count() > 0,
                    'tape_id'     => $sizeDetailsCollection->where('tape_id', '>', 0)->count() > 0,
                    'size_id'     => $sizeDetailsCollection->where('size_id', '>', 0)->count() > 0,
                    'size_name'   => $sizeDetailsCollection->where('size_name', '>', 0)->count() > 0,
                    'size_length' => $sizeDetailsCollection->where('size_length', '>', 0)->count() > 0,
                    'shade_id'    => $sizeDetailsCollection->where('shade_id', '>', 0)->count() > 0,
                    'brand'       => $sizeDetailsCollection->where('brand', '>', 0)->count() > 0,
                    'tex_id'      => $sizeDetailsCollection->where('tex_id', '>', 0)->count() > 0,
                ];
                return [
                    'pi_details_id' => $order_item->pi_details_id,
                    'import_child_id' => $order_item->import_child_id,
                    'import_child_details_id' => $order_item->import_child_pi_id,
                    'order_id' => $order_item->order_id,
                    'stl_id' => $order_item->stl_id,
                    'bom_id' => $order_item->bom_id,
                    'mr_cat_item_id' => $order_item->mr_cat_item_id,
                    'order_code' => $order_item->order_code,
                    'item_name' => $order_item->item_name,
                    'clr_id' => $order_item->clr_id,
                    'art_id' => $order_item->art_id,
                    'size_id' => $order_item->size_id,
                    'bom_type' => $order_item->bom_type,
                    'garment_qty' => $order_item->garment_qty,
                    'consumption' => $order_item->consumption,
                    'cnt_id' => null,
                    'po_id' => null,
                    'depends_on' => $order_item->depends_on,
                    'pi_qty' => $order_item->pi_qty,
                    'uom_id' => in_array($order_item->item_name,['Thread', 'D-CORE']) ? 8 : (in_array($order_item->item_name,['Zipper', 'Hidden Zipper','Drawcord','Draw Cord']) ? 7 : (int) $order_item->uom_id),
                    'receive_qty' => $order_item->receive_qty,
                    'bin_id' => null,
                    'po_list' => [],
                    'po_source' => 1,
                    'clr_source' => 1,//1=PO Color,2=All Color
                    'size_details' => collect($o)->values()->toArray(),
                    'columns' => array_map(function ($column) use ($visibilityConditions) {
                        return [
                            'key' => $column['key'],
                            'value' => $column['value'],
                            'visible' => $visibilityConditions[$column['key']] ?? false,
                        ];
                    }, self::COLUMNS),
                ];
            })->values()->toArray();
            return $pi;
        })->values()->toArray();
        return $pi_data;
    }

    public function returnToDraftStage(int $id)
    {
        $data['status'] = 'error';
        try {
            $gateIn = GateIn::findOrFail($id)->update(['packing_status'=>1]);
            if($gateIn)
            {
                $data['status'] = 'success';
                $data['message'] = 'Return to draft stage successfully';
            }else{
                $data['message'] = 'Failed to return draft stage';
            }
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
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


}
