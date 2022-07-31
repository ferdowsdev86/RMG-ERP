<?php

namespace App\Http\Controllers\Commercial\Setup;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Commercial\Setup\CMFile;
use Illuminate\Support\Facades\Validator;

class CMFileController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {

        $unit = DB::table("hr_unit")->get();
        unset($unit[3],$unit[4],$unit[5]);
        $data['unit'] = $unit;
        $data['cmFile']  = CMFile::with('unit')->orderBy('id', 'desc')->get();
        return view('commercial.setup.cm_file',compact('data'));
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
        $input = $request->all();
        $data['status'] = false;

        $validator = Validator::make($request->all(), [
            "file_no" => "required|unique:cm_file,file_no",
            "hr_unit" => "required",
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
            $data["value"] = CMFile::with('unit')->findOrFail($file->id);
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
       
        $data['status'] = false;
        $validator = Validator::make($request->all(), [
            "hr_unit" => "required",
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
        $bank->update(collect($request->all())->except(['id','file_no','hr_unit','index'])->merge([
            'updated_by'=>auth()->user()->id,
            'updated_at'=> date('Y-m-d H:i:s')
        ])->all());


            
            $data['status'] = true;
            $data['message'] = 'Data Update Successfully';
            $data["value"] = CMFile::with('unit')->findOrFail($id);
           
            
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
      
      $data =  DB::table('cm_file')->where('hr_unit',$id)->orderByDesc('id')->first();
      return response()->json($data);
     
    }

    
}
