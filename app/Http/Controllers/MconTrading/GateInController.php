<?php

namespace App\Http\Controllers\MconTrading;

use App\Http\Controllers\Controller;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
use DB;
use Illuminate\Http\Request;

class GateInController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data = [];
        return view('mcontrading.gate_in.index', compact('data'));
    }

    public function list(Request $request)
    {
        $query = DB::table("mcontrading.consignment_dispatch as cd")
            ->select('cd.id', 'cd.challan_no', 'cd.gate_in_status', 'cd.challan_date', 'cd.qty as challan_qty', 'cd.transport_name', 'cd.consignment_id', 'cd.gate_in_no', 'cd.gate_in_date', 
                'im.inv_no', 'bm.lc_number', 's.name as sup_name',
                DB::raw("CASE WHEN cd.gate_in_status = 0 THEN 'Pending' ELSE 'Received' END as receive_status")
            )
            ->leftJoin('mbmcomm.import_master as im', 'cd.consignment_id', 'im.id')
            ->leftJoin('mbmcomm.btb_master as bm', 'im.btb_master_id', 'bm.id')
            ->leftJoin('mr_supplier as s', 'bm.mr_supplier_id', 's.sup_id');
        if ($request->filled('search')) {
            $search = '%' . $request->search . '%';
            $query->where(function ($q) use ($search) {
                $q->where('cd.challan_no', 'like', $search)
                  ->orWhere('cd.challan_date', 'like', $search)
                  // ->orWhere('cd.transport_name', 'like', $search)
                  ->orWhere('im.inv_no', 'like', $search)
                  ->orWhere('s.sup_name', 'like', $search)
                  ->orWhere('bm.lc_number', 'like', $search);
            });
        }else if ($request->filled('challan_no')) {
            $search = '%' . $request->challan_no . '%';
            $query->where(function ($q) use ($search) {
                $q->where('cd.challan_no', 'like', $search);
            });
        } else if ($request->filled('inv_no')) {
            $search = '%' . $request->inv_no . '%';
            $query->where(function ($q) use ($search) {
                $q->where('im.inv_no', 'like', $search);
            });
        } else if ($request->filled('lc_number')) {
            $search = '%' . $request->lc_number . '%';
            $query->where(function ($q) use ($search) {
                $q->where('bm.lc_number', 'like', $search);
            });
        } else if ($request->filled('sup_name')) {
            $search = '%' . $request->sup_name . '%';
            $query->where(function ($q) use ($search) {
                $q->where('s.sup_name', 'like', $search);
            });
        } else {
            $query->where('cd.gate_in_status', 0);
        }
        
        $query->when($request->filled('orderBy'), function ($q) use ($request) {
                $q->orderBy($request->get('orderBy'), $request->get('orderDir', 'asc'));
            }, function ($q) {
                $q->orderByDesc('cd.id');
            });


        if ($request->per_page == 'All' && $query->count() > 0) {
            $per_page = $query->count();
        } else if ($request->per_page == 'All' && $query->count() == 0) {
            $per_page = 1;
        } else {
            $per_page = $request->per_page;
        }
        $results = $query->paginate($per_page);
        return new QueryBuilderBaseDataTableCollection($results);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        $data['type'] = 'error';
        try {
            $getItems = DB::table('mcontrading.challan_items as ci')
                ->select('ci.id', 'p.name as product_name', 'ci.challan_qty', 'ci.weight_qty', 'ci.uom_id', 'ci.weight_uom', 'ci.challan_qty as receive_qty')
                ->leftJoin('pms.products as p', 'ci.item_id', '=', 'p.id')
                ->where('ci.challan_id', $request->challan_id)
                ->get();
            $uom_list = [];
            if ($getItems->isNotEmpty()) {
                $uomIds = $getItems->pluck('uom_id')
                    ->merge($getItems->pluck('weight_uom'))
                    ->unique()
                    ->values();
                $uom_list = DB::table('pms.product_units')->whereIn('id', $uomIds)->pluck('unit_name', 'id');
            }
            $data['type'] = 'success';
            $data['values'] = $getItems;
            $data['uom_list'] = $uom_list;
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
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
