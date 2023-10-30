<?php
namespace App\Http\Controllers\ProductionTracking;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;

class BundleCutController extends Controller
{
    public function index(){
        return view('production.bundle-cut.index');
    }

    public function dataTable(Request $request)
    {
        $query = DB::table('mbm_production.bundle_cut_master')
        ->when($request->filled('search'), function ($q) use ($request) {
            $q->where(function ($o) use ($request) {
                $o->where('code', 'like', "%{$request->search}%")
                ->orWhere('cut_no', 'like', "%{$request->search}%")
                ->orWhere('stl_remarks', 'like', "%{$request->search}%")
                ->orWhere('po_remarks', 'like', "%{$request->search}%")
                ->orWhere('body', 'like', "%{$request->search}%");
            });
        })
        ->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request) {
            $q->orderBy($request->get('orderBy'), $request->get('orderDir'));
        })
        ->when(!$request->filled('orderBy') && !$request->filled('orderDir'), function ($q) use ($request) {
            $q->orderByDesc('id');
        });

        if ($request->per_page == 'All' && $query->count() > 0) {
            $per_page = $query->count();
        } else if ($request->per_page == 'All' && $query->count() == 0) {
            $per_page = 1;
        } else {
            $per_page = $request->per_page;
        }

        $query = $query->paginate($per_page);

        return new QueryBuilderBaseDataTableCollection($query);
    }

    public function record(int $id)
    {

    }

    public function slip(int $id)
    {

    }

    public function getRecords(int $id)
    {
        $records = DB::table('mbm_production.bundle_cut_size_shade AS csz')
                        ->select('m.code', 'm.cut_no', 'ms.stl_no', 'po.po_no', 'm.body', 'm.start_no', 'm.bundle_start_no', 'm.stl_remarks', 'm.po_remarks', 'csz.bundle_no', 'csz.start_ply', 'csz.end_ply', 's.qty', 's.shade',  'sz.no_of_size', 'sz.bundle_qty', 'sz.total_bundle', 'ps.mr_product_pallete_name')
                        ->join('mbm_production.bundle_cut_master AS m', 'm.id', 'csz.bcm_id')
                        ->join('mbm_production.bundle_cut_shade AS s', 's.id', 'csz.bc_shade_id')
                        ->join('mbm_production.bundle_cut_size AS sz', 'sz.id', 'csz.bc_size_id')
                        ->join('mr_product_size AS ps', 'ps.id', 'sz.size_id')
                        ->join('mr_style AS ms', 'ms.stl_id', 'm.stl_id')
                        ->join('mr_purchase_order AS po', 'po.po_id', 'm.po_id')
                        ->where('m.id', $id)
                        ->get();

        // dd($records);
        $data['cut_no'] = $records->first()->cut_no;
        $data['stl_remark'] = $records->first()->stl_remarks;
        $data['po_remarks'] = $records->first()->po_remarks;
        $data['sg'] = $records->first()->body;
        $data['total_qty'] = $records->sum('qty');

        $records = $records->map(function($record) {
            return [
                'bundle_no' => $record->bundle_no,
                'size' => $record->mr_product_pallete_name,
                'number_of_size' => $record->no_of_size, 
                'start_ply' => $record->start_ply,
                'end_ply' => $record->end_ply,
                'shade' => 'Shade: ' . $record->shade,
                'qty' => $record->qty,
            ];
        });
        
        $data['records'] = $records->groupby(['size', 'shade']);
        // dd($data['records']);
        return response()->json($data);

        // dd($recordByShadeGrp);

        // $records = DB::table('mbm_production.bundle_cut_master as m')
        //     ->leftJoin('mbm_production.bundle_cut_shade as s', 's.bcm_id', 'm.id')
        //     ->leftJoin('mbm_production.bundle_cut_size as sz', 'sz.bcm_id', 'm.id')
        //     ->leftJoin('mbm_production.bundle_cut_size_shade as csz', 'csz.bcm_id', 'm.id')
        //     ->leftJoin('mr_product_size as ps', 'ps.id', 'sz.size_id')
        //     ->where('csz.bc_size_id', 'sz.id')
        //     ->where('csz.bc_shade_id', 's.id')
        //     ->where('m.id', $id)
        //     ->get();

        // dd($records);
    }

    public function getSlips(int $id)
    {

    }
}
