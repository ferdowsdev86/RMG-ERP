<?php

namespace App\Http\Controllers\StoreInventory;

use DB;
use Image;
use Validator;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Http\Controllers\Controller;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\StoreInventory\GateIn;
use App\Services\Common\CommonService;
use App\Models\Commercial\ImportMaster;
use App\Exports\StoreInventory\GateInExport;
use App\Models\StoreInventory\GateInDetails;
use App\Models\StoreInventory\InspectionFabric;
use App\Models\StoreInventory\InspectionMaster;
use App\Models\StoreInventory\StAccessoriesDetail;
use App\Models\StoreInventory\AccessoriesInspection;
use App\Models\StoreInventory\InspectionFabricSummary;
use App\Http\Resources\StoreInventory\GateInDataTableCollection;

class GateInController extends Controller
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
        /*$data = DB::table('mbmcomm.import_master AS a')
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
            ->select('a.*', 'b.lc_number','b.lc_status', 'c.cnt_name', 'd.port_name', 'e.shipping_mode_name',
            'f.short_name AS shipping_company_name', 'cf.file_no', 'boe.control_bank_sub_date', 's.sup_name')
            ->orderByDesc('a.id')
            ->get();
        $gate_in_data = DB::table('mbm_store_inventory.gate_in')
        ->whereIn('import_master_id', $data->pluck('id'))
        ->orderByDesc('id')
        ->get();

        $uom = uom_by_id();
        collect($data)->map(function ($q) use ($gate_in_data, $uom) {
            $q->pkg_uom = $uom[$q->pkg_uom_id]->measurement_short_name??null;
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

        });*/

        //        return view('store_inventory/gate_in', compact('data'));
        return view('store_inventory/gate_in');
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
            ->get();
        $gate_in_data = DB::table('mbm_store_inventory.gate_in')
            ->whereIn('import_master_id', $data->pluck('id'))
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

    // function list(Request $request) {

    //     $query = DB::table('mbmcomm.import_master AS a')
    //         ->join('mbmcomm.btb_master AS b', 'a.btb_master_id', 'b.id')
    //         ->leftJoin('cm_file AS cf', 'b.file_id', 'cf.id')
    //         ->leftJoin('mr_country AS c', 'a.country_id', 'c.cnt_id')
    //         ->leftJoin('mr_port AS d', 'a.port_id', 'd.id')
    //         ->join('mbmcomm.setup_shipping_mode AS e', 'a.ship_mode_id', 'e.id')
    //         ->leftjoin('mbmcomm.setup_shipping_company_name AS f', 'a.ship_company_id', 'f.id')
    //         ->leftjoin('mbmcomm.bill_of_entries AS boe', 'a.id', 'boe.import_master_id')
    //         ->leftJoin('mr_supplier as s', 'b.mr_supplier_id', 's.sup_id')
    //         ->leftJoin('uom', 'a.pkg_uom_id', 'uom.id')
    //         ->leftjoin('mbm_store_inventory.gate_in AS gi', 'a.id', 'gi.import_master_id')
    //         ->where('a.delivery', '<>', null)
    //         ->where('a.store_receive_status', '<>', 1)
    //     // ->orderBy('gi.id', 'DESC')
    //         ->groupBy('a.id')
    //         ->distinct()
    //         ->select('a.*', 'b.lc_number', 'c.cnt_name', 'd.port_name', 'e.shipping_mode_name', 'f.short_name AS shipping_company_name', 'cf.file_no', 'boe.control_bank_sub_date', 's.sup_name', 'uom.measurement_short_name as pkg_uom', 'gi.challan_no', 'gi.gate_in_code', 'gi.id as gate_in_id');
    //     // dd($query->get());
    //     return $this->commService->sortPaginate($query, $request);
    // }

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
        //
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
            $gate_in_code = date('ymd') . substr(number_format(time() * rand(), 0, '', ''), 0, 3);
            $cat_id = $master_data->mr_cat_id == 1 ? 1 : 2;
            // dd($request->gate_in_id);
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
                    // 'pi_id' => $master_data->pi_id ?? null,
                    'package' => $master_data->package ?? null,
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
                $cm_st_inspection_master = DB::table('mbmcomm.st_inspection_master')->where('import_master_id', $master_data->id)->first();
                $cm_st_inspection_fabric_summery = DB::table('mbmcomm.gate_in_details_fabric_summary')->where('import_master_id', $master_data->id)->get();
                $cm_st_inspection_fabric = DB::table('mbmcomm.st_inspection_fabric as fab')
                    ->leftJoin('mbmcomm.po_roll as pr', 'fab.id', 'pr.st_inspection_fabric_id')
                    ->select('fab.*', 'pr.po_id', 'pr.po_qty', 'pr.roll_qty')
                    ->where('fab.import_master_id', $master_data->id)->get();

                //Inspection Master
                $inspection_master = InspectionMaster::create(collect($cm_st_inspection_master)
                    ->only(['qty', 'act_qty', 'uom', 'inspection_result', 'package_qty'])->merge(['gi_id' => $gate_in_id, 'gi_type' => 2,'type'=>1, 'inspection_date' => date('Y-m-d'), 'created_by' => $createdBy])->all());

                //Fabric Summary
                $fabric_summary = collect($cm_st_inspection_fabric_summery)->map(function ($item) use ($gate_in_id, $dateTime) {
                    return collect($item)->except(['id', 'inspection_id', 'created_at', 'updated_at'])->merge(['gate_in_id' => $gate_in_id, 'created_at' => $dateTime])->all();
                })->values()->all();
                $inspection_summery = InspectionFabricSummary::insert($fabric_summary);

                $cm_st_gate_in_details = collect(DB::table('mbmcomm.gate_in_details')->where('import_master_id', $master_data->id)->get())
                ->map(function ($q) use ($cm_st_inspection_fabric, $inspection_master, $gate_in_id) {
                    return collect($q)->merge(['fabric_rolls' => collect($cm_st_inspection_fabric)->where('gi_child_id', $q->id)->map(function ($r) use ($inspection_master) {
                        return collect($r)->only([
                            "sup_roll_no", "status", "inv_width", "lot_no", "inv_yds",
                            "act_yds", "inspection_status", "clr_id", "total_point", "avg_point",
                            "total_first_pt", "total_second_pt", "total_third_pt", "total_fourth_pt",
                            "stl_id", "order_id", "po_id", "cutable_witdh", "inspection_entry_status",
                            "clr_name", "reference_clr_id", "reference_clr_code",
                            "po_qty", "roll_qty",
                        ])->merge(['inspection_id' => $inspection_master->id])->all();
                    })->values()->all(), 'gate_in_id' => $gate_in_id])->except(['id','inspection_id'])->all();
                });

                $po_rolls_data = [];
                foreach ($cm_st_gate_in_details as $key => $gi_details) {
                    $gi_child = GateInDetails::create(collect($gi_details)->except(['fabric_rolls'])->all());

                    $chunk = collect($gi_details['fabric_rolls'])->chunk(20);

                    foreach ($chunk as $key => $n) {
                        foreach (collect($n)->toArray() as $rollInfo) {
                            $rollMonthYear = date('ym');
                            $maxUniqueNumber = (int)(InspectionFabric::query()
                                ->where('roll_no_year_month', $rollMonthYear)
                                ->max('roll_no_unique')) + 1;

                            $newRollNo = $rollMonthYear . str_pad($maxUniqueNumber, 6, 00, STR_PAD_LEFT);


                            $po = collect($rollInfo)->only(["po_id", "po_qty", "roll_qty"]);
                            $rollInfo = collect($rollInfo)->except(["po_id", "po_qty", "roll_qty"])->merge([
                                'gi_child_id' => $gi_child->id,
                                'roll_no' => $newRollNo,
                                'roll_no_year_month' => $rollMonthYear,
                                'roll_no_unique' => $maxUniqueNumber,
                                'created_by' => $createdBy
                            ])->all();
                            $roll = InspectionFabric::create($rollInfo);
                            $po_rolls_data[] = $po->merge(['st_inspection_fabric_id' => $roll->id, 'gate_in_id' => $gate_in_id, 'created_by' => $createdBy, 'created_at' => $dateTime])->all();
                        }
                    }
                }
                if (count($po_rolls_data) > 0) {
                    DB::table('mbm_store_inventory.po_roll')->insert($po_rolls_data);
                }

                GateIn::findOrFail($gate_in_id)->update(['gi_type' => 2, 'status' => 2]);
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
}
