<?php

namespace App\Http\Controllers\StoreInventory;

use App\Exports\StoreInventory\CommonExport;
use App\Exports\StoreInventory\FebricInspectionExport;
use App\Http\Controllers\Controller;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use App\Services\Common\CommonService;
use DB;
use Maatwebsite\Excel\Facades\Excel;

class ChallanReceivedController extends Controller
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
        $data = [];
        return view('store_inventory/challan_received', compact('data'));
    }

    function list(Request $request) {
        $query = DB::table('mbm_store_inventory.gate_in AS gi')
        ->leftJoin('mbmcomm.import_master AS a', 'gi.import_master_id', 'a.id')
        ->leftJoin('mbm_store_inventory.st_inspection_master AS im', 'gi.id', 'im.gi_id')
        ->leftJoin('mbmcomm.btb_master AS b', 'a.btb_master_id', 'b.id')
        ->leftJoin('cm_file AS cf', 'b.file_id', 'cf.id')
        ->leftJoin('mr_country AS c', 'a.country_id', 'c.cnt_id')
        ->leftJoin('mr_port AS d', 'a.port_id', 'd.id')
        ->leftJoin('mbmcomm.setup_shipping_mode AS e', 'a.ship_mode_id', 'e.id')
        ->leftjoin('mbmcomm.setup_shipping_company_name AS f', 'a.ship_company_id', 'f.id')
        ->leftjoin('mbmcomm.bill_of_entries AS boe', 'a.id', 'boe.import_master_id')
        ->leftJoin('mr_supplier as s', 'b.mr_supplier_id', 's.sup_id')
        ->leftJoin('uom', 'a.pkg_uom_id', 'uom.id')
        ->where('gi.status', '>', 0)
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
            'gi.id as challan_id',
            'gi.challan_no',
            'gi.gate_in_code',
            'gi.d_gate_in_master_id',
            'gi.direct_status',
            'im.inspection_result'
        )
        ->orderBy('gi.id', 'DESC')
        ->when($request->filled('search'), function ($q) use ($request){
            $q->where(function ($q) use ($request){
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
                    ->orWhere('gi.gate_in_code', 'like', "%{$request->search}%")
                    ->orWhere('a.transp_doc_date', 'like', "%{$request->search}%")
                    ->orWhere('a.inv_no', 'like', "%{$request->search}%")
                    ->orWhere('c.cnt_name', 'like', "%{$request->search}%");
            });
        })
        ->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request){
            $q->orderBy($request->orderBy, $request->orderDir);
        })
        ->get();
        $supplier = supplier_by_id();
        $direct_gate_in_master = DB::table('mbm_store_inventory.direct_gate_in_master')->whereIn('id', $query->where('d_gate_in_master_id', '<>', null)->pluck('d_gate_in_master_id'))->get()->keyBy('id');
        $direct_gate_in_child = DB::table('mbm_store_inventory.direct_gate_in_child')->whereIn('d_gate_in_master_id', $query->where('d_gate_in_master_id', '<>', null)->pluck('d_gate_in_master_id'))->get();
        $d_setup_shipping_mode = DB::table('mbmcomm.setup_shipping_mode')->where('id', $direct_gate_in_child->pluck('ship_mode_id')->unique()->first())->first() ?? null;
        collect($query)->map(function ($q) use ($direct_gate_in_master, $supplier, $d_setup_shipping_mode) {
            $q->sup_name = $q->direct_status == '1' ? ($supplier[$direct_gate_in_master[$q->d_gate_in_master_id]->mr_supplier_id]->sup_name ?? null) : $q->sup_name;
            $q->shipping_mode_name =  $q->direct_status == '1' ? ($d_setup_shipping_mode->shipping_mode_name ?? null) : $q->shipping_mode_name;
            $q->ship_mode_id =  $q->direct_status == '1' ? ($d_setup_shipping_mode->id ?? null) : $q->id;
            return $q;
        });
        $query = $query->paginate($request->get('per_page') == '' ? 50 : $request->get('per_page'));
        
        // $query = DB::table('mbmcomm.import_master AS a')
        //     ->join('mbm_store_inventory.gate_in AS gi', 'a.id', 'gi.import_master_id')
        //     ->leftJoin('mbm_store_inventory.st_inspection_master AS im', 'gi.id', 'im.gi_id')
        //     ->join('mbmcomm.btb_master AS b', 'a.btb_master_id', 'b.id')
        //     ->leftJoin('cm_file AS cf', 'b.file_id', 'cf.id')
        //     ->leftJoin('mr_country AS c', 'a.country_id', 'c.cnt_id')
        //     ->leftJoin('mr_port AS d', 'a.port_id', 'd.id')
        //     ->join('mbmcomm.setup_shipping_mode AS e', 'a.ship_mode_id', 'e.id')
        //     ->leftjoin('mbmcomm.setup_shipping_company_name AS f', 'a.ship_company_id', 'f.id')
        //     ->leftjoin('mbmcomm.bill_of_entries AS boe', 'a.id', 'boe.import_master_id')
        //     ->leftJoin('mr_supplier as s', 'b.mr_supplier_id', 's.sup_id')
        //     ->leftJoin('uom', 'a.pkg_uom_id', 'uom.id')
        //     ->where('gi.status','>', 0)
        //     ->select('a.*', 'b.lc_number', 'c.cnt_name', 'd.port_name', 'e.shipping_mode_name', 'f.short_name AS shipping_company_name',
        //         'cf.file_no', 'boe.control_bank_sub_date', 's.sup_name', 'uom.measurement_short_name as pkg_uom',
        //         'gi.id as challan_id','gi.challan_no', 'gi.gate_in_code','im.inspection_result')
        //     ->when($request->filled('search'), function ($q) use ($request){
        //         $q->where(function ($q) use ($request){
        //             $q->where('b.lc_number', 'like', "%{$request->search}%")
        //                 ->orWhere('gi.gate_in_code', 'like', "%{$request->search}%")
        //                 ->orWhere('gi.challan_no', 'like', "%{$request->search}%")
        //                 ->orWhere('a.package', 'like', "%{$request->search}%")
        //                 ->orWhere('uom.measurement_short_name', 'like', "%{$request->search}%")
        //                 ->orWhere('a.pkg_value', 'like', "%{$request->search}%")
        //                 ->orWhere('e.shipping_mode_name', 'like', "%{$request->search}%")
        //                 ->orWhere('a.transp_doc_no1', 'like', "%{$request->search}%")
        //                 ->orWhere('a.transp_doc_date', 'like', "%{$request->search}%")
        //                 ->orWhere('s.sup_name', 'like', "%{$request->search}%")
        //                 ->orWhere('a.imp_code', 'like', "%{$request->search}%");
        //         });
        //     })
        //     ->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request){
        //         $q->orderBy($request->orderBy, $request->orderDir);
        //     })
        //     ->when(!$request->filled('orderBy') && !$request->filled('orderDir'), function ($q) use ($request){
        //         $q->orderBy('gi.id', 'DESC');
        //     })
        //     ->paginate($request->get('per_page') == '' ? 50 : $request->get('per_page'));


        /*return $this->commService->sortPaginate($query, $request);*/
        return new QueryBuilderBaseDataTableCollection($query, []);
    }

    public function exportCSV()
    {
        $exportRequestInfo = json_decode(request()->get('q'));
        $columns = $exportRequestInfo->columns;
        $filter = $exportRequestInfo->filter;

        $query = DB::table('mbmcomm.import_master AS a')
            ->join('mbm_store_inventory.gate_in AS gi', 'a.id', 'gi.import_master_id')
            ->leftJoin('mbm_store_inventory.st_inspection_master AS im', 'gi.id', 'im.gi_id')
            ->join('mbmcomm.btb_master AS b', 'a.btb_master_id', 'b.id')
            ->leftJoin('cm_file AS cf', 'b.file_id', 'cf.id')
            ->leftJoin('mr_country AS c', 'a.country_id', 'c.cnt_id')
            ->leftJoin('mr_port AS d', 'a.port_id', 'd.id')
            ->join('mbmcomm.setup_shipping_mode AS e', 'a.ship_mode_id', 'e.id')
            ->leftjoin('mbmcomm.setup_shipping_company_name AS f', 'a.ship_company_id', 'f.id')
            ->leftjoin('mbmcomm.bill_of_entries AS boe', 'a.id', 'boe.import_master_id')
            ->leftJoin('mr_supplier as s', 'b.mr_supplier_id', 's.sup_id')
            ->leftJoin('uom', 'a.pkg_uom_id', 'uom.id')
            ->where('gi.status','>', 0)
            ->select('a.*', 'b.lc_number', 'c.cnt_name', 'd.port_name', 'e.shipping_mode_name', 'f.short_name AS shipping_company_name',
                'cf.file_no', 'boe.control_bank_sub_date', 's.sup_name', 'uom.measurement_short_name as pkg_uom',
                'gi.id as challan_id','gi.challan_no', 'gi.gate_in_code','im.inspection_result')
                ->when($request->filled('search'), function ($q) use ($request){
                    $q->where(function ($q) use ($request){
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
                            ->orWhere('gi.gate_in_code', 'like', "%{$request->search}%")
                            ->orWhere('a.transp_doc_date', 'like', "%{$request->search}%")
                            ->orWhere('a.inv_no', 'like', "%{$request->search}%")
                            ->orWhere('c.cnt_name', 'like', "%{$request->search}%");
                    });
                })
                ->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request){
                    $q->orderBy($request->orderBy, $request->orderDir);
                })
                ->get();

        return Excel::download(new CommonExport($query, $columns), 'Challan-receive.csv');
    }
    public function exportExcel()
    {
        $exportRequestInfo = json_decode(request()->get('q'));
        $columns = $exportRequestInfo->columns;
        $filter = $exportRequestInfo->filter;

        $query = DB::table('mbmcomm.import_master AS a')
            ->join('mbm_store_inventory.gate_in AS gi', 'a.id', 'gi.import_master_id')
            ->leftJoin('mbm_store_inventory.st_inspection_master AS im', 'gi.id', 'im.gi_id')
            ->join('mbmcomm.btb_master AS b', 'a.btb_master_id', 'b.id')
            ->leftJoin('cm_file AS cf', 'b.file_id', 'cf.id')
            ->leftJoin('mr_country AS c', 'a.country_id', 'c.cnt_id')
            ->leftJoin('mr_port AS d', 'a.port_id', 'd.id')
            ->join('mbmcomm.setup_shipping_mode AS e', 'a.ship_mode_id', 'e.id')
            ->leftjoin('mbmcomm.setup_shipping_company_name AS f', 'a.ship_company_id', 'f.id')
            ->leftjoin('mbmcomm.bill_of_entries AS boe', 'a.id', 'boe.import_master_id')
            ->leftJoin('mr_supplier as s', 'b.mr_supplier_id', 's.sup_id')
            ->leftJoin('uom', 'a.pkg_uom_id', 'uom.id')
            ->where('gi.status','>', 0)
            ->select('a.*', 'b.lc_number', 'c.cnt_name', 'd.port_name', 'e.shipping_mode_name', 'f.short_name AS shipping_company_name',
                'cf.file_no', 'boe.control_bank_sub_date', 's.sup_name', 'uom.measurement_short_name as pkg_uom',
                'gi.id as challan_id','gi.challan_no', 'gi.gate_in_code','im.inspection_result')
                ->when($request->filled('search'), function ($q) use ($request){
                    $q->where(function ($q) use ($request){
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
                            ->orWhere('gi.gate_in_code', 'like', "%{$request->search}%")
                            ->orWhere('a.transp_doc_date', 'like', "%{$request->search}%")
                            ->orWhere('a.inv_no', 'like', "%{$request->search}%")
                            ->orWhere('c.cnt_name', 'like', "%{$request->search}%");
                    });
                })
                ->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request){
                    $q->orderBy($request->orderBy, $request->orderDir);
                })
                ->get();

        return Excel::download(new CommonExport($query, $columns), 'Challan-receive.xlsx');
    }
    public function exportPDF()
    {
        $exportRequestInfo = json_decode(request()->get('q'));
        $columns = $exportRequestInfo->columns;
        $filter = $exportRequestInfo->filter;

        $query = DB::table('mbmcomm.import_master AS a')
            ->join('mbm_store_inventory.gate_in AS gi', 'a.id', 'gi.import_master_id')
            ->leftJoin('mbm_store_inventory.st_inspection_master AS im', 'gi.id', 'im.gi_id')
            ->join('mbmcomm.btb_master AS b', 'a.btb_master_id', 'b.id')
            ->leftJoin('cm_file AS cf', 'b.file_id', 'cf.id')
            ->leftJoin('mr_country AS c', 'a.country_id', 'c.cnt_id')
            ->leftJoin('mr_port AS d', 'a.port_id', 'd.id')
            ->join('mbmcomm.setup_shipping_mode AS e', 'a.ship_mode_id', 'e.id')
            ->leftjoin('mbmcomm.setup_shipping_company_name AS f', 'a.ship_company_id', 'f.id')
            ->leftjoin('mbmcomm.bill_of_entries AS boe', 'a.id', 'boe.import_master_id')
            ->leftJoin('mr_supplier as s', 'b.mr_supplier_id', 's.sup_id')
            ->leftJoin('uom', 'a.pkg_uom_id', 'uom.id')
            ->where('gi.status','>', 0)
            ->select('a.*', 'b.lc_number', 'c.cnt_name', 'd.port_name', 'e.shipping_mode_name', 'f.short_name AS shipping_company_name',
                'cf.file_no', 'boe.control_bank_sub_date', 's.sup_name', 'uom.measurement_short_name as pkg_uom',
                'gi.id as challan_id','gi.challan_no', 'gi.gate_in_code','im.inspection_result')
                ->when($request->filled('search'), function ($q) use ($request){
                    $q->where(function ($q) use ($request){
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
                            ->orWhere('gi.gate_in_code', 'like', "%{$request->search}%")
                            ->orWhere('a.transp_doc_date', 'like', "%{$request->search}%")
                            ->orWhere('a.inv_no', 'like', "%{$request->search}%")
                            ->orWhere('c.cnt_name', 'like', "%{$request->search}%");
                    });
                })
                ->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request){
                    $q->orderBy($request->orderBy, $request->orderDir);
                })
                ->get();

        $pdf = Pdf::loadView('store_inventory.common-pdf', compact('query', 'columns'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('Challan-receive.pdf');
    }
    public function exportPrint()
    {
        $exportRequestInfo = json_decode(request()->get('q'));
        $columns = $exportRequestInfo->columns;
        $filter = $exportRequestInfo->filter;

        $query = DB::table('mbmcomm.import_master AS a')
            ->join('mbm_store_inventory.gate_in AS gi', 'a.id', 'gi.import_master_id')
            ->leftJoin('mbm_store_inventory.st_inspection_master AS im', 'gi.id', 'im.gi_id')
            ->join('mbmcomm.btb_master AS b', 'a.btb_master_id', 'b.id')
            ->leftJoin('cm_file AS cf', 'b.file_id', 'cf.id')
            ->leftJoin('mr_country AS c', 'a.country_id', 'c.cnt_id')
            ->leftJoin('mr_port AS d', 'a.port_id', 'd.id')
            ->join('mbmcomm.setup_shipping_mode AS e', 'a.ship_mode_id', 'e.id')
            ->leftjoin('mbmcomm.setup_shipping_company_name AS f', 'a.ship_company_id', 'f.id')
            ->leftjoin('mbmcomm.bill_of_entries AS boe', 'a.id', 'boe.import_master_id')
            ->leftJoin('mr_supplier as s', 'b.mr_supplier_id', 's.sup_id')
            ->leftJoin('uom', 'a.pkg_uom_id', 'uom.id')
            ->where('gi.status','>', 0)
            ->select('a.*', 'b.lc_number', 'c.cnt_name', 'd.port_name', 'e.shipping_mode_name', 'f.short_name AS shipping_company_name',
                'cf.file_no', 'boe.control_bank_sub_date', 's.sup_name', 'uom.measurement_short_name as pkg_uom',
                'gi.id as challan_id','gi.challan_no', 'gi.gate_in_code','im.inspection_result')
                ->when($request->filled('search'), function ($q) use ($request){
                    $q->where(function ($q) use ($request){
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
                            ->orWhere('gi.gate_in_code', 'like', "%{$request->search}%")
                            ->orWhere('a.transp_doc_date', 'like', "%{$request->search}%")
                            ->orWhere('a.inv_no', 'like', "%{$request->search}%")
                            ->orWhere('c.cnt_name', 'like', "%{$request->search}%");
                    });
                })
                ->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request){
                    $q->orderBy($request->orderBy, $request->orderDir);
                })
                ->get();

        return view('store_inventory.common-print', compact('query', 'columns'));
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
}
