<?php

namespace App\Http\Controllers\Commercial\Setup;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Hr\Unit;
use App\Models\Commercial\Setup\UnitSetup;
use App\Services\Common\CommonService;
use Validator,DB;

class UnitSetupController extends Controller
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
        $data['unit']= Unit::get();
       // $data['unitSetup'] = UnitSetup::with('unit')->orderByDesc('id')->get();
       $data['unitSetup'] =[];
        return view('commercial.setup.unit_setup', compact('data'));
    }

    public function list(Request $request)
    {
        $query = UnitSetup::with('unit');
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
                "unit_id" => "required",
                "epb_regn" => "required",
                "bgmea_reg_no" => "required",
                "bin_no" => "required",
                "rex_no" => "required",
            ]);
    
            if ($validator->fails()) {
                foreach ($validator->errors()->all() as $message) {
                    $data["message"][] = $message;
                }
                return $data;
            }

            if(DB::table('mbmcomm.cm_unit_setup')->where([['unit_id',$request->unit_id],['epb_regn',$request->epb_regn],['bgmea_reg_no',$request->bgmea_reg_no],['bin_no',$request->bin_no]])->whereNull('deleted_at')->exists())
            {
                $data["message"] = "This record already used!";
                return $data;
            }
    
            DB::beginTransaction();
            try {
                    $unitSetup = new UnitSetup();
                    $unitSetup->unit_id = $request->unit_id;
                    $unitSetup->epb_regn = $request->epb_regn;
                    $unitSetup->bgmea_reg_no = $request->bgmea_reg_no;
                    $unitSetup->bin_no = $request->bin_no;
                    $unitSetup->rex_no = $request->rex_no;
                    $unitSetup->rex_date = $request->rex_date;
                    $unitSetup->irc_no = $request->irc_no;
                    $unitSetup->irc_date = $request->irc_date;
                    $unitSetup->lrc_renewal = $request->lrc_renewal;
                    $unitSetup->tin_no = $request->tin_no;
                    $unitSetup->issue_bank_bin_no = $request->issue_bank_bin_no;
                    $unitSetup->created_by = auth()->user()->id;
                    $unitSetup->save();
    
                $data['status'] = true;
                $data['message'] = 'Data Saved Successfully';
    
              
                $data["value"] = UnitSetup::with('unit')->findOrFail($unitSetup->id);
    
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
            "unit_id" => "required",
            "epb_regn" => "required",
            "bgmea_reg_no" => "required",
            "bin_no" => "required",
            "rex_no" => "required",
           
          ]);
  
          if ($validator->fails()) {
              foreach ($validator->errors()->all() as $message) {
                  $data["message"][] = $message;
              }
              return $data;
          }
          else{
              if(DB::table('mbmcomm.cm_unit_setup')->where([['unit_id',$request->unit_id],['epb_regn',$request->epb_regn],['bgmea_reg_no',$request->bgmea_reg_no],['bin_no',$request->bin_no],['rex_no',$request->rex_no],['rex_date',$request->rex_date],['id','<>',$request->id]])->whereNull('deleted_at')->exists())
              {
                  $data["message"] = "This record already used!";
                  return $data;
              }
          }
  
        
          DB::beginTransaction();
          try {
  
              $unitSetup = UnitSetup::find($id);
              $unitSetup->update(collect($request->all())->except(['id','index'])->merge([
                  'updated_by'=>auth()->user()->id
              ])->all());
  
              $data['status'] = true;
              $data['message'] = 'Data Update Successfully';
              
              $data["value"] = UnitSetup::with('unit')->findOrFail($id);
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
             $unitSetup = UnitSetup::findOrFail($id);
             $unitSetup->delete();
             $data["type"] = "success";
             $data["message"] = "Successfully Deleted";
             return response($data);
         } catch (\Exception $e) {
             $data["message"] = $e->getMessage();
             return response($data);
         }
    }
}
