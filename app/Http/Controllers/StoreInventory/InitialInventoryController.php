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

    private $style_ids      = [];
    private $order_ids      = [];
    private $supplier_id;
    private $buyer_id;
    private $unit_id;
    private $gate_in_id;
    private $import_master_id;
    private $ref_id;
    private $source;


    private const COLUMNS = [
        ['key' => 'po_id', 'value' => 'PO No.'],
        ['key' => 'art_id', 'value' => 'Article'],
        ['key' => 'cnt_id', 'value' => 'Country'],
        ['key' => 'clr_id', 'value' => 'Color'],
        ['key' => 'tape_id', 'value' => 'Tape Color'],
        ['key' => 'size_id', 'value' => 'Size'],
        ['key' => 'size_name', 'value' => 'Size Name'],
        ['key' => 'size_length', 'value' => 'Length'],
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
            // $data['colors'] = DB::table('mr_material_color')->where('status', 1)->get()->map(function ($color) {
            //     $color->label = $color->clr_name . ' | ' . $color->clr_addt_name;
            //     // $color->label = str_replace(' |  | ', ' | ', $color->label);
            //     $color->label = trim($color->label, ' | ');

            //     return $color;
            // });
            $data['colors'] = [];
            $data['received_by_gate_in_id'] = [];
            /*$data['received_by_gate_in_id'] = DB::table('mbm_store_inventory.st_inspection_fabric as sif')
                ->selectRaw('sim.gi_id, ROUND(SUM(sif.inv_yds), 2) as total_inv_yds')
                ->leftJoin('mbm_store_inventory.st_inspection_master as sim', 'sim.id', '=', 'sif.inspection_id')
                ->groupBy('sim.gi_id')
                ->pluck('total_inv_yds', 'gi_id');*/
            // $data['acc_received_by_gate_in_id'] = DB::table('mbm_store_inventory.st_accessories_details as sad')
            //     ->selectRaw('sad.gate_in_id, ROUND(SUM(sad.receive_qty), 2) as total_inv_yds')
            //     ->groupBy('sad.gate_in_id')
            //     ->pluck('total_inv_yds', 'gate_in_id');
            $data['acc_received_by_gate_in_id'] = [];
            $data['units'] = DB::table('hr_unit')->whereIn('hr_unit_id',[1,2,3])->selectRaw('hr_unit_id,hr_unit_name,hr_unit_short_name')->get()->keyBy('hr_unit_id');
            $data['back_to_draft'] = auth()->user()->hasAnyRole(['Super Admin', 'Developer','Store Pro User','Data Entry']) ? true : false;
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
                        'gi.inventory_qty','gi.challan_qty'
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
                'gi.width', 'gi.inventory_qty','gi.challan_qty'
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
                'gi.width', 'gi.inventory_qty','gi.challan_qty'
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
                'gi.width', 'gi.inventory_qty','gi.challan_qty'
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

    public function deleteAccItem(Request $request)
    {
        $lockedMsg = 'এই ডাটা ট্রান্সফার চালান করার কারণে লক হয়ে আছে, তাই এটি ডিলিট করা যাবে না।';
        $issuedMsg = 'এই ডাটা ইতোমধ্যে ইস্যু হয়েছে, তাই এটি ডিলিট করা যাবে না।';
        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            $gi_details = GateInDetails::findOrFail($request->gi_details_id);
            $accDetails = StAccessoriesDetail::where('gate_in_details_id',$request->gi_details_id)->select('id', 'barcode', 'lock_status')->get();
            if ($accDetails->where('lock_status', 1)->count() > 0) {
                DB::rollBack();

                return response()->json([
                    'status'  => 'error',
                    'message' => $lockedMsg,
                ]);
            }
            $stInv = StInventory::whereIn('acc_code', $accDetails->pluck('barcode')->toArray())
                ->where('gate_in_id', $gi_details->gate_in_id)
                ->select('id', 'issued_qty', 'lock_status')
                ->get();
            if($stInv->isNotEmpty())
            {
                if ($stInv->sum('issued_qty') > 0 || $stInv->where('lock_status', 1)->count() > 0) {
                    DB::rollBack();
                    return response()->json([
                        'status'  => 'error',
                        'message' => $stInv->sum('issued_qty') > 0 ? $issuedMsg : $lockedMsg,
                    ]);
                }
                StInventory::whereIn('id',$stInv->pluck('id')->toArray())->delete();
            }
            StAccessoriesDetail::where('gate_in_details_id',$request->gi_details_id)->delete();
            AccessoriesInspection::where('gi_child_id',$request->gi_details_id)->delete();
            AccessoriesInspectionSummary::where('gi_child_id',$request->gi_details_id)->delete();
            $gi_details->delete();
            DB::commit();
            return response()->json([
                'status'  => 'success',
                'message' => 'ডাটা সফলভাবে মুছে ফেলা হয়েছে।',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
           return response()->json([
                'status'  => 'error',
                'message' => $e->getMessage(),
            ]);
        }
        
    }
    public function deleteAccsSizeItem(Request $request)
    {
        $lockedMsg = 'এই ডাটা ট্রান্সফার চালান করার কারণে লক হয়ে আছে, তাই এটি ডিলিট করা যাবে না।';
        $issuedMsg = 'এই ডাটা ইতোমধ্যে ইস্যু হয়েছে, তাই এটি ডিলিট করা যাবে না।';

        DB::beginTransaction();

        try {
            $accDetails = StAccessoriesDetail::findOrFail($request->id);

            if ((int) $accDetails->lock_status === 1) {
                DB::rollBack();

                return response()->json([
                    'status'  => 'error',
                    'message' => $lockedMsg,
                ]);
            }

            $stInv = StInventory::where('acc_code', $accDetails->barcode)
                ->where('gate_in_id', $accDetails->gate_in_id)
                ->first();

            if ($stInv) {
                if ((float) ($stInv->issued_qty ?? 0) > 0 || (int) $stInv->lock_status === 1) {
                    DB::rollBack();

                    return response()->json([
                        'status'  => 'error',
                        'message' => (float) ($stInv->issued_qty ?? 0) > 0 ? $issuedMsg : $lockedMsg,
                    ]);
                }

                $stInv->delete();
            }

            $accDetails->delete();

            DB::commit();

            return response()->json([
                'status'  => 'success',
                'message' => 'ডাটা সফলভাবে মুছে ফেলা হয়েছে।',
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'status'  => 'error',
                'message' => $e->getMessage(),
            ]);
        }
    }
    private function generateBarcode($gate_id)
    {
        $ym = date('ym');
        $gateId = substr(str_pad($gate_id, 5, '0', STR_PAD_LEFT), -5);
        $increment = 1;
        $prefix = $ym . $gateId;
        $remainingLength = 13 - strlen($prefix);
        $incrementPart = str_pad($increment, $remainingLength, '0', STR_PAD_LEFT);
        $finalNumber = $prefix . $incrementPart;
        return $finalNumber;
    }

    public function store(Request $request)
    {
        // dd($request->all());
        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            $userId   = auth()->user()->id;
            $date     = date('Y-m-d H:i:s');
            $gateIn   = GateIn::findOrFail($request->id);
            if($gateIn->packing_status > 0){
                $data['message'] = "This challan packing entry has already been completed.";
                return;
            }
            $gateIn->update([
                'package'     => $request->package,
                'pkg_uom_id'     => $request->pkg_uom_id,
                'packing_status' => $request->packing_status,
                'challan_qty'    => $request->challan_qty,
                'updated_by'     => $userId
            ]);
            // dd($gateIn);
            $pi_data = collect($request->pi_data)->where('total_receive_qty','>',0)->pluck('data')->flatten(1)->where('total_receive_qty', '>', 0)->toArray();

            $accesoriesDetails = [];
            if(count($pi_data) > 0)
            {
                GateInDetails::where('gate_in_id',$gateIn->id)->delete();
                StAccessoriesDetail::where('gate_in_id',$gateIn->id)->delete();
                $acc_code = (int) $this->generateBarcode($gateIn->id);

                $counter = 0;
                foreach ($pi_data as $pi_key => $pi) {
                    $gateInDetails = GateInDetails::create(collect($pi)->only([
                        "import_child_id","import_child_details_id","pi_details_id",
                        "mr_cat_item_id", "art_id","consumption","depends_on",
                        "order_id","stl_id", "booking_master_id","booking_id","bin_id","po_source","clr_source"
                    ])->merge([
                        'gate_in_id' => $gateIn->id, 
                        'pi_uom_id' => $pi['uom'] > 0 ? $pi['uom'] : null, 
                        'pi_qty' => $pi['total_pi_qty'], 
                        'receive_qty' => $pi['total_receive_qty'], 
                        'garment_qty' => $pi['garments_qty'], 
                        'pi_id' => $pi['cm_pi_master_id'], 
                        'mr_order_bom_costing_booking_id' => $pi['bom_id'], 
                        'unit_id' => $gateIn->unit_id,
                        'receiver_unit_id' => $gateIn->receiver_unit_id,
                    ])->all());

                    if(!$gateInDetails)
                    {   
                        $data['message'] = "Failed to save details data of order no ". $pi['order_code']." and item is ".$pi['item_name'];
                         return response()->json($data);
                    }
                  
                    $poIds = collect($pi['size_details'])->pluck('po_id')->unique()->filter()->values()->toArray();
                    $orderStyleByPo = DB::table("mr_purchase_order as p")
                        ->select('o.order_id', 's.stl_id', 'p.po_id')
                        ->leftJoin('mr_order_entry as o', 'o.order_id', 'p.mr_order_entry_order_id')
                        ->leftJoin('mr_style as s', 's.stl_id', 'o.mr_style_stl_id')
                        ->where('p.po_id', $poIds)->get()->keyBy('po_id');
          
                    
                    foreach ($pi['size_details'] as $sd_key => $value) {
                        if($value['receive_qty'] > 0)
                        {
                            if(in_array($pi['mr_cat_item_id'],[167,632]))//38=Sewing Thread,167=Thread,632=D-CORE
                            {
                                if(empty($value['clr_id'] ) || empty($value['shade_id']) || empty($value['tex_id']) || empty($value['brand']))
                                {
                                    $data['message'] = "SThread and D-CORE item color, shade, tex and brand is mandatory";
                                     return response()->json($data);
                                }
                            }
                            if(in_array($pi['mr_cat_item_id'],[26,586]))//26=Zipper,586=Hidden Zipper
                            {
                                if(empty($value['clr_id'] ) || empty($value['tape_id']) || empty($value['size_length']))
                                {
                                    $data['message'] = "Zipper and Hidden Zipper item color, tape color and size length is mandatory";
                                     return response()->json($data);
                                }
                            }

                            $accesoriesDetails[] = [
                                'gate_in_id'=> $gateIn->id, 
                                'gate_in_details_id' => $gateInDetails->id, 
                                'type' => 2, 
                                'pi_uom_id' => $pi['uom'], 
                                'qty' => $value['pi_qty'],
                                'receive_qty' => $value['receive_qty'], 
                                'mr_cat_item_id' => $pi['mr_cat_item_id'],
                                'art_id' =>  $value['art_id']  > 0 ? $value['art_id'] :  ($pi['art_id'] > 0 ? $pi['art_id']  : null), 
                                'stl_id' => $orderStyleByPo[$value['po_id']]->stl_id ?? $pi['stl_id'], 
                                'order_id' => $orderStyleByPo[$value['po_id']]->order_id ?? $pi['order_id'],  
                                'gi_order_id' => $pi['order_id'],  
                                'po_id' => $value['po_id'] > 0 ? $value['po_id'] : null, 
                                'cnt_id' => $value['cnt_id'] > 0 ? $value['cnt_id'] : null, 
                                'clr_id' => $value['clr_id'] > 0 ? $value['clr_id'] : null, 
                                'size_id' => $value['size_id'] > 0 ?  $value['size_id'] : null, 
                                'size' => $value['size_name'], 
                                'size_length' => $value['size_length'],
                                'tape_id'=> $value['tape_id'], 
                                'shade_id'=> $value['shade_id'],  
                                'tex_id'=> $value['tex_id'],  
                                'brand' => $value['brand'] > 0 ? $value['brand'] : null, 
                                'barcode' => $acc_code, 
                                'depends_on' => $pi['depends_on'], 
                                'garments_qty' => $value['garments_qty'], 
                                'consumption' => $value['consumption'], 
                                'unit_id' => $gateIn->receiver_unit_id,
                                'receiver_unit_id' => $gateIn->receiver_unit_id,
                                'bin_id' => $pi['bin_id'],
                                'booking_details_id' => isset($value['booking_details_id']) ? $value['booking_details_id'] : null, 
                                'booking_zipper_details_id' => isset($value['booking_zipper_details_id']) ? $value['booking_zipper_details_id'] : null, 
                                'cm_pi_size_details_id' => isset($value['pi_size_details_id']) ? $value['pi_size_details_id'] : null, 
                                'cm_pi_zipper_details_id' => isset($value['pi_zipper_details_id']) ? $value['pi_zipper_details_id'] : null, 
                                'import_child_pi_id' => isset($value['import_child_pi_id']) ?  $value['import_child_pi_id'] : null, 
                                'import_child_details_id'=> isset($value['import_child_item_details_id']) ?  $value['import_child_item_details_id'] : null, 
                                'created_at' => $date,
                            ];
                            $acc_code++;
                        }
                    }
                }

                if(count($accesoriesDetails) > 0)
                {
                    $result = StAccessoriesDetail::insert($accesoriesDetails);

                    $all_accesories_details  = $this->all_accessories_details($gateIn->id);
                    if($all_accesories_details->contains(fn($row) => $row->bin_id > 0))
                    {
                        $gateIn->update(['packing_status' => 2,'bin_status' => 2,'inventory_qty' => $all_accesories_details->sum('receive_qty')]);
                        $inventory = $this->inventory_and_stock_update($all_accesories_details,$gateIn,$userId,$date);
                        if($inventory['status'] == false)
                        {
                            DB::rollBack();
                            $data['message'] = $inventory['message'];
                            return response()->json($data);
                        }
                    }else{
                        $gateIn->update(['inventory_qty' => $all_accesories_details->sum('receive_qty')]);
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
            if($gateIn->import_master_id && $request->packing_status == 2)
            {
                $import_qty = DB::table('mbmcomm.import_child_pi')->where('import_id',$gateIn->import_master_id)->sum('qty');
                $received_qty = DB::table('mbm_store_inventory.gate_in as gi')
                ->join("mbm_store_inventory.st_accessories_details as a",'a.gate_in_id','gi.id')
                ->where('gi.import_master_id',$gateIn->import_master_id)
                ->sum('receive_qty');

               
                DB::table('mbmcomm.import_master')->where('id',$gateIn->import_master_id)->update(['store_receive_status' => $received_qty >= $import_qty ? 1 : 2,'packing_status' => 2]);
            }
            // dd('ok');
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
                'challan_qty'    => $request->challan_qty,
                'updated_by'     => $userId
            ]);
           
            // $old_details_id = GateInDetails::where('gate_in_id',$gateIn->id)->pluck('id')->toArray();
            $accesories_details_data = StAccessoriesDetail::where('gate_in_id',$gateIn->id)->orderByDesc('id')->first();
            // $old_acc_details_id = $accesories_details_data ->pluck('id')->toArray();
            $pi_data = collect($request->pi_data)->where('total_receive_qty','>',0)->pluck('data')->flatten(1)->where('total_receive_qty', '>', 0)->toArray();
            if(count($pi_data) > 0)
            {
                
                if($accesories_details_data)
                {
                    $acc_code = (int) $accesories_details_data->barcode;
                    $acc_code++;
                }else{
                    $acc_code = (int) $this->generateBarcode($gateIn->id);
                }
                $giDetailsId = [];
                $accesoriesDetailsId = [];
                foreach ($pi_data as $pi_key => $pi) {

                    if(isset($pi['gi_details_id']) && !empty($pi['gi_details_id']))
                    {
                        $gateInDetails = GateInDetails::findOrFail($pi['gi_details_id']);
                        $gateInDetails->update([
                            'pi_uom_id' => $pi['uom'] > 0 ? $pi['uom'] : null, 
                            'pi_qty' => $pi['total_pi_qty'], 
                            'receive_qty' => $pi['total_receive_qty'], 
                            "bin_id" => $pi['bin_id'], 
                            "po_source" => $pi['po_source'], 
                            "clr_source" => $pi['clr_source'], 
                        ]);
                        $giDetailsId[] = $gateInDetails->id;
                    }else{
                        $gateInDetails = GateInDetails::create(collect($pi)->only([
                            "import_child_id","import_child_details_id","pi_details_id",
                            "mr_cat_item_id", "art_id","consumption","depends_on",
                            "order_id","stl_id", "booking_master_id","booking_id","bin_id","po_source","clr_source"
                        ])->merge([
                            'gate_in_id' => $gateIn->id, 
                            'pi_uom_id' => $pi['uom'] > 0 ? $pi['uom'] : null, 
                            'pi_qty' => $pi['total_pi_qty'], 
                            'receive_qty' => $pi['total_receive_qty'], 
                            'garment_qty' => $pi['garments_qty'], 
                            'pi_id' => $pi['cm_pi_master_id'], 
                            'mr_order_bom_costing_booking_id' => $pi['bom_id'], 
                            'unit_id' => $gateIn->unit_id,
                            'receiver_unit_id' => $gateIn->receiver_unit_id,
                        ])->all());
                        $giDetailsId[] = $gateInDetails->id;
                    }

                    if(!$gateInDetails)
                    {   
                        $data['message'] = "Failed to save details data of order no ". $pi['order_code']." and item is ".$pi['item_name'];
                        return response()->json($data);
                    }
                        
                    $poIds = collect($pi['size_details'])->pluck('po_id')->unique()->filter()->values()->toArray();
                    $orderStyleByPo = DB::table("mr_purchase_order as p")
                        ->select('o.order_id', 's.stl_id', 'p.po_id')
                        ->leftJoin('mr_order_entry as o', 'o.order_id', 'p.mr_order_entry_order_id')
                        ->leftJoin('mr_style as s', 's.stl_id', 'o.mr_style_stl_id')
                        ->where('p.po_id', $poIds)->get()->keyBy('po_id');
                    foreach ($pi['size_details'] as $sd_key => $value) {
                        if($value['receive_qty'] > 0)
                        {
                            if(in_array($pi['mr_cat_item_id'],[167,632]))//167=Thread,632=D-CORE
                            {
                                if(empty($value['clr_id'] ) || empty($value['shade_id']) || empty($value['tex_id']) || empty($value['brand']))
                                {
                                    $data['message'] = "Thread and D-CORE item color, shade, tex and brand is mandatory";
                                    return response()->json($data);
                                }
                            }
                            if(in_array($pi['mr_cat_item_id'],[26,586]))//26=Zipper,586=Hidden Zipper
                            {
                                if(empty($value['clr_id'] ) || empty($value['tape_id']) || empty($value['size_length']))
                                {
                                    $data['message'] = "Zipper and Hidden Zipper item color, tape color and size length is mandatory";
                                    return response()->json($data);
                                }
                            }
                            
    
                            if(isset($value['id']) && !empty($value['id']))
                            {
                                $acc_details = StAccessoriesDetail::findOrFail($value['id']);
                                if($value['lock_status'] != 1 && $value['issued_qty'] <= 0)
                                {
                                    $acc_details->update([
                                        'pi_uom_id' => $pi['uom'], 
                                        'qty' => $value['pi_qty'],
                                        'receive_qty' => $value['receive_qty'], 
                                        'mr_cat_item_id' => $pi['mr_cat_item_id'],
                                        'art_id' =>  $value['art_id']  > 0 ? $value['art_id'] :  ($pi['art_id'] > 0 ? $pi['art_id']  : null), 
                                        'stl_id' => $orderStyleByPo[$value['po_id']]->stl_id ?? $pi['stl_id'], 
                                        'order_id' => $orderStyleByPo[$value['po_id']]->order_id ?? $pi['order_id'],  
                                        'gi_order_id' => $pi['order_id'],  
                                        'po_id' => $value['po_id'] > 0 ? $value['po_id'] : null, 
                                        'cnt_id' => $value['cnt_id'] > 0 ? $value['cnt_id'] : null, 
                                        'clr_id' => $value['clr_id'] > 0 ? $value['clr_id'] : null, 
                                        'size_id' => $value['size_id'] > 0 ?  $value['size_id'] : null, 
                                        'size' => $value['size_name'], 
                                        'size_length' => $value['size_length'],
                                        'tape_id'=> $value['tape_id'], 
                                        'shade_id'=> $value['shade_id'],  
                                        'tex_id'=> $value['tex_id'],  
                                        'brand' => $value['brand'] > 0 ? $value['brand'] : null, 
                                        'depends_on' => $pi['depends_on'], 
                                        'garments_qty' => $value['garments_qty'], 
                                        'consumption' => $value['consumption'], 
                                        'unit_id' => $gateIn->receiver_unit_id,
                                        'receiver_unit_id' => $gateIn->receiver_unit_id,
                                        'bin_id' => $pi['bin_id'],
                                    ]);
                                }
                                $accesoriesDetailsId[] = $acc_details->id;
                            }else{
                                $acc_details = StAccessoriesDetail::create([
                                    'gate_in_id'=> $gateIn->id, 
                                    'gate_in_details_id' => $gateInDetails->id, 
                                    'type' => 2, 
                                    'pi_uom_id' => $pi['uom'], 
                                    'qty' => $value['pi_qty'],
                                    'receive_qty' => $value['receive_qty'], 
                                    'mr_cat_item_id' => $pi['mr_cat_item_id'],
                                    'art_id' =>  $value['art_id']  > 0 ? $value['art_id'] :  ($pi['art_id'] > 0 ? $pi['art_id']  : null), 
                                    'stl_id' => $orderStyleByPo[$value['po_id']]->stl_id ?? $pi['stl_id'], 
                                    'order_id' => $orderStyleByPo[$value['po_id']]->order_id ?? $pi['order_id'],  
                                    'gi_order_id' => $pi['order_id'],  
                                    'po_id' => $value['po_id'] > 0 ? $value['po_id'] : null, 
                                    'cnt_id' => $value['cnt_id'] > 0 ? $value['cnt_id'] : null, 
                                    'clr_id' => $value['clr_id'] > 0 ? $value['clr_id'] : null, 
                                    'size_id' => $value['size_id'] > 0 ?  $value['size_id'] : null, 
                                    'size' => $value['size_name'], 
                                    'size_length' => $value['size_length'],
                                    'tape_id'=> $value['tape_id'], 
                                    'shade_id'=> $value['shade_id'],  
                                    'tex_id'=> $value['tex_id'],  
                                    'brand' => $value['brand'] > 0 ? $value['brand'] : null, 
                                    'barcode' => $acc_code, 
                                    'depends_on' => $pi['depends_on'], 
                                    'garments_qty' => $value['garments_qty'], 
                                    'consumption' => $value['consumption'], 
                                    'unit_id' => $gateIn->receiver_unit_id,
                                    'receiver_unit_id' => $gateIn->receiver_unit_id,
                                    'bin_id' => $pi['bin_id'],
                                    'booking_details_id' => isset($value['booking_details_id']) ? $value['booking_details_id'] : null, 
                                    'booking_zipper_details_id' => isset($value['booking_zipper_details_id']) ? $value['booking_zipper_details_id'] : null, 
                                    'cm_pi_size_details_id' => isset($value['pi_size_details_id']) ? $value['pi_size_details_id'] : null, 
                                    'cm_pi_zipper_details_id' => isset($value['pi_zipper_details_id']) ? $value['pi_zipper_details_id'] : null, 
                                    'import_child_pi_id' => isset($value['import_child_pi_id']) ?  $value['import_child_pi_id'] : null, 
                                    'import_child_details_id'=> isset($value['import_child_item_details_id']) ?  $value['import_child_item_details_id'] : null, 
                                    'created_at' => $date,
                                ]);
                                $accesoriesDetailsId[] = $acc_details->id;
                                $acc_code++;
                            }
                        }
                    }  
                }

                $all_accesories_details  = $this->all_accessories_details($gateIn->id, $request->global_bin_id,$accesoriesDetailsId);//Fetch all inserted accessories data
                if($all_accesories_details->contains(fn($row) => $row->bin_id > 0) && $request->packing_status == 2)
                {
                    if($request->global_bin_id)
                    {
                        GateInDetails::where('gate_in_id',$gateIn->id)->whereNotIn('id',$giDetailsId)->update(['bin_id' => $request->global_bin_id]);
                    }
                    if($all_accesories_details->whereNull('bin_id')->count() > 0)
                    {
                        DB::rollBack();
                        $data['message'] = "Some data does not have a bin assigned. Please apply the Global Bin to set bins for all items.";
                        return response()->json($data);
                    }
                    $gateIn->update(['packing_status' => 2,'bin_status' => 2,'inventory_qty' => $all_accesories_details->sum('receive_qty')]);//Update Gate In
                    $inventory = $this->inventory_and_stock_update($all_accesories_details,$gateIn,$userId,$date);//Insert/Update Inventory
                    if($inventory['status'] == false)
                    {
                        DB::rollBack();
                        $data['message'] = $inventory['message'];
                        return response()->json($data);
                    }
                }else{
                    $gateIn->update(['inventory_qty' => $all_accesories_details->sum('receive_qty')]);
                }
                $data['status']  = 'success';
                $data['message'] = 'Data has been saved successfully';

                
            }else{
                $data['message'] = 'No PI records found';
            }
            if($gateIn->import_master_id && $request->packing_status == 2)
            {
                $import_qty = DB::table('mbmcomm.import_child_pi')->where('import_id',$gateIn->import_master_id)->sum('qty');
                $received_qty = DB::table('mbm_store_inventory.gate_in as gi')
                ->join("mbm_store_inventory.st_accessories_details as a",'a.gate_in_id','gi.id')
                ->where('gi.import_master_id',$gateIn->import_master_id)
                ->sum('a.receive_qty');
                
                DB::table('mbmcomm.import_master')->where('id',$gateIn->import_master_id)->update(['store_receive_status' => $received_qty >= $import_qty ? 1 : 2,'packing_status' => 2]);
            }
            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    private function all_accessories_details($gateInID, $globalBinID = null, $accesoriesDetailsId = [])
    {
        if($globalBinID)
        {
            StAccessoriesDetail::where('gate_in_id',$gateInID)->whereNotIn('id',$accesoriesDetailsId)->update(['bin_id' => $globalBinID]);
        }
        return DB::table(self::STORE_DB.'.st_accessories_details as sa')
                    ->join('mr_order_entry as o','sa.order_id','o.order_id')
                    ->join(self::STORE_DB.'.gate_in_details as gid','sa.gate_in_details_id','gid.id')
                    ->where('sa.gate_in_id',$gateInID)
                    ->selectRaw("sa.id,sa.gate_in_id, sa.gate_in_details_id, sa.cm_pi_details_id, sa.clr_id, sa.pi_uom_id as uom_id,
                    sa.size as size_name, sa.receive_qty, sa.mr_cat_item_id, sa.art_id, sa.order_id, sa.tape_id, sa.shade_id, sa.tex_id, 
                    sa.barcode, sa.size_length, sa.brand, sa.depends_on,gid.mr_order_bom_costing_booking_id as bom_id,sa.cnt_id,
                    sa.garments_qty, sa.consumption, sa.stl_id, sa.po_id, sa.size_id, sa.receiver_unit_id as unit_id, sa.gi_order_id, sa.bin_id,o.order_qty,
                    CONCAT_WS('_',sa.order_id,sa.unit_id,IFNULL(sa.mr_cat_item_id,0),IFNULL(sa.po_id,0),IFNULL(sa.cnt_id,0),IFNULL(sa.clr_id,0),
                    IFNULL(sa.size_id,0),IFNULL(sa.tape_id,0),IFNULL(sa.size,0),IFNULL(sa.size_length,0),IFNULL(sa.shade_id,0),IFNULL(sa.tex_id,0),
                    IFNULL(sa.brand,0), IFNULL(gid.mr_order_bom_costing_booking_id,0),IFNULL(sa.art_id,0)) as group_key,
                    CONCAT_WS('_',sa.gate_in_details_id,sa.order_id,sa.unit_id,IFNULL(sa.mr_cat_item_id,0),IFNULL(sa.art_id,0),IFNULL(sa.po_id,0),IFNULL(sa.cnt_id,0),
                    IFNULL(sa.clr_id,0),IFNULL(sa.tape_id,0),IFNULL(sa.shade_id,0),IFNULL(gid.mr_order_bom_costing_booking_id,0)) as inspection_summary_key
                    ")->get();
    }

    protected function inventory_and_stock_update($accessories,$gateIn,$userId,$date)
    {
        try {
            
            $bins = DB::table(self::STORE_DB.'.st_bin')->pluck('warehouse_id','id')->toArray();
            $inspectionMaster = InspectionMaster::updateOrCreate(['gi_id' => $gateIn->id],[
                'gi_id' => $gateIn->id,
                'type' => 2, //Accessories
                'gi_type' => 2, 
                'unit_id' => $gateIn->unit_id,
                'receiver_unit_id' => $gateIn->receiver_unit_id,
            ]);
            $accInspectionData = AccessoriesInspection::where('inspection_id',$inspectionMaster->id)->orderByDesc('id')->first();
            if($accInspectionData)
            {
                $acc_inspaction_code = (int) $accInspectionData->acc_code;
                $acc_inspaction_code++;
            }else{
                $acc_inspaction_code = (int) $this->generateBarcode($gateIn->id);
            }
            $gateInDetails = GateInDetails::where('gate_in_id',$gateIn->id)->select('id','gate_in_id','receive_qty')->get();
            $st_accessories_inspection = [];

            foreach($gateInDetails as $key => $value)
            {
                $accInspection = AccessoriesInspection::updateOrCreate(['inspection_id' => $inspectionMaster->id,
                    'gi_child_id' => $value->id],[
                    'acc_code' => $acc_inspaction_code,
                    'inspection_id' => $inspectionMaster->id,
                    'gi_child_id' => $value->id,
                    'received_qty' => $value->receive_qty
                ]);

                $st_accessories_inspection[$value->id] = $accInspection->id;
                $acc_inspaction_code++;
            }
            
            $accInspectionSummData = AccessoriesInspectionSummary::where('inspection_id',$inspectionMaster->id)->orderByDesc('id')->first();
            if($accInspectionSummData)
            {
                $acc_inspaction_summary_code = (int) $accInspectionSummData->acc_code;
                $acc_inspaction_summary_code++;
            }else{
                $acc_inspaction_summary_code = (int) $this->generateBarcode($gateIn->id);
            }
            $acc_inspection_summary = $accessories->groupBy('inspection_summary_key')->map(function($q) use (&$acc_inspaction_summary_code,$gateIn,$inspectionMaster,$st_accessories_inspection){
                $data = $q->first();
                $summary = [
                    'acc_code' => $acc_inspaction_summary_code,
                    'inspection_id' => $inspectionMaster->id,
                    'st_acc_inspection_id' => $st_accessories_inspection[$data->gate_in_details_id] ?? null,
                    'gate_in_id' => $gateIn->id,
                    'gi_child_id' => $data->gate_in_details_id,
                    'stl_id' => $data->stl_id > 0 ? $data->stl_id : null,
                    'order_id' => $data->order_id > 0 ? $data->order_id : null,
                    'mr_cat_item_id' => $data->mr_cat_item_id > 0 ? $data->mr_cat_item_id : null,
                    'clr_id' => $data->clr_id > 0 ? $data->clr_id : null,
                    'art_id' => $data->art_id > 0 ? $data->art_id : null,
                    'cnt_id' => $data->cnt_id > 0 ? $data->cnt_id : null,
                    'tape_id' => $data->tape_id > 0 ? $data->tape_id : null,
                    'shade_id' => $data->shade_id > 0 ? $data->shade_id : null,
                    'po_id' => $data->po_id > 0 ? $data->po_id : null,
                    'unit_id' => $gateIn->receiver_unit_id,
                    'receiver_unit_id' => $gateIn->receiver_unit_id,
                    'received_qty' => $q->sum('receive_qty')
                ];
                $acc_inspaction_summary_code++;
                return $summary;
            })->values()->toArray();
            foreach ($acc_inspection_summary as $summary) {
                AccessoriesInspectionSummary::updateOrCreate(
                    [
                        'gate_in_id' => $summary['gate_in_id'],
                        'inspection_id' => $summary['inspection_id'],
                        'st_acc_inspection_id' => $summary['st_acc_inspection_id'],
                        'gi_child_id' => $summary['gi_child_id'],
                        'order_id' => $summary['order_id'],
                        'unit_id' => $summary['unit_id'],
                        'mr_cat_item_id' => $summary['mr_cat_item_id'],
                        'clr_id' => $summary['clr_id'],
                        'art_id' => $summary['art_id'],
                        'cnt_id' => $summary['cnt_id'],
                        'tape_id' => $summary['tape_id'],
                        'shade_id' => $summary['shade_id'],
                        'po_id' => $summary['po_id'],
                    ],
                    $summary
                );
            }
     
            // AccessoriesInspectionSummary::insert($acc_inspection_summary);
            $totalInsert = 0;
            $totalUpdate = 0;
            $totalSkipped = 0;
            $insertData = [];
            $accCodes = collect($accessories)
                ->pluck('barcode')
                ->filter()
                ->unique()
                ->values()
                ->toArray();

            $existingInventory = DB::table(self::STORE_DB.'.st_inventory')
                ->whereIn('acc_code', $accCodes)
                ->select('id', 'acc_code', 'lock_status', 'issued_qty')
                ->get()
                ->keyBy('acc_code');

            foreach ($accessories as $key => $value) {
                $accCode = $value->barcode;
                $data = [
                    'ware_house_id' => $bins[$value->bin_id], 
                    'bin_id' => $value->bin_id, 
                    'gate_in_id' => $value->gate_in_id, 
                    'clr_id' => $value->clr_id, 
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
               
                if (isset($existingInventory[$accCode])) {
               
                    $existing = $existingInventory[$accCode];
                    if ((int) $existing->lock_status !== 1 && (float) ($existing->issued_qty ?? 0) <= 0) {
                        $data['updated_at'] = $date;
                        $data['updated_by'] = $userId;
                        DB::table(self::STORE_DB.'.st_inventory')
                            ->where('id', $existing->id)
                            ->update($data);
                        $totalUpdate++;
                    }else{
                        $totalSkipped++;
                    }
                } else {
                    
                    $data['created_at'] = $date;
                    $data['created_by'] = $userId;

                    $insertData[] = $data;
                }
            }
        
            if(count($insertData) > 0)
            {
                StInventory::insert($insertData);
                $totalInsert += count($insertData);
            }
            return [
                'status'  => true,
                'message' => 'Inventory and stock updated successfully',
                'inserted' => $totalInsert,
                'updated' => $totalUpdate,
                'skipped' => $totalSkipped,
            ];

        } catch (\Exception $e) {
            return [
                'status'  => false,
                'message' => $e->getMessage(),
            ];
        }
    }

    public function get_pi_info(int $gate_id)
    {
        $gate_in = DB::table(self::STORE_DB.'.gate_in as g')
            ->join('mr_supplier as s','g.mr_supplier_id','s.sup_id')
            ->leftJoin('mbmcomm.import_master as m','g.import_master_id','m.id')
            ->selectRaw("g.id,g.gate_in_code,g.challan_no,g.receiver_unit_id as unit_id,
            g.import_master_id,g.receive_date,g.package,g.pkg_uom_id,g.mr_supplier_id, s.sup_name,m.inv_no,
            m.transp_doc_no1 as bl_no,g.packing_status,g.bin_status,g.mr_buyer_b_id,g.challan_qty,g.inventory_qty")
            ->where('g.id',$gate_id)
            ->first();
        $this->supplier_id = $gate_in->mr_supplier_id; 
        $this->buyer_id    = $gate_in->mr_buyer_b_id; 
        $this->unit_id     = $gate_in->unit_id; 

        $pi_list = $this->pi_list($gate_in);
        $data = $this->library_data();
        $data['pi_data'] = $pi_list['pi_data'];
        $data['order_data'] = $pi_list['order_data'];
        $data['gate_in'] = $gate_in;
        return response()->json($data);
    }

    private function pi_list($gate_in)
    {
        $challan_received_data = collect([]);
        if($gate_in->packing_status != 0)
        {
            $challan_received_data = DB::table(self::STORE_DB.'.gate_in_details as gid')
            ->leftJoin('mr_booking_masters as bm','gid.booking_master_id','bm.id')
            ->leftJoin('cm_pi_master as pi','gid.pi_id','pi.id')
            ->where('gid.gate_in_id',$gate_in->id)
            ->selectRaw("COALESCE(gid.pi_id,gid.booking_master_id) as ref_id,COALESCE(pi.pi_no,bm.mr_booking_id) as ref_no,
            CASE 
            WHEN gid.pi_id > 0 AND gid.import_child_details_id > 0 THEN 'gi_import_pi' 
            WHEN gid.pi_id > 0 AND gid.import_child_details_id IS NULL THEN 'gi_pi'
            ELSE 'gi_booking'
            END as source, 
            gid.order_id,gid.stl_id,gid.gate_in_id,gid.mr_cat_item_id,gid.art_id,gid.pi_qty as imp_qty,gid.receive_qty,gid.pi_uom_id as uom_id")
            ->get();
        }

        $challan_all_data = collect([]);
        if($gate_in->packing_status != 2)
        {
        
            if($gate_in->import_master_id)
            {
                $challan_all_data = DB::table('mbmcomm.import_child as ic')
                ->join('mbmcomm.import_child_item_details as icd','icd.import_child_id','ic.id')
                ->join('cm_pi_master as pi','ic.cm_pi_master_id','pi.id')
                ->join('cm_pi_details as cpd','icd.cm_pi_details_id','cpd.id')
                ->join('mr_order_entry as o','icd.order_id','o.order_id')
                ->join('mr_style as s','o.mr_style_stl_id','s.stl_id')
                ->where('ic.import_id',$gate_in->import_master_id)
                ->selectRaw("pi.id as ref_id,pi.pi_no as ref_no,'import_pi' as source,o.order_id,s.stl_id,icd.qty as imp_qty,icd.uom as uom_id,icd.art_id,icd.mr_cat_item_id,null as receive_qty")
                ->groupBy('ic.cm_pi_master_id','icd.order_id')
                ->get();
            }else{
                $direct_gate_in_child = DB::table(self::STORE_DB.'.direct_gate_in_child')->where('gate_in_id',$gate_in->id)->get();
                $booking_ids = $direct_gate_in_child->where("source_point","booking")->pluck('booking_id')->unique()->filter()->toArray();
                $pi_ids = $direct_gate_in_child->where("source_point","<>","booking")->pluck('pi_id')->unique()->filter()->toArray();
                if(count($booking_ids) > 0)
                {
                    $challan_all_data = DB::table('mr_booking_masters as bm')
                    ->join('mr_booking as b','b.booking_master_id','bm.id')
                    ->join('mr_order_entry as o','b.order_id','o.order_id')
                    ->join('mr_style as s','o.mr_style_stl_id','s.stl_id')
                    ->whereIn('bm.id',$booking_ids)
                    ->selectRaw("bm.id as ref_id,bm.mr_booking_id as ref_no,'booking' as source,o.order_id,s.stl_id,b.mr_cat_item_id,b.booking_qty as imp_qty,b.art_id,b.uom as uom_id,null as receive_qty")
                    ->groupBy('bm.id','o.order_id')
                    ->get();

                }elseif(count($pi_ids) > 0)
                {
                    $challan_all_data = DB::table('cm_pi_master as pi')
                    ->join('cm_pi_details as cpd','cpd.pi_id','pi.id')
                    ->join('mr_order_entry as o','cpd.order_id','o.order_id')
                    ->join('mr_style as s','o.mr_style_stl_id','s.stl_id')
                    ->whereIn('pi.id',$pi_ids)
                    ->selectRaw("pi.id as ref_id,pi.pi_no as ref_no,'pi' as source,o.order_id,s.stl_id,cpd.mr_cat_item_id,cpd.art_id,cpd.pi_qty as imp_qty,cpd.uom as uom_id,null as receive_qty")
                    ->groupBy('pi.id','o.order_id')
                    ->get();
                }
            }
        }

        $challanData = $challan_received_data->merge($challan_all_data);

        $this->order_ids = $challanData->pluck('order_id')->unique()->filter()->toArray();
        $this->style_ids = $challanData->pluck('stl_id')->unique()->filter()->toArray();
        $art_ids         = $challanData->pluck('art_id')->unique()->filter()->toArray();
        $item_ids        = $challanData->pluck('mr_cat_item_id')->unique()->filter()->toArray();
        $uom_ids         = $challanData->pluck('uom_id')->unique()->filter()->toArray();

        $uom = uom_by_id();
        $order_data = DB::table('mr_order_entry')->whereIn('order_id',$this->order_ids)->pluck('order_code','order_id')->toArray();
        $style_data = DB::table('mr_style')->whereIn('stl_id',$this->style_ids)->pluck('stl_no','stl_id')->toArray();
        $art_data = DB::table('mr_article')->whereIn('id',$art_ids)->pluck('art_name','id')->toArray();
        $item_data = DB::table('mr_cat_item')->whereIn('id',$item_ids)->pluck('item_name','id')->toArray();

        $challan_data =$challan_received_data
        ->concat(
            $challan_all_data->whereNotIn(
                'ref_id',
                $challan_received_data->pluck('ref_id')
            )
        );


        $pi_data = $challan_data->unique(fn($item) => $item->source . '_' . $item->ref_id)
        ->map(function($item){ 
            return (object)[
                'ref_id' => $item->ref_id,
                'ref_no' => $item->ref_no,
                'source' => $item->source,
                'total_receive_qty' => 0,
                'checked' => true,
                'data'   => [],
            ];
        })
        ->sortBy('ref_no')
        ->values();
        $order_data =$challan_data->map(function($o) use ($order_data,$style_data,$art_data,$item_data,$uom){ 
            return [
                'ref_id' => $o->ref_id,
                'ref_no' => $o->ref_no,
                'source' => $o->source,
                'order_id' => $o->order_id,
                'order_code' => $order_data[$o->order_id] ?? null,
                'stl_id' => $o->stl_id,
                'stl_no' => $style_data[$o->stl_id] ?? null,
                'art_id' => $o->art_id,
                'art_name' => $art_data[$o->art_id] ?? null,
                'item_id' => $o->mr_cat_item_id,
                'item_name' => $item_data[$o->mr_cat_item_id] ?? null,
                'uom_id' => $o->uom_id,
                'uom_name' => $uom[$o->uom_id]->measurement_name,
                'imp_qty' => $o->imp_qty,
                'receive_qty' => $o->receive_qty
            ];
        })
        ->sortBy('ref_no')
        ->values();

        return compact('pi_data','order_data');

    }
    
    private function library_data()
    {
        $articles = DB::table('mr_article')->where('mr_supplier_sup_id',$this->supplier_id)->select('id','art_name as name')->get();
        $bins = DB::table(self::STORE_DB.'.st_bin as b')->join(self::STORE_DB.'.st_warehouse as w','b.warehouse_id','w.id')->where('w.unit_id',$this->unit_id)->selectRaw("b.id,CONCAT(b.name,' (',w.name,')') as name")->get();
        $shades = DB::table('mr_supplier_shades')->where('supplier_id',$this->supplier_id)->selectRaw('id,shade_name as name')->get();
        $texes = DB::table('mr_tex_count')->where('supplier_id',$this->supplier_id)->where('b_id',(in_array($this->buyer_id,[68,197,203]) ? 68 : $this->buyer_id))->selectRaw("id,CONCAT(tex_name,' (',length,'M)', tex_type) as name")->get();
        $brands = DB::table('mr_thread_brand')->select('id','name')->get();
        $tape_colors = DB::table("mr_tape_color")->where('supplier_id',$this->supplier_id)->selectRaw('id,tape_color as name')->get();
        
        $basePoQuery = DB::table('mr_purchase_order as po')
        ->selectRaw('po.po_id, po.po_no, po.clr_id');

        $order_wise_po = (clone $basePoQuery)
            ->whereIn('po.mr_order_entry_order_id', $this->order_ids)
            ->addSelect('po.mr_order_entry_order_id as order_id')
            ->orderBy('po.po_no','asc')
            ->get();

        $style_wise_po = (clone $basePoQuery)
            ->join('mr_order_entry as o', 'po.mr_order_entry_order_id', 'o.order_id')
            ->whereIn('o.mr_style_stl_id', $this->style_ids)
            ->addSelect('o.order_id', 'o.mr_style_stl_id as stl_id')
            ->orderBy('po.po_no','asc')
            ->get()
            ->groupBy('stl_id')->toArray();

        $poSizeIds      = DB::table("mr_po_size_qty")->whereIn('po_id',$order_wise_po->pluck('po_id')->toArray())->pluck('mr_product_size_id')->toArray();
        $styleSizeids   = DB::table('mr_stl_size_group as ssg')
        ->join('mr_product_size as ps','ssg.mr_product_size_group_id','ps.mr_product_size_group_id')
        ->whereIn('ssg.mr_style_stl_id',$this->style_ids)
        ->pluck('ps.id')->toArray();

        $size_ids       = array_unique(array_merge($poSizeIds,$styleSizeids));
        $sizes          = DB::table('mr_product_size')->whereIn('id',$size_ids)->selectRaw("id,mr_product_pallete_name as name")->get();
        $countries      = DB::table('mr_country')->select('cnt_id as id','cnt_name as name')->get();
        
        $poColorIds       = $order_wise_po->pluck('clr_id')->toArray();
        $styleColorIds    = DB::table('mr_style_color')->whereIn('stl_id',$this->style_ids)->pluck('clr_id')->toArray();
        $color_ids      = array_unique(array_merge($poColorIds,$styleColorIds));
        $colors         = DB::table('mr_material_color')->whereIn('clr_id',$color_ids)->selectRaw("clr_id as id,(CASE WHEN clr_addt_name IS NOT NULL THEN CONCAT(clr_name,' (',clr_addt_name,')') ELSE clr_name END) as name")->get()->toArray();
        
        $all_colors = collect(unique_material_color_by_id())->filter(function ($q) {
            return !empty($q->clr_name);
        })->unique('clr_name')->map(function($q){
            return ['id'=>$q->clr_id,'name'=>$q->clr_combine_name];
        })->values()->toArray();

        $uoms = collect(uom_by_id())->map(function($q){
            return (Object)[
                'id' => (int) $q->id,
                'name' => $q->measurement_name
            ];
        })->values();
        $order_wise_po       = $order_wise_po->groupBy('order_id')->toArray();
        return compact('articles','bins','shades','texes','brands','tape_colors','order_wise_po','style_wise_po','sizes','countries','colors','all_colors','uoms');
    }

    public function get_pi_item_data(Request $request)
    {
        $this->gate_in_id = $request->gate_id;
        $gateIn = DB::table(self::STORE_DB.'.gate_in as g')->where('id',$this->gate_in_id)->first();
        $this->import_master_id = $request->import_master_id ?? null;
        $this->ref_id = $request->ref_id;
        $this->source = $request->source;
        $pi_records = collect([]);
        $received_data = collect([]);
         if(in_array($this->source,['gi_import_pi','gi_pi','gi_booking']))
        {
            $received_data = $this->store_received_pi_data();
            if($gateIn->packing_status == 2)
            {
                return response()->json($received_data->values());
            }
        }
        if(in_array($this->source, ['import_pi','gi_import_pi'])){
            $pi_records = $this->foreign_pi_data();
        }
        if(in_array($this->source, ['pi','gi_pi'])){
            $pi_records = $this->pi_data();
        }
        if(in_array($this->source, ['booking','gi_booking'])){
            $pi_records = $this->booking_data();
        }
       
        if(count($received_data) > 0)
        {
            $final_data = collect($received_data)->merge(collect($pi_records)->whereNotIn('filter_key',$received_data->pluck('filter_key')->toArray()))->values();
        }else{
            $final_data = $pi_records->values();
        }
        
        return response()->json($final_data);
    }

    public function store_received_pi_data()
    {
        $gate_in_details = DB::table(self::STORE_DB.'.gate_in_details as gid')
        ->leftJoin('mr_booking_masters as bm','gid.booking_master_id','bm.id')
        ->leftJoin('cm_pi_master as pi','gid.pi_id','pi.id')
        ->join('mr_order_entry as o','o.order_id','gid.order_id')
        ->join('mr_style as s','gid.stl_id','s.stl_id')
        ->join('mr_cat_item as i','i.id','gid.mr_cat_item_id')
        ->where('gid.gate_in_id',$this->gate_in_id)
        ->when($this->source == 'gi_booking', function ($q) {
            $q->where('gid.booking_master_id', $this->ref_id);
        })
        ->when($this->source != 'gi_booking', function ($q) {
            $q->where('gid.pi_id', $this->ref_id);
        })
        ->selectRaw("gid.id as gi_details_id,gid.pi_id as cm_pi_master_id,gid.booking_master_id,gid.cm_pi_details_id,gid.booking_id,
        gid.import_child_id,gid.import_child_details_id,COALESCE(bm.mr_booking_id,pi.pi_no) as pi_no,
        gid.pi_qty as total_pi_qty,gid.order_id,gid.mr_order_bom_costing_booking_id as bom_id,o.order_code,
        gid.stl_id,s.stl_no,gid.mr_cat_item_id,gid.art_id,gid.pi_uom_id as uom,gid.depends_on,i.item_name,gid.clr_source,gid.po_source,
        gid.receive_qty as total_receive_qty,gid.garment_qty as garments_qty,gid.consumption,gid.bin_id
        
        ")
        ->orderBy('gid.id','asc')
        ->get();

        // $this->order_ids = array_merge($this->order_ids, $gate_in_details->pluck('order_id')->unique()->filter()->toArray());
        // $this->style_ids = array_merge( $this->style_ids,$gate_in_details->pluck('stl_id')->unique()->filter()->toArray());

        $acc_details = DB::table(self::STORE_DB.'.st_accessories_details')
        ->where('gate_in_id',$this->gate_in_id)
        ->whereIn('gate_in_details_id',$gate_in_details->pluck('gi_details_id')->toArray())
        ->selectRaw("id, gate_in_id,gate_in_details_id, qty as pi_qty,receive_qty, mr_cat_item_id,art_id,po_id,cnt_id,clr_id,size_id, 
            size as size_name,size_length,tape_id,shade_id,tex_id, brand,depends_on,garments_qty, consumption, 
            bin_id,booking_details_id,booking_zipper_details_id, cm_pi_size_details_id as pi_size_details_id, 
            cm_pi_zipper_details_id as pi_zipper_details_id, import_child_pi_id, import_child_details_id,lock_status,'0' as issued_qty
        ")
        ->orderBy('id','asc')
        ->get();

        $po_data = DB::table('mr_purchase_order')->whereIn('po_id',$acc_details->pluck('po_id')->unique()->filter()->toArray())->pluck('po_no','po_id')->toArray();
        $country_data = DB::table('mr_country')->whereIn('cnt_id',$acc_details->pluck('cnt_id')->unique()->filter()->toArray())->pluck('cnt_name','cnt_id')->toArray();
        $art_data = DB::table('mr_article')->whereIn('id',$acc_details->pluck('art_id')->unique()->filter()->toArray())->pluck('art_name','id')->toArray();
        $clr_data = DB::table('mr_material_color')->whereIn('clr_id',$acc_details->pluck('clr_id')->unique()->filter()->toArray())->selectRaw("clr_id,(CASE WHEN clr_addt_name IS NOT NULL THEN CONCAT(clr_name,' (',clr_addt_name,')') ELSE clr_name END) as clr_name")->pluck('clr_name','clr_id')->toArray();
        $tape_data = DB::table('mr_tape_color')->whereIn('id',$acc_details->pluck('tape_id')->unique()->filter()->toArray())->pluck('tape_color','id')->toArray();
        $size_data = DB::table('mr_product_size')->whereIn('id',$acc_details->pluck('size_id')->unique()->filter()->toArray())->pluck('mr_product_pallete_name','id')->toArray();
        $size_name = $acc_details->pluck('size_name','size_name')->unique()->filter()->toArray();
        $size_length = $acc_details->pluck('size_length','size_length')->unique()->filter()->toArray();
        $shade_data = DB::table('mr_supplier_shades')->whereIn('id',$acc_details->pluck('shade_id')->unique()->filter()->toArray())->pluck('shade_name','id')->toArray();
        $brand_data = DB::table('mr_thread_brand')->whereIn('id',$acc_details->pluck('brand')->unique()->filter()->toArray())->pluck('name','id')->toArray();
        $tex_data = DB::table('mr_tex_count')->whereIn('id',$acc_details->pluck('tex_id')->unique()->filter()->toArray())->selectRaw("id,CONCAT(tex_name,' (',length,'M)', tex_type) as name")->get()->pluck('name','id')->toArray();
        
        

        if($this->import_master_id)
        {
            $import_child_prev_data = DB::table('mbm_store_inventory.st_accessories_details')
            ->where('gate_in_id','<>',$this->gate_in_id)
            ->whereIn('import_child_pi_id',$acc_details->pluck('import_child_pi_id')->unique()->toArray())
            ->selectRaw("import_child_pi_id,SUM(receive_qty) as qty")->groupBy('import_child_pi_id')->get()->keyBy('import_child_pi_id');

            $acc_details = $acc_details->map(function($q) use ($import_child_prev_data){
                $q->prev_rcv_qty = $import_child_prev_data[$q->import_child_pi_id]->qty ?? 0;
                return $q;
            });
        }else{
            $booking_details_id = $acc_details->pluck('booking_details_id')->unique()->filter()->toArray();
            $booking_zipper_details_id = $acc_details->pluck('booking_zipper_details_id')->unique()->filter()->toArray();
            $pi_size_details_id = $acc_details->pluck('pi_size_details_id')->unique()->filter()->toArray();
            $pi_zipper_details_id = $acc_details->pluck('pi_zipper_details_id')->unique()->filter()->toArray();
            // dd($booking_details_id,$booking_zipper_details_id,$pi_size_details_id,$pi_zipper_details_id);
            if(count($booking_details_id) > 0 || count($booking_zipper_details_id) > 0 || count($pi_size_details_id) > 0 || count($pi_zipper_details_id) > 0)
            {
                $prev_data = DB::table('mbm_store_inventory.st_accessories_details')
                ->where('gate_in_id','<>',$this->gate_in_id)
                ->where(function($q) use ($booking_details_id,$booking_zipper_details_id,$pi_size_details_id,$pi_zipper_details_id){
                    if(count($booking_details_id) > 0)
                    {
                        $q->orWhereIn('booking_details_id',$booking_details_id);
                    }
                    if(count($booking_zipper_details_id) > 0)
                    {
                        $q->orWhereIn('booking_zipper_details_id',$booking_zipper_details_id);
                    }
                    if(count($pi_size_details_id) > 0)
                    {
                        $q->orWhereIn('cm_pi_size_details_id',$pi_size_details_id);
                    }
                    if(count($pi_zipper_details_id) > 0)
                    {
                        $q->orWhereIn('cm_pi_zipper_details_id',$pi_zipper_details_id);
                    }
                })
                ->selectRaw("booking_details_id,booking_zipper_details_id,cm_pi_size_details_id,cm_pi_zipper_details_id,SUM(receive_qty) as qty")
                ->groupBy('booking_details_id','booking_zipper_details_id','cm_pi_size_details_id','cm_pi_zipper_details_id')
                ->get();

                $bookingPrev = $prev_data
                    ->whereNotNull('booking_details_id')
                    ->groupBy('booking_details_id')
                    ->map(fn($rows) => $rows->sum('receive_qty'));

                $bookingZipperPrev = $prev_data
                    ->whereNotNull('booking_zipper_details_id')
                    ->groupBy('booking_zipper_details_id')
                    ->map(fn($rows) => $rows->sum('receive_qty'));

                $piSizePrev = $prev_data
                    ->whereNotNull('cm_pi_size_details_id')
                    ->groupBy('cm_pi_size_details_id')
                    ->map(fn($rows) => $rows->sum('receive_qty'));

                $piZipperPrev = $prev_data
                    ->whereNotNull('cm_pi_zipper_details_id')
                    ->groupBy('cm_pi_zipper_details_id')
                    ->map(fn($rows) => $rows->sum('receive_qty'));

                $acc_details = $acc_details->map(function($q) use ($bookingPrev,$bookingZipperPrev,$piSizePrev,$piZipperPrev){
                    $prevQty = 0;

                    if (!empty($q->booking_details_id)) {
                        $prevQty += $bookingPrev[$q->booking_details_id] ?? 0;
                    }

                    if (!empty($q->booking_zipper_details_id)) {
                        $prevQty += $bookingZipperPrev[$q->booking_zipper_details_id] ?? 0;
                    }

                    if (!empty($q->pi_size_details_id)) {
                        $prevQty += $piSizePrev[$q->pi_size_details_id] ?? 0;
                    }

                    if (!empty($q->pi_zipper_details_id)) {
                        $prevQty += $piZipperPrev[$q->pi_zipper_details_id] ?? 0;
                    }

                    $q->prev_rcv_qty = $prevQty;
                    return $q;
                });
            }

        }

        $acc_details = $acc_details->groupBy('gate_in_details_id')->toArray();

        $getOptions = function ($collection, $key, $nameMap = []) {
            return $collection
                ->pluck($key)
                ->unique()
                ->filter(fn($id) => !is_null($id) && $id !== '' && (string)$id !== '0')
                ->map(function ($id) use ($nameMap) {
                    return [
                        'id'   => is_numeric($id) ? (int) $id : $id,
                        'name' => $nameMap[$id] ?? $id,
                    ];
                })
                ->values()
                ->toArray();
        };

        $optionMaps = [
            'po_id'       => $po_data,
            'cnt_id'      => $country_data,
            'art_id'      => $art_data,
            'clr_id'      => $clr_data,
            'tape_id'     => $tape_data,
            'size_id'     => $size_data,
            'size_name'   => $size_name,
            'size_length' => $size_length,
            'shade_id'    => $shade_data,
            'brand'       => $brand_data,
            'tex_id'      => $tex_data,
        ];

        $pi_data =   $gate_in_details->map(function($q) use ($acc_details,$optionMaps,$getOptions){
            $q->expand = true;
            $q->checked = true;
            $q->bin_id = $q->bin_id > 0 ? (int) $q->bin_id : null;
            $q->po_source = (int) $q->po_source;//1=Order Wise PO,2=Style Wise PO
            $q->clr_source = (int)  $q->clr_source;//1=PO Color,2=All Color
            $q->art_id = $q->art_id > 0 ? (int) $q->art_id : null;
            $q->uom = (int) $q->uom ?? null;
            if($q->import_child_id)
            {
                $q->filter_name = "PI No: $q->pi_no | Order: $q->order_code | Item: $q->item_name";
                $q->filter_key = $q->import_child_id.'_'.$q->bom_id;
            }elseif($q->booking_master_id)
            {
                $q->filter_name = "Booking No: $q->pi_no | Order: $q->order_code | Item: $q->item_name";
                $q->filter_key = $q->booking_master_id.'_'.$q->bom_id;
            }else{
                $q->filter_name = "PI No: $q->pi_no | Order: $q->order_code | Item: $q->item_name";
                $q->filter_key = $q->cm_pi_master_id.'_'.$q->bom_id;
            }
            $sizeDetailsCollection = collect($acc_details[$q->gi_details_id] ?? []);
            $visibilityConditions = [
                'po_id'       => $sizeDetailsCollection->where('po_id', '>', 0)->count() > 0,
                'cnt_id'      => $sizeDetailsCollection->where('cnt_id', '>', 0)->count() > 0,
                'art_id'      => $sizeDetailsCollection->where('art_id', '>', 0)->count() > 0,
                'clr_id'      => $sizeDetailsCollection->where('clr_id', '>', 0)->count() > 0,
                'tape_id'     => $sizeDetailsCollection->where('tape_id', '>', 0)->count() > 0,
                'size_id'     => $sizeDetailsCollection->where('size_id', '>', 0)->count() > 0,
                'size_name'   => $sizeDetailsCollection->filter(fn($q) => (empty($q->size_id) || $q->size_id == 0) && !empty($q->size_name) )->count() > 0,
                'size_length' => $sizeDetailsCollection->where('size_length', '>', 0)->count() > 0,
                'shade_id'    => $sizeDetailsCollection->where('shade_id', '>', 0)->count() > 0,
                'brand'       => $sizeDetailsCollection->where('brand', '>', 0)->count() > 0,
                'tex_id'      => $sizeDetailsCollection->where('tex_id', '>', 0)->count() > 0,
            ];
            $q->size_details = $sizeDetailsCollection->values();
            $q->columns = array_map(function ($column) use ( $visibilityConditions, $optionMaps,$sizeDetailsCollection, $getOptions) {
                $key = $column['key'];

                $options = $getOptions( $sizeDetailsCollection, $key,$optionMaps[$key] ?? [] );
                return [
                    'key'          => $key,
                    'title'        => $column['value'],
                    'options'      => $options,
                    'selected'     => [],
                    'search'       => null,
                    'global_value' => null,
                    'visible'      => $visibilityConditions[$key] ?? false,
                ];
            }, self::COLUMNS);
            return $q;
        })->filter()->values();
        return $pi_data;

    }

    public function local_pi_booking_data($gate_in)
    {
        $direct_gate_in_child = DB::table(self::STORE_DB.'.direct_gate_in_child')->where('gate_in_id',$this->gate_in_id)->get();
        
        $booking_ids = $direct_gate_in_child->where("source_point","booking")->pluck('booking_id')->unique()->filter()->toArray();
        $pi_ids = $direct_gate_in_child->where("source_point","<>","booking")->pluck('pi_id')->unique()->filter()->toArray();


        $pi_data = collect([]);

        if(count($booking_ids) > 0)
        {
            $pi_data = $pi_data->merge($this->booking_data($gate_in,$booking_ids));
        }
        if(count($pi_ids) > 0)
        {
            $pi_data = $pi_data->merge($this->pi_data($gate_in,$pi_ids));
        }
 
        return $pi_data->values();
    }

    private function booking_data()
    {
        $booking_details = DB::table('mr_booking_masters as bm')
            ->join('mr_booking as b','b.booking_master_id','bm.id')
            ->join('mr_order_entry as o','b.order_id','o.order_id')
            ->join('mr_style as s','o.mr_style_stl_id','s.stl_id')
            ->join('mr_cat_item as i', 'b.mr_cat_item_id', 'i.id')
            ->where('bm.id',$this->ref_id)
            ->selectRaw("null as cm_pi_master_id,null as cm_pi_details_id,null as import_child_id,null as import_child_details_id,
            bm.id as booking_master_id,b.id as booking_id,b.mr_cat_item_id,i.item_name,
            i.ref_item,bm.mr_booking_id as pi_no,b.mr_order_bom_costing_booking_id as bom_id,b.booking_qty as total_pi_qty,null as total_receive_qty,b.uom,NULLIF(b.art_id, 0) as art_id,
            b.booking_consumption as consumption,b.qty as garments_qty,b.depends_on,o.order_id,o.order_code,s.stl_id,s.stl_no,
            CONCAT('Booking No: ',bm.mr_booking_id,' | Order: ',o.order_code,' | Item: ',i.item_name) as filter_name,
            CONCAT_WS('_',bm.id,b.mr_order_bom_costing_booking_id) as filter_key
            
            ")
            ->orderBy('bm.id','asc')
            ->orderBy('b.mr_cat_item_id','asc')
            ->get();

        $this->order_ids = array_merge($this->order_ids, $booking_details->pluck('order_id')->unique()->filter()->toArray());
        $this->style_ids = array_merge( $this->style_ids,$booking_details->pluck('stl_id')->unique()->filter()->toArray());

        $details_id = $booking_details->pluck('booking_id')->unique()->filter()->toArray();  

        $booking_size_details = DB::table('mr_booking as cpd')
        ->leftJoin('mr_booking_details as cpsd','cpsd.booking_id','cpd.id')
        ->leftJoin('mr_booking_size_details as cpzd','cpzd.booking_id','cpd.id')
        ->whereIn('cpd.id',$details_id)
        ->selectRaw("cpd.id as booking_id,null as cm_pi_details_id, NULLIF(COALESCE(cpsd.clr_id,cpsd.crl_id,cpzd.clr_id,cpd.mr_material_color_id),0) as clr_id,NULLIF(cpsd.size_id,0) as size_id,
            COALESCE(cpzd.qty,cpsd.garment_qty,cpd.qty) as garments_qty,
            cpsd.shade_id,cpsd.brand,cpsd.tex_id,
            COALESCE(cpzd.tape_id,cpsd.tape_id) as tape_id,
            NULLIF(COALESCE(cpzd.po_id,cpsd.po_id),0) as po_id,NULLIF(cpsd.country_id,0) as cnt_id,COALESCE(cpzd.unit_consumption,cpsd.unit_consumption,cpd.booking_consumption) as consumption,
            cpsd.size_name,COALESCE(cpzd.size_length,cpsd.size_length) as size_length,COALESCE(cpzd.mr_product_size_name,cpsd.mr_product_size_name) as mr_product_size_name,
            COALESCE(cpzd.booking_qty,cpsd.qty,cpd.booking_qty) as pi_qty,null as receive_qty,null as import_child_pi_id,null as pi_size_details_id,
            cpsd.id as booking_details_id,cpzd.id as booking_zipper_details_id,NULLIF(cpd.art_id,0) as art_id,
            null as pi_zipper_details_id,'0' as lock_status,'0' as issued_qty")
        ->orderBy('cpd.id','asc')
        ->get();

        $po_data = DB::table('mr_purchase_order')->whereIn('po_id',$booking_size_details->pluck('po_id')->unique()->filter()->toArray())->pluck('po_no','po_id')->toArray();
        $country_data = DB::table('mr_country')->whereIn('cnt_id',$booking_size_details->pluck('cnt_id')->unique()->filter()->toArray())->pluck('cnt_name','cnt_id')->toArray();
        $art_data = DB::table('mr_article')->whereIn('id',$booking_size_details->pluck('art_id')->unique()->filter()->toArray())->pluck('art_name','id')->toArray();
        $clr_data = DB::table('mr_material_color')->whereIn('clr_id',$booking_size_details->pluck('clr_id')->unique()->filter()->toArray())->selectRaw("clr_id,(CASE WHEN clr_addt_name IS NOT NULL THEN CONCAT(clr_name,' (',clr_addt_name,')') ELSE clr_name END) as clr_name")->pluck('clr_name','clr_id')->toArray();
        $tape_data = DB::table('mr_tape_color')->whereIn('id',$booking_size_details->pluck('tape_id')->unique()->filter()->toArray())->pluck('tape_color','id')->toArray();
        $size_data = DB::table('mr_product_size')->whereIn('id',$booking_size_details->pluck('size_id')->unique()->filter()->toArray())->pluck('mr_product_pallete_name','id')->toArray();
        $size_name = $booking_size_details->pluck('size_name','size_name')->unique()->filter()->toArray();
        $size_length = $booking_size_details->pluck('size_length','size_length')->unique()->filter()->toArray();
        $shade_data = DB::table('mr_supplier_shades')->whereIn('id',$booking_size_details->pluck('shade_id')->unique()->filter()->toArray())->pluck('shade_name','id')->toArray();
        $brand_data = DB::table('mr_thread_brand')->whereIn('id',$booking_size_details->pluck('brand')->unique()->filter()->toArray())->pluck('name','id')->toArray();
        $tex_data = DB::table('mr_tex_count')->whereIn('id',$booking_size_details->pluck('tex_id')->unique()->filter()->toArray())->selectRaw("id,CONCAT(tex_name,' (',length,'M)', tex_type) as name")->get()->pluck('name','id')->toArray();
       
        // $booking_size_details = $booking_size_details->groupBy('booking_id');
        $pi_size_ids   = $booking_size_details->pluck('booking_details_id')->unique()->filter()->toArray();
        $pi_zipper_ids = $booking_size_details->pluck('booking_zipper_details_id')->unique()->filter()->toArray();

        $prev_data = DB::table('mbm_store_inventory.st_accessories_details')
            ->where(function($q) use ($pi_size_ids, $pi_zipper_ids) {
                $q->whereIn('booking_details_id', $pi_size_ids)
                ->orWhereIn('booking_zipper_details_id', $pi_zipper_ids);
            })
            ->selectRaw("
                booking_details_id,
                booking_zipper_details_id,
                SUM(CASE WHEN booking_details_id IS NOT NULL THEN receive_qty ELSE 0 END) as size_qty,
                SUM(CASE WHEN booking_zipper_details_id IS NOT NULL THEN receive_qty ELSE 0 END) as zipper_qty
            ")
            ->groupBy('booking_details_id', 'booking_zipper_details_id')
            ->get();

        // Get qty by pi_size_details_id
        $size_qty_map = $prev_data->whereNotNull('booking_details_id')
            ->groupBy('booking_details_id')
            ->map(fn($rows) => $rows->sum('size_qty'));

        // Get qty by pi_zipper_details_id  
        $zipper_qty_map = $prev_data->whereNotNull('booking_zipper_details_id')
            ->groupBy('booking_zipper_details_id')
            ->map(fn($rows) => $rows->sum('zipper_qty'));

        $booking_size_details =  $booking_size_details->map(function($q) use ($size_qty_map,$zipper_qty_map){
            $q->prev_rcv_qty = 0;
            if($q->booking_details_id && isset($size_qty_map[$q->booking_details_id]))
            {
                 $q->prev_rcv_qty = $size_qty_map[$q->booking_details_id];
            }
            if($q->booking_zipper_details_id && isset($zipper_qty_map[$q->booking_zipper_details_id]))
            {
                 $q->prev_rcv_qty = $zipper_qty_map[$q->booking_zipper_details_id];
            }
           
            return $q;
        })->groupBy('booking_id');


        $getOptions = function ($collection, $key, $nameMap = []) {
            return $collection
                ->pluck($key)
                ->unique()
                ->filter(fn($id) => !is_null($id) && $id !== '' && (string)$id !== '0')
                ->map(function ($id) use ($nameMap) {
                    return [
                        'id'   => is_numeric($id) ? (int) $id : $id,
                        'name' => $nameMap[$id] ?? $id,
                    ];
                })
                ->values()
                ->toArray();
        };

        $optionMaps = [
            'po_id'       => $po_data,
            'cnt_id'      => $country_data,
            'art_id'      => $art_data,
            'clr_id'      => $clr_data,
            'tape_id'     => $tape_data,
            'size_id'     => $size_data,
            'size_name'   => $size_name,
            'size_length' => $size_length,
            'shade_id'    => $shade_data,
            'brand'       => $brand_data,
            'tex_id'      => $tex_data,
        ];

        $pi_data =   $booking_details->map(function($q) use ($booking_size_details,$optionMaps,$getOptions){
            $q->expand = true;
            $q->checked = true;
            $q->bin_id = null;
            $q->po_source = 1;//1=Order Wise PO,2=Style Wise PO
            $q->clr_source = 1;//1=PO Color,2=All Color
            $q->art_id = $q->art_id > 0 ? (int) $q->art_id : null;
            $q->uom = (int) $q->uom ?? null;
            $sizeDetailsCollection = collect($booking_size_details[$q->booking_id] ?? []);
             if ($sizeDetailsCollection->isEmpty()) {
                return null;
            }
            $visibilityConditions = [
                'po_id'       => true,
                'cnt_id'      => $sizeDetailsCollection->where('cnt_id', '>', 0)->count() > 0,
                'art_id'      => true,
                'clr_id'      => true,
                'tape_id'     => $sizeDetailsCollection->where('tape_id', '>', 0)->count() > 0,
                'size_id'     => $sizeDetailsCollection->where('size_id', '>', 0)->count() > 0,
                'size_name'   => $sizeDetailsCollection->filter(fn($q) => (empty($q->size_id) || $q->size_id == 0) && !empty($q->size_name) )->count() > 0,
                'size_length' => $sizeDetailsCollection->where('size_length', '>', 0)->count() > 0,
                'shade_id'    => $sizeDetailsCollection->where('shade_id', '>', 0)->count() > 0,
                'brand'       => $sizeDetailsCollection->where('brand', '>', 0)->count() > 0,
                'tex_id'      => $sizeDetailsCollection->where('tex_id', '>', 0)->count() > 0,
            ];
            $q->size_details = $sizeDetailsCollection->values();
            $q->columns = array_map(function ($column) use ( $visibilityConditions, $optionMaps,$sizeDetailsCollection, $getOptions) {
                $key = $column['key'];

                $options = $getOptions( $sizeDetailsCollection, $key,$optionMaps[$key] ?? [] );
                return [
                    'key'          => $key,
                    'title'        => $column['value'],
                    'options'      => $options,
                    'selected'     => [],
                    'search'       => null,
                    'global_value' => null,
                    'visible'      => $visibilityConditions[$key] ?? false,
                ];
            }, self::COLUMNS);
            return $q;
        })->filter()->values();
        return $pi_data;
    }

    private function pi_data()
    {
        $pi_details = DB::table('cm_pi_master as pi')
            ->join('cm_pi_details as cpd','cpd.pi_id','pi.id')
            ->join('mr_order_entry as o','cpd.order_id','o.order_id')
            ->join('mr_style as s','o.mr_style_stl_id','s.stl_id')
            ->join('mr_cat_item as i', 'cpd.mr_cat_item_id', 'i.id')
            ->where('pi.id',$this->ref_id)
            ->selectRaw("pi.id as cm_pi_master_id,cpd.id as cm_pi_details_id,null as import_child_id,null as import_child_details_id,cpd.mr_cat_item_id,i.item_name,
            i.ref_item,pi.pi_no,cpd.mr_order_bom_costing_booking_id as bom_id,cpd.pi_qty as total_pi_qty,null as total_receive_qty,cpd.uom,NULLIF(cpd.art_id,0) as art_id,
            cpd.consumption,cpd.garments_qty,cpd.depends_on,o.order_id,o.order_code,s.stl_id,s.stl_no,
            CONCAT('PI No: ',pi.pi_no,' | Order: ',o.order_code,' | Item: ',i.item_name) as filter_name,null as booking_master_id,null as booking_id,
             CONCAT_WS('_',pi.id,cpd.mr_order_bom_costing_booking_id) as filter_key
            ")
            ->orderBy('pi.id','asc')
            ->orderBy('cpd.mr_cat_item_id','asc')
            ->get();

        // $this->order_ids = array_merge($this->order_ids, $pi_details->pluck('order_id')->unique()->filter()->toArray());
        // $this->style_ids = array_merge( $this->style_ids,$pi_details->pluck('stl_id')->unique()->filter()->toArray());

        $cm_pi_details_id = $pi_details->pluck('cm_pi_details_id')->unique()->filter()->toArray();  

        $pi_size_details = DB::table('cm_pi_details as cpd')
        ->leftJoin('cm_pi_size_details as cpsd','cpsd.cm_pi_details_id','cpd.id')
        ->leftJoin('cm_pi_zipper_details as cpzd','cpzd.cm_pi_details_id','cpd.id')
        ->whereIn('cpd.id',$cm_pi_details_id)
        ->selectRaw("cpd.id as cm_pi_details_id, NULLIF(COALESCE(cpsd.clr_id,cpzd.clr_id,cpd.clr_id),0) as clr_id,NULLIF(cpsd.size_id,0) as size_id,
            COALESCE(cpzd.qty,cpsd.garment_qty) as garments_qty,
            cpsd.shade_id,cpsd.brand,cpsd.tex_id,COALESCE(cpzd.tape_id,cpsd.tape_id) as tape_id,
            NULLIF(COALESCE(cpzd.po_id,cpsd.po_id),0) as po_id,NULLIF(cpsd.country_id,0) as cnt_id,cpsd.pi_unit_consumption as consumption,cpsd.size_name,
            COALESCE(cpzd.size_length,cpsd.size_length) as size_length,COALESCE(cpzd.mr_product_size_name,cpsd.mr_product_size_name) as mr_product_size_name,
            COALESCE(cpzd.pi_qty,cpsd.pi_qty,cpd.pi_qty) as pi_qty,null as receive_qty,null as import_child_pi_id,cpsd.id as pi_size_details_id,
            null as booking_details_id,null as booking_zipper_details_id,NULLIF(cpd.art_id,0) as art_id,
            cpzd.id as pi_zipper_details_id,'0' as lock_status,'0' as issued_qty")
        ->orderBy('cpd.id','asc')
        ->get();

        $po_data = DB::table('mr_purchase_order')->whereIn('po_id',$pi_size_details->pluck('po_id')->unique()->filter()->toArray())->pluck('po_no','po_id')->toArray();
        $country_data = DB::table('mr_country')->whereIn('cnt_id',$pi_size_details->pluck('cnt_id')->unique()->filter()->toArray())->pluck('cnt_name','cnt_id')->toArray();
        $art_data = DB::table('mr_article')->whereIn('id',$pi_size_details->pluck('art_id')->unique()->filter()->toArray())->pluck('art_name','id')->toArray();
        $clr_data = DB::table('mr_material_color')->whereIn('clr_id',$pi_size_details->pluck('clr_id')->unique()->filter()->toArray())->selectRaw("clr_id,(CASE WHEN clr_addt_name IS NOT NULL THEN CONCAT(clr_name,' (',clr_addt_name,')') ELSE clr_name END) as clr_name")->pluck('clr_name','clr_id')->toArray();
        $tape_data = DB::table('mr_tape_color')->whereIn('id',$pi_size_details->pluck('tape_id')->unique()->filter()->toArray())->pluck('tape_color','id')->toArray();
        $size_data = DB::table('mr_product_size')->whereIn('id',$pi_size_details->pluck('size_id')->unique()->filter()->toArray())->pluck('mr_product_pallete_name','id')->toArray();
        $size_name = $pi_size_details->pluck('size_name','size_name')->unique()->filter()->toArray();
        $size_length = $pi_size_details->pluck('size_length','size_length')->unique()->filter()->toArray();
        $shade_data = DB::table('mr_supplier_shades')->whereIn('id',$pi_size_details->pluck('shade_id')->unique()->filter()->toArray())->pluck('shade_name','id')->toArray();
        $brand_data = DB::table('mr_thread_brand')->whereIn('id',$pi_size_details->pluck('brand')->unique()->filter()->toArray())->pluck('name','id')->toArray();
        $tex_data = DB::table('mr_tex_count')->whereIn('id',$pi_size_details->pluck('tex_id')->unique()->filter()->toArray())->selectRaw("id,CONCAT(tex_name,' (',length,'M)', tex_type) as name")->get()->pluck('name','id')->toArray();
       
        $pi_size_ids   = $pi_size_details->pluck('pi_size_details_id')->unique()->filter()->toArray();
        $pi_zipper_ids = $pi_size_details->pluck('pi_zipper_details_id')->unique()->filter()->toArray();

        $prev_data = DB::table('mbm_store_inventory.st_accessories_details')
            ->where(function($q) use ($pi_size_ids, $pi_zipper_ids) {
                $q->whereIn('cm_pi_size_details_id', $pi_size_ids)
                ->orWhereIn('cm_pi_zipper_details_id', $pi_zipper_ids);
            })
            ->selectRaw("
                cm_pi_size_details_id,
                cm_pi_zipper_details_id,
                SUM(CASE WHEN cm_pi_size_details_id IS NOT NULL THEN receive_qty ELSE 0 END) as size_qty,
                SUM(CASE WHEN cm_pi_zipper_details_id IS NOT NULL THEN receive_qty ELSE 0 END) as zipper_qty
            ")
            ->groupBy('cm_pi_size_details_id', 'cm_pi_zipper_details_id')
            ->get();

        // Get qty by pi_size_details_id
        $size_qty_map = $prev_data->whereNotNull('cm_pi_size_details_id')
            ->groupBy('cm_pi_size_details_id')
            ->map(fn($rows) => $rows->sum('size_qty'));

        // Get qty by pi_zipper_details_id  
        $zipper_qty_map = $prev_data->whereNotNull('cm_pi_zipper_details_id')
            ->groupBy('cm_pi_zipper_details_id')
            ->map(fn($rows) => $rows->sum('zipper_qty'));

        $pi_size_details =  $pi_size_details->map(function($q) use ($size_qty_map,$zipper_qty_map){
            $q->prev_rcv_qty = 0;
            if($q->pi_size_details_id && isset($size_qty_map[$q->pi_size_details_id]))
            {
                 $q->prev_rcv_qty = $size_qty_map[$q->pi_size_details_id];
            }
            if($q->pi_zipper_details_id && isset($zipper_qty_map[$q->pi_zipper_details_id]))
            {
                 $q->prev_rcv_qty = $zipper_qty_map[$q->pi_zipper_details_id];
            }
           
            return $q;
        })->groupBy('cm_pi_details_id');

        $getOptions = function ($collection, $key, $nameMap = []) {
            return $collection
                ->pluck($key)
                ->unique()
                ->filter(fn($id) => !is_null($id) && $id !== '' && (string)$id !== '0')
                ->map(function ($id) use ($nameMap) {
                    return [
                        'id'   => is_numeric($id) ? (int) $id : $id,
                        'name' => $nameMap[$id] ?? $id,
                    ];
                })
                ->values()
                ->toArray();
        };

        $optionMaps = [
            'po_id'       => $po_data,
            'cnt_id'      => $country_data,
            'art_id'      => $art_data,
            'clr_id'      => $clr_data,
            'tape_id'     => $tape_data,
            'size_id'     => $size_data,
            'size_name'   => $size_name,
            'size_length' => $size_length,
            'shade_id'    => $shade_data,
            'brand'       => $brand_data,
            'tex_id'      => $tex_data,
        ];

        $pi_data =   $pi_details->map(function($q) use ($pi_size_details,$optionMaps,$getOptions){
            $q->expand = true;
            $q->checked = true;
            $q->bin_id = null;
            $q->po_source = 1;//1=Order Wise PO,2=Style Wise PO
            $q->clr_source = 1;//1=PO Color,2=All Color
            $q->art_id = $q->art_id > 0 ? (int) $q->art_id : null;
            $q->uom = (int) $q->uom ?? null;
            $sizeDetailsCollection = collect($pi_size_details[$q->cm_pi_details_id] ?? []);
            if ($sizeDetailsCollection->isEmpty()) {
                return null;
            }
            $visibilityConditions = [
                'po_id'       => true,
                'cnt_id'      => $sizeDetailsCollection->where('cnt_id', '>', 0)->count() > 0,
                'art_id'      => true,
                'clr_id'      => true,
                'tape_id'     => $sizeDetailsCollection->where('tape_id', '>', 0)->count() > 0,
                'size_id'     => $sizeDetailsCollection->where('size_id', '>', 0)->count() > 0,
                'size_name'   => $sizeDetailsCollection->filter(fn($q) => (empty($q->size_id) || $q->size_id == 0) && !empty($q->size_name) )->count() > 0,
                'size_length' => $sizeDetailsCollection->where('size_length', '>', 0)->count() > 0,
                'shade_id'    => $sizeDetailsCollection->where('shade_id', '>', 0)->count() > 0,
                'brand'       => $sizeDetailsCollection->where('brand', '>', 0)->count() > 0,
                'tex_id'      => $sizeDetailsCollection->where('tex_id', '>', 0)->count() > 0,
            ];
            $q->size_details = $sizeDetailsCollection->values();
            $q->columns = array_map(function ($column) use ( $visibilityConditions, $optionMaps,$sizeDetailsCollection, $getOptions) {
                $key = $column['key'];

                $options = $getOptions( $sizeDetailsCollection, $key,$optionMaps[$key] ?? [] );
                return [
                    'key'          => $key,
                    'title'        => $column['value'],
                    'options'      => $options,
                    'selected'     => [],
                    'search'       => null,
                    'global_value' => null,
                    'visible'      => $visibilityConditions[$key] ?? false,
                ];
            }, self::COLUMNS);
            return $q;
        })->filter()->values();
        return $pi_data;

    }

    public function foreign_pi_data()
    {
        $import_child = DB::table('mbmcomm.import_child as ic')
            ->join('mbmcomm.import_child_item_details as icd','icd.import_child_id','ic.id')
            ->join('cm_pi_master as pi','ic.cm_pi_master_id','pi.id')
            ->join('cm_pi_details as cpd','icd.cm_pi_details_id','cpd.id')
            ->join('mr_order_entry as o','icd.order_id','o.order_id')
            ->join('mr_style as s','o.mr_style_stl_id','s.stl_id')
            ->join('mr_cat_item as i','i.id','icd.mr_cat_item_id')
            ->where('ic.import_id',$this->import_master_id)
            ->where('ic.cm_pi_master_id',$this->ref_id)
            ->selectRaw("ic.id as import_child_id,icd.id as import_child_details_id,ic.cm_pi_master_id,icd.cm_pi_details_id,icd.mr_cat_item_id,i.item_name,
            i.ref_item,pi.pi_no,cpd.mr_order_bom_costing_booking_id as bom_id,icd.qty as total_pi_qty,null as total_receive_qty,icd.uom,NULLIF(cpd.art_id,0) as art_id,
            cpd.consumption,cpd.garments_qty,cpd.depends_on,o.order_id,o.order_code,s.stl_id,s.stl_no,
            CONCAT('PI No: ',pi.pi_no,' | Order: ',o.order_code,' | Item: ',i.item_name) as filter_name,null as booking_master_id,null as booking_id,
             CONCAT_WS('_',ic.id,cpd.mr_order_bom_costing_booking_id) as filter_key
            ")
            ->orderBy('ic.cm_pi_master_id','asc')
            ->orderBy('icd.mr_cat_item_id','asc')
            ->get();

        // $this->order_ids = $import_child->pluck('order_id')->unique()->filter()->toArray();
        // $this->style_ids = $import_child->pluck('stl_id')->unique()->filter()->toArray();

        $import_child_detail_ids = $import_child->pluck('import_child_details_id')->unique()->filter()->toArray();  

        $import_child_details = DB::table("mbmcomm.import_child_pi as icp")
            ->leftJoin('cm_pi_size_details as cpsd','icp.cm_pi_size_details_id','cpsd.id')
            ->leftJoin('cm_pi_zipper_details as cpzd','icp.cm_pi_zipper_details_id','cpzd.id')
            ->whereIn('icp.import_child_item_details_id',$import_child_detail_ids)
            ->selectRaw("icp.id as import_child_pi_id,icp.import_child_item_details_id,icp.cm_pi_size_details_id as pi_size_details_id,icp.cm_pi_zipper_details_id as pi_zipper_details_id,
            icp.tape_id,cpsd.shade_id,cpsd.brand,cpsd.tex_id,NULLIF(icp.clr_id, 0) as clr_id,
            NULLIF(icp.country_id, 0) as cnt_id,icp.size_length,cpsd.size_name,icp.mr_product_size_name,icp.qty as pi_qty,
            null as receive_qty,icp.garment_qty as garments_qty,icp.consumption,NULLIF(icp.po_id, 0) as po_id,NULLIF(cpsd.size_id, 0) as size_id,null as art_id,
            null as booking_details_id,null as booking_zipper_details_id,null as prev_rcv_qty,'0' as lock_status,'0' as issued_qty")
            ->orderBy('icp.id','asc')
            ->get();
            
        $po_data = DB::table('mr_purchase_order')->whereIn('po_id',$import_child_details->pluck('po_id')->unique()->filter()->toArray())->pluck('po_no','po_id')->toArray();
        $country_data = DB::table('mr_country')->whereIn('cnt_id',$import_child_details->pluck('cnt_id')->unique()->filter()->toArray())->pluck('cnt_name','cnt_id')->toArray();
        $art_data = DB::table('mr_article')->whereIn('id',$import_child_details->pluck('art_id')->unique()->filter()->toArray())->pluck('art_name','id')->toArray();
        $clr_data = DB::table('mr_material_color')->whereIn('clr_id',$import_child_details->pluck('clr_id')->unique()->filter()->toArray())->selectRaw("clr_id,(CASE WHEN clr_addt_name IS NOT NULL THEN CONCAT(clr_name,' (',clr_addt_name,')') ELSE clr_name END) as clr_name")->pluck('clr_name','clr_id')->toArray();
        $tape_data = DB::table('mr_tape_color')->whereIn('id',$import_child_details->pluck('tape_id')->unique()->filter()->toArray())->pluck('tape_color','id')->toArray();
        $size_data = DB::table('mr_product_size')->whereIn('id',$import_child_details->pluck('size_id')->unique()->filter()->toArray())->pluck('mr_product_pallete_name','id')->toArray();
        $size_name = $import_child_details->pluck('size_name','size_name')->unique()->filter()->toArray();
        $size_length = $import_child_details->pluck('size_length','size_length')->unique()->filter()->toArray();
        $shade_data = DB::table('mr_supplier_shades')->whereIn('id',$import_child_details->pluck('shade_id')->unique()->filter()->toArray())->pluck('shade_name','id')->toArray();
        $brand_data = DB::table('mr_thread_brand')->whereIn('id',$import_child_details->pluck('brand')->unique()->filter()->toArray())->pluck('name','id')->toArray();
        $tex_data = DB::table('mr_tex_count')->whereIn('id',$import_child_details->pluck('tex_id')->unique()->filter()->toArray())->selectRaw("id,CONCAT(tex_name,' (',length,'M)', tex_type) as name")->get()->pluck('name','id')->toArray();
        
        $import_child_prev_data = DB::table('mbm_store_inventory.st_accessories_details')->whereIn('import_child_pi_id',$import_child_details->pluck('import_child_pi_id')->unique()->toArray())
        ->selectRaw("import_child_pi_id,SUM(receive_qty) as qty")->groupBy('import_child_pi_id')->get()->keyBy('import_child_pi_id');

        $import_child_details =  $import_child_details->map(function($q) use ($import_child_prev_data){
            $q->prev_rcv_qty = $import_child_prev_data[$q->import_child_pi_id]->qty ?? 0;
            return $q;
        })->groupBy('import_child_item_details_id');

   
   
        $getOptions = function ($collection, $key, $nameMap = []) {
            return $collection
                ->pluck($key)
                ->unique()
                ->filter(fn($id) => !is_null($id) && $id !== '' && (string)$id !== '0')
                ->map(function ($id) use ($nameMap) {
                    return [
                        'id'   => is_numeric($id) ? (int) $id : $id,
                        'name' => $nameMap[$id] ?? $id,
                    ];
                })
                ->values()
                ->toArray();
        };

        $optionMaps = [
            'po_id'       => $po_data,
            'cnt_id'      => $country_data,
            'art_id'      => $art_data,
            'clr_id'      => $clr_data,
            'tape_id'     => $tape_data,
            'size_id'     => $size_data,
            'size_name'   => $size_name,
            'size_length' => $size_length,
            'shade_id'    => $shade_data,
            'brand'       => $brand_data,
            'tex_id'      => $tex_data,
        ];

        $pi_data = $import_child->map(function($q) use ($import_child_details,$optionMaps,$getOptions){
            $q->expand = true;
            $q->checked = true;
            $q->bin_id = null;
            $q->po_source = 1;//1=Order Wise PO,2=Style Wise PO
            $q->clr_source = 1;//1=PO Color,2=All Color
            $q->art_id = $q->art_id > 0 ? (int) $q->art_id : null;
            $q->uom = (int) $q->uom ?? null;
            $sizeDetailsCollection = collect($import_child_details[$q->import_child_details_id] ?? []);
            if ($sizeDetailsCollection->isEmpty()) {
                return null;
            }
            $visibilityConditions = [
                'po_id'       => true,
                'cnt_id'      => $sizeDetailsCollection->where('cnt_id', '>', 0)->count() > 0,
                'art_id'      => true,
                'clr_id'      => true,
                'tape_id'     => $sizeDetailsCollection->where('tape_id', '>', 0)->count() > 0,
                'size_id'     => $sizeDetailsCollection->where('size_id', '>', 0)->count() > 0,
                'size_name'   => $sizeDetailsCollection->filter(fn($q) => (empty($q->size_id) || $q->size_id == 0) && !empty($q->size_name) )->count() > 0,
                'size_length' => $sizeDetailsCollection->where('size_length', '>', 0)->count() > 0,
                'shade_id'    => $sizeDetailsCollection->where('shade_id', '>', 0)->count() > 0,
                'brand'       => $sizeDetailsCollection->where('brand', '>', 0)->count() > 0,
                'tex_id'      => $sizeDetailsCollection->where('tex_id', '>', 0)->count() > 0,
            ];
            $q->size_details = $sizeDetailsCollection->values();
            $q->columns = array_map(function ($column) use ( $visibilityConditions, $optionMaps,$sizeDetailsCollection, $getOptions) {
                $key = $column['key'];

                $options = $getOptions( $sizeDetailsCollection, $key,$optionMaps[$key] ?? [] );
                return [
                    'key'          => $key,
                    'title'        => $column['value'],
                    'options'      => $options,
                    'selected'     => [],
                    'search'       => null,
                    'global_value' => null,
                    'visible'      => $visibilityConditions[$key] ?? false,
                ];
            }, self::COLUMNS);
            return $q;
        })->filter()->values();
        return $pi_data;
    }

    public function returnToDraftStage(int $id)
    {
        $data['status'] = 'error';
        try {
            $gateIn = GateIn::findOrFail($id)->update(['packing_status'=>1,'bin_status' => 1]);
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
