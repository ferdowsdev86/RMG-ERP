<?php

namespace App\Http\Controllers\StoreInventory;

use App\Exceptions\UserDisplayableException;
use App\Exports\StoreInventory\GateIn\GateInDetailsExport;
use App\Exports\StoreInventory\GateInExport;
use App\Http\Controllers\Controller;
use App\Http\Resources\StoreInventory\GateInDataTableCollection;
use App\Models\Commercial\FabricColor as CommercialFabricColor;
use App\Models\Commercial\ImportMaster;
use App\Models\StoreInventory\AccessoriesInspection;
use App\Models\StoreInventory\FabricColor;
use App\Models\StoreInventory\FabricColorRoll;
use App\Models\StoreInventory\GateIn;
use App\Models\StoreInventory\GateInDetails;
use App\Models\StoreInventory\InspectionFabric;
use App\Models\StoreInventory\InspectionFabricSummary;
use App\Models\StoreInventory\InspectionMaster;
use App\Models\StoreInventory\InspectionResult;
use App\Models\StoreInventory\StAccessoriesDetail;
use App\Services\Common\CommonService;
use App\Services\StoreInventory\RollReceiveService;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Image;
use Maatwebsite\Excel\Facades\Excel;
use Rap2hpoutre\FastExcel\FastExcel;
use Validator;

class GateInController extends Controller
{
    protected $commService;

    public function __construct(CommonService $commService)
    {
        $this->commService = $commService;
        // ini_set('max_execution_time', 800);
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // return view('store_inventory/gate_in');
        return view('store_inventory.index');
    }

    public function listData(Request $request)
    {
        $data = DB::table('mbmcomm.import_master AS a')
            ->join('mbmcomm.btb_master AS b', 'a.btb_master_id', 'b.id')
            ->leftJoin('cm_file AS cf', 'b.file_id', 'cf.id')
            ->leftJoin('mr_country AS c', 'a.country_id', 'c.cnt_id')
            ->leftJoin('mr_port AS d', 'a.port_id', 'd.id')
            ->join('mbmcomm.setup_shipping_mode AS e', 'a.ship_mode_id', 'e.id')
            ->leftjoin('mbmcomm.setup_shipping_company_name AS f', 'a.ship_company_id', 'f.id')
            ->leftjoin('mbmcomm.bill_of_entries AS boe', 'a.id', 'boe.import_master_id')
            ->leftJoin('mr_supplier as s', 'b.mr_supplier_id', 's.sup_id')
            ->where('a.delivery', '<>', null)
            ->where('a.store_receive_status', '<>', 1)
            ->where('a.packing_status', 2)
            // ->orderBy('gi.id', 'DESC')
            ->select(
                'a.*',
                'b.lc_number',
                'b.lc_status',
                'c.cnt_name',
                'd.port_name',
                'e.shipping_mode_name',
                'f.short_name AS shipping_company_name',
                'cf.file_no',
                'boe.control_bank_sub_date',
                's.sup_name'
            )
            ->when($request->has('lc_no'), function ($q) use ($request) {
                $q->where('b.lc_number', 'like', '%'.$request->lc_no.'%');
            })
            ->when($request->has('inv_no'), function ($q) use ($request) {
                $q->where('a.inv_no', 'like', '%'.$request->inv_no.'%');
            })
            ->when($request->has('package'), function ($q) use ($request) {
                $q->where('a.package', $request->package);
            })
            ->when($request->has('bill_no'), function ($q) use ($request) {
                $q->where('a.transp_doc_no1', 'like', '%'.$request->bill_no.'%');
            })
            //            ->orderByDesc('a.id')
            ->when($request->filled('search'), function ($q) use ($request) {
                $q->where(function ($q) use ($request) {
                    $q->where('b.lc_number', 'like', "%{$request->search}%")
                        ->orWhere('d.port_name', 'like', "%{$request->search}%")
                        ->orWhere('e.shipping_mode_name', 'like', "%{$request->search}%")
                        ->orWhere('f.short_name', 'like', "%{$request->search}%")
                        ->orWhere('cf.file_no', 'like', "%{$request->search}%")
                        ->orWhere('boe.control_bank_sub_date', 'like', "%{$request->search}%")
                        ->orWhere('s.sup_name', 'like', "%{$request->search}%")
                        ->orWhere('package', 'like', "%{$request->search}%")
                        ->orWhere('pkg_value', 'like', "%{$request->search}%")
                        ->orWhere('transp_doc_date', 'like', "%{$request->search}%")
                        ->orWhere('transp_doc_no1', 'like', "%{$request->search}%")
                        ->orWhere('inv_no', 'like', "%{$request->search}%")
                        ->orWhere('c.cnt_name', 'like', "%{$request->search}%");
                });
            })
            ->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request) {
                $q->orderBy($request->orderBy, $request->orderDir);
            })
            ->latest()
            ->get();

        $gate_in_data = DB::table('mbm_store_inventory.gate_in')
            ->whereIn('import_master_id', $data->pluck('id'))
            ->whereNotIn('status',[1,2])
            ->orderByDesc('id')
            ->get();

        $uom = uom_by_id();
        collect($data)->map(function ($q) use ($gate_in_data, $uom) {
            $q->pkg_uom = $uom[$q->pkg_uom_id]->measurement_short_name ?? null;
            // if ($q->lc_status == 'Local') {
            //     $q->package = $q->fab_qty . (((isset($q->fab_qty) && $q->fab_qty != 0) && (isset($q->acc_qty) && $q->acc_qty != 0))  ? ',' : '') . $q->acc_qty;
            //     $q->pkg_uom = ($uom[$q->fab_uom_id]->measurement_short_name ?? null) . (((isset($q->fab_qty) && $q->fab_qty != 0) && (isset($q->acc_qty) && $q->acc_qty != 0))  ? ',' : '') . ($uom[$q->acc_uom_id]->measurement_short_name ?? null);
            // }
            $q->challan_no = null;
            $q->gate_in_code = null;
            $q->gate_in_id = null;
            if ($q->store_receive_status == '3') {
                $gi = $gate_in_data->where('import_master_id', $q->id)->last();
                $q->challan_no = $gi->challan_no ?? null;
                $q->gate_in_code = $gi->gate_in_code ?? null;
                $q->gate_in_id = $gi->id ?? null;
            }
            return $q;
        });

        $data = collect($data)->paginate($request->per_page);

        return new GateInDataTableCollection($data, []);
    }

    public function searchAlreadyGateInInfo(Request $request) {
        if ($request->has('search') && $request->search != '') {
            $alreadyGateIn = DB::table('mbm_store_inventory.gate_in as gi')
                                ->select('u.name', 'gi.created_at', 'gi.gate_in_code', 'gi.challan_no', 'gi.package', 'gi.receiver_unit_id')
                                ->leftJoin('users as u', 'u.id', 'gi.received_by')
                                ->where('gi.challan_no', 'LIKE', '%'.$request->search.'%')->where('status', '2')->get();

            $records = [];
            $units = unit_by_id()->toArray();
            $alreadyGateIn->map(function ($gateIn) use (&$records, $units) {
                $unit = $units[$gateIn->receiver_unit_id]['hr_unit_short_name'];
                $records[] = "The Challan '<b style=\"color: crimson;\">$gateIn->challan_no</b>' with package '<b style=\"color: crimson;\">$gateIn->package</b>' has already been received by <b>Mr. $gateIn->name</b> at <b>$gateIn->created_at</b> at <b>$unit</b> resulting gate in code: '<b>$gateIn->gate_in_code</b>'.";
            });

            return response()->json($records, 200);
        }

        return response()->json(['message' => 'No search string found!'], 400);
    }

    public function exportCsv(Request $request)
    {
        $exportRequestInfo = json_decode(request()->get('q'));
        $columns = $exportRequestInfo->columns;
        $filter = $exportRequestInfo->filter;

        $data = DB::table('mbmcomm.import_master AS a')
            ->join('mbmcomm.btb_master AS b', 'a.btb_master_id', 'b.id')
            ->leftJoin('cm_file AS cf', 'b.file_id', 'cf.id')
            ->leftJoin('mr_country AS c', 'a.country_id', 'c.cnt_id')
            ->leftJoin('mr_port AS d', 'a.port_id', 'd.id')
            ->join('mbmcomm.setup_shipping_mode AS e', 'a.ship_mode_id', 'e.id')
            ->leftjoin('mbmcomm.setup_shipping_company_name AS f', 'a.ship_company_id', 'f.id')
            ->leftjoin('mbmcomm.bill_of_entries AS boe', 'a.id', 'boe.import_master_id')
            ->leftJoin('mr_supplier as s', 'b.mr_supplier_id', 's.sup_id')
            ->where('a.delivery', '<>', null)
            ->where('a.store_receive_status', '<>', 1)
            // ->orderBy('gi.id', 'DESC')
            ->select(
                'a.*',
                'b.lc_number',
                'b.lc_status',
                'c.cnt_name',
                'd.port_name',
                'e.shipping_mode_name',
                'f.short_name AS shipping_company_name',
                'cf.file_no',
                'boe.control_bank_sub_date',
                's.sup_name'
            )
            //            ->orderByDesc('a.id')
            ->when($filter->search, function ($q) use ($filter) {
                $q->where(function ($q) use ($filter) {
                    $q->where('b.lc_number', 'like', "%{$filter->search}%")
                        ->orWhere('d.port_name', 'like', "%{$filter->search}%")
                        ->orWhere('e.shipping_mode_name', 'like', "%{$filter->search}%")
                        ->orWhere('f.short_name', 'like', "%{$filter->search}%")
                        ->orWhere('cf.file_no', 'like', "%{$filter->search}%")
                        ->orWhere('boe.control_bank_sub_date', 'like', "%{$filter->search}%")
                        ->orWhere('s.sup_name', 'like', "%{$filter->search}%")
                        ->orWhere('package', 'like', "%{$filter->search}%")
                        ->orWhere('pkg_value', 'like', "%{$filter->search}%")
                        ->orWhere('transp_doc_date', 'like', "%{$filter->search}%")
                        ->orWhere('transp_doc_no1', 'like', "%{$filter->search}%")
                        ->orWhere('inv_no', 'like', "%{$filter->search}%")
                        ->orWhere('c.cnt_name', 'like', "%{$filter->search}%");
                });
            })
            ->when($filter->orderBy && $filter->orderDir, function ($q) use ($filter) {
                $q->orderBy($filter->orderBy, $filter->orderDir);
            })
            ->get();
        $gate_in_data = DB::table('mbm_store_inventory.gate_in')
            ->whereIn('import_master_id', $data->pluck('id'))
            ->orderByDesc('id')
            ->get();

        $uom = uom_by_id();
        collect($data)->map(function ($q) use ($gate_in_data, $uom) {
            $q->pkg_uom = $uom[$q->pkg_uom_id]->measurement_short_name ?? null;
            if ($q->lc_status == 'Local') {
                $q->package = $q->fab_qty . (((isset($q->fab_qty) && $q->fab_qty != 0) && (isset($q->acc_qty) && $q->acc_qty != 0))  ? ',' : '') . $q->acc_qty;
                $q->pkg_uom = ($uom[$q->fab_uom_id]->measurement_short_name ?? null) . (((isset($q->fab_qty) && $q->fab_qty != 0) && (isset($q->acc_qty) && $q->acc_qty != 0))  ? ',' : '') . ($uom[$q->acc_uom_id]->measurement_short_name ?? null);
            }
            $q->challan_no = null;
            $q->gate_in_code = null;
            $q->gate_in_id = null;
            if ($q->store_receive_status == '3') {
                $gi = $gate_in_data->where('import_master_id', $q->id)->last();
                $q->challan_no = $gi->challan_no ?? null;
                $q->gate_in_code = $gi->gate_in_code ?? null;
                $q->gate_in_id = $gi->id ?? null;
            }
            return $q;
        });

        /*$uomMap = collect($uom)->map->measurement_short_name;

        $data = collect($data)->map(function ($q) use ($gate_in_data, $uomMap) {
            $q->pkg_uom = $uomMap[$q->pkg_uom_id] ?? null;
            if ($q->lc_status == 'Local') {
                $fabQty = isset($q->fab_qty) && $q->fab_qty != 0 ? $q->fab_qty : '';
                $accQty = isset($q->acc_qty) && $q->acc_qty != 0 ? ',' . $q->acc_qty : '';
                $q->package = $fabQty . $accQty;
                $fabUom = $uomMap[$q->fab_uom_id] ?? null;
                $accUom = $uomMap[$q->acc_uom_id] ?? null;
                $q->pkg_uom = $fabUom . ($fabQty && $accQty ? ',' : '') . $accUom;
            }
            $gi = $gate_in_data->where('import_master_id', $q->id)->last();
            $q->challan_no = optional($gi)->challan_no;
            $q->gate_in_code = optional($gi)->gate_in_code;
            $q->gate_in_id = optional($gi)->id;
            return $q;
        });*/

        return Excel::download(new GateInExport($data, $columns), 'Gate-in-list.csv');
    }

    public function exportExcel(Request $request)
    {
        $exportRequestInfo = json_decode(request()->get('q'));
        $columns = $exportRequestInfo->columns;
        $filter = $exportRequestInfo->filter;

        $data = DB::table('mbmcomm.import_master AS a')
            ->join('mbmcomm.btb_master AS b', 'a.btb_master_id', 'b.id')
            ->leftJoin('cm_file AS cf', 'b.file_id', 'cf.id')
            ->leftJoin('mr_country AS c', 'a.country_id', 'c.cnt_id')
            ->leftJoin('mr_port AS d', 'a.port_id', 'd.id')
            ->join('mbmcomm.setup_shipping_mode AS e', 'a.ship_mode_id', 'e.id')
            ->leftjoin('mbmcomm.setup_shipping_company_name AS f', 'a.ship_company_id', 'f.id')
            ->leftjoin('mbmcomm.bill_of_entries AS boe', 'a.id', 'boe.import_master_id')
            ->leftJoin('mr_supplier as s', 'b.mr_supplier_id', 's.sup_id')
            ->where('a.delivery', '<>', null)
            ->where('a.store_receive_status', '<>', 1)
            // ->orderBy('gi.id', 'DESC')
            ->select(
                'a.*',
                'b.lc_number',
                'b.lc_status',
                'c.cnt_name',
                'd.port_name',
                'e.shipping_mode_name',
                'f.short_name AS shipping_company_name',
                'cf.file_no',
                'boe.control_bank_sub_date',
                's.sup_name'
            )
            //            ->orderByDesc('a.id')
            ->when($filter->search, function ($q) use ($filter) {
                $q->where(function ($q) use ($filter) {
                    $q->where('b.lc_number', 'like', "%{$filter->search}%")
                        ->orWhere('d.port_name', 'like', "%{$filter->search}%")
                        ->orWhere('e.shipping_mode_name', 'like', "%{$filter->search}%")
                        ->orWhere('f.short_name', 'like', "%{$filter->search}%")
                        ->orWhere('cf.file_no', 'like', "%{$filter->search}%")
                        ->orWhere('boe.control_bank_sub_date', 'like', "%{$filter->search}%")
                        ->orWhere('s.sup_name', 'like', "%{$filter->search}%")
                        ->orWhere('package', 'like', "%{$filter->search}%")
                        ->orWhere('pkg_value', 'like', "%{$filter->search}%")
                        ->orWhere('transp_doc_date', 'like', "%{$filter->search}%")
                        ->orWhere('transp_doc_no1', 'like', "%{$filter->search}%")
                        ->orWhere('inv_no', 'like', "%{$filter->search}%")
                        ->orWhere('c.cnt_name', 'like', "%{$filter->search}%");
                });
            })
            ->when($filter->orderBy && $filter->orderDir, function ($q) use ($filter) {
                $q->orderBy($filter->orderBy, $filter->orderDir);
            })
            ->get();
        $gate_in_data = DB::table('mbm_store_inventory.gate_in')
            ->whereIn('import_master_id', $data->pluck('id'))
            ->orderByDesc('id')
            ->get();

        $uom = uom_by_id();
        collect($data)->map(function ($q) use ($gate_in_data, $uom) {
            $q->pkg_uom = $uom[$q->pkg_uom_id]->measurement_short_name ?? null;
            if ($q->lc_status == 'Local') {
                $q->package = $q->fab_qty . (((isset($q->fab_qty) && $q->fab_qty != 0) && (isset($q->acc_qty) && $q->acc_qty != 0))  ? ',' : '') . $q->acc_qty;
                $q->pkg_uom = ($uom[$q->fab_uom_id]->measurement_short_name ?? null) . (((isset($q->fab_qty) && $q->fab_qty != 0) && (isset($q->acc_qty) && $q->acc_qty != 0))  ? ',' : '') . ($uom[$q->acc_uom_id]->measurement_short_name ?? null);
            }
            $q->challan_no = null;
            $q->gate_in_code = null;
            $q->gate_in_id = null;
            if ($q->store_receive_status == '3') {
                $gi = $gate_in_data->where('import_master_id', $q->id)->last();
                $q->challan_no = $gi->challan_no ?? null;
                $q->gate_in_code = $gi->gate_in_code ?? null;
                $q->gate_in_id = $gi->id ?? null;
            }
            return $q;
        });

        return Excel::download(new GateInExport($data, $columns), 'Gate-in-list.xlsx');
    }

    public function exportPdf(Request $request)
    {
        $exportRequestInfo = json_decode(request()->get('q'));
        $columns = $exportRequestInfo->columns;
        $filter = $exportRequestInfo->filter;

        $data = DB::table('mbmcomm.import_master AS a')
            ->join('mbmcomm.btb_master AS b', 'a.btb_master_id', 'b.id')
            ->leftJoin('cm_file AS cf', 'b.file_id', 'cf.id')
            ->leftJoin('mr_country AS c', 'a.country_id', 'c.cnt_id')
            ->leftJoin('mr_port AS d', 'a.port_id', 'd.id')
            ->join('mbmcomm.setup_shipping_mode AS e', 'a.ship_mode_id', 'e.id')
            ->leftjoin('mbmcomm.setup_shipping_company_name AS f', 'a.ship_company_id', 'f.id')
            ->leftjoin('mbmcomm.bill_of_entries AS boe', 'a.id', 'boe.import_master_id')
            ->leftJoin('mr_supplier as s', 'b.mr_supplier_id', 's.sup_id')
            ->where('a.delivery', '<>', null)
            ->where('a.store_receive_status', '<>', 1)
            // ->orderBy('gi.id', 'DESC')
            ->select(
                'a.*',
                'b.lc_number',
                'b.lc_status',
                'c.cnt_name',
                'd.port_name',
                'e.shipping_mode_name',
                'f.short_name AS shipping_company_name',
                'cf.file_no',
                'boe.control_bank_sub_date',
                's.sup_name'
            )
            //            ->orderByDesc('a.id')
            ->when($filter->search, function ($q) use ($filter) {
                $q->where(function ($q) use ($filter) {
                    $q->where('b.lc_number', 'like', "%{$filter->search}%")
                        ->orWhere('d.port_name', 'like', "%{$filter->search}%")
                        ->orWhere('e.shipping_mode_name', 'like', "%{$filter->search}%")
                        ->orWhere('f.short_name', 'like', "%{$filter->search}%")
                        ->orWhere('cf.file_no', 'like', "%{$filter->search}%")
                        ->orWhere('boe.control_bank_sub_date', 'like', "%{$filter->search}%")
                        ->orWhere('s.sup_name', 'like', "%{$filter->search}%")
                        ->orWhere('package', 'like', "%{$filter->search}%")
                        ->orWhere('pkg_value', 'like', "%{$filter->search}%")
                        ->orWhere('transp_doc_date', 'like', "%{$filter->search}%")
                        ->orWhere('transp_doc_no1', 'like', "%{$filter->search}%")
                        ->orWhere('inv_no', 'like', "%{$filter->search}%")
                        ->orWhere('c.cnt_name', 'like', "%{$filter->search}%");
                });
            })
            ->when($filter->orderBy && $filter->orderDir, function ($q) use ($filter) {
                $q->orderBy($filter->orderBy, $filter->orderDir);
            })
            ->get();
        $gate_in_data = DB::table('mbm_store_inventory.gate_in')
            ->whereIn('import_master_id', $data->pluck('id'))
            ->orderByDesc('id')
            ->get();

        $uom = uom_by_id();
        collect($data)->map(function ($q) use ($gate_in_data, $uom) {
            $q->pkg_uom = $uom[$q->pkg_uom_id]->measurement_short_name ?? null;
            if ($q->lc_status == 'Local') {
                $q->package = $q->fab_qty . (((isset($q->fab_qty) && $q->fab_qty != 0) && (isset($q->acc_qty) && $q->acc_qty != 0))  ? ',' : '') . $q->acc_qty;
                $q->pkg_uom = ($uom[$q->fab_uom_id]->measurement_short_name ?? null) . (((isset($q->fab_qty) && $q->fab_qty != 0) && (isset($q->acc_qty) && $q->acc_qty != 0))  ? ',' : '') . ($uom[$q->acc_uom_id]->measurement_short_name ?? null);
            }
            $q->challan_no = null;
            $q->gate_in_code = null;
            $q->gate_in_id = null;
            if ($q->store_receive_status == '3') {
                $gi = $gate_in_data->where('import_master_id', $q->id)->last();
                $q->challan_no = $gi->challan_no ?? null;
                $q->gate_in_code = $gi->gate_in_code ?? null;
                $q->gate_in_id = $gi->id ?? null;
            }
            return $q;
        });

        $pdf = Pdf::loadView('store_inventory.gateIn.pdf', compact('data', 'columns'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('Gate-in-list.pdf');
    }

    public function exportPrint(Request $request)
    {
        $exportRequestInfo = json_decode(request()->get('q'));
        $columns = $exportRequestInfo->columns;
        $filter = $exportRequestInfo->filter;

        $data = DB::table('mbmcomm.import_master AS a')
            ->join('mbmcomm.btb_master AS b', 'a.btb_master_id', 'b.id')
            ->leftJoin('cm_file AS cf', 'b.file_id', 'cf.id')
            ->leftJoin('mr_country AS c', 'a.country_id', 'c.cnt_id')
            ->leftJoin('mr_port AS d', 'a.port_id', 'd.id')
            ->join('mbmcomm.setup_shipping_mode AS e', 'a.ship_mode_id', 'e.id')
            ->leftjoin('mbmcomm.setup_shipping_company_name AS f', 'a.ship_company_id', 'f.id')
            ->leftjoin('mbmcomm.bill_of_entries AS boe', 'a.id', 'boe.import_master_id')
            ->leftJoin('mr_supplier as s', 'b.mr_supplier_id', 's.sup_id')
            ->where('a.delivery', '<>', null)
            ->where('a.store_receive_status', '<>', 1)
            // ->orderBy('gi.id', 'DESC')
            ->select(
                'a.*',
                'b.lc_number',
                'b.lc_status',
                'c.cnt_name',
                'd.port_name',
                'e.shipping_mode_name',
                'f.short_name AS shipping_company_name',
                'cf.file_no',
                'boe.control_bank_sub_date',
                's.sup_name'
            )
            //            ->orderByDesc('a.id')
            ->when($filter->search, function ($q) use ($filter) {
                $q->where(function ($q) use ($filter) {
                    $q->where('b.lc_number', 'like', "%{$filter->search}%")
                        ->orWhere('d.port_name', 'like', "%{$filter->search}%")
                        ->orWhere('e.shipping_mode_name', 'like', "%{$filter->search}%")
                        ->orWhere('f.short_name', 'like', "%{$filter->search}%")
                        ->orWhere('cf.file_no', 'like', "%{$filter->search}%")
                        ->orWhere('boe.control_bank_sub_date', 'like', "%{$filter->search}%")
                        ->orWhere('s.sup_name', 'like', "%{$filter->search}%")
                        ->orWhere('package', 'like', "%{$filter->search}%")
                        ->orWhere('pkg_value', 'like', "%{$filter->search}%")
                        ->orWhere('transp_doc_date', 'like', "%{$filter->search}%")
                        ->orWhere('transp_doc_no1', 'like', "%{$filter->search}%")
                        ->orWhere('inv_no', 'like', "%{$filter->search}%")
                        ->orWhere('c.cnt_name', 'like', "%{$filter->search}%");
                });
            })
            ->when($filter->orderBy && $filter->orderDir, function ($q) use ($filter) {
                $q->orderBy($filter->orderBy, $filter->orderDir);
            })
            ->get();
        $gate_in_data = DB::table('mbm_store_inventory.gate_in')
            ->whereIn('import_master_id', $data->pluck('id'))
            ->orderByDesc('id')
            ->get();

        $uom = uom_by_id();
        collect($data)->map(function ($q) use ($gate_in_data, $uom) {
            $q->pkg_uom = $uom[$q->pkg_uom_id]->measurement_short_name ?? null;
            if ($q->lc_status == 'Local') {
                $q->package = $q->fab_qty . (((isset($q->fab_qty) && $q->fab_qty != 0) && (isset($q->acc_qty) && $q->acc_qty != 0))  ? ',' : '') . $q->acc_qty;
                $q->pkg_uom = ($uom[$q->fab_uom_id]->measurement_short_name ?? null) . (((isset($q->fab_qty) && $q->fab_qty != 0) && (isset($q->acc_qty) && $q->acc_qty != 0))  ? ',' : '') . ($uom[$q->acc_uom_id]->measurement_short_name ?? null);
            }
            $q->challan_no = null;
            $q->gate_in_code = null;
            $q->gate_in_id = null;
            if ($q->store_receive_status == '3') {
                $gi = $gate_in_data->where('import_master_id', $q->id)->last();
                $q->challan_no = $gi->challan_no ?? null;
                $q->gate_in_code = $gi->gate_in_code ?? null;
                $q->gate_in_id = $gi->id ?? null;
            }
            return $q;
        });

        return view('store_inventory.gateIn.print', compact('data', 'columns'));
    }

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'challan_no' => 'required | unique:mysql_store_inventory.mbm_store_inventory.gate_in,challan_no,' . $id . ',import_master_id',
        ]);
        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data['message'][] = $message;
            }
            $data['type'] = 'error';
            return $data;
        }
        DB::beginTransaction();
        try {

            $master_data = DB::table('mbmcomm.import_master as a')
                ->join('mbmcomm.btb_master as b', 'a.btb_master_id', 'b.id')
                ->leftJoin('mbmcomm.import_child as c', 'a.id', 'c.import_id')
                ->leftJoin('mbmcomm.import_child_pi as d', 'c.id', 'd.import_child_id')
                ->leftJoin('cm_pi_details as e', 'd.cm_pi_details_id', 'e.id')
                ->leftJoin('mr_order_entry as f', 'e.order_id', 'f.order_id')
                // ->leftJoin('mr_style as g', 'f.mr_style_stl_id', 'g.stl_id')
                // ->leftJoin('mr_article as h', 'e.art_id', 'h.id')

                ->select(
                    'a.*',
                    'b.mr_supplier_id',
                    'b.mr_cat_id',
                    // 'c.inv_no',
                    // 'c.inv_date',
                    // 'e.pi_id',
                    // 'f.mr_style_stl_id',
                    'f.mr_buyer_b_id',
                    'f.unit_id',
                    // 'g.stl_description',
                    // 'h.construction'
                )
                ->where('a.id', $id)->first();
            $gate_in_code = date('ymdHis') . substr(number_format(time() * rand(), 0, '', ''), 0, 3);
            $cat_id = $master_data->mr_cat_id == 1 ? 1 : 2;
            // dd($request->gate_in_id);
            $alteadyExists = DB::table("mbm_store_inventory.gate_in")
                ->where('challan_no', $request->challan_no)
                ->where('mr_supplier_id', $master_data->mr_supplier_id ?? null)
                ->where('unit_id', $master_data->unit_id ?? null)
                ->where('inv_no', $master_data->inv_no ?? null)->exists();

            if ($alteadyExists) {
                throw new UserDisplayableException('Challan no already been assigned.');
            }

            $sData = GateIn::updateOrCreate(
                ['id' => $request->gate_in_id],
                [
                    'challan_no' => $request->challan_no,
                    'gate_in_code' => $gate_in_code,
                    'import_master_id' => $id,
                    'mr_cat_id' => $cat_id,
                    'mr_supplier_id' => $master_data->mr_supplier_id ?? null,
                    // 'mr_style_stl_id' => $master_data->mr_style_stl_id ?? null,
                    'mr_buyer_b_id' => $master_data->mr_buyer_b_id ?? null,
                    'unit_id' => $master_data->unit_id ?? null,
                    'receiver_unit_id' => auth()->user()->unit_permissions()[0]??1,
                    // 'pi_id' => $master_data->pi_id ?? null,
                    'package' => $request->package ?? $master_data->package,
                    'inv_no' => $master_data->inv_no ?? null,
                    'inv_date' => $master_data->inv_date ?? null,
                    'delivery' => $master_data->delivery ?? null,
                    // 'stl_description' => $master_data->stl_description ?? null,
                    // 'construction' => $master_data->construction ?? null,
                    'pkg_uom_id' => $master_data->pkg_uom_id ?? null,
                    'receive_date' => $request->receive_date,
                    'received_by' => auth()->user()->id,
                ]
            );

            $gate_in_id = $sData->id;
            DB::table('mbmcomm.import_master')->where('id', $id)->update(['store_receive_status' => 3]);

            $file = [];
            $folderPath = "assets/images/gate_in/";
            if ($request->images) {
                DB::table('mbm_store_inventory.st_file')
                    ->where('subject_id', $gate_in_id)
                    ->where('subject_type', 'gate_in')
                    ->delete();

                foreach ($request->images as $key => $value) {
                    $matches = explode(";base64,", $value);
                    $imageData = base64_decode($matches[1]);
                    $image = imagecreatefromstring($imageData);
                    $img = Image::make($imageData);

                    $filename = rand(1, 1000) . date('dmyhis') . ".jpg";
                    $directory = $folderPath . date("Y") . '/' . date("m") . '/' . date("d") . '/';
                    //If the directory doesn't already exists.
                    if (!is_dir($directory)) {
                        //Create our directory.
                        mkdir($directory, 755, true);
                    }

                    $as_pic = '/' . $directory . $filename;
                    // $img->resize(800, null, function ($constraint) {
                    //     $constraint->aspectRatio();
                    // })
                    $img->save(public_path($as_pic));
                    DB::table('mbm_store_inventory.st_file')
                        ->insert([
                            'subject_id' => $gate_in_id,
                            'subject_type' => 'gate_in',
                            'file' => $as_pic,
                            'created_by' => auth()->user()->id,
                        ]);
                }
            }
            $dateTime = date('Y-m-d H:i:S');
            $createdBy = auth()->user()->id;
            //packing info update

            if ($master_data->gi_type == '1') {
                if(FabricColor::where('gi_id', $gate_in_id)->count() == 0)
                {
                    $packing_data = CommercialFabricColor::with('rolls')->where('import_master_id',$master_data->id)->orderBy('id','asc')->get();
                    $inspection_result_data = collect($packing_data)->map(function($clr) {

                        return (Object)[
                            'gkey' => $clr['pm_clr_id'] .'_'. $clr['article_id'],
                            'clr_id' => $clr['pm_clr_id'],
                            'art_id' => $clr['article_id'],
                        ];
                    });
                    // ->pluck('article_id','pm_clr_id')->toArray();
                    $inspection_result = [];

                    $dataSets = [];
                    $date = $sData->receive_date;
                    $time = Carbon::parse($sData->created_at)->format('H:i:s');

                    foreach ($inspection_result_data as $value) {
                        $inspectionData = InspectionResult::create([
                            'gi_id' => $gate_in_id,
                            'unit_id' => auth()->user()->unit_permissions()[0]??1,
                            'clr_id' => $value->clr_id,
                            'art_id' => $value->art_id,
                            'created_by' => $createdBy
                        ]);
                        if($inspectionData)
                        {
                            $inspection_result[$value->clr_id.'_'.$value->art_id] = $inspectionData->id;
                        }
                    }

                    if(!$packing_data->isEmpty())
                    {
                        $color_keys = [];
                        $supplier_rolls = [];
                        $count_color = 0;
                        foreach ($packing_data as $key => $value) {
                            if(!in_array($key,$color_keys))
                            {
                                $color = FabricColor::create(collect($value)->except(['id','created_by','updated_by','article_id','import_master_id','rolls',
                                    "aw_clr_id","aw_clr_name","aw_clr_addt_name","aw_clr_code"])->merge([
                                    'gi_id' => $gate_in_id,
                                    'art_id' => $value['article_id'],
                                    'created_by' => $createdBy
                                ])->all());
                                if($color)
                                {
                                    $color_pi_clr = $color->order_color ? json_decode($color->order_color) : [];

                                    $importOrderData = DB::table('mbmcomm.import_child_pi as icp')
                                        ->join('mbmcomm.import_child as ic', 'icp.import_child_id', 'ic.id')
                                        ->join('cm_pi_master as pi', 'icp.cm_pi_master_id', 'pi.id')
                                        ->leftJoin('cm_pi_details as pid', 'pid.pi_id', 'pi.id')
                                        ->join('mr_order_entry as o', 'icp.order_id', 'o.order_id')
                                        ->where('ic.import_id', $id)
                                        ->selectRaw("icp.order_id,icp.clr_id,o.order_delivery_date,ic.cm_pi_master_id as pi_id,SUM(icp.pi_qty) as pi_qty,SUM(icp.qty) as import_qty,
                                        CONCAT_WS('_',ic.cm_pi_master_id,icp.order_id,icp.clr_id) as order_color,pid.mr_order_bom_costing_booking_id as bom_id,
                                        CASE WHEN pid.uom = 3 THEN 'Mtr' WHEN pid.uom = 6 THEN 'Yds' WHEN pid.uom = 11 THEN 'Kg' END as uom_name,
                                        CASE WHEN pid.uom = 3 THEN ROUND(SUM(icp.qty) * 1.09361, 2) WHEN pid.uom = 6 THEN SUM(icp.qty) WHEN pid.uom = 11 THEN ROUND(((SUM(icp.qty) * 1000)/pid.gsm) * (1/(COALESCE(pid.size, 0) * 0.0254)) * 1.196, 2) END as pi_qty_in_yds,
                                        pid.uom,
                                        pid.size,
                                        pid.gsm,
                                        ROUND(COALESCE(pid.size, 0) * 0.0254, 2) as cw_mtr, pid.mr_cat_item_id as item_id")
                                        ->groupBy('ic.cm_pi_master_id','icp.order_id','icp.clr_id')
                                        ->orderBy('o.order_delivery_date','asc')
                                        ->orderByRaw('SUM(icp.qty) asc')
                                        ->get();
                                        
                                    $itemId = (int) $importOrderData->pluck('item_id')->first();
                                    
                                    $order_store_received = DB::table('mbm_store_inventory.fabric_color_rolls')
                                    ->whereIn('gi_order_id',collect($importOrderData)->pluck('order_id')->unique()->all())
                                    ->whereIn('gi_pi_id',collect($importOrderData)->pluck('pi_id')->unique()->all())
                                    ->selectRaw("gi_order_id,gi_clr_id,SUM(inv_yds) as received_qty,CONCAT_WS('_',gi_pi_id,gi_order_id,gi_clr_id) as order_color")
                                    ->groupBy('gi_pi_id','gi_order_id','gi_clr_id')
                                    ->get()
                                    ->keyBy('order_color');

                                    $orderData = collect($importOrderData)->map(function($q) use ($order_store_received){
                                        $q->received_qty = isset($order_store_received[$q->order_color]) ? $order_store_received[$q->order_color]->received_qty : 0;
                                        $q->remaining_qty = $q->import_qty;
                                        $q->remaining_qty_in_yds = $q->pi_qty_in_yds;
                                        return collect($q)->all();
                                    })->where('remaining_qty','>',0)
                                    ->whereIn('clr_id',collect($color_pi_clr)->pluck('clr_id')->unique()->all())
                                    ->values()->all();

                                    if(collect($orderData)->sum('remaining_qty_in_yds') > 0)
                                    {
                                        if((collect($orderData)->sum('remaining_qty_in_yds')+100) < collect($value->rolls)->sum('inv_yds'))
                                        {
                                            $data['type'] = 'error';
                                            $data['message'] = $color['pm_clr_name']." total challan receivable qty ".collect($orderData)->sum('remaining_qty_in_yds')." yds is less then total roll qty ".collect($value->rolls)->sum('inv_yds') . ' yds.';
                                            return $data;
                                        }
                                    }

                                    $currentIndex = array_key_first($orderData);
                                    $lastIndex = array_key_last($orderData);

                                    $supplier_rolls[$color->id] = [];
                                    $color_keys[] = $key;
                                    $count_color++;
                                    $chunk = collect($value->rolls)->chunk(50);
                                    foreach ($chunk as $n) {
                                        // dd(collect($n)->toArray());
                                        foreach (collect($n)->toArray() as $rollInfo) {

                                            if(!in_array($rollInfo['sup_roll_no'].'_'.$rollInfo['inv_yds'],$supplier_rolls[$color->id]))
                                            {
                                                $gi_pi_id = $gi_order_id = $gi_clr_id = $bom_id = null;
                                                if($lastIndex >= $currentIndex && $orderData[$currentIndex]['remaining_qty'] < $rollInfo['inv_yds'])
                                                {
                                                    $currentIndex++;
                                                }
                                                if(isset($orderData[$currentIndex]))
                                                {
                                                    if($orderData[$currentIndex]['remaining_qty'] >= $rollInfo['inv_yds'])
                                                    {
                                                        $orderData[$currentIndex]['remaining_qty'] -= $rollInfo['inv_yds'];
                                                        $gi_pi_id =  $orderData[$currentIndex]['pi_id'];
                                                        $gi_order_id =  $orderData[$currentIndex]['order_id'];
                                                        $gi_clr_id =  $orderData[$currentIndex]['clr_id'];
                                                        $bom_id =  $orderData[$currentIndex]['bom_id'];
                                                    }
                                                }
                                                if ($gi_order_id === null && isset($orderData[$lastIndex])) {
                                                    $gi_pi_id = $orderData[$lastIndex]['pi_id'];
                                                    $gi_order_id = $orderData[$lastIndex]['order_id'];
                                                    $gi_clr_id = $orderData[$lastIndex]['clr_id'];
                                                    $bom_id = $orderData[$lastIndex]['bom_id'];
                                                }
                                                $rollMonthYear = date('ym');
                                                $maxUniqueNumber = (int)(FabricColorRoll::query()
                                                    ->where('roll_no_year_month', $rollMonthYear)
                                                    ->max('roll_no_unique')) + 1;

                                                $newRollNo = $rollMonthYear .$sData->receiver_unit_id. str_pad($maxUniqueNumber, 6, 00, STR_PAD_LEFT);
                                                $rollData = collect($rollInfo)->except(["id","import_master_id",'created_by','updated_by','article_id','fc_id'])->merge([
                                                    'gi_id' => $gate_in_id,
                                                    'unit_id' => $sData->receiver_unit_id,
                                                    'fc_id'=>$color->id,
                                                    'roll_no' => $newRollNo,
                                                    'roll_no_year_month' => $rollMonthYear,
                                                    'roll_no_unique' => $maxUniqueNumber,
                                                    'created_by' => $createdBy,
                                                    'art_id' => $value->article_id,
                                                    'inspection_result_id' => $inspection_result[$value->pm_clr_id.'_'.$value->article_id],
                                                    'aw_clr_id' => $color->pm_clr_id,
                                                    'aw_clr_name' => $color->pm_clr_name,
                                                    'aw_clr_addt_name' => $color->pm_clr_addt_name,
                                                    'aw_clr_code' => $color->pm_clr_code,
                                                    'gi_pi_id' => $gi_pi_id,
                                                    'gi_order_id' => $gi_order_id,
                                                    'gi_clr_id' => $gi_clr_id,
                                                    'bom_id' => $bom_id,
                                                    'item_id' => $itemId
                                                ])->all();

                                                $dataSets[] = [
                                                    'unit_id' => $sData->receiver_unit_id,
                                                    'roll_no' => $newRollNo,
                                                    'date' => $date,
                                                    'time' => $time,
                                                ];

                                                $roll = FabricColorRoll::create($rollData);
                                                if($roll)
                                                {
                                                    $supplier_rolls[$color->id][] = $roll->sup_roll_no.'_'.$roll->inv_yds;
                                                }
                                            }

                                        }
                                    }
                                }
                            }
                        }

                        if ($dataSets > 0) {
                            (new RollReceiveService())->bulkInitialCreate($dataSets);
                        }
                        
                        if($count_color == count($packing_data))
                        {
                            GateIn::findOrFail($gate_in_id)->update(['gi_type' => 2,'status' => 1,'packing_status' => 2,'color_source' =>  $master_data->color_source]);//gi_type = 2 package wise roll entry, status=1 inventory, package_status = 0 Initial Stage
                        }else{
                            DB::rollBack();
                            $data['message'] = 'Failed to gate in';
                            return $data;
                        }
                    }
                }
            }

            if ($master_data->gi_type == '2') {
                $cm_st_inspection_master = DB::table('mbmcomm.st_inspection_master')->where('import_master_id', $master_data->id)->first();
                $cm_st_accessories_inspection = DB::table('mbmcomm.st_accessories_inspection')->where('import_master_id', $master_data->id)->get()->keyBy('gi_child_id');
                $cm_st_accessories_details = DB::table('mbmcomm.st_accessories_details')->where('import_master_id', $master_data->id)->get()->groupBy('gate_in_details_id');
                //Inspection Master
                $inspection_master = InspectionMaster::create(collect($cm_st_inspection_master)
                    ->only(['qty', 'act_qty', 'uom', 'inspection_result', 'package_qty'])->merge(['gi_id' => $gate_in_id, 'gi_type' => 2,'type' => 2, 'inspection_date' => date('Y-m-d'), 'created_by' => $createdBy])->all());

                $cm_st_gate_in_details = collect(DB::table('mbmcomm.gate_in_details')->where('import_master_id', $master_data->id)->get())->map(function ($q) use ($cm_st_accessories_inspection, $cm_st_accessories_details, $inspection_master, $gate_in_id) {
                    return collect($q)->merge(['gate_in_id' => $gate_in_id, 'accessories_inspection' => $cm_st_accessories_inspection[$q->id] ?? null, 'accessories_details' => $cm_st_accessories_details[$q->id] ?? null, 'inspection_id' => $inspection_master->id])->all();
                });

                foreach ($cm_st_gate_in_details as $key => $gi_details) {

                    $gi_child = GateInDetails::create(collect($gi_details)->except(['id', 'inspection_id', 'accessories_inspection', 'accessories_details'])->all());

                    $last_acc_data = DB::table('mbm_store_inventory.st_accessories_inspection')->orderBy('id', 'desc')->first();
                    $acc_code = $this->acc_code($last_acc_data->id);
                    $acc_ins = AccessoriesInspection::create(collect($gi_details['accessories_inspection'])->merge([
                        'gi_child_id' => $gi_child->id,
                        'acc_code' => $acc_code, 'import_master_id' => $master_data->id, 'inspection_id' => $inspection_master->id
                    ])->except(['id', 'import_master_id', 'accessories_details'])->all());
                    if (isset($gi_details['accessories_details'])) {

                        foreach ($gi_details['accessories_details'] as $accessories_details) {
                            $acc_details = StAccessoriesDetail::create(collect($accessories_details)->merge([
                                'gate_in_id' => $gate_in_id,
                                'gate_in_details_id' => $gi_child->id,
                                'st_acc_inspection_id' => $acc_ins->id,
                            ])->except(['id', 'import_master_id'])->all());
                        }
                    }
                }

                GateIn::findOrFail($gate_in_id)->update(['gi_type' => 1, 'status' => 2]);
            }
            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'Receive data Has Been Updated Successfully';
            $data['gate_in_code'] = $gate_in_code;
            $data['gate_in_id'] = $gate_in_id;
            return $data;
        } catch (\Exception $e) {
            DB::rollback();
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            return $data;
        }
    }

    private function acc_code($id)
    {
        $acc_code = (int) (substr(number_format(time() * rand(), 0, '', ''), 0, 3) . date('ymd')) + (int) $id;
        if (DB::table('mbm_store_inventory.st_accessories_inspection')->where('acc_code', $acc_code)->exists()) {
            $acc_code = $this->acc_code($id);
        }
        return $acc_code;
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

    public function slip_data($import_master_id)
    {
        $master_data = ImportMaster::findOrFail($import_master_id);
        $master_data->store_receive_status = 1;
        $master_data->update();
        $status = 1;
        if ($master_data->gi_type == '1' || $master_data->gi_type == '2') {
            $status = 2;
        }
        DB::table('mbm_store_inventory.gate_in')->where('import_master_id', $import_master_id)->update(['status' => $status]);

        $data = [];
        return $data;
    }

    public function downloadDetails()
    {
        try {
            $permittedUnit = auth()->user()->unit_permissions();
            $query = DB::table('mbm_store_inventory.gate_in_details as gid')
                        ->select('gi.receive_date', 'gi.id as gi_id', 'gi.unit_id', 'gi.mr_supplier_id', 'gi.mr_buyer_b_id', 'gi.inv_no', 'btb.lc_number', 'gid.pi_id', 'gid.clr_id', 'moe.order_code', 'stl.stl_no as stl', 'gid.art_id', 'ms.stl_no', 'gid.mr_cat_item_id', 'gid.receive_qty', 'gi.package', 'gi.pkg_uom_id', 'gid.roll_qty', 'gid.garment_qty', 'gi.gate_in_code', DB::raw("CASE WHEN gi.direct_status = 0 THEN 'Gate In' ELSE 'Direct Gate In' END as `gate_in_type`"))
                        ->leftJoin('mbm_store_inventory.gate_in as gi', 'gi.id', 'gid.gate_in_id')
                        ->leftJoin('mr_order_entry as moe', 'moe.order_id', 'gid.order_id')
                        ->leftJoin('mr_style as stl', 'stl.stl_id', 'moe.mr_style_stl_id')
                        ->leftJoin('mr_style as ms', 'ms.stl_id', 'gid.stl_id')
                        ->leftJoin('mbmcomm.import_master as im', 'im.id', 'gi.import_master_id')
                        ->leftJoin('mbmcomm.btb_master as btb', 'btb.id', 'im.btb_master_id')
                        ->whereIn('gi.unit_id', $permittedUnit);

            $suppliers = supplier_by_id();
            $colors = material_color_by_id();
            $items = item_by_id();
            $buyers = buyer_by_id();
            $uoms = uom_by_id();

            $articles = article_by_id();

            $results = $query->get();

            $piIds = collect(array_unique($results->pluck('pi_id')->toArray()))->values()->toArray();

            $pis = DB::table('cm_pi_master')->select('id', 'pi_no', 'total_pi_qty')->whereIn('id', $piIds)->get()->keyBy('id')->map(function($pi) { return collect($pi)->toArray(); })->toArray();

            $giIds = collect(array_unique($results->pluck('gi_id')->toArray()))->values()->toArray();

            $fabricGIds = [];
            $accessoriesGIds = [];

            DB::table('mbm_store_inventory.st_inspection_master as sim')
                                        ->select('sim.gi_id', 'sim.type')
                                        ->whereIn('sim.gi_id', $giIds)
                                        ->get()->map(function ($item) use (&$fabricGIds, &$accessoriesGIds) {
                                            if ($item->type == 1) {
                                                $fabricGIds[] = $item->gi_id;
                                            }
                                            if ($item->type == 2) {
                                                $accessoriesGIds[] = $item->gi_id;
                                            }
                                        });

            $accessoriesDetails = DB::table('mbm_store_inventory.st_accessories_details as d')
                                    ->select('d.gate_in_id', 'd.tape_id', 'd.shade_id', 'd.tex_id', 'o.po_no', 'd.size_id')
                                    ->join('mr_purchase_order as o', 'o.po_id', 'd.po_id')
                                    ->whereIn('d.gate_in_id', $accessoriesGIds)
                                    ->get()->keyBy('gate_in_id')->map(function($detail) {
                                        return collect($detail)->toArray();
                                    })->toArray();

            $tapes = tape_color_by_id();
            $sizes = size_by_id();
            $shades = thread_shade_by_id();
            $texs = thread_tex_by_id();
            $units = unit_by_id();

            $data = [];
            $serial = 1;
            $results = $results->map(function ($result) use ($units, $pis, $uoms, $fabricGIds, $accessoriesGIds, $accessoriesDetails, $tapes, $sizes, $shades, $texs, $suppliers, $colors, $items, $buyers, $articles, &$serial, &$data) {
                $result->unit = $units[$result->unit_id]['hr_unit_short_name'];
                $result->supplier = $suppliers[$result->mr_supplier_id]->sup_name;
                $result->category = isset($fabricGIds[$result->gi_id]) ? 'Fabric' : 'Accessories';
                $result->invoice = $result->inv_no;
                $result->pi = !is_null($result->pi_id) && isset($pis[$result->pi_id]) ? $pis[$result->pi_id]['pi_no'] : null;
                $result->booking = !is_null($result->pi_id) && isset($pis[$result->pi_id]) ? $pis[$result->pi_id]['total_pi_qty'] : null;
                $color = $colors[$result->clr_id]??null;
                $clr_name = '';
                if ($color) {
                    if (!is_null($color->clr_name) && strlen($color->clr_name) > 0) {
                        $clr_name .= $color->clr_name;
                    }
                    if (!is_null($color->clr_code) && strlen($color->clr_code) > 0) {
                        $clr_name .= '['.$color->clr_code.']';
                    }
                    if (!is_null($color->clr_addt_name) && strlen($color->clr_addt_name) > 0) {
                        $clr_name .= '-'.$color->clr_addt_name;
                    }
                }
                $result->color = $clr_name;
                $item = $items[$result->mr_cat_item_id];
                $result->item = $item->item_name;
                $result->description = $item->description;
                $result->category = $item->mcat_id == '1' ? 'Fabric' : 'Accessories';
                $result->buyer = $buyers[$result->mr_buyer_b_id]->b_shortname;
                $result->article = $result->art_id ? $articles[$result->art_id]->art_name : null;
                $result->construction = $result->art_id ? $articles[$result->art_id]->construction : null;
                $result->composition = $result->art_id ? $articles[$result->art_id]->composition : null;
                $result->tape = isset($accessoriesDetails[$result->gi_id]) && isset($tapes[$accessoriesDetails[$result->gi_id]['tape_id']]) ? $tapes[$accessoriesDetails[$result->gi_id]['tape_id']]->tape_color : null;
                $result->size = isset($accessoriesDetails[$result->gi_id]) && isset($sizes[$accessoriesDetails[$result->gi_id]['size_id']]) ? $sizes[$accessoriesDetails[$result->gi_id]['size_id']]->mr_product_pallete_name : null;
                $result->shade = isset($accessoriesDetails[$result->gi_id]) && isset($shades[$accessoriesDetails[$result->gi_id]['shade_id']]) ? $shades[$accessoriesDetails[$result->gi_id]['shade_id']]->shade_name : null;
                $result->tex = isset($accessoriesDetails[$result->gi_id]) && isset($shades[$accessoriesDetails[$result->gi_id]['tex_id']]) ? $texs[$accessoriesDetails[$result->gi_id]['tex_id']]->tex_name : null;
                $result->po = isset($accessoriesDetails[$result->gi_id]) ? $accessoriesDetails[$result->gi_id]['po_no'] : null;
                $result->serial = $serial;

                $serial++;

                $data[] = [
                    'Serial' => $result->serial,
                    'Receive Date' => $result->receive_date,
                    'Unit' => $result->unit,
                    'Category' => $result->category,
                    'Supplier' => $result->supplier,
                    'Buyer' => $result->buyer,
                    'Gate In Type' => $result->gate_in_type,
                    'Invoice' => $result->invoice,
                    'Style' => $result->stl_no ?? $result->stl,
                    'PO' => $result->po,
                    'PI' => $result->pi,
                    'Order' => $result->order_code,
                    'LC No' => $result->lc_number,
                    'Booking' => $result->booking,
                    'Garments' => $result->garment_qty,
                    'GRN No.' => $result->gate_in_code,
                    'Item' => $result->item,
                    'Description' => $result->description,
                    'Color' => $result->color,
                    'Shade' => $result->shade,
                    'Size' => $result->size,
                    'Tex' => $result->tex,
                    'Tape Color' => $result->tape,
                    'Article' => $result->article,
                    'Construction' => $result->construction,
                    'Composition' => $result->composition,
                    'Roll' => $result->roll_qty,
                    'Package' => $result->package,
                    'UOM' => isset($uoms[$result->pkg_uom_id]) ? $uoms[$result->pkg_uom_id]->measurement_short_name : null,
                    'Quantity' => $result->receive_qty
                ];

                return collect($result)->toArray();
            })->toArray();

            return (new FastExcel(collect($data)))->download('gate-in-details-report.xlsx');

        } catch (\Exception $exception) {
            return new UserDisplayableException($exception->getMessage());
        }
    }
}
