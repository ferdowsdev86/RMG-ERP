<?php

namespace App\Http\Controllers\Commercial\Setup;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Commercial\Setup\CMFile;
use Illuminate\Support\Facades\Validator;
use App\Services\Common\CommonService;
use App\Models\GlobalSetting\Bank;


class CMFileController extends Controller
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

        $unit = DB::table("hr_unit")->whereIn('hr_unit_id',[1,2,3,9])->get();
        $data['unit'] = $unit;
        $data['banks'] = Bank::where('status', 1)->get();
        $data['cmFile']  = CMFile::with('unit', 'bank')->orderBy('id', 'desc')->get();
        return view('commercial.setup.cm_file',compact('data'));
    }

    public function list(Request $request)
   {
	$query = CMFile::with('unit', 'bank');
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
            "file_no" => "required|unique:cm_file,file_no",
            "hr_unit" => "required",
            "bank_id" => "required",
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data["message"][] = $message;
            }
            return $data;
        }
        DB::beginTransaction();
        try {

            $file = CMFile::create(collect($request->all())->except([])->all());
           
            $data['status'] = true;
            $data['message'] = 'Data Saved Successfully';
            $data["value"] = CMFile::with('unit', 'bank')->findOrFail($file->id);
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
       
        $data['status'] = false;
        $validator = Validator::make($request->all(), [
            "hr_unit" => "required",
            "bank_id" => "required",
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data["message"][] = $message;
            }
            return $data;
        }
        else{
            if(DB::table('cm_file')->where([['file_no',$request->file_no],['id','<>',$request->id]])->exists())
            {
                $data["message"] = "The file is already used!";
                return $data;
            }
        }
        DB::beginTransaction();
        try {
        $bank = CMFile::find($id);
        if($request->all()['status']==0){
            $bank->update(collect($request->all())->except(['id','hr_unit','index'])->merge([
                'updated_by'=>auth()->user()->id,
                'updated_at'=> date('Y-m-d H:i:s'),
                'close_date'=>date('Y-m-d H:i:s'),
                'closed_by'=>auth()->user()->id, 
            ])->all());

        }
        else
        {
            $bank->update(collect($request->all())->except(['id','hr_unit','index'])->merge([
                'updated_by'=>auth()->user()->id,
                'updated_at'=> date('Y-m-d H:i:s')
            ])->all());
        }
            $data['status'] = true;
            $data['message'] = 'Data Update Successfully';
            $data["value"] = CMFile::with('unit', 'bank')->findOrFail($id);
           
            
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
            $file = CMFile::findOrFail($id);
            $file->delete();
            $file["type"] = "success";
            $file["message"] = "Successfully Deleted";
            return response($file);
        } catch (\Exception $e) {
            $file["message"] = $e->getMessage();
            return response($file);
        }
    }

    public function PreviousFileCheck($id)
    {
      $unit_prefix = [
        1 => 'GB',2=>"CB",3=>"AA",9=>"FCA"
      ];
      $file_prefix = $unit_prefix[$id] ?? null;
      $file_no = null;
      if($file_prefix){
        $data =  DB::table('cm_file')->where('hr_unit',$id)->where('file_no',"LIKE",$file_prefix."%")->orderByDesc('id')->first();
        if($data)
        {
            $explode_file = explode($file_prefix,$data->file_no);
            $file_no = $file_prefix.((int)$explode_file[1] + 1);
        }else{
            $file_no = $file_prefix.'001';
        }
      }
      return response()->json($file_no);
     
    }

    
}
