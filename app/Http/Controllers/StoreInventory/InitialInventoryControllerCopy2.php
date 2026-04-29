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
            if($gateIn->packing_status == 2){
                $data['message'] = "This challan packing entry has already been completed.";
                return;
            }
            $gateIn->update([
                'package'     => $request->package,
                'pkg_uom_id'     => $request->pkg_uom_id,
                'packing_status' => $request->packing_status,
                'updated_by'     => $userId
            ]);
            $pi_data = collect($request->pi_data)->where('total_receive_qty','>',0)->all();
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
                            if(in_array($pi['mr_cat_item_id'],[38,167,632]))//38=Sewing Thread,167=Thread,632=D-CORE
                            {
                                if(empty($value['clr_id'] ) || empty($value['shade_id']) || empty($value['tex_id']) || empty($value['brand']))
                                {
                                    $data['message'] = "Sewing Thread, Thread and D-CORE item color, shade, tex and brand is mandatory";
                                     return response()->json($data);
                                }
                            }
                            if(in_array($pi['mr_cat_item_id'],[26,189,586,636]))//38=Sewing Thread,167=Thread,632=D-CORE
                            {
                                if(empty($value['clr_id'] ) || empty($value['tape_id']) || empty($value['size_length']))
                                {
                                    $data['message'] = "Zipper,Drawcord,Hidden Zipper and Draw Cord item color, tape color and size length is mandatory";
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
                                // 'booking_details_id' => $value['booking_details_id'], 
                                // 'booking_zipper_details_id' => $value['booking_zipper_details_id'], 
                                // 'cm_pi_size_details_id' => $value['pi_size_details_id'], 
                                // 'cm_pi_zipper_details_id' => $value['pi_zipper_details_id'], 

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
            if($gateIn->import_master_id && $request->packing_status == 2)
            {
                $import_qty = DB::table('mbmcomm.import_child_pi')->where('import_id',$gateIn->import_master_id)->sum('qty');
                $received_qty = DB::table('mbm_store_inventory.gate_in as gi')
                ->join("mbm_store_inventory.st_accessories_details as a",'a.gate_in_id','gi.id')
                ->where('gi.import_master_id',$gateIn->import_master_id)
                ->sum('receive_qty');

               
                DB::table('mbmcomm.import_master')->where('id',$gateIn->import_master_id)->update(['store_receive_status' => $received_qty >= $import_qty ? 1 : 2,'packing_status' => 2]);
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
        // dd($request->all());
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
            $pi_data = collect($request->pi_data)->where('total_receive_qty','>',0)->all();
            $new_details_id = [];
            $new_acc_details_id = [];
            if(count($pi_data) > 0)
            {
                
                if(!$accesories_details_data->isEmpty())
                {
                    $acc_code = (int) $accesories_details_data->last()->barcode;
                    $acc_code++;
                }else{
                    $acc_code = (int) $this->generateBarcode($gateIn->id);
                }
    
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
                            $new_details_id[] = $pi['gi_details_id'];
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
                            $new_details_id[] =  $gateInDetails->id;
                        }
                            
                        if($gateInDetails)
                        {
                            foreach ($pi['size_details'] as $sd_key => $value) {
                                if($value['receive_qty'] > 0)
                                {
                                    if(in_array($pi['mr_cat_item_id'],[38,167,632]))//38=Sewing Thread,167=Thread,632=D-CORE
                                    {
                                        if(empty($value['clr_id'] ) || empty($value['shade_id']) || empty($value['tex_id']) || empty($value['brand']))
                                        {
                                            $data['message'] = "Sewing Thread, Thread and D-CORE item color, shade, tex and brand is mandatory";
                                            return response()->json($data);
                                        }
                                    }
                                    if(in_array($pi['mr_cat_item_id'],[26,189,586,636]))//38=Sewing Thread,167=Thread,632=D-CORE
                                    {
                                        if(empty($value['clr_id'] ) || empty($value['tape_id']) || empty($value['size_length']))
                                        {
                                            $data['message'] = "Zipper,Drawcord,Hidden Zipper and Draw Cord item color, tape color and size length is mandatory";
                                            return response()->json($data);
                                        }
                                    }
                                    $poIds = collect($pi['size_details'])->pluck('po_id')->unique()->filter()->values()->toArray();
                                    $orderStyleByPo = DB::table("mr_purchase_order as p")
                                        ->select('o.order_id', 's.stl_id', 'p.po_id')
                                        ->leftJoin('mr_order_entry as o', 'o.order_id', 'p.mr_order_entry_order_id')
                                        ->leftJoin('mr_style as s', 's.stl_id', 'o.mr_style_stl_id')
                                        ->where('p.po_id', $poIds)->get()->keyBy('po_id');
          
                                    if(isset($value['id']) && !empty($value['id']))
                                    {
                                        $acc_details = StAccessoriesDetail::findOrFail($value['id']);
                                        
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
                                        $new_acc_details_id[] = $acc_details->id;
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
                                        $acc_code++;
                                        $new_acc_details_id[] = $acc_details->id;
                                    }
                                    
                                }
                            }
                            
                        }
                       
                }

                $remove_details_id        = array_diff($old_details_id,$new_details_id);
                $remove_acc_details_id    = array_diff($old_acc_details_id,$new_acc_details_id);
                if(count($remove_acc_details_id) > 0)
                {
                    StAccessoriesDetail::whereIn('id',$remove_acc_details_id)->delete();
                }
                if(count($remove_details_id) > 0)
                {
                    StAccessoriesDetail::whereIn('gate_in_details_id',$remove_details_id)->delete();
                    GateInDetails::whereIn('id',$remove_details_id)->delete();
                   
                }
                
               $all_accesories_details  = $this->all_accessories_details($gateIn->id);
                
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

    private function all_accessories_details($gateInID)
    {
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
        
        $acc_inspaction_code = (int) $this->generateBarcode($gateIn->id);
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
            $accInspection = AccessoriesInspection::create([
                'acc_code' => $acc_inspaction_code,
                'inspection_id' => $inspectionMaster->id,
                'gi_child_id' => $value->id,
                'received_qty' => $value->receive_qty
            ]);

            $st_accessories_inspection[$value->id] = $accInspection->id;
            $acc_inspaction_code++;
        }
        $acc_inspaction_summary_code = (int) $this->generateBarcode($gateIn->id);
        $acc_inspection_summary = $accessories->groupBy('inspection_summary_key')->map(function($q) use (&$acc_inspaction_summary_code,$gateIn,$inspectionMaster,$st_accessories_inspection){
            $data = $q->first();
            $summary = [
                'acc_code' => $acc_inspaction_summary_code ,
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
            $acc_inspaction_summary_code++;
            return $summary;
        })->values()->toArray();
        AccessoriesInspectionSummary::insert($acc_inspection_summary);
        $stInventoryData = [];
       
        foreach ($accessories as $key => $value) {
            $stInventoryData[] = [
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
        }
        $stInventory = StInventory::insert($stInventoryData);
        
        // $stockData = $accessories->groupBy('group_key')->map(function($q){
        //     $data = $q->first();
        //     $qty = $q->sum('receive_qty');
        //     $groupKey = implode('-', [
        //                         $data->order_id ?? 0,
        //                         $data->unit_id ?? 0,
        //                         $data->mr_cat_item_id ?? 0,
        //                         $data->po_id ?? 0,
        //                         $data->cnt_id ?? 0,
        //                         $data->clr_id ?? 0,
        //                         $data->size_id ?? 0,
        //                         $data->tape_id ?? 0,
        //                         $data->size ?? 0,
        //                         $data->size_length ?? 0,
        //                         $data->shade_id ?? 0,
        //                         $data->tex_id ?? 0,
        //                         $data->brand ?? 0,
        //                         $data->bom_id ?? 0,
        //                         $data->art_id ?? 0,
        //                     ]);
        //     return [
        //         'group_key'     => $groupKey,
        //         'order_id' => $data->order_id, 
        //         'item_id' => $data->mr_cat_item_id, 
        //         'qty' => $qty, 
        //         'clr_id' => $data->clr_id, 
        //         'art_id' => $data->art_id, 
        //         'garment_qty' => $data->garments_qty, 
        //         'pi_consumption' => $data->consumption, 
        //         'uom_id' => $data->uom_id, 
        //         'item_type' => 2, 
        //         'size_length' => $data->size_length, 
        //         'shade_id' => $data->shade_id, 
        //         'thread_brand' => $data->brand, 
        //         'tex_id' => $data->tex_id, 
        //         'depends_on' => $data->depends_on, 
        //         'tape_id' => $data->tape_id, 
        //         'size_id' => $data->size_id, 
        //         'bin_id' => $data->bin_id, 
        //         'unit_id' => $data->unit_id, 
        //         'receive_qty' => $qty, 
        //         'order_qty'  => $data->order_qty, 
        //         'bom_id' => $data->bom_id, 
        //         'po_id' => $data->po_id, 
        //         'cnt_id'  => $data->cnt_id, 
        //         'size_name' => $data->size_name
        //     ];
        // })->values();

        // $existingStocks = StStocks::whereIn('order_id',$stockData->pluck('order_id')->unique()->filter()->toArray())
        // ->selectRaw(
        //     "CONCAT_WS('_',order_id,unit_id,IFNULL(item_id,0),IFNULL(po_id,0),IFNULL(cnt_id,0),IFNULL(clr_id,0),
        //             IFNULL(size_id,0),IFNULL(tape_id,0),IFNULL(size_name,0),IFNULL(size_length,0),IFNULL(shade_id,0),IFNULL(tex_id,0),
        //             IFNULL(thread_brand,0), IFNULL(bom_id,0),IFNULL(art_id,0)) as group_key,qty,receive_qty"
        // )->get()->keyBy('group_key');

        // select('*', DB::raw("
        //     CONCAT(
        //         order_id,'-',
        //         IFNULL(garment_qty,0),'-',
        //         IFNULL(pi_consumption,0),'-',
        //         IFNULL(art_id,0),'-',
        //         IFNULL(po_id,0),'-',
        //         IFNULL(cnt_id,0),'-',
        //         IFNULL(clr_id,0),'-',
        //         IFNULL(size_id,0),'-',
        //         IFNULL(tape_id,0),'-',
        //         IFNULL(size_name,0),'-',
        //         IFNULL(size_length,0),'-',
        //         IFNULL(shade_id,0),'-',
        //         IFNULL(thread_brand,0),'-',
        //         IFNULL(tex_id,0),'-',
        //         IFNULL(bom_id,0),'-',
        //         IFNULL(bin_id,0),'-',
        //         IFNULL(uom_id,0)
        //     ) as group_key
        // "))
        // ->whereIn(DB::raw("
        //     CONCAT(
        //         order_id,'-',
        //         IFNULL(garment_qty,0),'-',
        //         IFNULL(pi_consumption,0),'-',
        //         IFNULL(art_id,0),'-',
        //         IFNULL(po_id,0),'-',
        //         IFNULL(cnt_id,0),'-',
        //         IFNULL(clr_id,0),'-',
        //         IFNULL(size_id,0),'-',
        //         IFNULL(tape_id,0),'-',
        //         IFNULL(size_name,0),'-',
        //         IFNULL(size_length,0),'-',
        //         IFNULL(shade_id,0),'-',
        //         IFNULL(thread_brand,0),'-',
        //         IFNULL(tex_id,0),'-',
        //         IFNULL(bom_id,0),'-',
        //         IFNULL(bin_id,0),'-',
        //         IFNULL(uom_id,0)
        //     )
        // "), $groupKeys)
        // ->get()
        // ->keyBy('group_key');

        // Update or insert
        // $records = [];
        // foreach ($stockData as $value) {
        //     $key = $value['group_key'];
        //     if (isset($existingStocks[$key])) {
        //         $stock = $existingStocks[$key];
        //         $stock->qty += $value['qty'];
        //         $stock->receive_qty += $value['receive_qty'];
        //         $stock->updated_by = $userId;
        //         $stock->save();
        //     } else {
        //         unset($value['group_key']);
        //         $stock = StStocks::create(array_merge($value, ['created_by' => $userId]));
        //         if($stock){
        //             $records[] = $stock;
        //         }
        //     }
        // }
    }


    public function get_pi_info(int $gate_id)
    {
        $gate_in = DB::table(self::STORE_DB.'.gate_in as g')
            ->join('mr_supplier as s','g.mr_supplier_id','s.sup_id')
            ->leftJoin('mbmcomm.import_master as m','g.import_master_id','m.id')
            ->selectRaw("g.id,g.gate_in_code,g.challan_no,g.receiver_unit_id as unit_id,
            g.import_master_id,g.receive_date,g.package,g.pkg_uom_id,g.mr_supplier_id, s.sup_name,m.inv_no,
            m.transp_doc_no1 as bl_no,g.packing_status,g.bin_status,g.mr_buyer_b_id")
            ->where('g.id',$gate_id)
            ->first();
        $this->supplier_id = $gate_in->mr_supplier_id; 
        $this->buyer_id    = $gate_in->mr_buyer_b_id; 
        $this->unit_id     = $gate_in->unit_id; 

        $recived_data = [];
        if($gate_in->packing_status != 0)
        {
            $recived_data = $this->store_received_pi_data($gate_in);
        }
        $pi_data = [];
        if($gate_in->import_master_id)
        {
            $pi_data = $this->foreign_pi_data($gate_in);
        }else{
            $pi_data = $this->local_pi_booking_data($gate_in);
        }

        if(count($recived_data) > 0)
        {
            $final_data = collect($recived_data)->merge(collect($pi_data)->whereNotIn('filter_key',$recived_data->pluck('filter_key')->toArray()))->values();
        }else{
            $final_data = $pi_data->values();
        }

        $data = $this->library_data();
        $data['pi_data'] = $final_data;
        $data['gate_in'] = $gate_in;
        return response()->json($data);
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
            ->get();

        $style_wise_po = (clone $basePoQuery)
            ->join('mr_order_entry as o', 'po.mr_order_entry_order_id', 'o.order_id')
            ->whereIn('o.mr_style_stl_id', $this->style_ids)
            ->addSelect('o.order_id', 'o.mr_style_stl_id as stl_id')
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

    public function store_received_pi_data($gate_in)
    {

        $gate_in_details = DB::table(self::STORE_DB.'.gate_in_details as gid')
        ->leftJoin('mr_booking_masters as bm','gid.booking_master_id','bm.id')
        ->leftJoin('cm_pi_master as pi','gid.pi_id','pi.id')
        ->join('mr_order_entry as o','o.order_id','gid.order_id')
        ->join('mr_style as s','gid.stl_id','s.stl_id')
        ->join('mr_cat_item as i','i.id','gid.mr_cat_item_id')
        ->where('gid.gate_in_id',$gate_in->id)
        ->selectRaw("gid.id as gi_details_id,gid.pi_id as cm_pi_master_id,gid.booking_master_id,gid.cm_pi_details_id,gid.booking_id,
        gid.import_child_id,gid.import_child_details_id,COALESCE(bm.mr_booking_id,pi.pi_no) as pi_no,
        gid.pi_qty as total_pi_qty,gid.order_id,gid.mr_order_bom_costing_booking_id as bom_id,o.order_code,
        gid.stl_id,s.stl_no,gid.mr_cat_item_id,gid.art_id,gid.pi_uom_id as uom,gid.depends_on,i.item_name,gid.clr_source,gid.po_source,
        gid.receive_qty as total_receive_qty,gid.garment_qty as garments_qty,gid.consumption,gid.bin_id
        
        ")
        ->orderBy('gid.id','asc')
        ->get();

        $this->order_ids = array_merge($this->order_ids, $gate_in_details->pluck('order_id')->unique()->filter()->toArray());
        $this->style_ids = array_merge( $this->style_ids,$gate_in_details->pluck('stl_id')->unique()->filter()->toArray());

        $acc_details = DB::table(self::STORE_DB.'.st_accessories_details')
        ->where('gate_in_id',$gate_in->id)
        ->selectRaw("id, gate_in_id,gate_in_details_id, qty as pi_qty,receive_qty, mr_cat_item_id,art_id,po_id,cnt_id,clr_id,size_id, 
            size as size_name,size_length,tape_id,shade_id,tex_id, brand,depends_on,garments_qty, consumption, 
            bin_id,booking_details_id,booking_zipper_details_id, cm_pi_size_details_id as pi_size_details_id, 
            cm_pi_zipper_details_id as pi_zipper_details_id, import_child_pi_id, import_child_details_id
        ")
        ->orderBy('id','asc')
        ->get();
        

        if($gate_in->import_master_id)
        {
            $import_child_prev_data = DB::table('mbm_store_inventory.st_accessories_details')
            ->where('gate_in_id','<>',$gate_in->id)
            ->whereIn('import_child_pi_id',$acc_details->pluck('import_child_pi_id')->unique()->toArray())
            ->selectRaw("import_child_pi_id,SUM(receive_qty) as qty")->groupBy('import_child_pi_id')->get()->keyBy('import_child_pi_id');

            $acc_details = $acc_details->map(function($q) use ($import_child_prev_data){
                $q->prev_rcv_qty = $import_child_prev_data[$q->import_child_pi_id]->qty ?? 0;
                return $q;
            });
        }

        $acc_details = $acc_details->groupBy('gate_in_details_id')->toArray();

        $pi_data =   $gate_in_details->map(function($q) use ($acc_details){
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
            $q->columns = array_map(function ($column) use ($visibilityConditions) {
                return [
                    'key' => $column['key'],
                    'value' => $column['value'],
                    'search' => null,
                    'global_value' => null,
                    'visible' => $visibilityConditions[$column['key']] ?? false,
                ];
            }, self::COLUMNS);
            return $q->size_details->isNotEmpty() ? $q : null;
        })->filter()->values();
        return $pi_data;

    }

    public function local_pi_booking_data($gate_in)
    {
        $direct_gate_in_child = DB::table(self::STORE_DB.'.direct_gate_in_child')->where('gate_in_id',$gate_in->id)->get();
        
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

    private function booking_data($gate_in,$booking_ids)
    {
        $booking_details = DB::table('mr_booking_masters as bm')
            ->join('mr_booking as b','b.booking_master_id','bm.id')
            ->join('mr_order_entry as o','b.order_id','o.order_id')
            ->join('mr_style as s','o.mr_style_stl_id','s.stl_id')
            ->join('mr_cat_item as i', 'b.mr_cat_item_id', 'i.id')
            ->whereIn('bm.id',$booking_ids)
            ->selectRaw("null as cm_pi_master_id,null as cm_pi_details_id,null as import_child_id,null as import_child_details_id,
            bm.id as booking_master_id,b.id as booking_id,b.mr_cat_item_id,i.item_name,
            i.ref_item,bm.mr_booking_id as pi_no,b.mr_order_bom_costing_booking_id as bom_id,b.booking_qty as total_pi_qty,b.booking_qty as total_receive_qty,b.uom,b.art_id,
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
        ->selectRaw("cpd.id as booking_id,null as cm_pi_details_id, COALESCE(cpsd.clr_id,cpsd.crl_id,cpzd.clr_id,cpd.mr_material_color_id) as clr_id,cpsd.size_id,
            COALESCE(cpzd.qty,cpsd.garment_qty,cpd.qty) as garments_qty,
            cpsd.shade_id,cpsd.brand,cpsd.tex_id,
            COALESCE(cpzd.tape_id,cpsd.tape_id) as tape_id,
            COALESCE(cpzd.po_id,cpsd.po_id) as po_id,cpsd.country_id as cnt_id,COALESCE(cpzd.unit_consumption,cpsd.unit_consumption,cpd.booking_consumption) as consumption,
            cpsd.size_name,COALESCE(cpzd.size_length,cpsd.size_length) as size_length,COALESCE(cpzd.mr_product_size_name,cpsd.mr_product_size_name) as mr_product_size_name,
            COALESCE(cpzd.booking_qty,cpsd.qty,cpd.booking_qty) as pi_qty,null as receive_qty,null as import_child_pi_id,null as pi_size_details_id,
            cpsd.id as booking_details_id,cpzd.id as booking_zipper_details_id,cpd.art_id,
            null as pi_zipper_details_id")
        ->orderBy('cpd.id','asc')
        ->get()
        ->groupBy('booking_id');
        // dd($booking_size_details);

        $pi_data =   $booking_details->map(function($q) use ($booking_size_details,$gate_in){
            $q->expand = true;
            $q->checked = $gate_in->packing_status > 0 ? false : true;
            $q->bin_id = null;
            $q->po_source = 1;//1=Order Wise PO,2=Style Wise PO
            $q->clr_source = 1;//1=PO Color,2=All Color
            $q->art_id = $q->art_id > 0 ? (int) $q->art_id : null;
            $q->uom = (int) $q->uom ?? null;
            $sizeDetailsCollection = collect($booking_size_details[$q->booking_id] ?? []);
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
            $q->columns = array_map(function ($column) use ($visibilityConditions) {
                return [
                    'key' => $column['key'],
                    'value' => $column['value'],
                    'search' => null,
                    'global_value' => null,
                    'visible' => $visibilityConditions[$column['key']] ?? false,
                ];
            }, self::COLUMNS);
            return $q->size_details->isNotEmpty() ? $q : null;
        })->filter()->values();
        return $pi_data;
    }

    private function pi_data($gate_in,$pi_ids)
    {
        $pi_details = DB::table('cm_pi_master as pi')
            ->join('cm_pi_details as cpd','cpd.pi_id','pi.id')
            ->join('mr_order_entry as o','cpd.order_id','o.order_id')
            ->join('mr_style as s','o.mr_style_stl_id','s.stl_id')
            ->join('mr_cat_item as i', 'cpd.mr_cat_item_id', 'i.id')
            ->whereIn('pi.id',$pi_ids)
            ->selectRaw("pi.id as cm_pi_master_id,cpd.id as cm_pi_details_id,null as import_child_id,null as import_child_details_id,cpd.mr_cat_item_id,i.item_name,
            i.ref_item,pi.pi_no,cpd.mr_order_bom_costing_booking_id as bom_id,cpd.pi_qty as total_pi_qty,cpd.pi_qty as total_receive_qty,cpd.uom,cpd.art_id,
            cpd.consumption,cpd.garments_qty,cpd.depends_on,o.order_id,o.order_code,s.stl_id,s.stl_no,
            CONCAT('PI No: ',pi.pi_no,' | Order: ',o.order_code,' | Item: ',i.item_name) as filter_name,null as booking_master_id,null as booking_id,
             CONCAT_WS('_',pi.id,cpd.mr_order_bom_costing_booking_id) as filter_key
            ")
            ->orderBy('pi.id','asc')
            ->orderBy('cpd.mr_cat_item_id','asc')
            ->get();

        $this->order_ids = array_merge($this->order_ids, $pi_details->pluck('order_id')->unique()->filter()->toArray());
        $this->style_ids = array_merge( $this->style_ids,$pi_details->pluck('stl_id')->unique()->filter()->toArray());

        $cm_pi_details_id = $pi_details->pluck('cm_pi_details_id')->unique()->filter()->toArray();  

        $pi_size_details = DB::table('cm_pi_details as cpd')
        ->leftJoin('cm_pi_size_details as cpsd','cpsd.cm_pi_details_id','cpd.id')
        ->leftJoin('cm_pi_zipper_details as cpzd','cpzd.cm_pi_details_id','cpd.id')
        ->whereIn('cpd.id',$cm_pi_details_id)
        ->selectRaw("cpd.id as cm_pi_details_id, COALESCE(cpsd.clr_id,cpzd.clr_id,cpd.clr_id) as clr_id,cpsd.size_id,COALESCE(cpzd.qty,cpsd.garment_qty) as garments_qty,
            cpsd.shade_id,cpsd.brand,cpsd.tex_id,COALESCE(cpzd.tape_id,cpsd.tape_id) as tape_id,
            COALESCE(cpzd.po_id,cpsd.po_id) as po_id,cpsd.country_id as cnt_id,cpsd.pi_unit_consumption as consumption,cpsd.size_name,
            COALESCE(cpzd.size_length,cpsd.size_length) as size_length,COALESCE(cpzd.mr_product_size_name,cpsd.mr_product_size_name) as mr_product_size_name,
            COALESCE(cpzd.pi_qty,cpsd.pi_qty,cpd.pi_qty) as pi_qty,null as receive_qty,null as import_child_pi_id,cpsd.id as pi_size_details_id,
            null as booking_details_id,null as booking_zipper_details_id,cpd.art_id,
            cpzd.id as pi_zipper_details_id")
        ->orderBy('cpd.id','asc')
        ->get()
        ->groupBy('cm_pi_details_id');

        $pi_data =   $pi_details->map(function($q) use ($pi_size_details,$gate_in){
            $q->expand = true;
            $q->checked = $gate_in->packing_status > 0 ? false : true;
            $q->bin_id = null;
            $q->po_source = 1;//1=Order Wise PO,2=Style Wise PO
            $q->clr_source = 1;//1=PO Color,2=All Color
            $q->art_id = $q->art_id > 0 ? (int) $q->art_id : null;
            $q->uom = (int) $q->uom ?? null;
            $sizeDetailsCollection = collect($pi_size_details[$q->cm_pi_details_id] ?? []);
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
            $q->columns = array_map(function ($column) use ($visibilityConditions) {
                return [
                    'key' => $column['key'],
                    'value' => $column['value'],
                    'search' => null,
                    'global_value' => null,
                    'visible' => $visibilityConditions[$column['key']] ?? false,
                ];
            }, self::COLUMNS);
            return $q->size_details->isNotEmpty() ? $q : null;
        })->filter()->values();
        return $pi_data;

    }

    public function foreign_pi_data($gate_in)
    {
        $import_child = DB::table('mbmcomm.import_child as ic')
            ->join('mbmcomm.import_child_item_details as icd','icd.import_child_id','ic.id')
            ->join('cm_pi_master as pi','ic.cm_pi_master_id','pi.id')
            ->join('cm_pi_details as cpd','icd.cm_pi_details_id','cpd.id')
            ->join('mr_order_entry as o','icd.order_id','o.order_id')
            ->join('mr_style as s','o.mr_style_stl_id','s.stl_id')
            ->join('mr_cat_item as i','i.id','icd.mr_cat_item_id')
            ->where('ic.import_id',$gate_in->import_master_id)
            ->selectRaw("ic.id as import_child_id,icd.id as import_child_details_id,ic.cm_pi_master_id,icd.cm_pi_details_id,icd.mr_cat_item_id,i.item_name,
            i.ref_item,pi.pi_no,cpd.mr_order_bom_costing_booking_id as bom_id,icd.qty as total_pi_qty,icd.qty as total_receive_qty,icd.uom,cpd.art_id,
            cpd.consumption,cpd.garments_qty,cpd.depends_on,o.order_id,o.order_code,s.stl_id,s.stl_no,
            CONCAT('PI No: ',pi.pi_no,' | Order: ',o.order_code,' | Item: ',i.item_name) as filter_name,null as booking_master_id,null as booking_id,
             CONCAT_WS('_',ic.id,cpd.mr_order_bom_costing_booking_id) as filter_key
            ")
            ->orderBy('ic.cm_pi_master_id','asc')
            ->orderBy('icd.mr_cat_item_id','asc')
            ->cursor();

        $this->order_ids = $import_child->pluck('order_id')->unique()->filter()->toArray();
        $this->style_ids = $import_child->pluck('stl_id')->unique()->filter()->toArray();

        $import_child_detail_ids = $import_child->pluck('import_child_details_id')->unique()->filter()->toArray();  

        $import_child_details = DB::table("mbmcomm.import_child_pi as icp")
            ->leftJoin('cm_pi_size_details as cpsd','icp.cm_pi_size_details_id','cpsd.id')
            ->whereIn('icp.import_child_item_details_id',$import_child_detail_ids)
            ->selectRaw("icp.id as import_child_pi_id,icp.import_child_item_details_id,icp.cm_pi_size_details_id as pi_size_details_id,null as pi_zipper_details_id,
            icp.tape_id,cpsd.shade_id,cpsd.brand,cpsd.tex_id,icp.clr_id,
            icp.country_id as cnt_id,icp.size_length,cpsd.size_name,icp.mr_product_size_name,icp.qty as pi_qty,
            null as receive_qty,icp.garment_qty as garments_qty,icp.consumption,icp.po_id,cpsd.size_id,null as art_id,
            null as booking_details_id,null as booking_zipper_details_id,null as prev_rcv_qty")
            ->orderBy('icp.id','asc')
            ->get()->groupBy('import_child_item_details_id');
        // $import_child_prev_data = DB::table('mbm_store_inventory.st_accessories_details')->whereIn('import_child_pi_id',$import_child_details->pluck('import_child_pi_id')->unique()->toArray())
        // ->selectRaw("import_child_pi_id,SUM(receive_qty) as qty")->groupBy('import_child_pi_id')->get()->keyBy('import_child_pi_id');

        // $import_child_details =  $import_child_details->map(function($q) use ($import_child_prev_data){
        //     $q->prev_rcv_qty = $import_child_prev_data[$q->import_child_pi_id]->qty ?? 0;
        //     return $q;
        // })
        // ->groupBy('import_child_item_details_id');
   

        $pi_data = $import_child->map(function($q) use ($import_child_details,$gate_in){
            $q->expand = true;
            $q->checked = $gate_in->packing_status > 0 ? false : true;
            $q->bin_id = null;
            $q->po_source = 1;//1=Order Wise PO,2=Style Wise PO
            $q->clr_source = 1;//1=PO Color,2=All Color
            $q->art_id = $q->art_id > 0 ? (int) $q->art_id : null;
            $q->uom = (int) $q->uom ?? null;
            $sizeDetailsCollection = collect($import_child_details[$q->import_child_details_id] ?? []);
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
            $q->columns = array_map(function ($column) use ($visibilityConditions) {
                return [
                    'key' => $column['key'],
                    'value' => $column['value'],
                    'search' => null,
                    'global_value' => null,
                    'visible' => $visibilityConditions[$column['key']] ?? false,
                ];
            }, self::COLUMNS);
            return $q->size_details->isNotEmpty() ? $q : null;
        })->filter()->values();
        return $pi_data;
    }

    // public function foreign_pi_data($gate_in)
    // {
    //     /*
    //     |--------------------------------------------------------------------------
    //     | 1. import_child
    //     |--------------------------------------------------------------------------
    //     */
    //     $import_child = DB::table('mbmcomm.import_child as ic')
    //         ->join('mbmcomm.import_child_item_details as icd','icd.import_child_id','ic.id')
    //         ->join('cm_pi_master as pi','ic.cm_pi_master_id','pi.id')
    //         ->join('cm_pi_details as cpd','icd.cm_pi_details_id','cpd.id')
    //         ->join('mr_order_entry as o','icd.order_id','o.order_id')
    //         ->join('mr_style as s','o.mr_style_stl_id','s.stl_id')
    //         ->join('mr_cat_item as i','i.id','icd.mr_cat_item_id')
    //         ->where('ic.import_id',$gate_in->import_master_id)
    //         ->selectRaw("
    //             ic.id as import_child_id,
    //             icd.id as import_child_details_id,
    //             ic.cm_pi_master_id,
    //             icd.cm_pi_details_id,
    //             icd.mr_cat_item_id,
    //             i.item_name,
    //             i.ref_item,
    //             pi.pi_no,
    //             cpd.mr_order_bom_costing_booking_id as bom_id,
    //             icd.qty as total_pi_qty,
    //             icd.qty as total_receive_qty,
    //             icd.uom,
    //             cpd.art_id,
    //             cpd.consumption,
    //             cpd.garments_qty,
    //             cpd.depends_on,
    //             o.order_id,
    //             o.order_code,
    //             s.stl_id,
    //             s.stl_no,
    //             CONCAT('PI No: ',pi.pi_no,' | Order: ',o.order_code,' | Item: ',i.item_name) as filter_name,
    //             null as booking_master_id,
    //             null as booking_id,
    //             CONCAT_WS('_',ic.id,cpd.mr_order_bom_costing_booking_id) as filter_key
    //         ")
    //         ->orderBy('ic.cm_pi_master_id','asc')
    //         ->orderBy('icd.mr_cat_item_id','asc')
    //         ->get();

    //     if ($import_child->isEmpty()) {
    //         return collect();
    //     }

    //     /*
    //     |--------------------------------------------------------------------------
    //     | 2. IDs
    //     |--------------------------------------------------------------------------
    //     */
    //     $this->order_ids = $import_child->pluck('order_id')->unique()->filter()->values()->all();
    //     $this->style_ids = $import_child->pluck('stl_id')->unique()->filter()->values()->all();

    //     $import_child_detail_ids = $import_child->pluck('import_child_details_id')->unique()->values()->all();

    //     /*
    //     |--------------------------------------------------------------------------
    //     | 3. import_child_details
    //     |--------------------------------------------------------------------------
    //     */
    //     $import_child_details = DB::table("mbmcomm.import_child_pi as icp")
    //         ->leftJoin('cm_pi_size_details as cpsd','icp.cm_pi_size_details_id','cpsd.id')
    //         ->whereIn('icp.import_child_item_details_id',$import_child_detail_ids)
    //         ->selectRaw("
    //             icp.id as import_child_pi_id,
    //             icp.import_child_item_details_id,
    //             icp.cm_pi_size_details_id as pi_size_details_id,
    //             icp.tape_id,
    //             cpsd.shade_id,
    //             cpsd.brand,
    //             cpsd.tex_id,
    //             icp.clr_id,
    //             icp.country_id as cnt_id,
    //             icp.size_length,
    //             cpsd.size_name,
    //             icp.mr_product_size_name,
    //             icp.qty as pi_qty,
    //             icp.garment_qty as garments_qty,
    //             icp.consumption,
    //             icp.po_id,
    //             cpsd.size_id,null as prev_rcv_qty
    //         ")
    //         ->orderBy('icp.id','asc')
    //         ->cursor();

    //     /*
    //     |--------------------------------------------------------------------------
    //     | 4. import_child_prev_data (SINGLE QUERY - FIXED)
    //     |--------------------------------------------------------------------------
    //     */
    //     // $import_child_prev_data = DB::table('mbm_store_inventory.st_accessories_details')
    //     //     ->whereIn(
    //     //         'import_child_pi_id',
    //     //         collect($import_child_details)->pluck('import_child_pi_id')->unique()->values()
    //     //     )
    //     //     ->selectRaw("import_child_pi_id, SUM(receive_qty) as qty")
    //     //     ->groupBy('import_child_pi_id')
    //     //     ->get()
    //     //     ->keyBy('import_child_pi_id');

    //     /*
    //     |--------------------------------------------------------------------------
    //     | 5. attach prev qty
    //     |--------------------------------------------------------------------------
    //     */
    //     // foreach ($import_child_details as $q) {
    //     //     $q->prev_rcv_qty = $import_child_prev_data[$q->import_child_pi_id]->qty ?? 0;
    //     // }

    //     /*
    //     |--------------------------------------------------------------------------
    //     | 6. manual groupBy (memory efficient)
    //     |--------------------------------------------------------------------------
    //     */
    //     // $grouped_details = [];
    //     // foreach ($import_child_details as $q) {
    //     //     $q->prev_rcv_qty = $import_child_prev_data[$q->import_child_pi_id]->qty ?? 0;
    //     //     $grouped_details[$q->import_child_item_details_id][] = $q;
    //     // }
    //     // dd( $grouped_details);
    //     /*
    //     |--------------------------------------------------------------------------
    //     | 7. pi_data
    //     |--------------------------------------------------------------------------
    //     */
    //     $pi_data = [];

    //     foreach ($import_child as $q) {

    //         if (!isset($grouped_details[$q->import_child_details_id])) {
    //             continue;
    //         }

    //         $sizeDetails = $grouped_details[$q->import_child_details_id];
    //         $collection = collect($sizeDetails);

    //         $visibilityConditions = [
    //             'po_id'       => true,
    //             'cnt_id'      => $collection->where('cnt_id','>',0)->count() > 0,
    //             'art_id'      => true,
    //             'clr_id'      => true,
    //             'tape_id'     => $collection->where('tape_id','>',0)->count() > 0,
    //             'size_id'     => $collection->where('size_id','>',0)->count() > 0,
    //             'size_name'   => $collection->filter(fn($x)=> empty($x->size_id) && !empty($x->size_name))->count() > 0,
    //             'size_length' => $collection->where('size_length','>',0)->count() > 0,
    //             'shade_id'    => $collection->where('shade_id','>',0)->count() > 0,
    //             'brand'       => $collection->where('brand','>',0)->count() > 0,
    //             'tex_id'      => $collection->where('tex_id','>',0)->count() > 0,
    //         ];

    //         $q->expand = true;
    //         $q->checked = $gate_in->packing_status > 0 ? false : true;
    //         $q->bin_id = null;
    //         $q->po_source = 1;
    //         $q->clr_source = 1;
    //         $q->art_id = $q->art_id > 0 ? (int)$q->art_id : null;
    //         $q->uom = (int)$q->uom ?? null;
    //         $q->size_details = $sizeDetails;

    //         $q->columns = array_map(function ($column) use ($visibilityConditions) {
    //             return [
    //                 'key' => $column['key'],
    //                 'value' => $column['value'],
    //                 'search' => null,
    //                 'global_value' => null,
    //                 'visible' => $visibilityConditions[$column['key']] ?? false,
    //             ];
    //         }, self::COLUMNS);

    //         $pi_data[] = $q;
    //     }

    //     return collect($pi_data)->values();
    // }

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
