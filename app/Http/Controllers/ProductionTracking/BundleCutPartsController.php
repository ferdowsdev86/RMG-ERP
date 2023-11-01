<?php
namespace App\Http\Controllers\ProductionTracking;

use App\Models\Merch\Style;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
use App\Models\ProductionTracking\BundlePart;

use function GuzzleHttp\Promise\all;

class BundleCutPartsController extends Controller
{
    public function index(){
        return view('production.bundle-cut.parts');
    }

    public function dataTable(Request $request)
    {
        $query = Style::whereHas('bundle_parts')->with('season')
        ->when($request->filled('search'), function ($q) use ($request) {
            $q->where(function ($o) use ($request) {
                $o->where('stl_no', 'like', "%{$request->search}%");
            });
        })
        ->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request) {
            $q->orderBy($request->get('orderBy'), $request->get('orderDir'));
        })
        ->when(!$request->filled('orderBy') && !$request->filled('orderDir'), function ($q) use ($request) {
            $q->orderByDesc('stl_id');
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

    public function store(Request $request)
    {
        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            if($request->id)
            {
                $parts = collect($request->parts)->whereNotNull('name')->all();
                $style_parts = array_map(function($item) use ($request){
                    return array_merge($item, ['stl_id' => $request->stl_id,'created_by'=>auth()->user()->id,'created_at'=>date('Y-m-d H:i:s')]);
                }, $parts);
                if(count($style_parts) > 0)
                {
                    $style_old_parts = BundlePart::where('stl_id',$request->stl_id)->pluck('id')->toArray();
                    $style_new_parts = collect($request->parts)->pluck('id')->all();
                    $remvoe_parts = array_diff($style_old_parts,$style_new_parts);
                    $counter = 0;
                    foreach ($style_parts as $key => $value) {
                       $result = BundlePart::updateOrCreate(['id'=> isset($value['id']) && !empty($value['id']) ? $value['id'] : null],$value);
                       if($result)
                       {
                            $counter++;
                       }
                       if($counter > 0)
                       {
                            $data['status'] = 'success';
                            $data['message'] = 'Saved successfully';
                       }else{
                            $data['message'] = 'Failed to save';
                       }
                    }
                    if(count($remvoe_parts) > 0)
                    {
                        BundlePart::whereIn('id',$remvoe_parts)->delete();
                    }
                }
            }else{
                if(BundlePart::where('stl_id',$request->stl_id)->exists())
                {
                    $data['message'] = 'This style parts data already inserted';
                }else{
                    $parts = collect($request->parts)->whereNotNull('name')->all();
                    $style_parts = array_map(function($item) use ($request){
                        return array_merge($item, ['stl_id' => $request->stl_id,'created_by'=>auth()->user()->id,'created_at'=>date('Y-m-d H:i:s')]);
                    }, $parts);
                    if(count($style_parts) > 0)
                    {
                        $result = BundlePart::insert($style_parts);
                        if($result)
                        {
                            $data['status'] = 'success';
                            $data['message'] = 'Saved successfully';
                        }else{
                            $data['message'] = 'Failed to save';
                        }
                    }
                }
            }

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function style_wise_parts(int $stl_id)
    {
        $parts = BundlePart::where('stl_id',$stl_id)->select('id','name')->get();
        return response()->json($parts);
    }
}
