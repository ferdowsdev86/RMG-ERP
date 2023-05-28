<?php

namespace App\Http\Controllers\StoreInventory\Inspection;

use App\Exports\StoreInventory\FebricInspectionExport;
use App\Http\Resources\StoreInventory\FabricInspectionRollDataTableCollection;
use Barryvdh\DomPDF\Facade\Pdf;
use DB, DataTables;
use Illuminate\Http\Request;
use App\Helpers\PaginationHelper;
use App\Http\Controllers\Controller;
use App\Services\Common\CommonService;
use App\Http\Resources\StoreInventory\FabricInspectionResource;
use App\Models\StoreInventory\InspectionFabric;
use Maatwebsite\Excel\Facades\Excel;

class FabricInspectionController extends Controller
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
        article_by_id();
        $tableData = DB::table('mbm_store_inventory.st_inspection_fabric AS f')
            ->select('f.*', 'im.imp_code', 'im.inv_no', 's.sup_name', 'b.b_name', 'g.package', 'st.stl_no', 'g.challan_no','gid.gate_in_id',
            // DB::raw('ROUND(sum(f.inv_yds),2) as total_inv_yds'),
            DB::raw("CONCAT(gid.gate_in_id,'_',CONCAT(f.reference_clr_id,'_',CONCAT(REPLACE(f.clr_name,' ','_'),'_',f.reference_clr_code))) as ref_code"),
             'clr.clr_name',
             'gid.art_id', 'art.art_name','f.clr_name as ref_clr_name')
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
            ->orderBy('f.id','asc')
            // ->groupBy(['g.challan_no', 'f.reference_clr_id',  'f.clr_name','f.reference_clr_code' ])
            ->get();
        $data['tableData'] = collect($tableData)->groupBy('ref_code')->map(function($q){
                $data = (object)[];
                $data = collect($q)->first();
                $data->total_inv_yds = number_format(collect($q)->sum('inv_yds'),2,'.',',');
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
        $data['suppliers'] = DB::table('mr_supplier')->select('sup_name', 'sup_id')->get();
        return view('store_inventory.inspection.fabric.index', compact('data'));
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

            $data['inspection_data'] = DB::table('mbm_store_inventory.st_inspection_fabric AS f')
                ->select('f.*',DB::raw("COALESCE((CASE WHEN f.order_id = '0' THEN NULL ELSE f.order_id END),gid.order_id) as order_id"),
                DB::raw("COALESCE((CASE WHEN f.stl_id = '0' THEN NULL ELSE f.stl_id END),gid.stl_id) as stl_id"),
                DB::raw('IFNULL(f.before_wash_length, 50) AS before_wash_length'), DB::raw('IFNULL(f.before_wash_width, 50) AS before_wash_width'),
                'im.imp_code', 'im.inv_no', 's.sup_name', 'b.b_name', 'g.package',
                DB::raw("COALESCE(st.stl_no,gst.stl_no) as stl_no"),
                'g.challan_no', 'clr.clr_name','f.clr_name as ref_clr_name','gid.gate_in_id','pr.po_id')
                ->leftJoin('mbm_store_inventory.gate_in_details AS gid', 'f.gi_child_id', 'gid.id')
                ->leftJoin('mbm_store_inventory.gate_in AS g', 'gid.gate_in_id', 'g.id')
                ->leftJoin('mbmcomm.import_master AS im', 'gid.import_master_id', 'im.id')
                ->leftJoin('mr_supplier AS s', 'g.mr_supplier_id', 's.sup_id')
                ->leftJoin('mr_buyer AS b', 'g.mr_buyer_b_id', 'b.b_id')
                ->leftJoin('mr_style AS st', 'f.stl_id', 'st.stl_id')
                ->leftJoin('mr_style AS gst', 'gid.stl_id', 'gst.stl_id')
                ->leftJoin('mr_material_color AS clr', 'f.clr_id', 'clr.clr_id')
                ->leftJoin('mbm_store_inventory.po_roll as pr', 'f.id', 'pr.st_inspection_fabric_id')
                ->where([['gid.gate_in_id', $request->gate_in_id],['f.reference_clr_id', $request->reference_clr_id],
                ['f.reference_clr_code', $request->reference_clr_code],['f.clr_name', $request->ref_clr_name]])
                ->get();
            $color = material_color_by_id();
            $data['color'] = $color;
            $data['gate_id_details'] = DB::table('mbm_store_inventory.gate_in_details as gid')
            ->leftJoin('cm_pi_details as cpd','gid.cm_pi_details_id','cpd.id')
            ->leftJoin('cm_pi_master as cpm','cpd.pi_id','cpm.id')
            ->leftJoin('mr_order_entry as o','gid.order_id','o.order_id')
            ->leftJoin('mr_style AS gst', 'gid.stl_id', 'gst.stl_id')
            ->leftJoin('mr_article as art','gid.art_id', 'art.id')
            ->where('gid.gate_in_id', $request->gate_in_id)
            ->select('gid.id','cpm.pi_no','gid.order_id','o.order_code','gid.stl_id','gst.stl_no',DB::raw("CONCAT(gst.stl_no,' | ',o.order_code) as style_order"), 'art.art_name')
            ->get();

            $data['order_list'] = collect($data['gate_id_details'])->unique('order_id');
            $data['po_list'] = DB::table('mr_purchase_order')->whereIn('po_id',collect($data['inspection_data'])->pluck('po_id')->unique()->all())->select('po_id','po_no', 'clr_id')->get();
            collect($data['po_list'])->map(function ($q) use ($color) {
                $q->po_no = $q->po_no . ' | ' . $color[$q->clr_id]->clr_name ?? null;
                return $q;
            });
            // $data['invoice_no'] = collect($data['inspection_data'])->first()->inv_no;
            // $data['clr_name'] = collect($data['inspection_data'])->first()->ref_clr_name;

            $data['type'] = 'success';
            return $data;
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            return $data;
        }
    }

    public function inspectionBulkStore(Request $request)
    {
        $data['type'] = 'error';
        try {
            foreach ($request->inspection_data as $inspection) {
                DB::table('mbm_store_inventory.st_inspection_fabric')
                    ->where('id', $inspection['id'])
                    ->update([
                        "act_width" => $inspection['act_width'],
                        "before_wash_width" => $inspection['before_wash_width'],
                        "before_wash_length" => $inspection['before_wash_length'],
                        "order_id" => $inspection['order_id'],
                        "stl_id" => $inspection['stl_id'],
                        "po_id" => $inspection['po_id'],
                        "gi_child_id" => $inspection['gi_child_id'],
                        "length_1" => $inspection['length_1'],
                        "length_2" => $inspection['length_2'],
                        "length_3" => $inspection['length_3'],
                        "width_1" => $inspection['width_1'],
                        "width_2" => $inspection['width_2'],
                        "width_3" => $inspection['width_3'],
                        "avg_length" => $inspection['avg_length'],
                        "avg_width" => $inspection['avg_width'],
                        "shrinkage_length" => $inspection['shrinkage_length'],
                        "shrinkage_width" => $inspection['shrinkage_width'],
                        "shrinkage_group" => $inspection['shrinkage_group'],
                        "shade" => $inspection['shade'],
                        "remarks" => $inspection['remarks'],
                        "after_clr_id" => $inspection['after_clr_id'],
                        "inspection_entry_status" => 1
                    ]);
                DB::table('mbm_store_inventory.po_roll')->where('st_inspection_fabric_id',$inspection['id'])->update(["po_id" => $inspection['po_id'],'gate_in_id' => $inspection['gate_in_id']]);
            }
            $data['type'] = 'success';
            $data['message'] = 'Successfully Updated inspection';
            return $data;
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            return $data;
        }
    }
}
