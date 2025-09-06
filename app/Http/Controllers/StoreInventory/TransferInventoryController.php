<?php
namespace App\Http\Controllers\StoreInventory;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Services\StoreInventory\TransferInventoryService;
use App\Exports\StoreInventory\RawMaterialTransferExport;

class TransferInventoryController extends Controller
{
    protected $transferInventory;
    public function __construct(TransferInventoryService $transferInventory)
    {
          $this->transferInventory = $transferInventory;
    }
    public function index()
    {

        // return redirect('/production/newchallan/list');
        // $data = $this->transferInventory->index();
        // $data['transferPermission'] = auth()->user()->canany(['Transfer Inventory With Existing Data']);
        // return view('store_inventory.transfer-inventory.index');
        return view('store_inventory.index');
    }

    public function attributes()
    {
        $result['type'] = 'error';
        try {
            $data = $this->transferInventory->index();
            $data['transferPermission'] = auth()->user()->canany(['Transfer Inventory With Existing Data']);
            $result['values'] = $data;
            $result['type'] = 'success';
        } catch (\Exception $e) {
            $result['message'] = $e->getMessage();
        }
        return response()->json($result);
    }

    public function dataTable(Request $request)
    {
        return $this->transferInventory->dataTable($request);
    }

    public function show(int $id)
    {
        return response()->json($this->transferInventory->show($id));
    }

    public function store(Request $request)
    {
        return response()->json($this->transferInventory->store($request));
    }

    public function challan_list(Request $request)
    {
        return response()->json($this->transferInventory->challan_list($request));
    }

    public function roll_list(Request $request,int $gi_id)
    {
        return response()->json($this->transferInventory->roll_list($request,$gi_id));
    }

    public function rawMaterialTransferList()
    {
        $data = DB::table('mbm_production.pr_challan_master as c')
            ->leftJoin('mbm_store_inventory.gate_in as g', 'g.id', '=', 'c.gi_id')
            ->select([
                'c.id',
                'c.challan_no',
                'c.challan_date',
                DB::raw("
                    CASE
                        WHEN c.unit_id = 1 THEN 'MBM'
                        WHEN c.unit_id = 2 THEN 'CEIL'
                        WHEN c.unit_id = 3 THEN 'AQL'
                    END AS from_unit
                "),
                DB::raw("
                    CASE
                        WHEN c.to_unit_id = 1 THEN 'MBM'
                        WHEN c.to_unit_id = 2 THEN 'CEIL'
                        WHEN c.to_unit_id = 3 THEN 'AQL'
                    END AS to_unit
                "),
                'g.challan_no as gate_in_challan_no',
                'g.package',
                'c.total_roll_qty',
                'c.total_rolls',
                DB::raw("
                    CASE
                        WHEN c.material_type = 1 THEN 'Fabric'
                        WHEN c.material_type = 2 THEN 'Accessories'
                    END AS raw_material_type
                "),
                'c.created_at'
            ])
            ->where('c.challan_type', 3)
            ->where('c.rm_garment', 1)
            ->where('c.to_unit_id', '!=', 16)
            ->when(!empty(request()->search) && request()->search != 'null', function ($q) {
                $q->where('c.challan_no', 'LIKE', '%'.request()->search.'%')->orWhere('g.challan_no', 'LIKE', '%'.request()->search.'%');
            })
            ->orderBy('c.id', 'desc');

        if (request()->has('action') && request()->action == 'excel') {
            if (request()->has('action') && request()->action == 'excel') {
                $data = $data->get();
                return Excel::download(new RawMaterialTransferExport($data), 'raw_material_transfer.xlsx');
            }
        }

        $data = $data->paginate(10);
        
        return response()->json([
            'data'  => $data->items(),
            'links' => [
                'first' => $data->url(1),
                'last'  => $data->url($data->lastPage()),
                'prev'  => $data->previousPageUrl(),
                'next'  => $data->nextPageUrl(),
            ],
            'meta'  => [
                'current_page' => $data->currentPage(),
                'from'         => $data->firstItem(),
                'last_page'    => $data->lastPage(),
                'path'         => $data->path(),
                'per_page'     => $data->perPage(),
                'to'           => $data->lastItem(),
                'total'        => $data->total(),
            ]
        ], 200);
    }

}
