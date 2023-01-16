<?php

namespace App\Http\Controllers\Merch\Setup;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Merch\Supplier;
use App\Models\Merch\TexCount;
use App\Models\Merch\Buyer;
use Validator,DB;

class TexCountController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data['texCount'] = TexCount::with('supplier','buyer')->orderBy('id', 'desc')->get();
        $data['supplier'] = Supplier::get();
        $data['buyer'] = Buyer::get();
        return view('merch.setup.tex_count',compact('data'));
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
            "supplier_id" => "required",
            "tex_name" => "required",
            "length" => "required",
            "price" => "required",
            "b_id" => "required",
            "decode_price" => "required",
        
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data["message"][] = $message;
            }
            return $data;
        }
        else{
            if(DB::table('mr_tex_count')->where([['supplier_id',$request->supplier_id],['tex_name',$request->tex_name],['b_id',$request->b_id]])->exists())
            {
                $data["message"] = "This record already used!";
                return $data;
            }
        }

        DB::beginTransaction();
        try {

            $textCount = TexCount::create(collect($request->all())->merge([
                'created_at' => date('Y-m-d H:i:s'),
                'created_by'=>auth()->user()->id
            ])->all());
           
            $data['status'] = true;
            $data['message'] = 'Data Saved Successfully';

          
            $data["value"] = TexCount::with('supplier','buyer')->findOrFail($textCount->id);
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

        $input = $request->all();
        $data['status'] = false;

        $validator = Validator::make($request->all(), [
            "supplier_id" => "required",
            "tex_name" => "required",
            "length" => "required",
            "price" => "required",
            "b_id" => "required",
            "decode_price" => "required",
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data["message"][] = $message;
            }
            return $data;
        }
        else{
            if(DB::table('mr_tex_count')->where([['b_id',$request->b_id],['decode_price',$request->decode_price],['tex_name',$request->tex_name],['supplier_id',$request->supplier_id],['id','<>',$id]])->exists())
            {
                $data["message"] = "This record already used!";
                return $data;
            }
        }

      
        DB::beginTransaction();
        try {

            $textCount = TexCount::find($id);
            $textCount->update(collect($request->all())->except(['id','index'])->merge([
                'updated_by'=>auth()->user()->id
            ])->all());

            $data['status'] = true;
            $data['message'] = 'Data Update Successfully';
            $data["value"] = TexCount::with('supplier','buyer')->findOrFail($id);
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
        $textCount["type"] = "error";
        try {
            $textCount = TexCount::findOrFail($id);
            $textCount->delete();
            $textCount["type"] = "success";
            $textCount["message"] = "Successfully Deleted";
            return response($textCount);
        } catch (\Exception $e) {
            $textCount["message"] = $e->getMessage();
            return response($textCount);
        }
    }
}
