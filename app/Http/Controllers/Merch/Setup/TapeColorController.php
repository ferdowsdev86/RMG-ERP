<?php

namespace App\Http\Controllers\Merch\Setup;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Merch\Supplier;
use App\Models\Merch\MrTapeColor;
use Rap2hpoutre\FastExcel\FastExcel;
use App\Imports\Merch\tapeColorFileImport;
use Illuminate\Support\Facades\Cache;
use Validator,DB,Excel;

class TapeColorController extends Controller
{
    
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $data['tapeColor'] = MrTapeColor::with('supplier')->orderBy('id', 'desc')->get();
        $data['supplier'] = Supplier::where('status', 1)->orderBy('sup_name', 'asc')->get();
        return view('merch.setup.tape_color',compact('data'));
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
        $input = $request->all();
        $data['status'] = false;

        $validator = Validator::make($request->all(), [
            "supplier_id" => 'required'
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

            if(collect($request->tapeColor)->duplicates('tape_color')->isNotEmpty())
            {
                $data["message"] = "Duplicate record entry!";
                return $data;
            }
            foreach($request->tapeColor as $x => $val) 
            {
                if(DB::table('mr_tape_color')->where([['supplier_id',$request->supplier_id],['tape_color',$val['tape_color']]])->exists())
                {
                    $data["message"] = "This record already used!";
                    return $data;
                }else{
                    $validator = Validator::make($val,[
                        "tape_color" => 'required'
                    ]);
            
                    if ($validator->fails()) {
                        foreach ($validator->errors()->all() as $message) {
                            $data["message"][] = $message;
                        }
                        return $data;
                    }
                }
                $tapeColor = new MrTapeColor();
                $tapeColor->supplier_id = $request->supplier_id;
                $tapeColor->tape_color = $val['tape_color'];
                $tapeColor->created_by = auth()->user()->id;
                $tapeColor->created_at = date('Y-m-d H:i:s');
                $tapeColor->save();
                $getId[] = $tapeColor->id;
                $this->logFileWrite("Tape Color Saved", $tapeColor->id);
                if (Cache::has('tape_color_by_id')){
                    Cache::forget('tape_color_by_id');
                }
    
            }

            $data['status'] = true;
            $data['message'] = 'Data Saved Successfully';
            $data["value"] = MrTapeColor::with('supplier')
            ->whereIn('id', $getId)
            ->where('supplier_id',$request->supplier_id)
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
        "supplier_id" => 'required'
         
      ]);
      if ($validator->fails()) {
          foreach ($validator->errors()->all() as $message) {
              $data["message"][] = $message;
          }
          return $data;
      }
      else{
          if(DB::table('mr_tape_color')->where([['supplier_id',$request->supplier_id],['tape_color',$request->tape_color],['id','<>',$id]])->exists())
          {
              $data["message"] = "This record already used!";
              return $data;
          }
      }
        DB::beginTransaction();
        try {
            $tapeColor = MrTapeColor::find($id);
            $tapeColor->update(collect($request->all())->except(['id','index','tapeColor'])->merge([
                'updated_by'=>auth()->user()->id
            ])->all());

            if (Cache::has('tape_color_by_id')){
                Cache::forget('tape_color_by_id');
            }

            $data['status'] = true;
            $data['message'] = 'Data Update Successfully';
            $data["value"] = MrTapeColor::with('supplier')->findOrFail($tapeColor->id);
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
        $tapeColor["type"] = "error";
        try {
            $tapeColor = MrTapeColor::findOrFail($id);
            $tapeColor->delete();
            if (Cache::has('tape_color_by_id')){
                Cache::forget('tape_color_by_id');
            }

            $tapeColor["type"] = "success";
            $tapeColor["message"] = "Successfully Deleted";
            return response($tapeColor);
        } catch (\Exception $e) {
            $tapeColor["message"] = $e->getMessage();
            return response($tapeColor);
        }
    }

    public function excelDataUpload(Request $request)
    {
        $data['status'] = false;
        DB::beginTransaction();
        try {
            $getId = array();
		    if ($request->hasFile('excelDataFile')) {
                $extension =pathinfo($request->file("excelDataFile")->getClientOriginalName(), PATHINFO_EXTENSION);
                if($extension!='xlsx' && $extension!='xls')
                {
                    $data["message"] = "Only .xls or .xlsx file supported!";
                    return $data;
                }
              
               }
             

               if ($extension=='xlsx' || $extension=='xls')
               { 

                $TC = Excel::toArray(new tapeColorFileImport, request()->file('excelDataFile'));

                    foreach ($TC[0] as $getData) {
                        if(DB::table('mr_tape_color')->where('supplier_id',Supplier::where(DB::raw('lower(sup_name)'), strtolower((!empty($getData[0])?$getData[0]:null)))->value('sup_id'))->where('tape_color',$getData[1])->exists())
                        {
                            $data["message"] = "This record already used!";
                            continue;
                        }
                        else{
                            $tapeColor= new MrTapeColor();
                            $tapeColor->supplier_id = Supplier::where(DB::raw('lower(sup_name)'), strtolower((!empty($getData[0])?$getData[0]:null)))->value('sup_id');
                            $tapeColor->tape_color = trim($getData[1]);
                            $tapeColor->created_by = auth()->user()->id;
                            $tapeColor->created_at = date('Y-m-d H:i:s');
                            $tapeColor->save();
                            $getId[] = $tapeColor->id;

                        }
                        } 
			            }
                else
                {
                    $data["message"] = "File not Found!";
                    return $data;
                }
                $data["id"]= $getId;
                $data["value"] = MrTapeColor::with('supplier')
                ->whereIn('id',$getId)
                ->get();
                $data['status'] = true;
                $data["message"] = "Excel upload successfully.";
                DB::commit();
            } catch (\Exception $e) {
                DB::rollback();
                $data["message"] = $e->getMessage();
                return response($data);
            }
            return response()->json($data);

        }
}
