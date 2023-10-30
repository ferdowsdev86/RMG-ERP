<?php
namespace App\Http\Controllers\ProductionTracking;

use DB;
use Illuminate\Http\Request;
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
}
