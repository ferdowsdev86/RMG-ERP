<?php

namespace App\Http\Controllers\StoreInventory\Setup;

use App\Http\Controllers\Controller;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
use App\Models\Merch\MrThreadBrand;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Rap2hpoutre\FastExcel\Facades\FastExcel;

class ShrinkageGroupController extends Controller
{
    public function index() {
        $data['buyer'] = collect(buyer_by_id())->pluck("b_name", "b_id");
        $data['unit'] = collect(unit_by_id())->pluck('hr_unit_short_name', 'hr_unit_id');
        return view('store_inventory.setup.shrinkage_group', compact('data'));
    }

    public function list(Request $request) {
        $query = DB::table('mbm_store_inventory.st_shrinkage_group')
        // For DataTable
            ->when($request->filled('search'), function ($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%");
            })
            ->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request) {
                $q->orderBy($request->get('orderBy'), $request->get('orderDir'));
            })
            ->when(!$request->filled('orderBy') && !$request->filled('orderDir'), function ($q) {
                $q->orderByDesc('id');
            })
            ->when(!$request->filled('filter'), function ($q) {
                // Apply default filter condition
                $q->where('buyer_id', 0)->where('stage', 'one');
            })
            ->when($request->filled('filter'), function ($q) use ($request) {
                $filter = json_decode($request->filter, true);
        
                if ($filter && isset($filter['stage']) && $filter['stage'] === 'All Cotton & Spandex') {
                    $q->where('buyer_id', 0)->where('stage', 'one');
                } elseif ($filter && isset($filter['stage']) && $filter['stage'] === 'Bi-stretch') {
                    $q->where('stage', 'one')->where('buyer_id', '<>', 0);
                } elseif ($filter && isset($filter['stage']) && $filter['stage'] === 'Many') {
                    $q->where('stage', 'many'); 
                }
            });
            
        if($request->export == 'excel'){
            $exportedFilePath = (new FastExcel($query->get()))->export('Thread-Brand.xlsx', function($row) {
                return [
                    'Name' => $row->name
                ];
            });
            $explodedPath = explode('/', $exportedFilePath);
            $fileName = $explodedPath[count($explodedPath) - 1];
            return response()->json(['download' => config('app.url').'/'.$fileName]);
        } elseif ($request->export == 'print') {
            $columns = json_decode(request()->get('columns'), true);
            $data = $query->get();
            $output = view('store_inventory.gateIn.dataTablePrint', compact('data', 'columns'))->render();
            return response()->json(['html' => $output]);
        }   

        $perPage = $request->filled('per_page') ? $request->per_page : 20;

        if ($perPage === 'All' && $query->count() > 0) {
            $perPage = $query->count();
        } else if ($perPage === 'All' && $query->count() == 0) {
            $perPage = 1;
        }

        $results = $query->paginate($perPage);

        return new QueryBuilderBaseDataTableCollection($results);
    }
}
