<?php

namespace App\Http\Controllers\Merch\Setup;
use DB,Validator;
use App\Models\Merch\Buyer;
use Illuminate\Http\Request;
use App\Models\Merch\Country;
use App\Http\Controllers\Controller;
use App\Models\Merch\MrBuyerNotifyParty;
use App\Services\Common\CommonService;

class BuyerNotifyPartyController extends Controller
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
        $data['mrBuyerNotifyParty'] = [];
        $data['buyers'] = Buyer::orderBy('b_id', 'desc')->get();
        $data['countries'] = Country::select('cnt_name', 'cnt_id')->orderBy('cnt_name','asc')->get();
        return view('commercial.setup.buyer_notify_party',compact('data'));
    }

    public function list(Request $request)
    {
     $query = DB::table('mr_buyer_notify_parties as np')
     ->join('mr_buyer as b','np.mr_buyer_id','=','b.b_id')
     ->join('mr_country as c','np.country_id','=','c.cnt_id')
     ->select('np.*','b.b_name','c.cnt_name')
     ->whereNull('np.deleted_at');
	 return $this->commService->sortPaginate($query, $request);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $input = $request->all();
        $data['status'] = false;

        $validator = Validator::make($request->all(), [
            "mr_buyer_id" => "required",
            "country_id" => "required",
            "name" => "required|unique:mr_buyer_notify_parties,name",
            "address" => "required",
            "contact_no" => "required",
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data["message"][] = $message;
            }
            return $data;
        }

        DB::beginTransaction();
        try {
            $mrBuyerNotifyParty = MrBuyerNotifyParty::create(collect($request->all())->merge([
                'created_at' => date('Y-m-d H:i:s'),
                'created_by'=>auth()->user()->id
            ])->all());
           
            $data['status'] = true;
            $data['message'] = 'Data Saved Successfully';

            $returnData = DB::table('mr_buyer_notify_parties as np')
            ->join('mr_buyer as b','np.mr_buyer_id','=','b.b_id')
            ->join('mr_country as c','np.country_id','=','c.cnt_id')
            ->select('np.*','b.b_name','c.cnt_name')
            ->where('np.id',$mrBuyerNotifyParty->id)
            ->orderByDesc('np.id')->first();
            $data["value"] = $returnData;
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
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
        $input = $request->all();
        $data['status'] = false;

        $validator = Validator::make($request->all(), [
            "mr_buyer_id" => "required",
            "country_id" => "required",
            "name" => "required",
            "address" => "required",
            "contact_no" => "required",
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data["message"][] = $message;
            }
            return $data;
        }
        else{
            if(DB::table('mr_buyer_notify_parties')->where([['name',$request->name],['id','<>',$request->id]])->exists())
            {
                $data["message"] = "The name is already used!";
                return $data;
            }
        }
        DB::beginTransaction();
        try {
            $mrBuyerNotifyParty = MrBuyerNotifyParty::find($id);
            $mrBuyerNotifyParty->update(collect($request->all())->except(['id','index'])->merge([
                'updated_by'=>auth()->user()->id
            ])->all());
            $data['status'] = true;
            $data['message'] = 'Data Update Successfully';
            $returnData = DB::table('mr_buyer_notify_parties as np')
            ->join('mr_buyer as b','np.mr_buyer_id','=','b.b_id')
            ->join('mr_country as c','np.country_id','=','c.cnt_id')
            ->select('np.*','b.b_name','c.cnt_name')
            ->where('np.id',$mrBuyerNotifyParty->id)
            ->orderByDesc('np.id')->first();
            $data["value"] = $returnData;
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $file["type"] = "error";
        try {
            $file = MrBuyerNotifyParty::findOrFail($id);
            $file->delete();
            $file["type"] = "success";
            $file["message"] = "Successfully Deleted";
            return response($file);
        } catch (\Exception $e) {
            $file["message"] = $e->getMessage();
            return response($file);
        }
    }
}
