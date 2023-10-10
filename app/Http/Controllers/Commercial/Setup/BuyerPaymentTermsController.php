<?php
namespace App\Http\Controllers\Commercial\Setup;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
use App\Models\Commercial\MrBuyer;

class BuyerPaymentTermsController extends Controller
{
    public function __construct()
    {
        ini_set('zlib.output_compression', 1);
    }
    public function index()
    {
        return view('commercial.setup.buyer_ageing');
    }

    public function dataTable(Request $request)
    {
        $query = DB::table('mr_buyer')
        ->when($request->filled('search'), function ($q) use ($request) {
            $q->where(function ($o) use ($request) {
                $o->where('b_shortname', 'like', "%{$request->search}%")
                ->orWhere('b_name', 'like', "%{$request->search}%");
            });
        })
        ->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request) {
            $q->orderBy($request->get('orderBy'), $request->get('orderDir'));
        })
        ->when(!$request->filled('orderBy') && !$request->filled('orderDir'), function ($q) use ($request) {
            $q->orderByDesc('b_id');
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

    public function update(Request $request)
    {
        $data['status']='error';
        $result = MrBuyer::where('b_id',$request->id)
        ->update(['ageing' => $request->ageing]);
        if($result)
        {
            $data['status']='success';
            $data['message'] = "Data has been saved";
        }else{
            $data['message'] = "Failed to save data";
        }
        return response()->json($data);
    }


}
