<?php

namespace App\Http\Controllers\Merch\Setup;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Merch\Supplier;
use App\Models\Merch\MrTapeColor;
use Rap2hpoutre\FastExcel\FastExcel;
use Validator,DB;

class TapeColorController extends Controller
{
    protected $filename;
	protected $filedir = "./assets/excel/tapeColor";
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $data['tapeColor'] = MrTapeColor::with('supplier')->orderBy('id', 'desc')->get();
        $data['supplier'] = Supplier::get();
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
                $this->filename = date("d_m_Y")."_".auth()->user()->associate_id."_".uniqid().".".pathinfo($request->file("excelDataFile")->getClientOriginalName(), PATHINFO_EXTENSION);
                $request->file('excelDataFile')->move($this->filedir.'/', $this->filename);
               }
             

               if (file_exists($this->filedir.'/'.$this->filename))
               { 
                $SM = (new FastExcel)->import($this->filedir.'/'.$this->filename, function ($line) {

                return $getExcelData = array("supplier_id"=>Supplier::where(DB::raw('lower(sup_name)'), strtolower((!empty($line["supplier"])?$line["supplier"]:null)))->value('sup_id'),
                 "tape_color"=>(!empty($line["tape_color"])?$line["tape_color"]:null),
                 "created_by"=>auth()->user()->id,
                 "created_at"=>date('Y-m-d H:i:s')
                );
				});
        
            foreach ($SM as $getData) {
                if(DB::table('mr_tape_color')->where('supplier_id',$getData['supplier_id'])->where('tape_color',$getData['tape_color'])->exists())
                {
                    $data["message"] = "This record already used!";
                    return $data;
                }
               
                if(collect($SM)->where('supplier_id',$getData['supplier_id'])->where('tape_color',$getData['tape_color'])->count()>=2)
                {
                    $data["message"] = "Duplicate record entry!";
                    return $data;
                }
                                  } 
            foreach ($SM as $getData) {
                    $tapeColor= new MrTapeColor();
                    $tapeColor->supplier_id = $getData['supplier_id'];
                    $tapeColor->tape_color = $getData['tape_color'];
                    $tapeColor->created_by = auth()->user()->id;
                    $tapeColor->created_at = date('Y-m-d H:i:s');
                    $tapeColor->save();
                    $getId[] = $tapeColor->id;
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
