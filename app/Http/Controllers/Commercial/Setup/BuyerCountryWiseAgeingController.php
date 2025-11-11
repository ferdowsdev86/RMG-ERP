<?php
namespace App\Http\Controllers\Commercial\Setup;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
use App\Models\Commercial\Setup\BuyerCountryWiseAgeing;

class BuyerCountryWiseAgeingController extends Controller
{
    public function index()
    {
        if(auth()->user()->canany(['Buyer Country Wise Ageing Library']))
        {
            return view('commercial.setup.buyer-country-wise-ageing');
        }
    }

    public function attributes()
    {
        $countries = DB::table('mr_country')->selectRaw("cnt_id as id,cnt_name as name")->get()->keyBy('id');
        $buyers = DB::table('mr_buyer')->selectRaw("b_id as id,b_name as name")->get()->keyBy('id');
        $shipping_modes = DB::table('mbmcomm.setup_shipping_mode')->selectRaw("id,shipping_mode_name as name")->whereIn('id',[1,2,4,11])->get()->keyBy('id');
        return response()->json(compact('countries','buyers','shipping_modes'));
    }

    public function dataTable(Request $request)
    {
        $query = DB::table('mbmcomm.buyer_country_wise_ageing as ba')
        ->leftJoin('mr_buyer as b','ba.buyer_id','b.b_id')
        ->leftJoin('mr_country as c','ba.country_id','c.cnt_id')
        ->selectRaw("ba.from_date,ba.rand_code,GROUP_CONCAT(DISTINCT b.b_name SEPARATOR ', ') as buyer,GROUP_CONCAT(DISTINCT c.cnt_name SEPARATOR ', ') as country")
        ->when($request->filled('search'), function ($q) use ($request) {
            $q->where(function ($o) use ($request) {
                $o->where('b.b_name', 'like', "%{$request->search}%")
                ->orWhere('b.b_shortname', 'like', "%{$request->search}%")
                ->orWhere('c.cnt_name', 'like', "%{$request->search}%")
                ->orWhere('ba.from_date', 'like', "%{$request->search}%");
            });
        })
        ->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request) {
            $q->orderBy($request->get('orderBy'), $request->get('orderDir'));
        })
        ->when(!$request->filled('orderBy') && !$request->filled('orderDir'), function ($q) use ($request) {
            $q->orderByDesc('ba.from_date');
        })
        ->groupBy('ba.from_date','ba.rand_code');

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
            $date = $request->from_date;
            $randCode = $request->rand_code;
            $buyers = $request->buyers ?? [];
            $userId = auth()->user()->id;
            $date = now();
            // Flatten request data manually — more readable and faster
            $ageingData = [];
            foreach ($buyers as $buyer) {
                foreach ($buyer['countries'] ?? [] as $country) {
                    foreach ($country['shipping_modes'] ?? [] as $mode) {
                        $ageingData[] = [
                            'buyer_id'     => $buyer['buyer_id'] ?? null,
                            'country_id'   => $country['country_id'] ?? null,
                            'ship_mode_id' => $mode['ship_mode_id'] ?? null,
                            'ageing'       => $mode['ageing'] ?? null,
                            'from_date'    => $date,
                            'rand_code'    => $randCode,
                            'created_by'   => $userId,
                            'created_at'   => $date
                        ];
                    }
                }
            }
            if(count($ageingData) > 0)
            {
                $inserted = BuyerCountryWiseAgeing::insert($ageingData);
                if($inserted)
                {
                    $data['status'] = 'success';
                    $data['message'] = 'Data has been saved';
                }else{
                    $data['message'] = 'Failed to save data';
                }
                
            }else{
                $data['message'] = 'Please enter data';
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function update(Request $request,string $rand_code)
    {
       $data = ['status' => 'error', 'message' => 'Unexpected error'];

        DB::beginTransaction();
        try {
            $date = $request->from_date;
            $randCode = $request->rand_code;
            $buyers = $request->buyers ?? [];
            $userId = auth()->user()->id;
            $date = now();
            // Flatten request data manually — more readable and faster
            $ageingData = [];
            foreach ($buyers as $buyer) {
                foreach ($buyer['countries'] ?? [] as $country) {
                    foreach ($country['shipping_modes'] ?? [] as $mode) {
                        $ageingData[] = [
                            'id'           => $mode['id'] ?? null,
                            'buyer_id'     => $buyer['buyer_id'] ?? null,
                            'country_id'   => $country['country_id'] ?? null,
                            'ship_mode_id' => $mode['ship_mode_id'] ?? null,
                            'ageing'       => $mode['ageing'] ?? null,
                            'from_date'    => $date,
                            'rand_code'    => $randCode,
                            'created_by'   => $userId,
                            'created_at'   => $date
                        ];
                    }
                }
            }

            if (empty($ageingData)) {
                $data['message'] = 'Please enter data';
                return response()->json($data);
            }

            // Identify old and removed records
            $currentIds = collect($ageingData)->pluck('id')->filter()->toArray();
            $oldIds = BuyerCountryWiseAgeing::where('rand_code', $randCode)->pluck('id')->toArray();
            $removedIds = array_diff($oldIds, $currentIds);

            if (!empty($removedIds)) {
                BuyerCountryWiseAgeing::whereIn('id', $removedIds)->delete();
            }

            // Separate insert & update data for performance
            $insertData = [];
            $updateData = [];

            foreach ($ageingData as $row) {
                if (!empty($row['id'])) {
                    $updateData[] = $row;
                } else {
                    unset($row['id']); // remove null id before insert
                    $insertData[] = $row;
                }
            }

            // Bulk insert (new rows)
            if (!empty($insertData)) {
                BuyerCountryWiseAgeing::insert($insertData);
            }

            // Bulk update (existing rows)
            foreach ($updateData as $row) {
                $row['updated_by'] = $userId;
                $row['updated_at'] = $date;
                unset($row['created_by'],$row['created_at']);
                BuyerCountryWiseAgeing::where('id', $row['id'])->update($row);
            }

            $data['status'] = 'success';
            $data['message'] = 'Data has been saved successfully.';

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            $data['message'] = $th->getMessage();
        }

        return response()->json($data);
    }

    public function details(string $rand_code)
    {
        $ageingData = DB::table('mbmcomm.buyer_country_wise_ageing as ba')
        ->leftJoin('mr_buyer as b','ba.buyer_id','b.b_id')
        ->leftJoin('mr_country as c','ba.country_id','c.cnt_id')
        ->leftJoin('mbmcomm.setup_shipping_mode as s','ba.ship_mode_id','s.id')
        ->selectRaw('ba.id,ba.rand_code,ba.buyer_id,ba.country_id,ba.ship_mode_id,ba.from_date,ba.ageing,b.b_name,c.cnt_name,s.shipping_mode_name')
        ->where('rand_code',$rand_code)
        ->orderBy('ba.id','asc')
        ->get();
        $data['from_date'] = $ageingData->first()->from_date;
        $data['rand_code'] = $ageingData->first()->rand_code;
        $data['buyers'] = $ageingData->groupBy('buyer_id')->map(function($b,$buyer_id){
            return [
                'buyer_id' => (string) $buyer_id,
                'b_name'  => $b->first()->b_name,
                'expand' => true,
                'countries' => $b->groupBy('country_id')->map(function($c,$country_id){
                    return [
                        'country_id' => (string) $country_id,
                        'cnt_name'  => $c->first()->cnt_name,
                        'shipping_modes' => $c->map(function($s){
                            return [
                                'id' => $s->id,
                                'ship_mode_id' => $s->ship_mode_id,
                                'shipping_mode_name' => $s->shipping_mode_name,
                                'ageing' => $s->ageing,
                            ];
                        })->values(),
                    ];
                })->values(),
            ];
        })->values();
        return response()->json($data);
    }
}