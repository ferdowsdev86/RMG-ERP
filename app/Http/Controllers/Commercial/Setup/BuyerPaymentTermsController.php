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

    public function attributes()
    {
        $countries = DB::table('mr_country')->selectRaw("cnt_id as id,cnt_name as name")->orderBy('cnt_name','asc')->get();
        return response()->json(compact('countries'));
    }

    public function dataTable(Request $request)
    {
        $query = DB::table('mr_buyer as b')
        ->leftJoin('mbmcomm.buyer_country_wise_ageing as a','a.buyer_id','b.b_id')
        ->leftJoin('mr_country as c','a.country_id','c.cnt_id')
        ->selectRaw("b.b_id,b.b_name,b.b_shortname,b.ageing,GROUP_CONCAT(c.cnt_name SEPARATOR ', ') as countries")
        ->when($request->filled('search'), function ($q) use ($request) {
            $q->where(function ($o) use ($request) {
                $o->where('b.b_shortname', 'like', "%{$request->search}%")
                ->orWhere('b.b_name', 'like', "%{$request->search}%");
            });
        })
        ->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request) {
            $q->orderBy($request->get('orderBy'), $request->get('orderDir'));
        })
        ->when(!$request->filled('orderBy') && !$request->filled('orderDir'), function ($q) use ($request) {
            $q->orderByDesc('b.b_id');
        })
        ->groupBy("b.b_id");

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
        DB::beginTransaction();
        try {
            $buyer = MrBuyer::with('country_ageing')->findOrFail($request->id);
            if($buyer->update(['ageing' => $request->ageing]))
            {
                $countries = collect($request->countries)->whereNotNull('country_id')->filter(function($cnt) {
                    return $cnt['ageing'] > 0 || $cnt['shipmode_sea'] > 0 || $cnt['shipmode_air'] > 0 || $cnt['shipmode_sea_air'] > 0;
                })->mapWithKeys(fn ($cnt) => [
                    $cnt['country_id'] => [
                        'ageing' => $cnt['ageing'],
                        'shipmode_sea' => $cnt['shipmode_sea'],
                        'shipmode_air' => $cnt['shipmode_air'],
                        'shipmode_sea_air' => $cnt['shipmode_sea_air'],
                    ]
                ])
                ->toArray();
                $buyer->country_ageing()->sync($countries);
                
                $data['status']='success';
                $data['message'] = "Data has been saved";
            }else{
                $data['message'] = "Failed to save data";
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function countryWiseAgeingData(int $buyer_id)
    {
        $data = DB::table('mbmcomm.buyer_country_wise_ageing')
        ->selectRaw("country_id,ageing,shipmode_sea,shipmode_air,shipmode_sea_air")
        ->where('buyer_id',$buyer_id)
        ->orderBy('id','asc')
        ->get()->map(function($q) {
            $q->edit = false;
            return $q;
        });
        if($data->isEmpty())
        {
            $exportCountries = DB::table('mbmcomm.export_master')->where('buyer_id',$buyer_id)->distinct()->pluck('country_id')->toArray();
            $data = [];
            if(count($exportCountries) > 0)
            {
                foreach ($exportCountries as $cnt_id) {
                    $data[] = (Object)['country_id' => $cnt_id,'ageing' => null,'shipmode_sea' => null,'shipmode_air' => null,'shipmode_sea_air' => null,'edit' => false];
                }
            }
        }
        return response()->json($data);
    }


}
