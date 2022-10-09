<?php

namespace App\Http\Controllers\Commercial\Setup;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Merch\Country;
use App\Models\Merch\Buyer;
use App\Models\Commercial\Setup\Declaration;
use App\Services\Common\CommonService;
use Validator,DB;

class DeclarationController extends Controller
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
        //
        $data['country']= Country::get();
        $data['buyer']= Buyer::get();
        //$data['declaration'] = Declaration::with(['country','buyer'])->orderByDesc('id')->get();
        $data['declaration'] = [];
        return view('commercial.setup.declaration', compact('data'));
       
    }
    public function list(Request $request)
    {
        $query = Declaration::with(['country','buyer']);
        return $this->commService->sortPaginate($query, $request);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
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
        $data['status'] = false;
    
        $validator = Validator::make($request->all(), [
        
            "buyer_id" => "required"
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data["message"][] = $message;
            }
            return $data;
        }
        DB::beginTransaction();
        try {

            $getId = array();

            if($request->country_id==null){
                $data["message"] = "Country required !!!!";
                return $data;
            }

            foreach($request->country_id as $x => $val) 
            {
            
               if(DB::table('mbmcomm.cm_declaration')->where([['country_id',$val],['buyer_id',$request->buyer_id]])->whereNull('deleted_at')->exists())
               {
                   continue;
               }
               else{
                $declaration = new Declaration();
                $declaration->country_id = $val;
                $declaration->buyer_id = $request->buyer_id;
                $declaration->status = 1;
                $declaration->save();
                $getId[] = $declaration->id;
               }
            }
        

            $data['status'] = true;
            $data['message'] = 'Data Saved Successfully';

          
            $data["value"] = Declaration::with(['country','buyer'])
            ->whereIn('id', $getId)
            ->where('buyer_id', $request->buyer_id)
            ->get();
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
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
       
        $input = $request->all();
        $data['status'] = false;

        $validator = Validator::make($request->all(), [
            "country_id" => "required",
            "buyer_id" => "required"
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data["message"][] = $message;
            }
            return $data;
        }
        else{
            if(DB::table('mbmcomm.cm_declaration')->where([['country_id',$request->country_id],['buyer_id',$request->buyer_id],['id','<>',$id]])->whereNull('deleted_at')->exists())
            {
                $data["message"] = "This record already used!";
                return $data;
            }
        }
        
        DB::beginTransaction();
        try {
            $declaration = Declaration::find($id);
            $declaration->update(collect($request->all())->except(['id','index','Status'])->merge([
                'updated_by'=>auth()->user()->id
            ])->all());

            $data['status'] = true;
            $data['message'] = 'Data Update Successfully';
            
            $data["value"] = Declaration::with(['country','buyer'])->findOrFail($id);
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
        //
        $data["type"] = "error";
        try {
            $declaration =  Declaration::findOrFail($id);
            $declaration->delete();
            $data["type"] = "success";
            $data["message"] = "Successfully Deleted";
            return response($data);
        } catch (\Exception $e) {
            $data["message"] = $e->getMessage();
            return response($data);
        }
    }
}
